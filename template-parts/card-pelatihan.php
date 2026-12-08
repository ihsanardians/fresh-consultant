<?php
/**
 * Komponen Kartu Pelatihan (Reusable untuk Katalog & Rekomendasi)
 */
$post_id   = get_the_ID();
$title     =$args['title'] ?? get_the_title();
$permalink =$args['permalink'] ?? get_permalink();
$metode    = $args['metode'] ?? (get_post_meta($post_id, 'metode', true) ?: 'Online');
$lokasi    =$args['lokasi'] ?? (get_post_meta($post_id, 'lokasi', true) ?: 'KOTA Serang \vert{} Yogyakarta');$tanggal   = $args['tanggal'] ?? (get_post_meta($post_id, 'tanggal', true) ?: '10 September 2026');
$kategori  =$args['kategori'] ?? 'Sertifikasi';

$thumb_url =$args['thumb'] ?? (has_post_thumbnail() 
    ? get_the_post_thumbnail_url($post_id, 'medium') 
    : 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=400&q=80');
?>

<a href="<?php echo esc_url($permalink); ?>" 
   class="fc-card pelatihan-item group flex items-center gap-4 bg-white border border-slate-100 rounded-2xl p-3.5 shadow-xs"
   data-title="<?php echo esc_attr(strtolower($title)); ?>"
   data-metode="<?php echo esc_attr(strtolower($metode)); ?>"
   data-lokasi="<?php echo esc_attr(strtolower($lokasi)); ?>"
   data-kategori="<?php echo esc_attr(strtolower($kategori)); ?>">
    
    <!-- Thumbnail + Badge Metode -->
    <div class="relative w-24 h-24 sm:w-28 sm:h-24 rounded-xl overflow-hidden shrink-0 bg-slate-100">
        <img src="<?php echo esc_url($thumb_url); ?>" 
             alt="<?php echo esc_attr($title); ?>" 
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        <span class="absolute top-2 left-2 bg-[#1252A3] text-white text-[10px] font-semibold px-2.5 py-0.5 rounded-full shadow-xs">
            <?php echo esc_html($metode); ?>
        </span>
    </div>

    <!-- Konten Kartu -->
    <div class="flex-1 min-w-0">
        <h3 class="text-sm font-bold text-slate-800 group-hover:text-[#1252A3] transition line-clamp-2 leading-snug mb-1.5">
            <?php echo esc_html($title); ?>
        </h3>
        
        <p class="text-[11px] text-slate-500 truncate mb-1">
            <?php echo esc_html($lokasi); ?>
        </p>

        <div class="flex items-center gap-1.5 text-[11px] text-slate-500">
            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span><?php echo esc_html($tanggal); ?></span>
        </div>
    </div>
</a>