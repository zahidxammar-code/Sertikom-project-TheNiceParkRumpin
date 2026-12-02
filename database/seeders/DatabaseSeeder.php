<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\ETicket;
use App\Models\Payment;
use App\Models\SchoolBookingDetail;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@niceparkrumpin.test'],
            [
                'name' => 'Admin Nice Park Rumpin',
                'phone' => '081234567890',
                'role' => User::ROLE_ADMIN,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'customer@niceparkrumpin.test'],
            [
                'name' => 'Siti Rahmawati',
                'phone' => '081298765432',
                'role' => User::ROLE_CUSTOMER,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'budi@niceparkrumpin.test'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081355556666',
                'role' => User::ROLE_CUSTOMER,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        $ticketsData = [
            [
                'name' => 'Tiket Masuk Reguler Weekday',
                'slug' => 'tiket-masuk-reguler-weekday',
                'description' => 'Akses masuk area wisata alam The Nice Park Rumpin pada hari Senin - Jumat, termasuk taman bunga, spot foto panorama perbukitan, dan area piknik keluarga.',
                'price' => 30000,
                'terms' => "Berlaku pada hari kerja (Senin - Jumat).\nAnak dengan tinggi badan di atas 80 cm wajib memiliki tiket.\nTiket berlaku untuk 1 kali masuk pada tanggal kunjungan yang dipilih.",
                'is_active' => true,
            ],
            [
                'name' => 'Tiket Masuk Reguler Weekend & Libur',
                'slug' => 'tiket-masuk-reguler-weekend',
                'description' => 'Akses penuh area wisata alam The Nice Park Rumpin pada akhir pekan (Sabtu - Minggu) dan hari libur nasional dengan suasana sejuk dan ramah keluarga.',
                'price' => 40000,
                'terms' => "Berlaku pada Sabtu, Minggu, dan Hari Libur Nasional.\nTunjukkan e-ticket di pintu masuk utama.\nTidak dapat diuangkan kembali.",
                'is_active' => true,
            ],
            [
                'name' => 'Tiket Terusan Wahana & Playground',
                'slug' => 'tiket-terusan-wahana-playground',
                'description' => 'Nikmati tiket masuk ditambah akses wahana favorit: Rainbow Slide, Mini Zoo, Taman Kelinci, dan Playground Anak sepuasnya.',
                'price' => 75000,
                'terms' => "Berlaku setiap hari (Weekday & Weekend).\nSudah termasuk tiket masuk dan akses 4 wahana pilihan.\nMengikuti aturan keselamatan masing-masing wahana.",
                'is_active' => true,
            ],
            [
                'name' => 'Tiket Paket Keluarga (4 Orang)',
                'slug' => 'tiket-paket-keluarga-4-orang',
                'description' => 'Paket hemat untuk kunjungan keluarga (4 orang) menikmati wisata alam, area saung santai, dan spot foto ikonik di The Nice Park Rumpin.',
                'price' => 135000,
                'terms' => "1 paket berlaku untuk 4 pengunjung sekaligus.\nWajib masuk bersamaan di gerbang utama.\nBerlaku sesuai tanggal kunjungan yang dipilih.",
                'is_active' => true,
            ],
        ];

        $tickets = [];
        foreach ($ticketsData as $item) {
            $tickets[] = Ticket::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $packagesData = [
            [
                'name' => 'Paket Edukasi Alam TK / PAUD',
                'slug' => 'paket-edukasi-alam-tk-paud',
                'description' => 'Program wisata edukatif khusus anak usia dini untuk mengenal satwa jinak, menanam bibit tanaman, dan bermain di playground aman bernuansa alam.',
                'price_per_student' => 45000,
                'min_students' => 20,
                'facilities' => "Tiket masuk peserta & 2 guru pendamping gratis per 20 siswa\nPemandu edukasi ramah anak\nSesi memberi makan kelinci & domba\nPraktik menanam bibit (bibit dibawa pulang)\nArea aula berkumpul & sound system standar\n1x Snack box & air mineral",
                'terms' => "Minimal pemesanan 20 peserta.\nPengajuan wajib dilakukan minimal H-5 sebelum tanggal kunjungan.\nPembayaran dilakukan setelah pengajuan disetujui oleh admin.",
                'is_active' => true,
            ],
            [
                'name' => 'Paket Outbound & Wisata Edukasi SD',
                'slug' => 'paket-outbound-edukasi-sd',
                'description' => 'Kegiatan luar ruang yang menggabungkan permainan ketangkasan ringan, pengenalan ekosistem alam Rumpin, dan makan siang bersama di saung rindang.',
                'price_per_student' => 65000,
                'min_students' => 25,
                'facilities' => "Tiket masuk kawasan wisata\nFun games & outbound ringan dipandu instruktur\nAkses Mini Zoo & Taman Edukasi\n1x Makan siang kotak & air mineral\nArea pendopo khusus rombongan sekolah\nSpanduk selamat datang rombongan",
                'terms' => "Minimal pemesanan 25 peserta.\nPeserta disarankan memakai pakaian olahraga dan sepatu.\nJadwal akan dikonfirmasi oleh admin maksimal 1x24 jam kerja.",
                'is_active' => true,
            ],
            [
                'name' => 'Paket Field Trip & Team Building SMP/SMA',
                'slug' => 'paket-field-trip-smp-sma',
                'description' => 'Program field trip dan penguatan karakter siswa melalui aktivitas kolaboratif, jelajah alam perbukitan, dan sesi refleksi di amphitheater terbuka.',
                'price_per_student' => 85000,
                'min_students' => 30,
                'facilities' => "Tiket masuk & akses seluruh zona wisata\nProgram team building & leadership games\nFasilitator outbound berpengalaman\n1x Makan siang & 1x Snack sore\nAmphitheater / aula pertemuan\nDokumentasi foto kegiatan",
                'terms' => "Minimal pemesanan 30 peserta.\nPengajuan menunggu tinjauan ketersediaan jadwal oleh admin.\nPelunasan paling lambat H-2 sebelum kunjungan.",
                'is_active' => true,
            ],
        ];

        $packages = [];
        foreach ($packagesData as $item) {
            $packages[] = SchoolPackage::updateOrCreate(['slug' => $item['slug']], $item);
        }

        // Seed sample bookings only if bookings table is empty
        if (Booking::query()->count() === 0) {
            // 1. Paid General Booking with E-Ticket
            $paidBooking = Booking::create([
                'booking_code' => 'NPR-'.now()->format('Ymd').'-DEMO1',
                'user_id' => $customer->id,
                'booking_type' => Booking::TYPE_GENERAL,
                'ticket_id' => $tickets[0]->id,
                'visit_date' => now()->addDays(3)->toDateString(),
                'quantity' => 2,
                'unit_price' => $tickets[0]->price,
                'total_amount' => $tickets[0]->price * 2,
                'status' => Booking::STATUS_PAID,
                'notes' => 'Kunjungan pagi hari.',
            ]);

            Payment::create([
                'booking_id' => $paidBooking->id,
                'midtrans_order_id' => $paidBooking->booking_code.'-P1',
                'gross_amount' => $paidBooking->total_amount,
                'payment_type' => 'qris',
                'transaction_id' => 'demo-tx-'.Str::random(10),
                'transaction_status' => Payment::STATUS_SETTLEMENT,
                'fraud_status' => 'accept',
                'paid_at' => now()->subHours(2),
            ]);

            ETicket::create([
                'booking_id' => $paidBooking->id,
                'ticket_code' => 'ETK-NPR-DEMO2026',
                'qr_token' => Str::random(40),
                'status' => ETicket::STATUS_VALID,
                'issued_at' => now()->subHours(2),
            ]);

            // 2. Pending Review School Booking
            $pendingSchool = Booking::create([
                'booking_code' => 'SCH-'.now()->format('Ymd').'-DEMO2',
                'user_id' => $customer->id,
                'booking_type' => Booking::TYPE_SCHOOL,
                'school_package_id' => $packages[1]->id,
                'visit_date' => now()->addDays(14)->toDateString(),
                'quantity' => 45,
                'unit_price' => $packages[1]->price_per_student,
                'total_amount' => $packages[1]->price_per_student * 45,
                'status' => Booking::STATUS_PENDING_REVIEW,
                'notes' => 'Mohon disiapkan area parkir untuk 1 bus besar.',
            ]);

            SchoolBookingDetail::create([
                'booking_id' => $pendingSchool->id,
                'school_name' => 'SDN Rumpin 01',
                'pic_name' => 'Ibu Siti Rahmawati',
                'pic_email' => 'customer@niceparkrumpin.test',
                'pic_phone' => '081298765432',
            ]);

            // 3. Approved School Booking Waiting Payment
            $approvedSchool = Booking::create([
                'booking_code' => 'SCH-'.now()->format('Ymd').'-DEMO3',
                'user_id' => $customer->id,
                'booking_type' => Booking::TYPE_SCHOOL,
                'school_package_id' => $packages[0]->id,
                'visit_date' => now()->addDays(10)->toDateString(),
                'quantity' => 30,
                'unit_price' => $packages[0]->price_per_student,
                'total_amount' => $packages[0]->price_per_student * 30,
                'status' => Booking::STATUS_WAITING_PAYMENT,
                'notes' => 'Rombongan TK B.',
                'admin_notes' => 'Jadwal tersedia. Area aula Anggrek telah dialokasikan.',
                'reviewed_by' => $admin->id,
                'reviewed_at' => now()->subDay(),
            ]);

            SchoolBookingDetail::create([
                'booking_id' => $approvedSchool->id,
                'school_name' => 'TK Tunas Harapan Bogor',
                'pic_name' => 'Ibu Siti Rahmawati',
                'pic_email' => 'customer@niceparkrumpin.test',
                'pic_phone' => '081298765432',
            ]);
        }
    }
}
