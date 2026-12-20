<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Official;
use App\Models\Post;
use App\Models\Potential;
use App\Models\Setting;
use App\Models\Umkm;
use App\Services\SampleImageGenerator;
use Illuminate\Database\Seeder;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        $generator = app(SampleImageGenerator::class);

        if (! Setting::query()->exists()) {
            $bannerPath = $generator->ensureImage(
                'contoh/banner-desa.webp',
                '[CONTOH] Panorama Desa Harapan Makmur',
                'green',
                1440,
                720
            );
            $sambutanPath = $generator->ensureImage(
                'contoh/sambutan-kades.webp',
                '[CONTOH] Kepala Desa Harapan Makmur',
                'portrait',
                640,
                640
            );

            Setting::query()->create([
                'nama_desa' => '[CONTOH] Desa Harapan Makmur',
                'tagline' => '[CONTOH] Desa Mandiri, Asri, Produktif, dan Melayani dengan Sepenuh Hati',
                'alamat' => '[CONTOH] Jl. Raya Balai Desa No. 01, Kec. Sukamaju, Kab. Sejahtera 61234',
                'jam_layanan' => 'Senin - Kamis: 08.00 - 15.00 WIB | Jumat: 08.00 - 11.30 WIB',
                'whatsapp' => '081234567890',
                'email' => 'pemdes@contoh-desaharapan.desa.id',
                'link_peta' => 'https://maps.google.com/?q=-7.257472,112.752088',
                'banner_foto' => $bannerPath,
                'sambutan_judul' => '[CONTOH] Sambutan Kepala Desa',
                'sambutan_nama' => '[CONTOH] H. Ahmad Fauzi, S.Sos.',
                'sambutan_jabatan' => 'Kepala Desa [CONTOH]',
                'sambutan_foto' => $sambutanPath,
                'sambutan_isi' => "[CONTOH] Assalamu'alaikum warahmatullahi wabarakatuh. Selamat datang di portal resmi Desa Harapan Makmur. Website ini kami hadirkan sebagai sarana keterbukaan informasi, pengenalan potensi desa, promosi produk UMKM warga, serta kemudahan akses layanan administrasi masyarakat secara cepat dan transparan.\n\nSeluruh teks, angka, foto, dan kontak pada halaman ini masih berupa data contoh bertanda [CONTOH] yang dapat langsung Anda perbarui melalui Panel Admin Filament.",
                'profil_ringkas' => '[CONTOH] Desa Harapan Makmur merupakan desa agraris sekaligus sentra ekonomi kerakyatan yang terdiri dari 4 dusun, 8 RW, dan 24 RT. Wilayah ini dikenal dengan hamparan lahan pertanian subur, kerajinan bambu, serta olahan hasil bumi yang dikelola kelompok UMKM lokal.',
                'visi' => '[CONTOH] Terwujudnya Desa Harapan Makmur yang Maju, Mandiri, Sejahtera, Berdaya Saing, dan Berakhlak Mulia Berbasis Gotong Royong.',
                'misi' => "[CONTOH] 1. Meningkatkan kualitas pelayanan administrasi desa yang cepat, ramah, dan transparan.\n[CONTOH] 2. Mengembangkan potensi pertanian, wisata alam, dan ekonomi kreatif berbasis UMKM.\n[CONTOH] 3. Memperkuat infrastruktur desa yang merata dan berkelanjutan.\n[CONTOH] 4. Mendorong partisipasi aktif pemuda, perempuan, dan lembaga kemasyarakatan desa.",
                'statistik' => [
                    ['label' => '[CONTOH] Jumlah Penduduk', 'nilai' => '3.842', 'satuan' => 'Jiwa'],
                    ['label' => '[CONTOH] Kepala Keluarga', 'nilai' => '1.140', 'satuan' => 'KK'],
                    ['label' => '[CONTOH] Luas Wilayah', 'nilai' => '425', 'satuan' => 'Hektar'],
                    ['label' => '[CONTOH] Dusun / RW / RT', 'nilai' => '4 / 8 / 24', 'satuan' => 'Wilayah'],
                ],
            ]);
        }

        if (! Official::query()->exists()) {
            $officials = [
                ['nama' => '[CONTOH] H. Ahmad Fauzi, S.Sos.', 'jabatan' => 'Kepala Desa', 'urutan' => 1, 'file' => 'kades.webp'],
                ['nama' => '[CONTOH] Siti Nurhaliza, S.AP.', 'jabatan' => 'Sekretaris Desa', 'urutan' => 2, 'file' => 'sekdes.webp'],
                ['nama' => '[CONTOH] Budi Santoso, S.E.', 'jabatan' => 'Kaur Keuangan', 'urutan' => 3, 'file' => 'kaur-keuangan.webp'],
                ['nama' => '[CONTOH] Dewi Kartika', 'jabatan' => 'Kasi Pelayanan & Kesejahteraan', 'urutan' => 4, 'file' => 'kasi-pelayanan.webp'],
                ['nama' => '[CONTOH] Rahmat Hidayat', 'jabatan' => 'Kepala Dusun Krajan', 'urutan' => 5, 'file' => 'kadus-krajan.webp'],
            ];

            foreach ($officials as $item) {
                $foto = $generator->ensureImage(
                    'contoh/officials/' . $item['file'],
                    $item['nama'],
                    'portrait',
                    600,
                    600
                );

                Official::query()->create([
                    'nama' => $item['nama'],
                    'jabatan' => $item['jabatan'],
                    'foto' => $foto,
                    'urutan' => $item['urutan'],
                ]);
            }
        }

        if (! Potential::query()->exists()) {
            $potentials = [
                [
                    'judul' => '[CONTOH] Agrowisata Kebun Jambu & Edukasi Tani',
                    'deskripsi' => '[CONTOH] Kawasan lahan hortikultura seluas 12 hektar yang terbuka untuk wisata petik buah keluarga serta pelatihan budidaya pertanian organik bersama kelompok tani desa.',
                    'file' => 'agrowisata.webp',
                    'theme' => 'green',
                ],
                [
                    'judul' => '[CONTOH] Sentra Anyaman Bambu Nusantara',
                    'deskripsi' => '[CONTOH] Lebih dari 35 perajin rumah tangga memproduksi keranjang hantaran, kap lampu, hingga perabot ramah lingkungan yang dipasarkan ke berbagai kota.',
                    'file' => 'kerajinan-bambu.webp',
                    'theme' => 'blue',
                ],
                [
                    'judul' => '[CONTOH] Sumber Mata Air & Embung Desa',
                    'deskripsi' => '[CONTOH] Embung desa berperan penting menjaga irigasi sawah produktif sepanjang musim sekaligus dikembangkan menjadi ruang terbuka hijau dan wisata kuliner senja.',
                    'file' => 'embung-desa.webp',
                    'theme' => 'blue',
                ],
                [
                    'judul' => '[CONTOH] Lumbung Padi & Produksi Beras Sehat',
                    'deskripsi' => '[CONTOH] Gabungan Kelompok Tani menghasilkan beras varietas lokal rendah residu dengan kapasitas panen dua hingga tiga kali setahun.',
                    'file' => 'lumbung-padi.webp',
                    'theme' => 'green',
                ],
            ];

            foreach ($potentials as $item) {
                $foto = $generator->ensureImage(
                    'contoh/potentials/' . $item['file'],
                    $item['judul'],
                    $item['theme'],
                    1000,
                    667
                );

                Potential::query()->create([
                    'judul' => $item['judul'],
                    'deskripsi' => $item['deskripsi'],
                    'foto' => $foto,
                ]);
            }
        }

        if (! Umkm::query()->exists()) {
            $umkms = [
                [
                    'nama_usaha' => '[CONTOH] Keripik Pisang & Singkong Mbak Rini',
                    'pemilik' => '[CONTOH] Rini Wijayanti',
                    'kategori' => 'Kuliner',
                    'deskripsi' => '[CONTOH] Camilan keripik renyah aneka rasa (original gurih, balado, cokelat lumer) berbahan hasil kebun warga tanpa bahan pengawet.',
                    'kisaran_harga' => 'Rp10.000 - Rp35.000',
                    'whatsapp' => '081234567801',
                    'file' => 'keripik.webp',
                    'theme' => 'green',
                ],
                [
                    'nama_usaha' => '[CONTOH] Anyaman Bambu Karya Mandiri',
                    'pemilik' => '[CONTOH] Pak Slamet Riyadi',
                    'kategori' => 'Kerajinan',
                    'deskripsi' => '[CONTOH] Menerima pesanan besek hantaran, tudung saji, dan dekorasi kafe dari bambu pilihan dengan finishing rapi dan tahan lama.',
                    'kisaran_harga' => 'Rp25.000 - Rp250.000',
                    'whatsapp' => '081234567802',
                    'file' => 'anyaman.webp',
                    'theme' => 'blue',
                ],
                [
                    'nama_usaha' => '[CONTOH] Madu Hutan & Jamu Tradisional Sejahtera',
                    'pemilik' => '[CONTOH] Ibu Hartini',
                    'kategori' => 'Kesehatan & Herbal',
                    'deskripsi' => '[CONTOH] Produksi jamu kunyit asam, temulawak instan, dan madu murni kemasan botol higienis siap kirim ke luar daerah.',
                    'kisaran_harga' => 'Rp15.000 - Rp95.000',
                    'whatsapp' => '081234567803',
                    'file' => 'madu-jamu.webp',
                    'theme' => 'green',
                ],
                [
                    'nama_usaha' => '[CONTOH] Batik Tulis & Cap Motif Padi',
                    'pemilik' => '[CONTOH] Kelompok Batik Lestari',
                    'kategori' => 'Fesyen & Tekstil',
                    'deskripsi' => '[CONTOH] Kain batik khas desa bermotif bulir padi dan daun bambu dengan pewarna alam yang lembut dan elegan.',
                    'kisaran_harga' => 'Rp120.000 - Rp350.000',
                    'whatsapp' => '081234567804',
                    'file' => 'batik.webp',
                    'theme' => 'blue',
                ],
                [
                    'nama_usaha' => '[CONTOH] Jasa Jahit & Konveksi Seragam Berkah',
                    'pemilik' => '[CONTOH] Mas Hendra Pratama',
                    'kategori' => 'Jasa',
                    'deskripsi' => '[CONTOH] Melayani jahit pakaian harian, seragam sekolah, hingga kaus kegiatan karang taruna dengan pengerjaan tepat waktu.',
                    'kisaran_harga' => 'Rp35.000 - Rp150.000',
                    'whatsapp' => '081234567805',
                    'file' => 'konveksi.webp',
                    'theme' => 'green',
                ],
            ];

            foreach ($umkms as $item) {
                $foto = $generator->ensureImage(
                    'contoh/umkm/' . $item['file'],
                    $item['nama_usaha'],
                    $item['theme'],
                    900,
                    675
                );

                Umkm::query()->create([
                    'nama_usaha' => $item['nama_usaha'],
                    'pemilik' => $item['pemilik'],
                    'kategori' => $item['kategori'],
                    'deskripsi' => $item['deskripsi'],
                    'kisaran_harga' => $item['kisaran_harga'],
                    'whatsapp' => $item['whatsapp'],
                    'foto' => $foto,
                    'tampil' => true,
                ]);
            }
        }

        if (! Post::query()->exists()) {
            $posts = [
                [
                    'judul' => '[CONTOH] Musyawarah Perencanaan Pembangunan Desa Tahun Anggaran Mendatang',
                    'slug' => 'contoh-musrenbangdes-tahun-mendatang',
                    'ringkasan' => '[CONTOH] Pemerintah desa bersama BPD, tokoh masyarakat, dan perwakilan pemuda menyepakati prioritas pembangunan jalan usaha tani dan digitalisasi layanan warga.',
                    'isi' => '<p>[CONTOH] Pemerintah Desa Harapan Makmur menyelenggarakan Musyawarah Perencanaan Pembangunan Desa (Musrenbangdes) di Pendopo Balai Desa pada minggu ini.</p><p>Kegiatan ini dihadiri oleh perangkat desa, Badan Permusyawaratan Desa (BPD), ketua RT/RW, kelompok tani, serta pengurus Karang Taruna untuk menyusun skala prioritas pembangunan yang berdampak langsung bagi kesejahteraan warga.</p><h3>Poin Prioritas yang Disepakati</h3><ul><li>Peningkatan saluran irigasi tersier dan jalan usaha tani di Dusun Krajan dan Dusun Makmur.</li><li>Pelatihan kemasan dan pemasaran digital bagi pelaku UMKM desa.</li><li>Penguatan layanan posyandu balita dan lansia di setiap dusun.</li></ul><p>Seluruh hasil musyawarah akan dituangkan dalam dokumen RKPDes dan dipublikasikan secara terbuka melalui papan informasi serta website resmi desa.</p>',
                    'tanggal' => now()->subDays(3)->toDateString(),
                    'file' => 'musrenbang.webp',
                    'theme' => 'green',
                ],
                [
                    'judul' => '[CONTOH] Bazar UMKM & Pasar Pagi Desa Sukses Dongkrak Omzet Warga',
                    'slug' => 'contoh-bazar-umkm-pasar-pagi-desa',
                    'ringkasan' => '[CONTOH] Lebih dari 25 stan kuliner dan kerajinan warga meramaikan pelataran embung desa dalam kegiatan rutin akhir pekan.',
                    'isi' => '<p>[CONTOH] Antusiasme warga dan pengunjung dari kecamatan sekitar tampak tinggi dalam gelaran Bazar UMKM & Pasar Pagi Desa yang berlangsung mulai pukul 06.00 hingga 11.00 WIB.</p><p>Beragam produk unggulan seperti keripik olahan, jamu herbal, sayur segar hidroponik, serta kerajinan anyaman bambu tampil menarik dan habis terjual sebelum siang hari.</p><p>Pemerintah desa berkomitmen terus memfasilitasi promosi produk lokal melalui direktori UMKM online agar pembeli dapat menghubungi pelaku usaha secara langsung lewat WhatsApp.</p>',
                    'tanggal' => now()->subDays(10)->toDateString(),
                    'file' => 'bazar-umkm.webp',
                    'theme' => 'blue',
                ],
                [
                    'judul' => '[CONTOH] Kerja Bakti Bersih Saluran Air & Penanaman Pohon Peneduh',
                    'slug' => 'contoh-kerja-bakti-bersih-saluran-penanaman-pohon',
                    'ringkasan' => '[CONTOH] Warga dari empat dusun bergotong royong membersihkan drainase menjelang musim hujan serta menanam 150 bibit pohon buah.',
                    'isi' => '<p>[CONTOH] Semangat gotong royong kembali terlihat dalam kegiatan kerja bakti serentak yang dipimpin oleh perangkat desa bersama masyarakat di seluruh RT.</p><p>Selain membersihkan endapan lumpur pada saluran drainase utama, warga juga menanam bibit pohon alpukat, mangga, dan trembesi di sepanjang bahu jalan desa untuk menjaga keasrian lingkungan.</p>',
                    'tanggal' => now()->subDays(18)->toDateString(),
                    'file' => 'kerja-bakti.webp',
                    'theme' => 'green',
                ],
                [
                    'judul' => '[CONTOH] Posyandu Balita & Pemeriksaan Kesehatan Lansia Bulan Ini',
                    'slug' => 'contoh-posyandu-balita-pemeriksaan-lansia',
                    'ringkasan' => '[CONTOH] Kader Posyandu bersama bidan desa menggelar penimbangan rutin, pemberian makanan tambahan, dan cek tekanan darah gratis.',
                    'isi' => '<p>[CONTOH] Layanan kesehatan terpadu bagi balita dan warga lanjut usia digelar secara bergilir di balai dusun dengan pendampingan kader PKK serta tenaga kesehatan puskesmas.</p><p>Masyarakat diimbau membawa buku KIA saat hadir serta memanfaatkan layanan konsultasi gizi keluarga yang tersedia selama kegiatan berlangsung.</p>',
                    'tanggal' => now()->subDays(25)->toDateString(),
                    'file' => 'posyandu.webp',
                    'theme' => 'blue',
                ],
            ];

            foreach ($posts as $item) {
                $cover = $generator->ensureImage(
                    'contoh/posts/' . $item['file'],
                    $item['judul'],
                    $item['theme'],
                    1200,
                    675
                );

                Post::query()->create([
                    'judul' => $item['judul'],
                    'slug' => $item['slug'],
                    'ringkasan' => $item['ringkasan'],
                    'isi' => $item['isi'],
                    'cover' => $cover,
                    'tanggal' => $item['tanggal'],
                    'tampil' => true,
                ]);
            }
        }

        if (! Gallery::query()->exists()) {
            $galleries = [
                [
                    'judul' => '[CONTOH] Pelayanan Terpadu Balai Desa',
                    'caption' => '[CONTOH] Suasana pelayanan administrasi kependudukan warga yang tertib dan ramah di kantor desa.',
                    'file' => 'balai-desa.webp',
                    'theme' => 'green',
                ],
                [
                    'judul' => '[CONTOH] Panen Raya Kelompok Tani',
                    'caption' => '[CONTOH] Hasil panen padi varietas unggulan bersama pengurus Gapoktan desa.',
                    'file' => 'panen-raya.webp',
                    'theme' => 'green',
                ],
                [
                    'judul' => '[CONTOH] Pameran Produk UMKM Lokal',
                    'caption' => '[CONTOH] Aneka olahan pangan dan kerajinan bambu karya warga desa siap dipasarkan.',
                    'file' => 'pameran-umkm.webp',
                    'theme' => 'blue',
                ],
                [
                    'judul' => '[CONTOH] Senja di Embung Desa',
                    'caption' => '[CONTOH] Kawasan embung desa yang asri menjadi titik berkumpul warga saat sore hari.',
                    'file' => 'embung-senja.webp',
                    'theme' => 'blue',
                ],
            ];

            foreach ($galleries as $item) {
                $filePath = $generator->ensureImage(
                    'contoh/galleries/' . $item['file'],
                    $item['judul'],
                    $item['theme'],
                    1000,
                    750
                );

                Gallery::query()->create([
                    'judul' => $item['judul'],
                    'file' => $filePath,
                    'caption' => $item['caption'],
                ]);
            }
        }
    }
}
