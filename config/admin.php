<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin Password
    |--------------------------------------------------------------------------
    |
    | Password untuk masuk ke halaman admin (daftar booking & review).
    | Disimpan di environment variable, JANGAN ditulis langsung di sini.
    | Kalau kosong, halaman admin akan mengunci diri sendiri (fail-closed).
    |
    */

    'password' => env('ADMIN_PASSWORD', ''),

    /*
    |--------------------------------------------------------------------------
    | Session Keys
    |--------------------------------------------------------------------------
    |
    | admin_unlocked  : password sudah benar (sahabat singkat)
    | admin_inside    : sedang berada di dalam area admin
    |
    | Sesi admin sengaja TIDAK withstandar: begitu user menyentuh
    | halaman publik, kedua flag dihapus dan password diminta lagi.
    |
    */

    'session_key' => 'admin_unlocked',
    'inside_key'  => 'admin_inside',

    /*
    |--------------------------------------------------------------------------
    | Lock Path
    |--------------------------------------------------------------------------
    |
    | Prefixed path yang di anggap "area admin". Request di luar prefix ini
    | akan mengunci sesi admin.
    |
    */

    'path_prefix' => 'admin/',

];
