<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-white antialiased selection:bg-[#1252A3] selection:text-white'); ?>>
<?php wp_body_open(); ?>

<?php 
// Cek apakah sedang di halaman depan (Hero gelap -> navbar transparan)
$is_hero_overlay = is_front_page(); 
$nav_bg_class    = $is_hero_overlay ? 'absolute top-0 left-0 right-0 z-50 bg-transparent text-white border-b border-white/15' : 'sticky top-0 z-50 bg-white text-slate-800 border-b border-slate-100 shadow-xs';
$link_class      = $is_hero_overlay ? 'text-white/90 hover:text-white' : 'text-slate-700 hover:text-[#1252A3]';
?>

<header class="<?php echo esc_attr($nav_bg_class); ?> transition-all duration-300">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            
            <!-- Brand Logo -->
            <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2 group">
                <div class="flex flex-col leading-none">
                    <span class="text-xl font-extrabold tracking-tight <?php echo $is_hero_overlay ? 'text-white' : 'text-[#1252A3]'; ?>">
                        FRESH
                    </span>
                    <span class="text-xs font-semibold tracking-wider italic <?php echo $is_hero_overlay ? 'text-sky-200' : 'text-[#1E6BB8]'; ?>">
                        Consultant
                    </span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center space-x-7 text-sm font-medium">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="<?php echo $link_class; ?> transition">Beranda</a>
                <a href="#tentang" class="<?php echo $link_class; ?> transition">Tentang Kami</a>
                <div class="relative group">
                    <a href="<?php echo esc_url(home_url('/')); ?>#katalog" class="inline-flex items-center gap-1 <?php echo $link_class; ?> transition">
                        Pelatihan
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                </div>
                <a href="#artikel" class="<?php echo $link_class; ?> transition">Artikel</a>
                <a href="#aktivitas" class="<?php echo $link_class; ?> transition">Aktivitas</a>
                <a href="#footer-kontak" class="<?php echo $link_class; ?> transition">Kontak</a>
            </nav>

            <!-- Right Actions (Search Icon + Hubungi Kami CTA) -->
            <div class="hidden md:flex items-center gap-3">
                <a href="<?php echo esc_url(home_url('/')); ?>#search-bar" aria-label="Cari Pelatihan"
                   class="w-10 h-10 rounded-full flex items-center justify-center border <?php echo $is_hero_overlay ? 'border-white/30 text-white hover:bg-white/10' : 'border-slate-200 text-slate-600 hover:bg-slate-50'; ?> transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/></svg>
                </a>
                <a href="<?php echo esc_url(home_url('/pendaftaran')); ?>"
                   class="bg-[#1252A3] hover:bg-[#0E4182] text-white text-sm font-semibold px-5 py-2.5 rounded-full shadow-sm transition transform hover:scale-[1.02]">
                    Hubungi Kami
                </a>
            </div>

            <!-- Mobile Hamburger Button -->
            <button id="mobile-menu-btn" type="button" class="md:hidden p-2 rounded-lg <?php echo $is_hero_overlay ? 'text-white' : 'text-slate-700'; ?>">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
        </div>
    </div>

    <!-- Mobile Dropdown Menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white text-slate-800 border-t border-slate-100 px-4 pt-3 pb-5 space-y-2 shadow-lg">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="block py-2 text-sm font-medium hover:text-[#1252A3]">Beranda</a>
        <a href="#tentang" class="block py-2 text-sm font-medium hover:text-[#1252A3]">Tentang Kami</a>
        <a href="<?php echo esc_url(home_url('/')); ?>#katalog" class="block py-2 text-sm font-medium hover:text-[#1252A3]">Pelatihan</a>
        <a href="#artikel" class="block py-2 text-sm font-medium hover:text-[#1252A3]">Artikel</a>
        <a href="#aktivitas" class="block py-2 text-sm font-medium hover:text-[#1252A3]">Aktivitas</a>
        <a href="#footer-kontak" class="block py-2 text-sm font-medium hover:text-[#1252A3]">Kontak</a>
        <div class="pt-2">
            <a href="<?php echo esc_url(home_url('/pendaftaran')); ?>" class="block w-full text-center bg-[#1252A3] text-white text-sm font-semibold py-2.5 rounded-full">
                Pendaftaran Pelatihan
            </a>
        </div>
    </div>
</header>