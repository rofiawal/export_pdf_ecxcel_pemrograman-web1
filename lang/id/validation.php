<?php

return [
    'required' => 'Kolom :attribute wajib diisi.',
    'unique' => ':attribute ini sudah terdaftar. Silakan gunakan yang lain.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'max' => [
        'string' => 'Kolom :attribute maksimal :max karakter.',
    ],
    'exists' => ':attribute yang dipilih tidak valid atau tidak ditemukan.',
    
    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    */
    'attributes' => [
        'nim' => 'NIM',
        'nama' => 'Nama',
        'id_jurusan' => 'Jurusan',
        'kode_jurusan' => 'Kode Jurusan',
        'nama_jurusan' => 'Nama Jurusan',
        'kode_matakuliah' => 'Kode Matakuliah',
        'nama_matakuliah' => 'Nama Matakuliah',
        'sks' => 'SKS',
    ],
];
