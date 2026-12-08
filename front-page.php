<?php get_header(); ?>

<main>
    <!-- 1. HERO SECTION -->
    <section class="relative bg-[#0B213E] pt-36 pb-24 sm:pt-44 sm:pb-32 overflow-hidden">
        <!-- Background Image dengan Overlay Gelap -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&w=1600&q=80" 
                 alt="Program Pelatihan Fresh Consultant" 
                 class="w-full h-full object-cover opacity-35">
            <div class="absolute inset-0 bg-gradient-to-r from-[#0B213E]/95 via-[#0B213E]/80 to-[#0B213E]/40"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="inline-block text-xs sm:text-sm font-medium text-sky-300 tracking-wide mb-3">
                    Program Pelatihan
                </span>
                <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-tight">
                    Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional
                </h1>
            </div>
        </div>
    </section>

    <!-- 2. SEARCH & FILTER BAR -->
    <section id="search-bar" class="bg-white pt-10 pb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Baris Input Pencarian -->
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-4 flex items-center text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                        </svg>
                    </span>
                    <input type="text" id="fc-search-input" 
                           placeholder="Cari pelatihan atau kompetensi" 
                           class="w-full pl-11 pr-4 py-3 text-sm bg-white border border-slate-200 rounded-full focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                </div>
                <button type="button" id="fc-search-btn"
                        class="bg-[#1252A3] hover:bg-[#0E4182] text-white text-sm font-semibold px-7 py-3 rounded-full shadow-xs transition cursor-pointer">
                    Cari Pelatihan
                </button>
            </div>

            <!-- Baris Filter Pills -->
            <div class="flex flex-wrap items-center gap-2.5 mt-4">
                <select id="filter-kategori" class="text-xs font-medium text-slate-600 bg-white border border-slate-200 rounded-full px-4 py-2 focus:outline-none focus:border-[#1252A3] cursor-pointer">
                    <option value="">Kategori</option>
                    <option value="k3">Keselamatan & Kesehatan Kerja (K3)</option>
                    <option value="konstruksi">Konstruksi & Bangunan</option>
                    <option value="manajemen">Manajemen & ISO</option>
                </select>

                <select id="filter-metode" class="text-xs font-medium text-slate-600 bg-white border border-slate-200 rounded-full px-4 py-2 focus:outline-none focus:border-[#1252A3] cursor-pointer">
                    <option value="">Metode</option>
                    <option value="online">Online</option>
                    <option value="offline">Offline / Tatap Muka</option>
                    <option value="blended">Blended Learning</option>
                </select>

                <select id="filter-sertifikasi" class="text-xs font-medium text-slate-600 bg-white border border-slate-200 rounded-full px-4 py-2 focus:outline-none focus:border-[#1252A3] cursor-pointer">
                    <option value="">Sertifikasi</option>
                    <option value="sertifikasi">Sertifikasi KEMNAKER RI</option>
                    <option value="non-sertifikasi">Non Sertifikasi</option>
                </select>

                <select id="filter-lokasi" class="text-xs font-medium text-slate-600 bg-white border border-slate-200 rounded-full px-4 py-2 focus:outline-none focus:border-[#1252A3] cursor-pointer">
                    <option value="">Lokasi</option>
                    <option value="yogyakarta">Yogyakarta</option>
                    <option value="serang">Serang</option>
                    <option value="jakarta">Jakarta</option>
                </select>

                <select id="filter-urutan" class="text-xs font-medium text-slate-600 bg-white border border-slate-200 rounded-full px-4 py-2 focus:outline-none focus:border-[#1252A3] cursor-pointer">
                    <option value="terbaru">Urutan</option>
                    <option value="az">Judul A - Z</option>
                    <option value="za">Judul Z - A</option>
                </select>

                <button type="button" id="reset-filters" class="hidden text-xs font-semibold text-[#1252A3] hover:underline px-2 py-1 cursor-pointer">
                    Reset Filter
                </button>
            </div>
        </div>
    </section>

    <!-- 3. SECTION SERTIFIKASI -->
    <section id="katalog" class="bg-white py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mb-6">Sertifikasi</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="grid-sertifikasi">
                <?php
                // Query CPT Pelatihan dengan Taxonomy 'sertifikasi'
                $query_sertifikasi = new WP_Query(array(
                    'post_type'      => 'pelatihan',
                    'posts_per_page' => 12,
                    'tax_query'      => array(
                        array(
                            'taxonomy' => 'jenis_pelatihan',
                            'field'    => 'slug',
                            'terms'    => 'sertifikasi',
                        ),
                    ),
                ));

                if ($query_sertifikasi->have_posts()) :
                    while ($query_sertifikasi->have_posts()) : $query_sertifikasi->the_post();
                        get_template_part('template-parts/card-pelatihan', null, array('kategori' => 'sertifikasi'));
                    endwhile;
                    wp_reset_postdata();
                else :
                    // Fallback Data Dummy sesuai Design1.1 agar langsung tampil rapi saat pertama di-install
                    $dummy_sertifikasi = array(
                        array(
                            'title'    => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
                            'metode'   => 'Online',
                            'lokasi'   => 'KOTA Serang | Yogyakarta',
                            'tanggal'  => '10 September 2026',
                            'kategori' => 'sertifikasi',
                            'permalink'=> home_url('/pelatihan/tkbt-tingkat-2/')
                        ),
                    );
                    for ($i = 0; $i < 12; $i++) {
                        $item = $i === 0 ? $dummy_sertifikasi[0] : array(
                            'title'    => 'Pelatihan Ahli K3 Umum Sertifikasi KEMNAKER RI',
                            'metode'   => ($i % 3 === 0) ? 'Offline' : 'Online',
                            'lokasi'   => 'KOTA Serang | Yogyakarta',
                            'tanggal'  => '10 September 2026',
                            'kategori' => 'sertifikasi',
                            'permalink'=> home_url('/pelatihan/ahli-k3-umum/')
                        );
                        get_template_part('template-parts/card-pelatihan', null, $item);
                    }
                endif;
                ?>
            </div>

            <!-- Pagination UI sesuai Desain -->
            <div class="flex items-center justify-center gap-2 mt-10">
                <button class="w-8 h-8 rounded-full bg-[#1252A3] text-white flex items-center justify-center text-xs hover:bg-[#0E4182] transition">&lsaquo;</button>
                <button class="w-8 h-8 rounded-full text-slate-600 hover:bg-slate-100 text-xs font-medium transition">1</button>
                <button class="w-8 h-8 rounded-full bg-[#1252A3] text-white text-xs font-semibold shadow-xs">2</button>
                <button class="w-8 h-8 rounded-full text-slate-600 hover:bg-slate-100 text-xs font-medium transition">3</button>
                <span class="text-xs text-slate-400 px-1">...</span>
                <button class="w-8 h-8 rounded-full text-slate-600 hover:bg-slate-100 text-xs font-medium transition">6</button>
                <button class="w-8 h-8 rounded-full bg-[#1252A3] text-white flex items-center justify-center text-xs hover:bg-[#0E4182] transition">&rsaquo;</button>
            </div>
        </div>
    </section>

    <!-- 4. SECTION NON SERTIFIKASI -->
    <section class="bg-[#F3F6FA] py-14 relative overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <h2 class="text-xl sm:text-2xl font-bold text-slate-800 mb-6">Non Sertifikasi</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="grid-non-sertifikasi">
                <?php
                $query_non = new WP_Query(array(
                    'post_type'      => 'pelatihan',
                    'posts_per_page' => 12,
                    'tax_query'      => array(
                        array(
                            'taxonomy' => 'jenis_pelatihan',
                            'field'    => 'slug',
                            'terms'    => 'non-sertifikasi',
                        ),
                    ),
                ));

                if ($query_non->have_posts()) :
                    while ($query_non->have_posts()) : $query_non->the_post();
                        get_template_part('template-parts/card-pelatihan', null, array('kategori' => 'non-sertifikasi'));
                    endwhile;
                    wp_reset_postdata();
                else :
                    for ($i = 0; $i < 12; $i++) {
                        get_template_part('template-parts/card-pelatihan', null, array(
                            'title'    => 'Pelatihan Ahli K3 Umum & Manajemen Risiko',
                            'metode'   => 'Online',
                            'lokasi'   => 'KOTA Serang | Yogyakarta',
                            'tanggal'  => '10 September 2026',
                            'kategori' => 'non-sertifikasi',
                            'permalink'=> home_url('/pelatihan/ahli-k3-non-sertifikasi/')
                        ));
                    }
                endif;
                ?>
            </div>

            <!-- Pagination UI -->
            <div class="flex items-center justify-center gap-2 mt-10">
                <button class="w-8 h-8 rounded-full bg-[#1252A3] text-white flex items-center justify-center text-xs hover:bg-[#0E4182] transition">&lsaquo;</button>
                <button class="w-8 h-8 rounded-full text-slate-600 hover:bg-white text-xs font-medium transition">1</button>
                <button class="w-8 h-8 rounded-full bg-[#1252A3] text-white text-xs font-semibold shadow-xs">2</button>
                <button class="w-8 h-8 rounded-full text-slate-600 hover:bg-white text-xs font-medium transition">3</button>
                <span class="text-xs text-slate-400 px-1">...</span>
                <button class="w-8 h-8 rounded-full text-slate-600 hover:bg-white text-xs font-medium transition">6</button>
                <button class="w-8 h-8 rounded-full bg-[#1252A3] text-white flex items-center justify-center text-xs hover:bg-[#0E4182] transition">&rsaquo;</button>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>