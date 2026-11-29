<?php

/*
|--------------------------------------------------------------------------
| Data Demo Menukang
|--------------------------------------------------------------------------
|
| Data tukang dan pelanggan untuk demo fitur filter dan peta di Pekanbaru.
| Setiap tukang ditempatkan di salah satu dari 15 kecamatan (lihat DistrictSeeder).
|
| KOORDINAT
| Koordinat di bawah adalah titik perkiraan di sekitar pusat kecamatan
| (diambil dari DistrictSeeder lalu digeser beberapa ratus meter),
| BUKAN alamat yang sudah dicek di peta. Ganti dengan titik asli:
|
|   Google Maps   : klik kanan pada lokasi, lalu klik angka koordinat paling atas
|                   (contoh "0.4698213, 101.4392146") untuk menyalinnya.
|   OpenStreetMap : klik kanan pada lokasi, pilih "Tampilkan alamat" (Show address),
|                   koordinat muncul di panel kiri.
|
| Angka pertama = latitude, angka kedua = longitude.
| Pekanbaru berada di sekitar latitude 0.4 sampai 0.7 dan longitude 101.3 sampai 101.6.
|
| FOTO
| Path foto relatif terhadap folder public/images/.
|
*/

return [

    /*
    |--------------------------------------------------------------------------
    | Data Tukang (15 orang: 8 tukang bangunan, 7 tukang kebun)
    |--------------------------------------------------------------------------
    */

    'workers' => [
        [
            'name' => 'Andi Saputra',
            'email' => 'andi@example.com',
            'phone' => '081234567801',
            'worker_type' => 'Tukang Bangunan',
            'description' => 'Berpengalaman dalam pekerjaan pembangunan dan renovasi rumah.',
            'experience' => 5,
            'address' => 'Kec. Marpoyan Damai, Pekanbaru, Riau',
            'district' => 'Marpoyan Damai',
            'latitude' => 0.4698213,
            'longitude' => 101.4392146,
            'photo' => 'demo/profiles/worker-01.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '081234567802',
            'worker_type' => 'Tukang Bangunan',
            'description' => 'Melayani pekerjaan pemasangan keramik, pengecatan, dan perbaikan rumah.',
            'experience' => 3,
            'address' => 'Kec. Bukit Raya, Pekanbaru, Riau',
            'district' => 'Bukit Raya',
            'latitude' => 0.4649507,
            'longitude' => 101.4661203,
            'photo' => 'demo/profiles/worker-02.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Rudi Hartono',
            'email' => 'rudi@example.com',
            'phone' => '081234567803',
            'worker_type' => 'Tukang Kebun',
            'description' => 'Melayani perawatan tanaman, pemangkasan, dan penataan taman.',
            'experience' => 4,
            'address' => 'Kec. Tuahmadani, Pekanbaru, Riau',
            'district' => 'Tuahmadani',
            'latitude' => 0.4632418,
            'longitude' => 101.3846027,
            'photo' => 'demo/profiles/worker-03.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Dedi Firmansyah',
            'email' => 'dedi@example.com',
            'phone' => '081234567804',
            'worker_type' => 'Tukang Kebun',
            'description' => 'Berpengalaman dalam membersihkan dan merawat taman rumah.',
            'experience' => 2,
            'address' => 'Kec. Binawidya, Pekanbaru, Riau',
            'district' => 'Binawidya',
            'latitude' => 0.4927604,
            'longitude' => 101.3869931,
            'photo' => 'demo/profiles/worker-04.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Hendra Wijaya',
            'email' => 'hendra@example.com',
            'phone' => '081234567805',
            'worker_type' => 'Tukang Bangunan',
            'description' => 'Spesialis perbaikan atap bocor, penggantian genteng, dan talang air.',
            'experience' => 8,
            'address' => 'Kec. Payung Sekaki, Pekanbaru, Riau',
            'district' => 'Payung Sekaki',
            'latitude' => 0.5262175,
            'longitude' => 101.4013542,
            'photo' => 'demo/profiles/worker-05.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Joko Prasetyo',
            'email' => 'joko@example.com',
            'phone' => '081234567806',
            'worker_type' => 'Tukang Bangunan',
            'description' => 'Melayani perbaikan dinding retak, plester, dan acian.',
            'experience' => 6,
            'address' => 'Kec. Sukajadi, Pekanbaru, Riau',
            'district' => 'Sukajadi',
            'latitude' => 0.5181947,
            'longitude' => 101.4362108,
            'photo' => 'demo/profiles/worker-06.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Agus Salim',
            'email' => 'agus@example.com',
            'phone' => '081234567807',
            'worker_type' => 'Tukang Kebun',
            'description' => 'Melayani pemangkasan pohon tinggi dan pembersihan dahan rimbun.',
            'experience' => 10,
            'address' => 'Kec. Rumbai, Pekanbaru, Riau',
            'district' => 'Rumbai',
            'latitude' => 0.5784312,
            'longitude' => 101.3938476,
            'photo' => 'demo/profiles/worker-07.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Wahyu Hidayat',
            'email' => 'wahyu@example.com',
            'phone' => '081234567808',
            'worker_type' => 'Tukang Bangunan',
            'description' => 'Berpengalaman dalam pengecoran lantai, pondasi, dan pembuatan carport.',
            'experience' => 12,
            'address' => 'Kec. Tenayan Raya, Pekanbaru, Riau',
            'district' => 'Tenayan Raya',
            'latitude' => 0.5377125,
            'longitude' => 101.5339418,
            'photo' => 'demo/profiles/worker-08.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Eko Kurniawan',
            'email' => 'eko@example.com',
            'phone' => '081234567809',
            'worker_type' => 'Tukang Kebun',
            'description' => 'Melayani potong rumput, penanaman bibit, dan pemupukan rutin.',
            'experience' => 3,
            'address' => 'Kec. Kulim, Pekanbaru, Riau',
            'district' => 'Kulim',
            'latitude' => 0.4765283,
            'longitude' => 101.5341936,
            'photo' => 'demo/profiles/worker-09.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Yusuf Maulana',
            'email' => 'yusuf@example.com',
            'phone' => '081234567810',
            'worker_type' => 'Tukang Bangunan',
            'description' => 'Melayani renovasi kamar mandi dan pemasangan instalasi pipa air.',
            'experience' => 7,
            'address' => 'Kec. Limapuluh, Pekanbaru, Riau',
            'district' => 'Limapuluh',
            'latitude' => 0.5389516,
            'longitude' => 101.4603187,
            'photo' => 'demo/profiles/worker-010.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Rahmat Hidayat',
            'email' => 'rahmat@example.com',
            'phone' => '081234567811',
            'worker_type' => 'Tukang Kebun',
            'description' => 'Melayani pembuatan taman baru, penataan batu alam, dan kolam ikan kecil.',
            'experience' => 9,
            'address' => 'Kec. Rumbai Barat, Pekanbaru, Riau',
            'district' => 'Rumbai Barat',
            'latitude' => 0.6318964,
            'longitude' => 101.3967582,
            'photo' => 'demo/profiles/worker-011.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Iwan Setiawan',
            'email' => 'iwan@example.com',
            'phone' => '081234567812',
            'worker_type' => 'Tukang Bangunan',
            'description' => 'Melayani pemasangan plafon gypsum, kusen, dan pintu.',
            'experience' => 4,
            'address' => 'Kec. Senapelan, Pekanbaru, Riau',
            'district' => 'Senapelan',
            'latitude' => 0.5348127,
            'longitude' => 101.4401693,
            'photo' => 'demo/profiles/worker-012.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Arif Rahman',
            'email' => 'arif@example.com',
            'phone' => '081234567813',
            'worker_type' => 'Tukang Kebun',
            'description' => 'Melayani perawatan tanaman hias dan pengendalian hama taman.',
            'experience' => 5,
            'address' => 'Kec. Rumbai Timur, Pekanbaru, Riau',
            'district' => 'Rumbai Timur',
            'latitude' => 0.6162419,
            'longitude' => 101.5172864,
            'photo' => 'demo/profiles/worker-013.jpg',
            'is_active' => true,
        ],
        [
            'name' => 'Sutrisno',
            'email' => 'sutrisno@example.com',
            'phone' => '081234567814',
            'worker_type' => 'Tukang Bangunan',
            'description' => 'Melayani pengecatan rumah, pagar, dan bangunan ruko.',
            'experience' => 15,
            'address' => 'Kec. Sail, Pekanbaru, Riau',
            'district' => 'Sail',
            'latitude' => 0.5117354,
            'longitude' => 101.4621479,
            'photo' => 'demo/profiles/worker-014.jpg',
            'is_active' => false, // Contoh tukang tidak aktif, untuk menguji filter status
        ],
        [
            'name' => 'Herman Syah',
            'email' => 'herman@example.com',
            'phone' => '081234567815',
            'worker_type' => 'Tukang Kebun',
            'description' => 'Melayani pembersihan lahan kosong dan pembuangan limbah pangkasan.',
            'experience' => 6,
            'address' => 'Kec. Pekanbaru Kota, Pekanbaru, Riau',
            'district' => 'Pekanbaru Kota',
            'latitude' => 0.5221637,
            'longitude' => 101.4457342,
            'photo' => 'demo/profiles/worker-015.jpg',
            'is_active' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Data Pelanggan (8 orang)
    |--------------------------------------------------------------------------
    */

    'customers' => [
        [
            'name' => 'Siti Rahmawati',
            'email' => 'siti@example.com',
            'phone' => '081234567816',
            'address' => 'Kec. Marpoyan Damai, Pekanbaru, Riau',
            'district' => 'Marpoyan Damai',
            'latitude' => 0.4652871,
            'longitude' => 101.4341526,
            'photo' => null,
            'is_active' => true,
        ],
        [
            'name' => 'Fajar Ramadhan',
            'email' => 'fajar@example.com',
            'phone' => '081234567817',
            'address' => 'Kec. Tuahmadani, Pekanbaru, Riau',
            'district' => 'Tuahmadani',
            'latitude' => 0.4587463,
            'longitude' => 101.3790318,
            'photo' => null,
            'is_active' => true,
        ],
        [
            'name' => 'Nurul Aini',
            'email' => 'nurul@example.com',
            'phone' => '081234567818',
            'address' => 'Kec. Sukajadi, Pekanbaru, Riau',
            'district' => 'Sukajadi',
            'latitude' => 0.5143285,
            'longitude' => 101.4409817,
            'photo' => null,
            'is_active' => true,
        ],
        [
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.com',
            'phone' => '081234567819',
            'address' => 'Kec. Bukit Raya, Pekanbaru, Riau',
            'district' => 'Bukit Raya',
            'latitude' => 0.4697654,
            'longitude' => 101.4612309,
            'photo' => null,
            'is_active' => true,
        ],
        [
            'name' => 'Rina Marlina',
            'email' => 'rina@example.com',
            'phone' => '081234567820',
            'address' => 'Kec. Rumbai, Pekanbaru, Riau',
            'district' => 'Rumbai',
            'latitude' => 0.5829147,
            'longitude' => 101.3887652,
            'photo' => null,
            'is_active' => true,
        ],
        [
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad@example.com',
            'phone' => '081234567821',
            'address' => 'Kec. Tenayan Raya, Pekanbaru, Riau',
            'district' => 'Tenayan Raya',
            'latitude' => 0.5423871,
            'longitude' => 101.5387245,
            'photo' => null,
            'is_active' => true,
        ],
        [
            'name' => 'Putri Ayu',
            'email' => 'putri@example.com',
            'phone' => '081234567822',
            'address' => 'Kec. Binawidya, Pekanbaru, Riau',
            'district' => 'Binawidya',
            'latitude' => 0.4976318,
            'longitude' => 101.3818524,
            'photo' => null,
            'is_active' => true,
        ],
        [
            'name' => 'Bayu Pratama',
            'email' => 'bayu@example.com',
            'phone' => '081234567823',
            'address' => 'Kec. Limapuluh, Pekanbaru, Riau',
            'district' => 'Limapuluh',
            'latitude' => 0.5428713,
            'longitude' => 101.4557926,
            'photo' => null,
            'is_active' => true,
        ],
    ],

];
