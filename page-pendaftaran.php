<?php
get_header();
?>

<main class="bg-slate-50/50 py-12 sm:py-16 min-h-[80vh]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Card Container Split -->
        <div class="bg-white rounded-3xl shadow-xl border border-slate-100 overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            
            <!-- PANEL KIRI: BANNER GELAP & FOTO ENGINEER (4 cols) -->
            <div class="lg:col-span-4 bg-[#0B213E] text-white flex flex-col justify-between relative overflow-hidden">
                <div class="p-8 sm:p-9 relative z-10">
                    <h1 class="text-2xl sm:text-3xl font-bold leading-snug mb-2">
                        Pendaftaran Pelatihan
                    </h1>
                    <p class="text-xs sm:text-sm text-sky-200/90">
                        Lengkapi data secara bertahap
                    </p>
                </div>

                <!-- Gambar Engineer di Bawah -->
                <div class="relative h-64 sm:h-72 lg:h-80 w-full mt-auto">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#0B213E] via-transparent to-transparent z-10 h-16"></div>
                    <img src="https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=700&q=80" 
                         alt="Engineer Fresh Consultant" 
                         class="w-full h-full object-cover object-top">
                </div>
            </div>

            <!-- PANEL KANAN: MULTI-STEP FORM (8 cols) -->
            <div class="lg:col-span-8 p-7 sm:p-10 lg:p-12 flex flex-col justify-between">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-slate-900 mb-5">
                        Daftarkan kebutuhan pelatihan Anda
                    </h2>

                    <!-- Progress Bar 3 Segmen -->
                    <div class="grid grid-cols-3 gap-2.5 mb-2">
                        <div id="prog-1" class="h-1.5 rounded-full bg-emerald-500 transition-all duration-300"></div>
                        <div id="prog-2" class="h-1.5 rounded-full bg-slate-200 transition-all duration-300"></div>
                        <div id="prog-3" class="h-1.5 rounded-full bg-slate-200 transition-all duration-300"></div>
                    </div>

                    <!-- Indicator Text -->
                    <div class="flex items-center justify-between text-xs text-slate-400 mb-8">
                        <span id="step-counter">Langkah 1 dari 3</span>
                        <span id="step-label" class="font-medium text-slate-500">Kebutuhan Pelatihan</span>
                    </div>

                    <!-- FORM MULTI-STEP -->
                    <form id="fc-multistep-form" novalidate>
                        <input type="hidden" name="form_type" value="multistep">

                        <!-- STEP 1: INFORMASI PELATIHAN -->
                        <div id="step-1" class="step-panel space-y-5">
                            <h3 class="text-sm font-bold text-[#1252A3]">Informasi Pelatihan</h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="ms-judul" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                        Judul Pelatihan
                                    </label>
                                    <input type="text" id="ms-judul" name="judul_pelatihan" 
                                           placeholder="Masukkan judul pelatihan"
                                           class="w-full px-4 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-full focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                                </div>

                                <div>
                                    <label for="ms-peserta" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                        Jumlah Peserta
                                    </label>
                                    <input type="number" id="ms-peserta" name="jumlah_peserta" min="1"
                                           placeholder="Contoh : 10 Peserta"
                                           class="w-full px-4 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-full focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                                </div>
                            </div>

                            <div>
                                <label for="ms-perusahaan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Nama Perusahaan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="ms-perusahaan" name="nama_perusahaan" required
                                       placeholder="Masukkan nama perusahaan"
                                       class="w-full px-4 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-full focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                                <p id="err-perusahaan" class="hidden text-[11px] text-red-500 mt-1 pl-3">Nama perusahaan wajib diisi.</p>
                            </div>

                            <div class="pt-6 flex justify-end">
                                <button type="button" id="btn-next-1"
                                        class="inline-flex items-center gap-2 bg-[#1252A3] hover:bg-[#0E4182] text-white text-xs sm:text-sm font-semibold px-6 py-2.5 rounded-full shadow-sm transition cursor-pointer">
                                    <span>Selanjutnya</span>
                                    <span>&rsaquo;</span>
                                </button>
                            </div>
                        </div>

                        <!-- STEP 2: DATA PENANGGUNG JAWAB (PIC) -->
                        <div id="step-2" class="step-panel hidden space-y-5">
                            <h3 class="text-sm font-bold text-[#1252A3]">Data Penanggung Jawab (PIC)</h3>

                            <div>
                                <label for="ms-pic" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Nama Lengkap PIC <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="ms-pic" name="nama_pic" required
                                       placeholder="Masukkan nama lengkap Anda"
                                       class="w-full px-4 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-full focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                                <p id="err-pic" class="hidden text-[11px] text-red-500 mt-1 pl-3">Nama lengkap PIC wajib diisi.</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="ms-email" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" id="ms-email" name="email" required
                                           placeholder="nama@perusahaan.com"
                                           class="w-full px-4 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-full focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                                    <p id="err-email" class="hidden text-[11px] text-red-500 mt-1 pl-3">Masukkan format email yang valid.</p>
                                </div>

                                <div>
                                    <label for="ms-hp" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                        Nomor WhatsApp / HP <span class="text-red-500">*</span>
                                    </label>
                                    <input type="tel" id="ms-hp" name="no_hp" required
                                           placeholder="Contoh: 081234567890"
                                           class="w-full px-4 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-full focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition">
                                    <p id="err-hp" class="hidden text-[11px] text-red-500 mt-1 pl-3">Nomor WhatsApp wajib diisi.</p>
                                </div>
                            </div>

                            <div class="pt-6 flex items-center justify-between">
                                <button type="button" id="btn-prev-2"
                                        class="inline-flex items-center gap-2 border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs sm:text-sm font-semibold px-5 py-2.5 rounded-full transition cursor-pointer">
                                    <span>&lsaquo;</span>
                                    <span>Sebelumnya</span>
                                </button>
                                <button type="button" id="btn-next-2"
                                        class="inline-flex items-center gap-2 bg-[#1252A3] hover:bg-[#0E4182] text-white text-xs sm:text-sm font-semibold px-6 py-2.5 rounded-full shadow-sm transition cursor-pointer">
                                    <span>Selanjutnya</span>
                                    <span>&rsaquo;</span>
                                </button>
                            </div>
                        </div>

                        <!-- STEP 3: KONFIRMASI & CATATAN -->
                        <div id="step-3" class="step-panel hidden space-y-5">
                            <h3 class="text-sm font-bold text-[#1252A3]">Konfirmasi Pendaftaran</h3>

                            <!-- Ringkasan Data -->
                            <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-4 space-y-2 text-xs text-slate-700">
                                <div class="flex justify-between py-1 border-b border-slate-200/60">
                                    <span class="text-slate-500">Judul Pelatihan:</span>
                                    <span id="summary-judul" class="font-semibold text-right">-</span>
                                </div>
                                <div class="flex justify-between py-1 border-b border-slate-200/60">
                                    <span class="text-slate-500">Perusahaan:</span>
                                    <span id="summary-perusahaan" class="font-semibold text-right">-</span>
                                </div>
                                <div class="flex justify-between py-1 border-b border-slate-200/60">
                                    <span class="text-slate-500">Jumlah Peserta:</span>
                                    <span id="summary-peserta" class="font-semibold text-right">-</span>
                                </div>
                                <div class="flex justify-between py-1 border-b border-slate-200/60">
                                    <span class="text-slate-500">PIC / Kontak:</span>
                                    <span id="summary-pic" class="font-semibold text-right">-</span>
                                </div>
                                <div class="flex justify-between py-1">
                                    <span class="text-slate-500">Email:</span>
                                    <span id="summary-email" class="font-semibold text-right">-</span>
                                </div>
                            </div>

                            <div>
                                <label for="ms-catatan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                    Catatan / Jadwal yang Diinginkan (Opsional)
                                </label>
                                <textarea id="ms-catatan" name="catatan" rows="2"
                                          placeholder="Contoh: In-house training di Yogyakarta bulan depan"
                                          class="w-full px-4 py-2.5 text-xs sm:text-sm border border-slate-200 rounded-2xl focus:outline-none focus:border-[#1252A3] focus:ring-2 focus:ring-[#1252A3]/15 transition"></textarea>
                            </div>

                            <div class="pt-4 flex items-center justify-between">
                                <button type="button" id="btn-prev-3"
                                        class="inline-flex items-center gap-2 border border-slate-200 hover:bg-slate-50 text-slate-600 text-xs sm:text-sm font-semibold px-5 py-2.5 rounded-full transition cursor-pointer">
                                    <span>&lsaquo;</span>
                                    <span>Sebelumnya</span>
                                </button>
                                <button type="submit" id="btn-submit-ms"
                                        class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-semibold px-6 py-2.5 rounded-full shadow-sm transition cursor-pointer">
                                    <span>Kirim Pendaftaran</span>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>