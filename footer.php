<footer id="footer-kontak" class="bg-[#0B213E] text-white pt-16 pb-10 mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-white/10">
            
            <!-- Kolom 1: Profil Perusahaan & Sertifikasi (6 cols) -->
            <div class="md:col-span-6 space-y-5">
                <div class="inline-flex flex-col leading-none">
                    <span class="text-2xl font-extrabold tracking-tight text-white">FRESH</span>
                    <span class="text-sm font-semibold tracking-wider italic text-sky-300">Consultant</span>
                </div>

                <div>
                    <h4 class="text-sm font-bold tracking-wide uppercase text-white mb-2">PT FRESH GALANG MANDIRI</h4>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed max-w-md">
                        No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162
                    </p>
                </div>

                <!-- Badge Terdaftar & Tersertifikasi -->
                <div class="flex flex-wrap items-center gap-6 pt-2">
                    <div>
                        <p class="text-xs text-slate-300 mb-2">Terdaftar di</p>
                        <div class="bg-white text-[#0B213E] px-3 py-1.5 rounded-md inline-flex items-center gap-2 font-bold text-xs shadow-xs">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-600"></span>
                            ALPK3 INDONESIA
                        </div>
                    </div>
                    <div>
                        <p class="text-xs text-slate-300 mb-2">Tersertifikasi</p>
                        <div class="flex items-center gap-2">
                            <span class="w-9 h-9 rounded-full bg-white text-[#0B213E] flex items-center justify-center font-extrabold text-[10px] shadow-xs">ISO</span>
                            <span class="w-9 h-9 rounded-full bg-white text-[#0B213E] flex items-center justify-center font-extrabold text-[10px] shadow-xs">ISO</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom 2: Navigasi (3 cols) -->
            <div class="md:col-span-3 space-y-3">
                <h4 class="text-sm font-semibold text-white mb-4">Navigasi</h4>
                <ul class="space-y-2.5 text-xs sm:text-sm text-slate-300">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="#tentang" class="hover:text-white transition">Tentang Kami</a></li>
                    <li><a href="#footer-kontak" class="hover:text-white transition">Kontak</a></li>
                    <li><a href="#artikel" class="hover:text-white transition">Artikel</a></li>
                    <li><a href="#aktivitas" class="hover:text-white transition">Aktivitas</a></li>
                </ul>
            </div>

            <!-- Kolom 3: Butuh Bantuan (3 cols) -->
            <div class="md:col-span-3 space-y-4">
                <h4 class="text-sm font-semibold text-white mb-4">Butuh bantuan?</h4>
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-[#1252A3] flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-300">Kontak</p>
                        <a href="tel:02744221986" class="text-sm font-medium text-white hover:underline">(0274) 422-1986</a>
                    </div>
                </div>
                <div class="flex items-start gap-3">
                    <div class="w-9 h-9 rounded-full bg-[#1252A3] flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-slate-300">Email</p>
                        <a href="mailto:fresh_consultant@yahoo.com" class="text-sm font-medium text-white hover:underline break-all">fresh_consultant@yahoo.com</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Bar -->
        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <p>Copyright <?php echo date('Y'); ?>. PT FRESH GALANG MANDIRI</p>
            <div class="flex items-center gap-2.5">
                <a href="#" aria-label="LinkedIn" class="w-8 h-8 rounded-full bg-[#1252A3] hover:bg-sky-600 text-white flex items-center justify-center transition font-bold">in</a>
                <a href="#" aria-label="Instagram" class="w-8 h-8 rounded-full bg-[#1252A3] hover:bg-sky-600 text-white flex items-center justify-center transition">IG</a>
                <a href="#" aria-label="Facebook" class="w-8 h-8 rounded-full bg-[#1252A3] hover:bg-sky-600 text-white flex items-center justify-center transition font-bold">f</a>
                <a href="#" aria-label="YouTube" class="w-8 h-8 rounded-full bg-[#1252A3] hover:bg-sky-600 text-white flex items-center justify-center transition">YT</a>
                <a href="#" aria-label="TikTok" class="w-8 h-8 rounded-full bg-[#1252A3] hover:bg-sky-600 text-white flex items-center justify-center transition">TT</a>
            </div>
        </div>
    </div>
</footer>

<!-- Global Toast Notification (Untuk feedback form sukses/gagal) -->
<div id="fc-toast" class="fixed bottom-5 right-5 z-50 hidden max-w-sm w-full bg-white border border-slate-200 rounded-xl shadow-xl p-4 transition-all duration-300">
    <div class="flex items-start gap-3">
        <div id="fc-toast-icon" class="w-8 h-8 rounded-full flex items-center justify-center shrink-0"></div>
        <div class="flex-1">
            <h5 id="fc-toast-title" class="text-sm font-bold text-slate-800"></h5>
            <p id="fc-toast-msg" class="text-xs text-slate-600 mt-0.5"></p>
        </div>
        <button onclick="document.getElementById('fc-toast').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-sm">&times;</button>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>