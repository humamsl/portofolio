@php
    $name = $field['name'];
    $type = $field['type'];
    $id = 'f-'.$name;
    $required = $field['required'] ?? false;
    $value = $type === 'gallery' ? null : old($name, $field['value'] ?? null);
@endphp
<div @class(['field', 'field-half' => $field['half'] ?? false])>
    @if ($type !== 'bool')
        <label class="label" @if (! in_array($type, ['image', 'file', 'gallery'])) for="{{ $id }}" @endif>{{ $field['label'] }} @if ($required)<span class="text-red-500" aria-hidden="true">*</span>@endif</label>
    @endif

    @switch($type)
        @case('textarea')
            <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 4 }}" class="input" @required($required)>{{ $value }}</textarea>
            @break
        @case('select')
            <select id="{{ $id }}" name="{{ $name }}" class="input" @required($required)>
                @foreach ($field['options'] as $key => $label)
                    <option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $label }}</option>
                @endforeach
            </select>
            @break
        @case('bool')
            <input type="hidden" name="{{ $name }}" value="0">
            <label class="switch-row"><input type="checkbox" name="{{ $name }}" value="1" class="switch" @checked($value)><span>{{ $field['label'] }}</span></label>
            @break
        @case('color')
            <div class="flex gap-2">
                <input type="color" class="color-input" value="{{ $value }}" data-color-for="{{ $id }}" aria-label="Pilih {{ mb_strtolower($field['label']) }}">
                <input type="text" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" class="input" pattern="#[0-9A-Fa-f]{6}" @required($required)>
            </div>
            @break
        @case('icon')
            <div class="flex gap-2">
                <span class="icon-preview"><i class="{{ preg_match('/^ri-[a-z0-9-]+$/', (string) $value) ? $value : '' }}" data-icon-preview="{{ $id }}"></i></span>
                <input type="text" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" class="input" data-icon-input placeholder="ri-…" @required($required)>
            </div>
            @break
        @case('image')
        @case('file')
            @php
                $picked = old($name) !== null ? \App\Models\Media::find((int) old($name)) : ($field['mediaItem'] ?? null);
            @endphp
            <div class="media-field" data-media-field data-type="{{ $type }}">
                <input type="hidden" name="{{ $name }}" value="{{ $picked?->id }}" data-media-value>
                <div class="media-field-preview" data-media-thumb>
                    @if ($picked?->isImage())
                        <img src="{{ $picked->url(400) }}" alt="">
                    @else
                        <i class="{{ $picked ? 'ri-file-pdf-2-line' : 'ri-image-add-line' }}"></i>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm" data-media-name>{{ $picked?->original_name ?? 'Belum ada berkas dipilih' }}</p>
                    <div class="mt-2 flex flex-wrap gap-2">
                        <button type="button" class="btn btn-ghost btn-sm" data-media-pick>Pilih / unggah</button>
                        <button type="button" class="btn btn-ghost btn-sm text-red-600" data-media-clear @if (! $picked) hidden @endif>Lepaskan</button>
                    </div>
                </div>
            </div>
            @break
        @case('gallery')
            <div data-gallery data-name="{{ $name }}">
                <div class="gallery-list" data-gallery-list>
                    @foreach ($field['value'] ?? [] as $i => $row)
                        @continue(! $row['media'])
                        <div class="gallery-item" data-gallery-item data-id="{{ $row['media']->id }}">
                            <img src="{{ $row['media']->url(400) }}" alt="">
                            <input type="hidden" name="{{ $name }}[{{ $i }}][media_id]" value="{{ $row['media']->id }}">
                            <input type="text" name="{{ $name }}[{{ $i }}][caption]" value="{{ $row['caption'] }}" class="input" placeholder="Keterangan" maxlength="255" aria-label="Keterangan gambar">
                            <div class="flex gap-1">
                                <button type="button" class="icon-btn" data-gallery-up aria-label="Geser ke depan"><i class="ri-arrow-left-line"></i></button>
                                <button type="button" class="icon-btn" data-gallery-down aria-label="Geser ke belakang"><i class="ri-arrow-right-line"></i></button>
                                <button type="button" class="icon-btn ml-auto text-red-600" data-gallery-remove aria-label="Lepaskan gambar"><i class="ri-close-line"></i></button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-ghost btn-sm" data-gallery-add><i class="ri-add-line"></i>Tambah gambar</button>
            </div>
            @break
        @default
            <input type="{{ in_array($type, ['number', 'url', 'email', 'date', 'password']) ? $type : 'text' }}" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" class="input" @required($required)>
    @endswitch

    @if ($field['help'] ?? null)<p class="help">{{ $field['help'] }}</p>@endif
    @error($name)<p class="error">{{ $message }}</p>@enderror
    @error($name.'.*')<p class="error">{{ $message }}</p>@enderror
</div>
