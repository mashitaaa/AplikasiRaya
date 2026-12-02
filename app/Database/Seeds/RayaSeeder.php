<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data awal Raya: akun tiap peran, 5 kategori tiket versi awal,
 * beberapa event contoh beserta jenis tiket, dan riwayat transaksi
 * supaya dashboard & laporan penjualan langsung terisi.
 *
 * Jalankan: php spark db:seed RayaSeeder
 */
class RayaSeeder extends Seeder
{
    public function run()
    {
        helper('url');
        $now = date('Y-m-d H:i:s');
        $pw  = password_hash('password123', PASSWORD_DEFAULT);

        // ---------- Users ----------
        $users = [
            ['name' => 'Admin Raya',        'email' => 'admin@raya.id',     'phone' => '081200000001', 'role' => 'admin'],
            ['name' => 'HMTC Event Organizer', 'email' => 'organizer@raya.id', 'phone' => '081200000002', 'role' => 'organizer'],
            ['name' => 'Surabaya Live Nation', 'email' => 'eo.musik@raya.id',  'phone' => '081200000003', 'role' => 'organizer'],
            ['name' => 'Petugas Gate A',       'email' => 'petugas@raya.id',   'phone' => '081200000004', 'role' => 'officer'],
            ['name' => 'Nadia Putri',          'email' => 'customer@raya.id',  'phone' => '081200000005', 'role' => 'customer'],
            ['name' => 'Raka Pratama',         'email' => 'raka@mail.com',        'phone' => '081200000006', 'role' => 'customer'],
            ['name' => 'Salsa Amelia',         'email' => 'salsa@mail.com',       'phone' => '081200000007', 'role' => 'customer'],
        ];
        foreach ($users as &$u) {
            $u += ['password' => $pw, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now];
        }
        $this->db->table('users')->insertBatch($users);

        // ---------- Kategori (jenis tiket versi awal) ----------
        $cats = [
            ['Seminar & Workshop',   'seminar-workshop',   'bi-easel2',        'Seminar, talkshow, pelatihan, dan workshop.'],
            ['Konser & Pertunjukan', 'konser-pertunjukan', 'bi-music-note-beamed', 'Konser musik, teater, dan pertunjukan seni.'],
            ['Pendidikan',           'pendidikan',         'bi-mortarboard',   'Kelas, try out, olimpiade, dan kegiatan akademik.'],
            ['Festival & Pameran',   'festival-pameran',   'bi-balloon-heart', 'Festival kuliner, budaya, expo, dan pameran.'],
            ['Komunitas',            'komunitas',          'bi-people',        'Meetup, fun run, gathering, dan kegiatan komunitas.'],
        ];
        foreach ($cats as $c) {
            $this->db->table('categories')->insert([
                'name' => $c[0], 'slug' => $c[1], 'icon' => $c[2], 'description' => $c[3],
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // ---------- Event + jenis tiket ----------
        $events = [
            [2, 1, 'Tech Conference 2027: AI for Good', 'Graha ITS', 'Surabaya', '2027-02-20 08:00', '2027-02-20 16:00',
                'Konferensi teknologi tahunan yang membahas penerapan kecerdasan buatan untuk kebaikan sosial, lengkap dengan sesi panel, demo produk, dan networking.',
                [['Early Bird', 50000, 150], ['Reguler', 75000, 300], ['VIP + Merchandise', 150000, 50]]],
            [2, 1, 'Workshop UI/UX Design Sprint', 'Tower 2 ITS Lt. 9', 'Surabaya', '2027-01-16 09:00', '2027-01-16 15:00',
                'Workshop intensif satu hari untuk belajar design sprint, riset pengguna, dan prototyping di Figma bersama praktisi industri.',
                [['Mahasiswa', 35000, 60], ['Umum', 60000, 40]]],
            [3, 2, 'Music Fest 2027', 'Lapangan Kodam V Brawijaya', 'Surabaya', '2027-03-14 15:00', '2027-03-14 23:00',
                'Festival musik outdoor dengan line-up band dan musisi indie terbaik tanah air, food truck, dan area photobooth.',
                [['Presale', 120000, 500], ['Reguler', 175000, 1000], ['VIP Front Stage', 350000, 150]]],
            [3, 2, 'Teater Malam Sura: Panggung Rakyat', 'Gedung Cak Durasim', 'Surabaya', '2027-01-30 19:00', '2027-01-30 21:30',
                'Pementasan teater kontemporer yang mengangkat cerita rakyat Jawa Timur dengan iringan gamelan live.',
                [['Tribun', 45000, 200], ['Kursi Depan', 90000, 60]]],
            [2, 3, 'Try Out UTBK Nasional 2027', 'Online & Kampus ITS', 'Surabaya', '2027-02-07 07:30', '2027-02-07 12:00',
                'Simulasi UTBK berbasis komputer lengkap dengan pembahasan dan analisis nilai per subtes.',
                [['Peserta Online', 25000, 1000], ['Peserta Offline', 40000, 300]]],
            [3, 4, 'Food Festival Jatim', 'Taman Bungkul', 'Surabaya', '2027-04-03 10:00', '2027-04-05 22:00',
                'Tiga hari festival kuliner khas Jawa Timur dengan lebih dari 80 tenant, demo masak, dan live music.',
                [['Daily Pass', 20000, 2000], ['3-Day Pass', 50000, 500]]],
            [2, 4, 'Pameran Karya Inovasi Mahasiswa', 'Atrium Pakuwon Mall', 'Surabaya', '2027-05-08 10:00', '2027-05-09 21:00',
                'Pameran hasil riset dan produk inovasi mahasiswa se-Jawa Timur, dari robotik hingga aplikasi sosial.',
                [['Pengunjung Umum', 15000, 800]]],
            [2, 5, 'Surabaya Fun Run 5K', 'Balai Kota Surabaya', 'Surabaya', '2027-02-28 05:30', '2027-02-28 09:00',
                'Lari santai 5K bersama komunitas lari Surabaya. Termasuk race kit, medali finisher, dan refreshment.',
                [['Race Kit Basic', 85000, 400], ['Race Kit + Jersey', 140000, 200]]],
            [2, 5, 'Meetup Komunitas Developer Jatim', 'Koridor Coworking Space', 'Surabaya', '2026-11-15 13:00', '2026-11-15 17:00',
                'Meetup bulanan komunitas developer: lightning talk, sharing project, dan diskusi karier.',
                [['Gratis (RSVP)', 0, 100]]],
        ];

        // Foto banner: Unsplash (Unsplash License, bebas dipakai). Kredit ada di README.
        $banners = ['tech-conference', 'workshop-uiux', 'music-fest', 'teater', 'tryout-utbk', 'food-festival', 'pameran-inovasi', 'fun-run', 'meetup-developer'];
        $ttIds   = [];
        foreach ($events as $i => $e) {
            $slug = url_title(strtolower($e[2]), '-', true);
            $past = strtotime($e[5]) < time();
            $this->db->table('events')->insert([
                'organizer_id' => $e[0], 'category_id' => $e[1], 'title' => $e[2], 'slug' => $slug,
                'description' => $e[7], 'venue' => $e[3], 'city' => $e[4],
                'start_at' => $e[5] . ':00', 'end_at' => $e[6] . ':00', 'banner' => 'uploads/events/' . $banners[$i] . '.jpg',
                'status' => $past ? 'finished' : 'published', 'created_at' => $now, 'updated_at' => $now,
            ]);
            $eventId = $this->db->insertID();
            foreach ($e[8] as $t) {
                $this->db->table('ticket_types')->insert([
                    'event_id' => $eventId, 'name' => $t[0], 'price' => $t[1], 'quota' => $t[2], 'sold' => 0,
                    'max_per_order' => 5, 'created_at' => $now, 'updated_at' => $now,
                ]);
                $ttIds[$eventId][] = ['id' => $this->db->insertID(), 'price' => $t[1]];
            }
        }

        // ---------- Riwayat transaksi contoh ----------
        mt_srand(42);
        $buyers  = [5 => ['Nadia Putri', 'customer@raya.id'], 6 => ['Raka Pratama', 'raka@mail.com'], 7 => ['Salsa Amelia', 'salsa@mail.com']];
        $methods = ['va_bca', 'va_mandiri', 'qris', 'ewallet', 'transfer'];
        $n = 0;
        foreach ($ttIds as $eventId => $types) {
            $orders = mt_rand(3, 7);
            for ($k = 0; $k < $orders; $k++) {
                $n++;
                $uid   = array_rand($buyers);
                $tt    = $types[array_rand($types)];
                $qty   = mt_rand(1, 3);
                $sub   = $tt['price'] * $qty;
                $fee   = $sub > 0 ? 2500 : 0;
                $at    = date('Y-m-d H:i:s', strtotime('-' . mt_rand(1, 40) . ' days -' . mt_rand(0, 600) . ' minutes'));
                $paid  = mt_rand(1, 10) <= 8; // 80% lunas
                $code  = 'RYA' . date('ymd', strtotime($at)) . str_pad((string) $n, 4, '0', STR_PAD_LEFT);
                $this->db->table('orders')->insert([
                    'code' => $code, 'user_id' => $uid, 'event_id' => $eventId,
                    'buyer_name' => $buyers[$uid][0], 'buyer_email' => $buyers[$uid][1], 'buyer_phone' => '08120000000' . $uid,
                    'subtotal' => $sub, 'service_fee' => $fee, 'total' => $sub + $fee,
                    'status' => $paid ? 'paid' : 'expired',
                    'expires_at' => date('Y-m-d H:i:s', strtotime($at) + 1800),
                    'paid_at' => $paid ? date('Y-m-d H:i:s', strtotime($at) + 300) : null,
                    'created_at' => $at, 'updated_at' => $at,
                ]);
                $orderId = $this->db->insertID();
                $this->db->table('order_items')->insert([
                    'order_id' => $orderId, 'ticket_type_id' => $tt['id'], 'qty' => $qty, 'price' => $tt['price'], 'subtotal' => $sub,
                ]);
                $this->db->table('payments')->insert([
                    'order_id' => $orderId, 'method' => $methods[array_rand($methods)], 'reference' => 'PAY-' . $code,
                    'pay_code' => '8808' . mt_rand(10000000, 99999999), 'amount' => $sub + $fee,
                    'status' => $paid ? 'success' : 'expired', 'paid_at' => $paid ? date('Y-m-d H:i:s', strtotime($at) + 300) : null,
                    'created_at' => $at, 'updated_at' => $at,
                ]);
                if ($paid) {
                    $this->db->query('UPDATE ticket_types SET sold = sold + ? WHERE id = ?', [$qty, $tt['id']]);
                    $finished = $eventId == 9;
                    for ($q = 0; $q < $qty; $q++) {
                        $this->db->table('tickets')->insert([
                            'code' => 'ET-' . strtoupper(bin2hex(random_bytes(5))), 'order_id' => $orderId, 'event_id' => $eventId,
                            'ticket_type_id' => $tt['id'], 'holder_name' => $buyers[$uid][0],
                            'status' => $finished ? 'used' : 'valid',
                            'checked_in_at' => $finished ? '2026-11-15 13:05:00' : null,
                            'checked_in_by' => $finished ? 4 : null,
                            'created_at' => $at, 'updated_at' => $at,
                        ]);
                    }
                }
            }
        }
    }
}
