<?php
get_header();

// Ambil data post jika diakses via CPT Pelatihan, atau gunakan fallback data TKBT Tingkat 2 sesuai Design1.2
$post_id      = get_the_ID();
$judul        = get_the_title() ?: 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI';
$penyelenggara= get_post_meta($post_id, 'penyelenggara', true) ?: 'Pelatihan Disertifikasi oleh KEMNAKER RI | by Fresh Consultant';
$metode       = get_post_meta($post_id, 'metode', true) ?: 'Online / Tatap Muka';
$durasi       = get_post_meta($post_id, 'durasi', true) ?: '3 Hari (08.00 - 17.00)';
$lokasi       = get_post_meta($post_id, 'lokasi', true) ?: 'Yogyakarta';
$hero_img     = has_post_thumbnail() 
    ? get_the_post_thumbnail_url($post_id, 'large') 
    : 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=800&q=80';
?>

<main class="bg-white">
    <!-- 1. HEADER DETAIL PELATIHAN -->
    <section class="bg-slate-50/70 pt-10 pb-8 border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                
                <!-- Judul & CTA (7 cols) -->
                <div class="lg:col-span-7 space-y-5">
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-slate-900 leading-tight">
                        <?php echo esc_html($judul); ?>
                    </h1>

                    <div class="inline-flex items-center gap-2 bg-blue-50 border border-blue-100 text-[#1252A3] text-xs font-medium px-3.5 py-2 rounded-lg">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span><?php echo esc_html($penyelenggara); ?></span>
                    </div>

                    <div>
                        <a href="#sidebar-daftar" 
                           class="inline-flex items-center justify-center bg-[#1252A3] hover:bg-[#0E4182] text-white text-sm font-semibold px-6 py-3 rounded-full shadow-sm transition transform hover:scale-[1.02]">
                            Daftarkan Diri Sekarang
                        </a>
                    </div>
                </div>

                <!-- Gambar Pelatihan (5 cols) -->
                <div class="lg:col-span-5">
                    <div class="rounded-2xl overflow-hidden shadow-md border border-slate-200/60 aspect-[16/10] bg-slate-200">
                        <img src="<?php echo esc_url($hero_img); ?>" 
                             alt="<?php echo esc_attr($judul); ?>" 
                             class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <!-- 3 Info Highlights Bar -->
            <div class="grid grid-cols-3 gap-4 pt-8 mt-8 border-t border-slate-200/70 text-center">
                <div class="flex flex-col items-center gap-1.5">
                    <svg class="w-5 h-5 text-[#1252A3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span class="text-xs sm:text-sm font-medium text-slate-700"><?php echo esc_html($metode); ?></span>
                </div>

                <div class="flex flex-col items-center gap-1.5 border-x border-slate-200/70">
                    <svg class="w-5 h-5 text-[#1252A3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-xs sm:text-sm font-medium text-slate-700"><?php echo esc_html($durasi); ?></span>
                </div>

                <div class="flex flex-col items-center gap-1.5">
                    <svg class="w-5 h-5 text-[#1252A3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="text-xs sm:text-sm font-medium text-slate-700"><?php echo esc_html($lokasi); ?></span>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. STICKY SECTION NAVIGATION TABS -->
    <div class="sticky top-20 z-30 bg-white border-b border-slate-200 shadow-2xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex items-center gap-6 overflow-x-auto no-scrollbar text-xs sm:text-sm text-slate-600">
                <a href="#deskripsi" class="detail-tab active py-3.5 whitespace-nowrap transition">Deskripsi</a>
                <a href="#kurikulum" class="detail-tab py-3.5 whitespace-nowrap hover:text-[#1252A3] transition">Kurikulum</a>
                <a href="#persyaratan" class="detail-tab py-3.5 whitespace-nowrap hover:text-[#1252A3] transition">Persyaratan</a>
                <a href="#fasilitas" class="detail-tab py-3.5 whitespace-nowrap hover:text-[#1252A3] transition">Fasilitas</a>
                <a href="#metode-training" class="detail-tab py-3.5 whitespace-nowrap hover:text-[#1252A3] transition">Training Method</a>
                <a href="#jadwal" class="detail-tab py-3.5 whitespace-nowrap hover:text-[#1252A3] transition">Jadwal</a>
            </nav>
        </div>
    </div>

    <!-- 3. KONTEN UTAMA & SIDEBAR FORM (2 KOLOM) -->
    <section class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                
                <!-- KOLOM KIRI: DETAIL MATERI (8 cols) -->
                <div class="lg:col-span-8 space-y-10">
                    
                    <!-- Tentang Pelatihan -->
                    <div id="deskripsi" class="scroll-mt-36">
                        <h2 class="text-xl font-bold text-slate-900 mb-4">Tentang Pelatihan</h2>
                        <div class="text-sm text-slate-600 leading-relaxed space-y-3">
                            <?php 
                            if (have_posts()) : 
                                while (have_posts()) : the_post();
                                    if (get_the_content()) {
                                        the_content();
                                    } else {
                                        echo '<p>Program Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 dirancang untuk membekali tenaga kerja dengan pengetahuan, keterampilan, serta sikap kerja yang aman saat bekerja pada ketinggian sesuai standar keselamatan dan kesehatan kerja (K3) yang ditetapkan oleh Kementerian Ketenagakerjaan Republik Indonesia.</p>';
                                        echo '<p>Peserta akan dilatih mengenai identifikasi bahaya jatuh, penggunaan alat pelindung diri (APD) khusus ketinggian, sistem penahan jatuh (fall arrest system), serta prosedur tanggap darurat dan penyelamatan di ketinggian.</p>';
                                    }
                                endwhile;
                            endif;
                            ?>
                        </div>
                    </div>

                    <!-- Modul yang Dipelajari (Interactive Accordion) -->
                    <div id="kurikulum" class="scroll-mt-36">
                        <h2 class="text-xl font-bold text-slate-900 mb-4">Modul yang Dipelajari</h2>
                        <div class="space-y-3" id="fc-accordion">
                            
                            <!-- Accordion Item 1 -->
                            <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50/50">
                                <button type="button" class="accordion-btn w-full flex items-center justify-between px-5 py-3.5 text-left text-sm font-semibold text-slate-800 hover:bg-slate-100/70 transition cursor-pointer">
                                    <span>1. Kelompok Dasar</span>
                                    <svg class="w-4 h-4 text-slate-500 transform rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div class="accordion-content px-5 py-3.5 bg-white border-t border-slate-100 text-xs sm:text-sm text-slate-600 space-y-2.5">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-4 h-4 rounded-full bg-blue-100 text-[#1252A3] flex items-center justify-center text-[10px] font-bold">&#10003;</span>
                                        <span>Peraturan Perundang-undangan K3 Pekerjaan pada Ketinggian (Permenaker No. 9 Tahun 2016)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Accordion Item 2 -->
                            <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50/50">
                                <button type="button" class="accordion-btn w-full flex items-center justify-between px-5 py-3.5 text-left text-sm font-semibold text-slate-800 hover:bg-slate-100/70 transition cursor-pointer">
                                    <span>2. Kelompok Inti</span>
                                    <svg class="w-4 h-4 text-slate-500 transform rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div class="accordion-content px-5 py-3.5 bg-white border-t border-slate-100 text-xs sm:text-sm text-slate-600 space-y-2.5">
                                    <?php
                                    $modul_inti = array(
                                        'Identifikasi Bahaya dan Penilaian Risiko Bekerja pada Ketinggian',
                                        'Alat Pelindung Diri (APD) dan Perangkat Pelindung Jatuh Kolektif & Personal',
                                        'Prinsip Kerja Sistem Penahan Jatuh (Fall Arrest) dan Pembatas Gerak (Work Restraint)',
                                        'Teknik Pemasangan Angkur (Anchorage) dan Simpul Dasar Keselamatan',
                                        'Prosedur Kerja Aman pada Perancah, Tangga, dan Struktur Bangunan Tinggi',
                                        'Tanggap Darurat dan Dasar-Dasar Penyelamatan Korban di Ketinggian'
                                    );
                                    foreach ($modul_inti as $item) : ?>
                                        <div class="flex items-center gap-2.5 py-1 border-b border-slate-50 last:border-none">
                                            <span class="w-4 h-4 rounded-full bg-blue-100 text-[#1252A3] flex items-center justify-center text-[10px] font-bold shrink-0">&#10003;</span>
                                            <span><?php echo esc_html($item); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <!-- Accordion Item 3 -->
                            <div class="border border-slate-200 rounded-xl overflow-hidden bg-slate-50/50">
                                <button type="button" class="accordion-btn w-full flex items-center justify-between px-5 py-3.5 text-left text-sm font-semibold text-slate-800 hover:bg-slate-100/70 transition cursor-pointer">
                                    <span>3. Kelompok Penunjang</span>
                                    <svg class="w-4 h-4 text-slate-500 transform rotate-180 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                </button>
                                <div class="accordion-content px-5 py-3.5 bg-white border-t border-slate-100 text-xs sm:text-sm text-slate-600 space-y-2.5">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-4 h-4 rounded-full bg-blue-100 text-[#1252A3] flex items-center justify-center text-[10px] font-bold">&#10003;</span>
                                        <span>Evaluasi Teori, Praktik Lapangan, dan Uji Kompetensi</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Persyaratan Peserta -->
                    <div id="persyaratan" class="scroll-mt-36">
                        <h2 class="text-xl font-bold text-slate-900 mb-4">Persyaratan Peserta</h2>
                        <div class="bg-slate-50/70 border border-slate-200/80 rounded-xl p-5 space-y-3 text-xs sm:text-sm text-slate-700">
                            <?php
                            $syarat = array(
                                'Pendidikan minimal SLTP / Sederajat',
                                'Sehat jasmani dan rohani (tidak takut ketinggian)',
                                'Fotokopi KTP yang masih berlaku',
                                'Pas foto berwarna latar belakang merah ukuran 3x4 dan 2x3'
                            );
                            foreach ($syarat as $s) : ?>
                                <div class="flex items-center gap-3 pb-2.5 border-b border-slate-200/60 last:border-none last:pb-0">
                                    <span class="w-4 h-4 rounded-full bg-blue-100 text-[#1252A3] flex items-center justify-center text-[10px] font-bold shrink-0">&#10003;</span>
                                    <span><?php echo esc_html($s); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Fasilitas -->
                    <div id="fasilitas" class="scroll-mt-36">
                        <h2 class="text-xl font-bold text-slate-900 mb-4">Fasilitas</h2>
                        <div class="bg-slate-50/70 border border-slate-200/80 rounded-xl p-5 space-y-3 text-xs sm:text-sm text-slate-700">
                            <?php
                            $fasilitas = array(
                                'Sertifikat & Lisensi K3 resmi dari KEMNAKER RI',
                                'Modul pelatihan lengkap (Hardcopy & Softcopy)',
                                'Training Kit (Tas, Blocknote, Bolpoin, Kaos Pelatihan)',
                                'Peralatan praktik standar keselamatan ketinggian',
                                'Coffee break & makan siang selama pelatihan tatap muka'
                            );
                            foreach ($fasilitas as $f) : ?>
                                <div class="flex items-center gap-3 pb-2.5 border-b border-slate-200/60 last:border-none last:pb-0">
                                    <span class="w-4 h-4 rounded-full bg-blue-100 text-[#1252A3] flex items-center justify-center text-[10px] font-bold shrink-0">&#10003;</span>
                                    <span><?php echo esc_html($f); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Training Method -->
                    <div id="metode-training" class="scroll-mt-36">
                        <h2 class="text-xl font-bold text-slate-900 mb-4">Training Method</h2>
                        <div class="bg-slate-50/70 border border-slate-200/80 rounded-xl p-5 space-y-3 text-xs sm:text-sm text-slate-700">
                            <?php
                            $methods = array(
                                'Pemaparan Materi Interaktif (Teori)',
                                'Diskusi Kelompok & Studi Kasus',
                                'Simulasi Penggunaan APD & Peralatan Ketinggian',
                                'Praktik Lapangan Terbimbing',
                                'Pre-Test & Post-Test',
                                'Evaluasi Praktik Akhir'
                            );
                            foreach ($methods as $m) : ?>
                                <div class="flex items-center gap-3 pb-2.5 border-b border-slate-200/60 last:border-none last:pb-0">
                                    <span class="w-4 h-4 rounded-full bg-blue-100 text-[#1252A3] flex items-center justify-center text-[10px] font-bold shrink-0">&#10003;</span>
                                    <span><?php echo esc_html($m); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Jadwal Pelatihan Tersedia -->
                    <div id="jadwal" class="scroll-mt-36">
                        <h2 class="text-xl font-bold text-slate-900 mb-4">Jadwal Pelatihan Tersedia</h2>
                        <div class="overflow-hidden border border-slate-200 rounded-xl">
                            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                                <thead>
                                    <tr class="bg-[#0B213E] text-white">
                                        <th class="py-3 px-4 font-semibold">Tanggal</th>
                                        <th class="py-3 px-4 font-semibold">Metode</th>
                                        <th class="py-3 px-4 font-semibold">Kota</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 bg-white text-slate-700">
                                    <tr>
                                        <td class="py-3.5 px-4 flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-[#1252A3]"></span>
                                            <span>10 - 12 September 2026</span>
                                        </td>
                                        <td class="py-3.5 px-4">Blended (Online & Praktik)</td>
                                        <td class="py-3.5 px-4">Yogyakarta</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3.5 px-4 flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full bg-[#1252A3]"></span>
                                            <span>24 - 26 Oktober 2026</span>
                                        </td>
                                        <td class="py-3.5 px-4">Offline / Tatap Muka</td>
                                        <td class="py-3.5 px-4">Serang</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: SIDEBAR FORM PENDAFTARAN (4 cols) -->
                <aside id="sidebar-daftar" class="lg:col-span-4 sticky top-36">
                    <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-md">
                        <form id="fc-single-form" class="space-y-4" novalidate>
                            <input type="hidden" name="form_type" value="single">
                            <input type="hidden" name="judul_pelatihan" value="<?php echo esc_attr($judul); ?>">

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap *</label>
                                <input type="text" name="nama_pic" required placeholder="Masukkan nama lengkap Anda"
                                       class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Perusahaan *</label>
                                <input type="text" name="nama_perusahaan" required placeholder="Masukkan nama perusahaan"
                                       class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Email *</label>
                                <input type="email" name="email" required placeholder="nama@perusahaan.com"
                                       class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp / HP *</label>
                                <input type="tel" name="no_hp" required placeholder="Contoh: 081234567890"
                                       class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jumlah Peserta *</label>
                                <input type="number" name="jumlah_peserta" min="1" value="1" required
                                       class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Catatan (Opsional)</label>
                                <textarea name="catatan" rows="2" placeholder="Pertanyaan atau kebutuhan khusus..."
                                          class="w-full px-3.5 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition"></textarea>
                            </div>

                            <button type="submit" 
                                    class="w-full bg-[#1252A3] hover:bg-[#0E4182] text-white text-sm font-semibold py-3 rounded-full shadow-sm transition cursor-pointer flex items-center justify-center gap-2">
                                <span>Daftarkan Diri Sekarang</span>
                            </button>
                        </form>
                    </div>
                </aside>

            </div>
        </div>
    </section>

    <!-- 4. PELATIHAN YANG MUNGKIN ANDA BUTUHKAN -->
    <section class="bg-slate-50/70 py-14 border-t border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl font-bold text-slate-900 mb-6">Pelatihan yang Mungkin Anda Butuhkan</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <?php
                for ($i = 0; $i < 3; $i++) {
                    get_template_part('template-parts/card-pelatihan', null, array(
                        'title'    => 'Pelatihan Ahli K3 Umum Sertifikasi KEMNAKER RI',
                        'metode'   => 'Online',
                        'lokasi'   => 'KOTA Serang | Yogyakarta',
                        'tanggal'  => '10 September 2026',
                        'permalink'=> home_url('/pelatihan/ahli-k3-umum/')
                    ));
                }
                ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>