<?php
/**
 * Coin Carrière Theme Functions
 *
 * @package Coin_Carriere
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function coin_carriere_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('elementor');
    add_theme_support('header-footer-elementor');
    
    // Register menus
    register_nav_menus(array(
        'primary' => __('القائمة الرئيسية', 'coin-carriere'),
        'footer'  => __('قائمة التذييل', 'coin-carriere'),
    ));
}
add_action('after_setup_theme', 'coin_carriere_setup');

/**
 * Enqueue Scripts and Styles
 */
function coin_carriere_scripts() {
    // Google Fonts - Cairo & Tajawal
    wp_enqueue_style(
        'coin-carriere-fonts',
        'https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&family=Tajawal:wght@400;500;700&display=swap',
        array(),
        null
    );
    
    // Main stylesheet
    wp_enqueue_style(
        'coin-carriere-style',
        get_stylesheet_uri(),
        array('coin-carriere-fonts'),
        '1.0.0'
    );
    
    // Theme JavaScript
    wp_enqueue_script(
        'coin-carriere-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0.0',
        true
    );
    
    // Localize script for AJAX
    wp_localize_script('coin-carriere-main', 'coinCarriere', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('coin_carriere_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'coin_carriere_scripts');

/**
 * Elementor Support
 */
function coin_carriere_elementor_support() {
    // Add Elementor locations support
    if (did_action('elementor/loaded')) {
        add_theme_support('elementor');
    }
}
add_action('after_setup_theme', 'coin_carriere_elementor_support');

/**
 * Register Elementor Locations
 */
function coin_carriere_register_elementor_locations($elementor_theme_manager) {
    $elementor_theme_manager->register_all_core_location();
}
add_action('elementor/theme/register_locations', 'coin_carriere_register_elementor_locations');

/**
 * Customizer Settings
 */
function coin_carriere_customize_register($wp_customize) {
    
    // Hero Section
    $wp_customize->add_section('coin_carriere_hero', array(
        'title'    => __('قسم الهيرو', 'coin-carriere'),
        'priority' => 30,
    ));
    
    $wp_customize->add_setting('hero_badge_text', array(
        'default'           => 'خبراء التسويق السياحي',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('hero_badge_text', array(
        'label'   => __('نص الشارة', 'coin-carriere'),
        'section' => 'coin_carriere_hero',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('hero_title', array(
        'default'           => 'اجعل وكالتك السياحية الوجهة الأولى للمسافرين',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('hero_title', array(
        'label'   => __('العنوان الرئيسي', 'coin-carriere'),
        'section' => 'coin_carriere_hero',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('hero_subtitle', array(
        'default'           => 'نساعد وكالات السفر على جذب العملاء المثاليين وزيادة الحجوزات من خلال استراتيجيات تسويق رقمي متخصصة في قطاع السياحة.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('hero_subtitle', array(
        'label'   => __('النص الفرعي', 'coin-carriere'),
        'section' => 'coin_carriere_hero',
        'type'    => 'textarea',
    ));
    
    $wp_customize->add_setting('hero_cta_text', array(
        'default'           => 'احجز لقاءك المجاني',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'refresh',
    ));
    
    $wp_customize->add_control('hero_cta_text', array(
        'label'   => __('نص زر الإجراء', 'coin-carriere'),
        'section' => 'coin_carriere_hero',
        'type'    => 'text',
    ));
    
    // Stats Section
    $wp_customize->add_setting('stat_1_value', array(
        'default'           => '+150',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('stat_1_value', array(
        'label'   => __('إحصائية 1 - القيمة', 'coin-carriere'),
        'section' => 'coin_carriere_hero',
        'type'    => 'text',
    ));
    
    $wp_customize->add_setting('stat_1_label', array(
        'default'           => 'وكالة سفر نجحنا في تطويرها',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('stat_1_label', array(
        'label'   => __('إحصائية 1 - التسمية', 'coin-carriere'),
        'section' => 'coin_carriere_hero',
        'type'    => 'text',
    ));
    
    // Contact Section
    $wp_customize->add_section('coin_carriere_contact', array(
        'title'    => __('قسم التواصل', 'coin-carriere'),
        'priority' => 40,
    ));
    
    $wp_customize->add_setting('contact_email', array(
        'default'           => 'info@coincarriere.com',
        'sanitize_callback' => 'sanitize_email',
    ));
    
    $wp_customize->add_control('contact_email', array(
        'label'   => __('البريد الإلكتروني', 'coin-carriere'),
        'section' => 'coin_carriere_contact',
        'type'    => 'email',
    ));
    
    $wp_customize->add_setting('contact_phone', array(
        'default'           => '+966 50 123 4567',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('contact_phone', array(
        'label'   => __('رقم الهاتف', 'coin-carriere'),
        'section' => 'coin_carriere_contact',
        'type'    => 'text',
    ));
    
    // Footer Section
    $wp_customize->add_section('coin_carriere_footer', array(
        'title'    => __('التذييل', 'coin-carriere'),
        'priority' => 50,
    ));
    
    $wp_customize->add_setting('footer_copyright', array(
        'default'           => '© 2024 Coin Carrière. جميع الحقوق محفوظة.',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('footer_copyright', array(
        'label'   => __('نص حقوق النشر', 'coin-carriere'),
        'section' => 'coin_carriere_footer',
        'type'    => 'text',
    ));
}
add_action('customize_register', 'coin_carriere_customize_register');

/**
 * Handle Contact Form Submission
 */
function coin_carriere_handle_contact_form() {
    // Verify nonce
    if (!wp_verify_nonce($_POST['nonce'], 'coin_carriere_nonce')) {
        wp_send_json_error(array('message' => 'خطأ في التحقق'));
    }
    
    // Sanitize data
    $name    = sanitize_text_field($_POST['name']);
    $email   = sanitize_email($_POST['email']);
    $phone   = sanitize_text_field($_POST['phone']);
    $agency  = sanitize_text_field($_POST['agency']);
    $message = sanitize_textarea_field($_POST['message']);
    
    // Validate required fields
    if (empty($name) || empty($email) || empty($phone)) {
        wp_send_json_error(array('message' => 'يرجى ملء جميع الحقول المطلوبة'));
    }
    
    // Send email
    $to      = get_theme_mod('contact_email', get_option('admin_email'));
    $subject = 'طلب لقاء جديد من ' . $name;
    $body    = sprintf(
        "الاسم: %s\nالبريد الإلكتروني: %s\nالهاتف: %s\nالوكالة: %s\n\nالرسالة:\n%s",
        $name, $email, $phone, $agency, $message
    );
    $headers = array('Content-Type: text/plain; charset=UTF-8');
    
    $sent = wp_mail($to, $subject, $body, $headers);
    
    if ($sent) {
        wp_send_json_success(array('message' => 'تم إرسال طلبك بنجاح! سنتواصل معك قريباً.'));
    } else {
        wp_send_json_error(array('message' => 'حدث خطأ أثناء الإرسال. يرجى المحاولة مرة أخرى.'));
    }
}
add_action('wp_ajax_coin_carriere_contact', 'coin_carriere_handle_contact_form');
add_action('wp_ajax_nopriv_coin_carriere_contact', 'coin_carriere_handle_contact_form');

/**
 * ACF Fields Registration (if ACF is active)
 */
function coin_carriere_register_acf_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }
    
    // Hero Section Fields
    acf_add_local_field_group(array(
        'key'      => 'group_hero_section',
        'title'    => 'إعدادات الهيرو',
        'fields'   => array(
            array(
                'key'   => 'field_hero_badge',
                'label' => 'نص الشارة',
                'name'  => 'hero_badge',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_hero_title',
                'label' => 'العنوان الرئيسي',
                'name'  => 'hero_title',
                'type'  => 'text',
            ),
            array(
                'key'   => 'field_hero_subtitle',
                'label' => 'النص الفرعي',
                'name'  => 'hero_subtitle',
                'type'  => 'textarea',
            ),
            array(
                'key'   => 'field_hero_bg',
                'label' => 'صورة الخلفية',
                'name'  => 'hero_background',
                'type'  => 'image',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'page_template',
                    'operator' => '==',
                    'value'    => 'page-home.php',
                ),
            ),
        ),
    ));
    
    // Stats Fields
    acf_add_local_field_group(array(
        'key'    => 'group_stats',
        'title'  => 'الإحصائيات',
        'fields' => array(
            array(
                'key'        => 'field_stats_repeater',
                'label'      => 'الإحصائيات',
                'name'       => 'stats',
                'type'       => 'repeater',
                'sub_fields' => array(
                    array(
                        'key'   => 'field_stat_value',
                        'label' => 'القيمة',
                        'name'  => 'value',
                        'type'  => 'text',
                    ),
                    array(
                        'key'   => 'field_stat_label',
                        'label' => 'التسمية',
                        'name'  => 'label',
                        'type'  => 'text',
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param'    => 'page_template',
                    'operator' => '==',
                    'value'    => 'page-home.php',
                ),
            ),
        ),
    ));
}
add_action('acf/init', 'coin_carriere_register_acf_fields');

/**
 * Add body class for RTL
 */
function coin_carriere_body_class($classes) {
    $classes[] = 'rtl';
    $classes[] = 'coin-carriere-theme';
    return $classes;
}
add_filter('body_class', 'coin_carriere_body_class');

/**
 * Disable Gutenberg for homepage template
 */
function coin_carriere_disable_gutenberg($use_block_editor, $post) {
    if ($post && get_page_template_slug($post->ID) === 'page-home.php') {
        return false;
    }
    return $use_block_editor;
}
add_filter('use_block_editor_for_post', 'coin_carriere_disable_gutenberg', 10, 2);

/**
 * Helper function to get dynamic content
 */
function cc_get_content($key, $default = '') {
    // Try ACF first
    if (function_exists('get_field')) {
        $value = get_field($key);
        if ($value) return $value;
    }
    
    // Fall back to Customizer
    $customizer_value = get_theme_mod($key);
    if ($customizer_value) return $customizer_value;
    
    return $default;
}
