<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Saklar Fitur UMKM
    |--------------------------------------------------------------------------
    |
    | Ubah FITUR_UMKM=true di file .env untuk menampilkan kembali menu,
    | halaman /umkm, pencarian hero, dan panel admin Direktori UMKM.
    |
    */
    'fitur_umkm' => (bool) env('FITUR_UMKM', false),
];
