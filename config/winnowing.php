<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Winnowing K-Gram Length
    |--------------------------------------------------------------------------
    |
    | Jumlah karakter berurutan yang membentuk satu k-gram setelah teks melalui
    | preprocessing. Nilai lebih kecil lebih sensitif, nilai lebih besar lebih
    | ketat. Untuk penelitian kemiripan dokumen akademik, 5 sampai 9 umum
    | dipakai; default 5 menjaga deteksi parafrasa ringan tetap sensitif.
    |
    */
    'k_gram' => env('WINNOWING_K_GRAM', 5),

    /*
    |--------------------------------------------------------------------------
    | Winnowing Window Size
    |--------------------------------------------------------------------------
    |
    | Jumlah hash k-gram dalam satu window saat memilih fingerprint minimum.
    | Window lebih kecil menghasilkan fingerprint lebih banyak dan sensitivitas
    | lebih tinggi; window lebih besar mengurangi noise dan ukuran penyimpanan.
    |
    */
    'window_size' => env('WINNOWING_WINDOW_SIZE', 4),

    /*
    |--------------------------------------------------------------------------
    | Rolling Hash Parameters
    |--------------------------------------------------------------------------
    |
    | Basis dan modulus untuk Rabin-Karp rolling hash. Modulus prima besar
    | menurunkan risiko collision, sementara basis 101 stabil untuk karakter
    | ASCII hasil normalisasi preprocessing.
    |
    */
    'hash_base' => env('WINNOWING_HASH_BASE', 101),
    'hash_modulus' => env('WINNOWING_HASH_MODULUS', 1000000007),
];
