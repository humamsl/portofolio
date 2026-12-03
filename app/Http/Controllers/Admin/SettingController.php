<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Rules\ImageMedia;
use App\Support\Settings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(string $group = 'general'): View
    {
        $groups = Settings::groups();
        abort_unless(isset($groups[$group]), 404);

        $fields = [];

        foreach ($groups[$group]['fields'] as $key => $field) {
            $isImage = $field[1] === 'image';
            $fields[] = [
                'name' => $key,
                'label' => $field[0],
                'type' => $field[1],
                'help' => $field[4] ?? null,
                'value' => $field[1] === 'bool' ? Settings::bool($key) : Settings::get($key),
                'mediaItem' => $isImage ? Settings::media($key) : null,
                'required' => in_array('required', $field[3], true),
            ];
        }

        return view('admin.settings.edit', compact('groups', 'group', 'fields'));
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        $groups = Settings::groups();
        abort_unless(isset($groups[$group]), 404);

        $rules = $names = [];

        foreach ($groups[$group]['fields'] as $key => $field) {
            $rules[$key] = $field[3];
            $names[$key] = mb_strtolower($field[0]);

            if ($field[1] === 'image') {
                $rules[$key][] = new ImageMedia;
            }
        }

        $data = $request->validate($rules, [], $names);

        foreach ($groups[$group]['fields'] as $key => $field) {
            $data[$key] = $field[1] === 'bool' ? $request->boolean($key) : ($data[$key] ?? null);
        }

        Settings::put($data);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'subject_type' => 'WebsiteSetting',
            'description' => 'Memperbarui pengaturan "'.$groups[$group]['title'].'"',
        ]);

        return redirect()->route('admin.settings.edit', $group)->with('success', 'Pengaturan berhasil disimpan.');
    }
}
