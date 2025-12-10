<!DOCTYPE html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
// Check if Elementor handles the header
if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('header')) :
?>
<header class="cc-header" id="masthead">
    <div class="cc-container">
        <div class="cc-header-inner">
            <!-- Logo -->
            <a href="<?php echo esc_url(home_url('/')); ?>" class="cc-logo">
                <div class="cc-logo-icon">CC</div>
                <span class="cc-logo-text"><?php bloginfo('name'); ?></span>
            </a>
            
            <!-- Desktop Navigation -->
            <nav class="cc-nav" role="navigation" aria-label="<?php esc_attr_e('القائمة الرئيسية', 'coin-carriere'); ?>">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'items_wrap'     => '%3$s',
                    'fallback_cb'    => function() {
                        echo '<a href="#">الرئيسية</a>';
                        echo '<a href="#video">الفيديو</a>';
                        echo '<a href="#why">لماذا نحن</a>';
                        echo '<a href="#contact">اتصل بنا</a>';
                    },
                ));
                ?>
            </nav>
            
            <!-- CTA Button -->
            <div class="cc-header-cta" style="display: none;">
                <a href="#contact" class="cc-btn cc-btn-accent">احجز لقاءك الآن</a>
            </div>
            
            <!-- Mobile Menu Toggle -->
            <button class="cc-menu-toggle" id="mobile-menu-toggle" aria-label="<?php esc_attr_e('فتح القائمة', 'coin-carriere'); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>
        </div>
        
        <!-- Mobile Navigation -->
        <nav class="cc-mobile-menu" id="mobile-menu">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'container'      => false,
                'items_wrap'     => '%3$s',
                'fallback_cb'    => function() {
                    echo '<a href="#">الرئيسية</a>';
                    echo '<a href="#video">الفيديو</a>';
                    echo '<a href="#why">لماذا نحن</a>';
                    echo '<a href="#contact">اتصل بنا</a>';
                },
            ));
            ?>
            <a href="#contact" class="cc-btn cc-btn-accent" style="width: 100%; margin-top: 1rem;">احجز لقاءك الآن</a>
        </nav>
    </div>
</header>
<?php endif; ?>

<main id="main-content">
