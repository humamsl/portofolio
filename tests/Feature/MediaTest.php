<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Service;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Rules\SafeMediaFile;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class MediaTest extends TestCase
{
    use RefreshDatabase;

    private const PNG_ONLY_HEADER = "\x89PNG\r\n\x1a\n";

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->admin());
    }

    private function upload(UploadedFile ...$files): TestResponse
    {
        return $this->postJson('/admin/media', ['files' => $files, 'alts' => ['Alt pertama']]);
    }

    /** Berkas nyata di disk, agar MIME dideteksi dari isi (bukan dari nama berkas palsu). */
    private function realFile(string $content, string $name, string $mime): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'up');
        file_put_contents($path, $content);

        return new UploadedFile($path, $name, $mime, null, true);
    }

    public function test_multiple_upload_generates_variants_and_safe_names(): void
    {
        $this->upload(UploadedFile::fake()->image('foto saya.jpg', 1200, 900), UploadedFile::fake()->image('b.png', 100, 100))->assertCreated()->assertJsonCount(2, 'items');

        $media = Media::orderBy('id')->first();
        $this->assertSame('Alt pertama', $media->alt_text);
        $this->assertSame(1200, $media->width);
        $this->assertMatchesRegularExpression('#^media/\d{4}/\d{2}/[a-z0-9]{32}\.jpg$#', $media->path);
        $this->assertSame([400, 800], array_keys($media->variants));
        Storage::disk('public')->assertExists([$media->path, ...array_values($media->variants)]);
        $this->assertNull(Media::orderByDesc('id')->first()->variants);

        $this->get('/admin/media')->assertOk()->assertSee('foto saya.jpg');
        $this->getJson('/admin/media?type=image&q=foto')->assertOk()->assertJsonCount(1, 'items');
        $this->get("/admin/media/{$media->id}/edit")->assertOk();
    }

    public function test_form_upload_redirects(): void
    {
        $this->post('/admin/media', ['files' => [UploadedFile::fake()->image('a.webp', 50, 50)]])->assertRedirect('/admin/media')->assertSessionHas('success');
        $this->post('/admin/media', ['files' => [$this->realFile('teks', 'a.jpg', 'image/jpeg')]])->assertSessionHasErrors('files.0');
    }

    public function test_transparent_png_keeps_alpha_in_variant(): void
    {
        $im = imagecreatetruecolor(1000, 1000);
        imagesavealpha($im, true);
        imagefill($im, 0, 0, imagecolorallocatealpha($im, 0, 0, 0, 127));
        ob_start();
        imagepng($im);

        $this->upload($this->realFile((string) ob_get_clean(), 'alpha.png', 'image/png'))->assertCreated();
        $variant = imagecreatefromstring(Storage::disk('public')->get(Media::sole()->variants[400]));
        $this->assertSame(127, (imagecolorat($variant, 10, 10) >> 24) & 0x7F);
    }

    public function test_dangerous_files_are_rejected(): void
    {
        $files = [
            $this->realFile('<?php echo 1 + 1; ?>', 'shell.jpg', 'image/jpeg'),
            $this->realFile('<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>', 'x.png', 'image/png'),
            $this->realFile('<html><script>alert(1)</script></html>', 'x.png', 'image/png'),
            $this->realFile(self::PNG_ONLY_HEADER.'bukan gambar', 'y.png', 'image/png'),
        ];

        foreach ($files as $file) {
            $this->upload($file)->assertUnprocessable();
        }

        $this->assertSame(0, Media::count());
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_unreadable_file_is_rejected_instead_of_crashing(): void
    {
        $file = new class($this->realFile('x', 'a.jpg', 'image/jpeg')->getPathname(), 'a.jpg', 'image/jpeg', null, true) extends UploadedFile
        {
            public function getMimeType(): ?string
            {
                throw new \ErrorException('Failed to open stream');
            }
        };

        $validator = validator(['file' => $file], ['file' => [new SafeMediaFile]]);
        $this->assertTrue($validator->fails());
    }

    public function test_extension_comes_from_content_not_from_client_name(): void
    {
        $jpeg = UploadedFile::fake()->image('asli.jpg', 60, 60)->getContent();

        $this->upload($this->realFile($jpeg, 'shell.php.jpg', 'image/jpeg'))->assertCreated();
        $this->upload($this->realFile($jpeg, 'gambar.png', 'image/png'))->assertCreated();

        foreach (Media::pluck('path') as $path) {
            $this->assertMatchesRegularExpression('#/[a-z0-9]{32}\.jpg$#', $path);
        }
    }

    public function test_size_limits(): void
    {
        config(['portfolio.media.image_max_kb' => 1]);
        $this->upload(UploadedFile::fake()->image('besar.jpg', 900, 900)->size(50))->assertUnprocessable();
        $this->upload()->assertUnprocessable();
    }

    public function test_pdf_upload(): void
    {
        $this->upload($this->realFile("%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF", 'cv.pdf', 'application/pdf'))->assertCreated();
        $this->assertSame('application/pdf', Media::sole()->mime_type);
    }

    public function test_replace_keeps_id_and_removes_old_files(): void
    {
        $this->upload(UploadedFile::fake()->image('lama.jpg', 900, 900));
        $media = Media::sole();
        $old = [$media->path, ...array_values($media->variants)];

        $this->put("/admin/media/{$media->id}", ['alt_text' => 'Baru', 'file' => UploadedFile::fake()->image('baru.png', 500, 500)])->assertSessionHasNoErrors();

        $fresh = $media->fresh();
        $this->assertSame(['Baru', 'baru.png', 'image/png'], [$fresh->alt_text, $fresh->original_name, $fresh->mime_type]);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($fresh->path);

        $this->put("/admin/media/{$media->id}", ['file' => $this->realFile("%PDF-1.4\n%%EOF", 'x.pdf', 'application/pdf')])->assertSessionHasErrors('file');
        $this->assertSame('image/png', $media->fresh()->mime_type);
    }

    public function test_media_in_use_cannot_be_deleted(): void
    {
        $this->upload(UploadedFile::fake()->image('ikon.png', 64, 64), UploadedFile::fake()->image('favicon.png', 64, 64));
        [$icon, $favicon] = Media::orderBy('id')->get()->all();

        Skill::create(['name' => 'S', 'skill_category_id' => SkillCategory::create(['name' => 'K'])->id, 'icon_id' => $icon->id]);
        $this->delete("/admin/media/{$icon->id}")->assertSessionHas('error');
        $this->assertNotNull($icon->fresh());

        Settings::put(['favicon_id' => $favicon->id]);
        $this->delete("/admin/media/{$favicon->id}")->assertSessionHas('error');

        $this->upload(UploadedFile::fake()->image('bebas.jpg', 900, 900));
        $free = Media::latest('id')->first();
        $service = Service::create(['name' => 'S', 'description' => 'd', 'image_id' => $free->id]);
        $this->delete("/admin/media/{$free->id}")->assertSessionHas('error');
        $service->delete();
        $this->delete("/admin/media/{$free->id}")->assertSessionHas('success');
        Storage::disk('public')->assertMissing([$free->path, ...array_values($free->variants)]);
    }
}
