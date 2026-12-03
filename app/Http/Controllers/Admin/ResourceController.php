<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Rules\ImageMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Dasar seluruh modul CRUD. Kelas turunan cukup mendefinisikan model,
 * kolom tabel, dan field form (beserta aturan validasinya).
 */
abstract class ResourceController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    /** Nama dasar route, mis. "skills" => admin.skills.* */
    protected string $route;

    protected string $title;

    protected string $singular;

    protected string $description = '';

    /** @var array<int, string> */
    protected array $with = [];

    /** @var array<int, string> */
    protected array $searchable = [];

    /** Kolom boolean yang boleh diubah lewat tombol toggle. @var array<int, string> */
    protected array $toggleable = ['is_active'];

    /**
     * Kolom tabel: [label, tipe, accessor]. Tipe: text|image|badge|toggle|number|icon.
     *
     * @return array<int, array{label: string, type: string, key?: string, value?: callable}>
     */
    abstract protected function columns(): array;

    /** @return array<int, array<string, mixed>> */
    abstract protected function fields(Model $item): array;

    public function index(Request $request): View
    {
        $search = trim($request->string('q')->limit(100, '')->toString());

        $items = $this->query()
            ->when($search !== '', fn (Builder $q) => $q->where(function (Builder $q) use ($search) {
                foreach ($this->searchable as $column) {
                    $q->orWhere($column, 'like', '%'.addcslashes($search, '%_\\').'%');
                }
            }))
            ->with($this->with)
            ->paginate(20)
            ->withQueryString();

        return view('admin.resource.index', $this->meta() + ['items' => $items, 'columns' => $this->columns(), 'search' => $search]);
    }

    public function create(): View
    {
        $item = new $this->model;

        return view('admin.resource.form', $this->meta() + ['item' => $item, 'fields' => $this->fields($item)]);
    }

    public function store(Request $request): RedirectResponse
    {
        $item = new $this->model;
        $this->persist($item, $request);

        return redirect()->route("admin.{$this->route}.index")->with('success', "{$this->singular} berhasil ditambahkan.");
    }

    public function edit(int $id): View
    {
        $item = $this->find($id);

        return view('admin.resource.form', $this->meta() + ['item' => $item, 'fields' => $this->fields($item)]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $this->persist($this->find($id), $request);

        return redirect()->route("admin.{$this->route}.index")->with('success', "{$this->singular} berhasil diperbarui.");
    }

    public function destroy(int $id): RedirectResponse
    {
        $item = $this->find($id);

        if ($reason = $this->deletionBlocker($item)) {
            return back()->with('error', $reason);
        }

        $item->delete();

        return redirect()->route("admin.{$this->route}.index")->with('success', "{$this->singular} berhasil dihapus.");
    }

    public function toggle(Request $request, int $id): JsonResponse
    {
        $field = $request->validate(['field' => ['required', 'in:'.implode(',', $this->toggleable)]])['field'];
        $item = $this->find($id);
        $item->update([$field => ! $item->{$field}]);

        return response()->json(['value' => (bool) $item->{$field}]);
    }

    protected function query(): Builder
    {
        return $this->model::query()->ordered();
    }

    /**
     * Penyesuaian data tervalidasi sebelum disimpan.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function prepare(array $data): array
    {
        return $data;
    }

    /** @param array<string, mixed> $data */
    protected function afterSave(Model $item, array $data): void {}

    protected function deletionBlocker(Model $item): ?string
    {
        return null;
    }

    /** @return array<string, mixed> */
    protected function sortField(): array
    {
        return ['name' => 'sort_order', 'label' => 'Urutan tampilan', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0', 'max:65535'], 'default' => fn () => ((int) $this->model::max('sort_order')) + 1, 'help' => 'Angka kecil tampil lebih dulu.', 'half' => true];
    }

    /** @return array<string, mixed> */
    protected function activeField(string $label = 'Aktif (tampil di website)'): array
    {
        return ['name' => 'is_active', 'label' => $label, 'type' => 'bool', 'rules' => ['boolean'], 'default' => true, 'half' => true];
    }

    /** @return array<string, mixed> */
    protected function slugField(Model $item): array
    {
        return [
            'name' => 'slug', 'label' => 'Slug URL', 'type' => 'text', 'half' => true,
            'rules' => ['nullable', 'string', 'max:200', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:'.$item->getTable().',slug,'.($item->getKey() ?? 'NULL')],
            'help' => 'Kosongkan untuk dibuat otomatis.',
        ];
    }

    private function find(int $id): Model
    {
        return $this->model::query()->with($this->with)->findOrFail($id);
    }

    private function persist(Model $item, Request $request): void
    {
        $rules = $names = [];

        foreach ($this->fields($item) as $field) {
            $rules[$field['name']] = $field['type'] === 'image' ? [...$field['rules'], new ImageMedia] : $field['rules'];
            $names[$field['name']] = mb_strtolower($field['label']);

            foreach ($field['nested'] ?? [] as $key => $nested) {
                $rules[$field['name'].'.'.$key] = $nested;
                $names[$field['name'].'.'.$key] = mb_strtolower($field['label']);
            }
        }

        $data = $this->prepare($request->validate($rules, [], $names));

        DB::transaction(function () use ($item, $data) {
            $item->fill(array_intersect_key($data, array_flip($item->getFillable())))->save();
            $this->afterSave($item, $data);
        });
    }

    /** @return array<string, mixed> */
    private function meta(): array
    {
        return [
            'route' => "admin.{$this->route}",
            'title' => $this->title,
            'singular' => $this->singular,
            'description' => $this->description,
        ];
    }
}
