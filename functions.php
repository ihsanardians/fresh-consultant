<?php
if (!defined('ABSPATH')) exit;

/**
 * 1. Enqueue Styles & Scripts
 */
function fc_enqueue_assets() {
    // Google Fonts: Plus Jakarta Sans
    wp_enqueue_style('fc-google-fonts', 'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap', array(), null);
    
    // Tailwind CSS CDN (Memudahkan reviewer menjalankan tema langsung tanpa npm build)
    wp_enqueue_script('tailwindcss', 'https://cdn.tailwindcss.com', array(), '3.4.1', false);
    
    // Custom CSS & Theme Style
    wp_enqueue_style('fc-style', get_stylesheet_uri(), array(), '1.0.0');
    wp_enqueue_style('fc-custom', get_template_directory_uri() . '/assets/css/custom.css', array(), '1.0.0');

    // Main JS + Localize AJAX URL & Nonce untuk keamanan
    wp_enqueue_script('fc-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0.0', true);
    wp_localize_script('fc-main-js', 'fc_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('fc_form_nonce')
    ));
}
add_action('wp_enqueue_scripts', 'fc_enqueue_assets');

/**
 * 2. Setup Theme Supports & Navigation Menus
 */
function fc_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    register_nav_menus(array(
        'primary_menu' => __('Primary Menu', 'fresh-blue'),
        'footer_menu'  => __('Footer Navigasi', 'fresh-blue'),
    ));
}
add_action('after_setup_theme', 'fc_theme_setup');

/**
 * 3. Register Custom Post Types (Pelatihan & Data Pendaftaran)
 */
function fc_register_cpts() {
    // CPT Pelatihan
    register_post_type('pelatihan', array(
        'labels' => array(
            'name'          => 'Pelatihan',
            'singular_name' => 'Pelatihan',
            'add_new_item'  => 'Tambah Pelatihan Baru',
            'edit_item'     => 'Edit Pelatihan',
        ),
        'public'       => true,
        'has_archive'  => true,
        'menu_icon'    => 'dashicons-welcome-learn-more',
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'),
        'rewrite'      => array('slug' => 'pelatihan'),
    ));

    // Taxonomy: Jenis Sertifikasi (Sertifikasi / Non Sertifikasi)
    register_taxonomy('jenis_pelatihan', 'pelatihan', array(
        'labels' => array(
            'name'          => 'Jenis Pelatihan',
            'singular_name' => 'Jenis Pelatihan',
        ),
        'hierarchical' => true,
        'public'       => true,
    ));

    // CPT Pendaftaran (Menyimpan hasil submit form ke Database WP Admin)
    register_post_type('pendaftaran', array(
        'labels' => array(
            'name'          => 'Data Pendaftaran',
            'singular_name' => 'Pendaftaran',
        ),
        'public'       => false,
        'show_ui'      => true,
        'menu_icon'    => 'dashicons-clipboard',
        'supports'     => array('title', 'custom-fields'),
    ));
}
add_action('init', 'fc_register_cpts');

/**
 * 4. AJAX Handler untuk Form Pendaftaran (Single Page & Multi-Step Form)
 */
function fc_handle_pendaftaran_ajax() {
    check_ajax_referer('fc_form_nonce', 'nonce');

    $form_type       = sanitize_text_field($_POST['form_type'] ?? 'single');
    $judul_pelatihan = sanitize_text_field($_POST['judul_pelatihan'] ?? '');
    $nama_perusahaan = sanitize_text_field($_POST['nama_perusahaan'] ?? '');
    $jumlah_peserta  = intval($_POST['jumlah_peserta'] ?? 1);
    $nama_pic        = sanitize_text_field($_POST['nama_pic'] ?? '');
    $email           = sanitize_email($_POST['email'] ?? '');
    $no_hp           = sanitize_text_field($_POST['no_hp'] ?? '');
    $catatan         = sanitize_textarea_field($_POST['catatan'] ?? '');

    // Server-side Validation
    if (empty($nama_perusahaan) || empty($email) || !is_email($email)) {
        wp_send_json_error(array(
            'message' => 'Validasi gagal: Pastikan Nama Perusahaan dan format Email sudah benar.'
        ));
    }

    // Simpan ke CPT Pendaftaran
    $post_title = sprintf('[%s] %s - %s', strtoupper($form_type), $nama_perusahaan, $judul_pelatihan ?: 'Custom Training');
    $post_id = wp_insert_post(array(
        'post_type'   => 'pendaftaran',
        'post_title'  => $post_title,
        'post_status' => 'publish',
    ));

    if (is_wp_error($post_id)) {
        wp_send_json_error(array('message' => 'Terjadi kesalahan server saat menyimpan data.'));
    }

    // Simpan detail meta field
    update_post_meta($post_id, 'judul_pelatihan', $judul_pelatihan);
    update_post_meta($post_id, 'nama_perusahaan', $nama_perusahaan);
    update_post_meta($post_id, 'jumlah_peserta', $jumlah_peserta);
    update_post_meta($post_id, 'nama_pic', $nama_pic);
    update_post_meta($post_id, 'email', $email);
    update_post_meta($post_id, 'no_hp', $no_hp);
    update_post_meta($post_id, 'catatan', $catatan);

    wp_send_json_success(array(
        'message' => 'Pendaftaran berhasil dikirim! Tim Fresh Consultant akan segera menghubungi Anda.',
        'id'      => $post_id
    ));
}
add_action('wp_ajax_fc_submit_pendaftaran', 'fc_handle_pendaftaran_ajax');
add_action('wp_ajax_nopriv_fc_submit_pendaftaran', 'fc_handle_pendaftaran_ajax');

/**
 * 5. Custom Meta Box di WP Admin untuk melihat detail Data Pendaftaran dengan rapi
 */
function fc_add_pendaftaran_metabox() {
    add_meta_box(
        'fc_pendaftaran_detail',
        'Rincian Data Pendaftar',
        'fc_render_pendaftaran_metabox',
        'pendaftaran',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'fc_add_pendaftaran_metabox');

function fc_render_pendaftaran_metabox($post) {
    $fields = array(
        'Judul Pelatihan' => get_post_meta($post->ID, 'judul_pelatihan', true),
        'Nama Perusahaan' => get_post_meta($post->ID, 'nama_perusahaan', true),
        'Jumlah Peserta'  => get_post_meta($post->ID, 'jumlah_peserta', true),
        'Nama PIC'        => get_post_meta($post->ID, 'nama_pic', true),
        'Email'           => get_post_meta($post->ID, 'email', true),
        'No. WhatsApp/HP' => get_post_meta($post->ID, 'no_hp', true),
        'Catatan'         => get_post_meta($post->ID, 'catatan', true),
    );

    echo '<table class="widefat striped" style="margin-top:8px;"><tbody>';
    foreach ($fields as $label => $value) {
        echo '<tr>';
        echo '<th style="width:200px; font-weight:600;">' . esc_html($label) . '</th>';
        echo '<td>' . esc_html($value ?: '-') . '</td>';
        echo '</tr>';
    }
    echo '</tbody></table>';
}