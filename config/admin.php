<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Akun Admin Awal
    |--------------------------------------------------------------------------
    |
    | Dipakai AdminSeeder saat membuat akun admin pertama kali. Isi lewat
    | environment variable, jangan pernah menulis password di dalam kode.
    |
    */

    'email' => env('ADMIN_EMAIL', 'admin@biterito.com'),

    'password' => env('ADMIN_PASSWORD'),

];
