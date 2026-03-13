<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Album;
use App\Models\Photo;
use App\Models\Like;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Users ────────────────────────────────────────────────────────
        $admin = User::create([
            'name'     => 'Admin Lensify',
            'email'    => 'admin@lensify.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        $users = collect([
            ['name' => 'Budi Santoso',    'email' => 'budi@lensify.com'],
            ['name' => 'Siti Rahayu',     'email' => 'siti@lensify.com'],
            ['name' => 'Andi Pratama',    'email' => 'andi@lensify.com'],
            ['name' => 'Dewi Kusuma',     'email' => 'dewi@lensify.com'],
            ['name' => 'demo',            'email' => 'demo@lensify.com'],
        ])->map(fn($u) => User::create([
            'name'     => $u['name'],
            'email'    => $u['email'],
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]));

        $allUsers = $users->prepend($admin);

        // ── Album topics per user ────────────────────────────────────────
        $albumData = [
            $admin->id => [
                ['name' => 'Nature & Wildlife',  'desc' => 'Keindahan alam liar'],
                ['name' => 'Urban Photography',  'desc' => 'Potret kehidupan kota'],
                ['name' => 'Macro World',         'desc' => 'Dunia kecil yang menakjubkan'],
            ],
            $users[0]->id => [
                ['name' => 'Liburan Bali 2024',  'desc' => 'Kenangan indah di Pulau Dewata'],
                ['name' => 'Kuliner Nusantara',  'desc' => 'Wisata makanan Indonesia'],
                ['name' => 'Arsitektur Tua',     'desc' => 'Bangunan bersejarah yang memesona'],
            ],
            $users[1]->id => [
                ['name' => 'Portrait Series',    'desc' => 'Ekspresi manusia dalam bingkai'],
                ['name' => 'Golden Hour',        'desc' => 'Cahaya keemasan saat matahari terbenam'],
                ['name' => 'Street Life',        'desc' => 'Kehidupan jalanan sehari-hari'],
            ],
            $users[2]->id => [
                ['name' => 'Underwater World',   'desc' => 'Keajaiban bawah laut Indonesia'],
                ['name' => 'Mountain Trek',      'desc' => 'Petualangan mendaki gunung'],
                ['name' => 'Aerial Views',       'desc' => 'Perspektif dari atas ketinggian'],
            ],
            $users[3]->id => [
                ['name' => 'Bunga & Tanaman',    'desc' => 'Keindahan flora Nusantara'],
                ['name' => 'Momen Keluarga',     'desc' => 'Kebersamaan yang tak ternilai'],
                ['name' => 'Seni & Budaya',      'desc' => 'Kekayaan seni tradisional'],
            ],
            $users[4]->id => [
                ['name' => 'Percobaan Pertama',  'desc' => 'Koleksi foto awal'],
            ],
        ];

        $albums = collect();
        foreach ($albumData as $userId => $albumList) {
            foreach ($albumList as $a) {
                $albums->push(Album::create([
                    'user_id'     => $userId,
                    'name'        => $a['name'],
                    'description' => $a['desc'],
                ]));
            }
        }

        // ── Photo data: [title, desc, picsum_id, is_public] ─────────────
        $photoSets = [
            // nature
            ['Sunrise di Bromo', 'Matahari terbit yang memukau di Gunung Bromo', 1, true],
            ['Hutan Hujan Tropis', 'Lebatnya hutan tropis Kalimantan', 10, true],
            ['Kawah Ijen Malam', 'Api biru mistis di kawah Ijen', 15, true],
            ['Pantai Raja Ampat', 'Kejernihan air di surga tersembunyi Papua', 20, true],
            ['Ladang Teh Puncak', 'Hamparan hijau perkebunan teh Puncak', 30, true],
            ['Air Terjun Tumpak Sewu', 'Keajaiban air terjun berlapis di Malang', 40, true],
            ['Savana Sumba', 'Padang rumput luas yang eksotis', 50, true],
            ['Danau Toba Sunrise', 'Refleksi cahaya pagi di danau vulkanik terbesar', 60, true],
            // urban
            ['Jakarta Malam Hari', 'Gemerlap ibu kota dari ketinggian', 100, true],
            ['Kota Tua Betawi', 'Arsitektur kolonial yang masih berdiri kokoh', 110, true],
            ['Pasar Pagi Tradisional', 'Kesibukan pasar rakyat di dini hari', 120, false],
            ['Jembatan Suramadu', 'Megahnya jembatan penyebrangan Madura', 130, true],
            ['Kampung Warna-warni', 'Rumah penuh warna di tepi sungai Malang', 140, true],
            // portraits
            ['Nenek Penenun Lombok', 'Kearifan tangan yang menenun warisan budaya', 200, true],
            ['Petani di Sawah', 'Pejuang pangan di hamparan padi kuning', 210, true],
            ['Anak Pesisir', 'Keceriaan anak pantai nelayan tradisional', 220, true],
            ['Penari Kecak Bali', 'Ekspresi mistis dalam tarian sakral', 230, true],
            ['Lelaki Tua Toraja', 'Kebijaksanaan dalam guratan wajah', 240, false],
            // golden hour
            ['Senja Tanah Lot', 'Siluet pura di tepi laut Bali', 300, true],
            ['Golden Hour Borobudur', 'Stupa Borobudur berkilau cahaya emas', 310, true],
            ['Nelayan Pulang', 'Perahu nelayan pulang saat matahari turun', 320, true],
            ['Sunset Pantai Kuta', 'Warna langit saat senja di Kuta', 330, true],
            // food
            ['Nasi Goreng Kampung', 'Aroma nasi goreng yang menggugah selera', 400, true],
            ['Sate Ayam Madura', 'Tusuk sate juicy khas Madura', 410, true],
            ['Rendang Padang', 'Daging empuk berlumur bumbu kaya rempah', 420, true],
            ['Es Campur Jakarta', 'Kesegaran es campur di terik siang', 430, false],
            ['Gudeg Jogja', 'Kuliner legendaris ibu kota Jawa', 440, true],
            // underwater
            ['Terumbu Karang Bunaken', 'Taman laut Bunaken yang tiada duanya', 500, true],
            ['Penyu Hijau', 'Penyu raksasa berenang bebas di lautan', 510, true],
            ['Ikan Nemo di Anemon', 'Si lucu di antara anemon laut', 520, true],
            ['Hiu Paus Talisayan', 'Bertemu whale shark di Kalimantan', 530, true],
            // macro
            ['Embun di Daun Lotus', 'Butiran embun pagi di atas daun lotus', 600, true],
            ['Kupu-kupu Tropis', 'Sayap warna-warni kupu-kupu nusantara', 610, true],
            ['Semut Merah', 'Kekuatan koloni semut merah', 620, false],
            ['Benang Sari Bunga', 'Detail halus mahkota bunga tropis', 630, true],
            // mountain
            ['Puncak Rinjani', 'Atap Lombok yang menjulang ke awan', 700, true],
            ['Pendakian Semeru', 'Perjalanan menuju puncak tertinggi Jawa', 710, true],
            ['Edelweiss Papandayan', 'Bunga abadi di lereng gunung', 720, true],
            ['Kawah Putih Ciwidey', 'Danau vulkanik berwarna toska misterius', 730, true],
            // aerial
            ['Sawah Terasering Jatiluwih', 'UNESCO World Heritage di Bali dari udara', 800, true],
            ['Pantai Labuan Bajo Aerial', 'Kepulauan komodo dari perspektif burung', 810, true],
            ['Kota Bandung dari Drone', 'Paris van Java dari ketinggian 200m', 820, true],
            ['Delta Sungai Mahakam', 'Geometri alam delta sungai Kalimantan', 830, false],
            // arts & culture
            ['Batik Solo', 'Motif batik klasik karya pengrajin solo', 900, true],
            ['Wayang Kulit', 'Bayangan wayang dalam pertunjukan malam', 910, true],
            ['Ukiran Jepara', 'Kehalusan ukiran kayu jati Jepara', 920, true],
            ['Keris Pusaka', 'Senjata tradisional penuh nilai filosofis', 930, false],
            // family & moments
            ['Lebaran Bersama', 'Kebahagiaan berkumpul saat hari raya', 1000, false],
            ['Graduation Day', 'Momen wisuda yang membanggakan', 1010, false],
            ['Piknik Keluarga', 'Weekend bahagia di taman kota', 1020, true],
            ['Ulang Tahun Anak', 'Keceriaan pesta ulang tahun si kecil', 1030, false],
            // street
            ['Becak di Yogya', 'Transportasi tradisional yang masih bertahan', 1100, true],
            ['Pasar Malam Semarang', 'Kesibukan pasar malam penuh cahaya', 1110, true],
            ['Ojek Pangkalan', 'Sabar menunggu rezeki di sudut kota', 1120, true],
            ['Tukang Bakso Keliling', 'Geliat ekonomi kaki lima Indonesia', 1130, true],
            // flowers
            ['Bunga Anggrek Hitam', 'Anggrek hitam langka Kalimantan', 1200, true],
            ['Taman Bunga Nusantara', 'Lautan warna di taman bunga Cipanas', 1210, true],
            ['Padma Raksasa', 'Rafflesia arnoldii yang menawan', 1220, true],
            ['Lotus Merah Jambu', 'Keanggunan lotus di kolam pagi', 1230, true],
            // extra misc
            ['Lampu Ubur-ubur', 'Bioluminesensi yang memesona', 1300, true],
            ['Goa Pindul', 'Petualangan cave tubing di Jogja', 1310, true],
            ['Tarian Saman', 'Kekompakan Tari Saman Aceh', 1320, true],
            ['Festival Lampion', 'Ribuan lampion melayang ke langit malam', 1330, true],
        ];

        // Assign photos to users and albums
        $photoCount = 0;
        foreach ($photoSets as $idx => $p) {
            $userIdx  = $idx % $allUsers->count();
            $owner    = $allUsers[$userIdx];

            // Pilih album milik owner (random atau null)
            $ownerAlbums = $albums->where('user_id', $owner->id)->values();
            $album = $ownerAlbums->isNotEmpty() && rand(0, 2) > 0
                ? $ownerAlbums->random()
                : null;

            $picsumId = $p[2];
            $w = 800; $h = 600;
            $picsumUrl = "https://picsum.photos/id/{$picsumId}/{$w}/{$h}";

            Photo::create([
                'user_id'      => $owner->id,
                'album_id'     => $album?->id,
                'title'        => $p[0],
                'description'  => $p[1],
                'filename'     => $picsumUrl,
                'original_name'=> strtolower(str_replace(' ', '-', $p[0])) . '.jpg',
                'mime_type'    => 'image/jpeg',
                'file_size'    => rand(512000, 4096000),
                'is_public'    => $p[3],
                'created_at'   => now()->subDays(rand(0, 180))->subHours(rand(0, 23)),
                'updated_at'   => now()->subDays(rand(0, 10)),
            ]);
            $photoCount++;
        }

        // ── Likes (random) ───────────────────────────────────────────────
        $publicPhotos = Photo::where('is_public', true)->get();
        $likeCount = 0;
        foreach ($publicPhotos as $photo) {
            // Setiap foto publik dapat 0–4 likes dari user random
            $likers = $allUsers->shuffle()->take(rand(0, 4));
            foreach ($likers as $liker) {
                try {
                    Like::create([
                        'user_id'  => $liker->id,
                        'photo_id' => $photo->id,
                    ]);
                    $likeCount++;
                } catch (\Exception $e) {
                    // Skip duplikat
                }
            }
        }

        $this->command->info("✅ Seeded: {$allUsers->count()} users, {$albums->count()} albums, {$photoCount} photos, {$likeCount} likes");
    }
}
