<?php
/**
 * Template Name: Homepage (Elementor)
 * Template Post Type: page
 *
 * Elementor-first homepage template. All content is managed via Elementor.
 * This file only provides fallback when Elementor is not active.
 *
 * @package Coin_Carriere
 */

get_header();

// Check if Elementor is handling the content
if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('single')) {
    // Elementor handles everything via Theme Builder
} elseif (class_exists('\Elementor\Plugin') && \Elementor\Plugin::$instance->db->is_built_with_elementor(get_the_ID())) {
    // Page built with Elementor - display content
    while (have_posts()) :
        the_post();
        the_content();
    endwhile;
} else {
    // Fallback message for when Elementor is not active or page not built with Elementor
    ?>
    <main class="cc-main">
        <section class="cc-hero" style="min-height: 60vh; display: flex; align-items: center; justify-content: center;">
            <div class="cc-hero-overlay"></div>
            <div class="cc-container" style="position: relative; z-index: 10; text-align: center;">
                <h1 style="color: white; margin-bottom: 1.5rem;">صفحة Elementor</h1>
                <p style="color: rgba(255,255,255,0.8); max-width: 500px; margin: 0 auto 2rem;">
                    هذه الصفحة مصممة للتحرير عبر Elementor. استخدم قوالب Elementor المضمنة لبناء صفحتك الرئيسية.
                </p>
                <?php if (current_user_can('edit_pages')) : ?>
                    <a href="<?php echo esc_url(admin_url('post.php?post=' . get_the_ID() . '&action=elementor')); ?>" class="cc-btn cc-btn-primary">
                        تحرير باستخدام Elementor
                    </a>
                <?php endif; ?>
            </div>
        </section>
        
        <section class="cc-section" style="text-align: center;">
            <div class="cc-container">
                <h2>كيفية استخدام هذا القالب</h2>
                <div style="max-width: 700px; margin: 2rem auto; text-align: right;">
                    <ol style="line-height: 2;">
                        <li>انتقل إلى <strong>Templates → Saved Templates</strong></li>
                        <li>انقر على <strong>Import Templates</strong></li>
                        <li>ارفع ملفات JSON من مجلد <code>/elementor-templates/</code></li>
                        <li>حرر هذه الصفحة باستخدام Elementor</li>
                        <li>أضف القوالب المستوردة إلى الصفحة</li>
                    </ol>
                </div>
                <h3>القوالب المتوفرة:</h3>
                <ul style="list-style: none; padding: 0; display: flex; flex-wrap: wrap; gap: 1rem; justify-content: center; margin-top: 1rem;">
                    <li class="cc-badge cc-badge-accent">Hero Section</li>
                    <li class="cc-badge cc-badge-accent">Video Section</li>
                    <li class="cc-badge cc-badge-accent">Why Section</li>
                    <li class="cc-badge cc-badge-accent">Problem Section</li>
                    <li class="cc-badge cc-badge-accent">Solution Section</li>
                    <li class="cc-badge cc-badge-accent">Process Section</li>
                    <li class="cc-badge cc-badge-accent">Contact Section</li>
                </ul>
            </div>
        </section>
    </main>
    <?php
}

get_footer();
