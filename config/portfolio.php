<?php

return [

    /*
    | Batas dan jenis berkas yang boleh diunggah. Ekstensi yang disimpan SELALU
    | ditentukan dari MIME hasil deteksi isi berkas, bukan dari nama berkas
    | kiriman pengguna. SVG sengaja tidak diizinkan (dapat memuat skrip).
    */
    'media' => [
        'image_max_kb' => (int) env('MEDIA_IMAGE_MAX_KB', 5120),
        'document_max_kb' => (int) env('MEDIA_DOCUMENT_MAX_KB', 10240),
        'max_dimension' => 8000,
        'max_files_per_upload' => 20,
        'extensions' => [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
            'image/vnd.microsoft.icon' => 'ico',
            'image/x-icon' => 'ico',
            'application/pdf' => 'pdf',
        ],
        // Lebar varian WebP untuk srcset; berkas asli selalu dipertahankan.
        'variant_widths' => [400, 800],
        'variant_quality' => 88,
    ],

];
