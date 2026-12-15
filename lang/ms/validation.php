<?php

// The rules this app uses. Anything else falls back to English.
return [
    'accepted' => ':attribute mesti diterima.',
    'after_or_equal' => ':attribute mesti pada atau selepas :date.',
    'array' => ':attribute tidak sah.',
    'boolean' => ':attribute mesti ya atau tidak.',
    'confirmed' => 'Pengesahan :attribute tidak sepadan.',
    'current_password' => 'Kata laluan semasa tidak betul.',
    'date_format' => ':attribute tidak sah.',
    'dimensions' => 'Saiz :attribute terlalu besar.',
    'email' => ':attribute mesti alamat e-mel yang sah.',
    'enum' => ':attribute yang dipilih tidak sah.',
    'image' => ':attribute mesti fail gambar.',
    'in' => ':attribute yang dipilih tidak sah.',
    'integer' => ':attribute mesti nombor bulat.',
    'lowercase' => ':attribute mesti huruf kecil.',
    'lte' => ['numeric' => ':attribute mesti :value atau kurang.'],
    'max' => [
        'file' => ':attribute tidak boleh melebihi :max kilobait.',
        'numeric' => ':attribute tidak boleh melebihi :max.',
        'string' => ':attribute tidak boleh melebihi :max aksara.',
    ],
    'mimes' => ':attribute mesti fail jenis: :values.',
    'min' => [
        'numeric' => ':attribute mesti sekurang-kurangnya :min.',
        'string' => ':attribute mesti sekurang-kurangnya :min aksara.',
    ],
    'regex' => 'Format :attribute tidak sah.',
    'required' => 'Sila isi :attribute.',
    'string' => ':attribute mesti teks.',
    'unique' => ':attribute ini sudah digunakan.',
    'uploaded' => ':attribute gagal dimuat naik.',
    'custom' => [
        'phone' => ['regex' => 'Masukkan nombor telefon yang sah, contohnya 012-345 6789.'],
        'shop_phone' => ['regex' => 'Masukkan nombor telefon yang sah, contohnya 03-5550 1234.'],
        'pickup_date' => ['after_or_equal' => 'Tarikh ambilan mesti hari ini atau selepasnya.'],
        'max_per_person' => ['lte' => 'Ini tidak boleh melebihi bilangan bahagian.'],
    ],
    'attributes' => [
        'name' => 'nama', 'email' => 'e-mel', 'phone' => 'nombor telefon', 'password' => 'kata laluan',
        'current_password' => 'kata laluan semasa', 'shop_name' => 'nama kedai', 'shop_phone' => 'telefon kedai',
        'type' => 'jenis kedai', 'area' => 'kawasan', 'address' => 'alamat', 'about' => 'tentang kedai',
        'title' => 'nama makanan', 'description' => 'penerangan', 'category' => 'jenis makanan', 'portions' => 'bilangan bahagian',
        'max_per_person' => 'maksimum bagi seorang', 'pickup_date' => 'tarikh ambilan', 'from_time' => 'masa mula',
        'until_time' => 'masa tamat', 'instructions' => 'arahan ambilan', 'photo' => 'gambar', 'code' => 'kod',
    ],
];
