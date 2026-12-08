<?php
get_header(); 
?>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 min-h-[60vh]">
    <?php if (have_posts()) : ?>
        <div class="space-y-8">
            <?php while (have_posts()) : the_post(); ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white border border-slate-100 rounded-2xl p-6 shadow-xs'); ?>>
                    <h1 class="text-2xl font-bold text-slate-800 mb-4"><?php the_title(); ?></h1>
                    <div class="prose max-w-none text-slate-600">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php else : ?>
        <div class="text-center py-12">
            <h2 class="text-xl font-bold text-slate-800">Halaman tidak ditemukan</h2>
            <p class="text-sm text-slate-500 mt-2">Silakan kembali ke beranda untuk melihat katalog pelatihan.</p>
        </div>
    <?php endif; ?>
</main>

<?php get_footer(); ?>