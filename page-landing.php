<?php
/**
 * Template Name: Landing Page
 * 
 * The landing page template - main homepage with all sections
 *
 * @package Coin_Carriere
 */

get_header();

// Get customizer values
$hero_bg = cc_get_mod('hero_bg_image', get_template_directory_uri() . '/assets/images/hero-bg.jpg');
?>

<main class="cc-main">

    <!-- ========== HERO SECTION ========== -->
    <section class="cc-hero">
        <div class="cc-hero-bg" style="background-image: url('<?php echo esc_url($hero_bg); ?>');"></div>
        <div class="cc-hero-overlay"></div>
        
        <div class="cc-container">
            <div class="cc-hero-content animate-fade-in">
                <!-- Badge -->
                <div class="cc-hero-badge">
                    <div class="cc-hero-badge-dot"></div>
                    <span><?php echo esc_html(cc_get_mod('hero_badge_text', 'أسبوع التوظيف لخبراء الميديا')); ?></span>
                </div>

                <!-- Main Heading -->
                <h1>
                    <?php echo esc_html(cc_get_mod('hero_title_line1', 'الحدث المرجعي')); ?>
                    <span><?php echo esc_html(cc_get_mod('hero_title_year', '2026')); ?></span>
                    <br>
                    <?php echo esc_html(cc_get_mod('hero_title_line2', 'للمحترفين والخبراء في مجال الإعلام')); ?>
                </h1>

                <!-- Subtitle -->
                <p class="cc-hero-subtitle">
                    <?php echo wp_kses_post(cc_get_mod('hero_subtitle', 'احصل على استشارة مهنية مع خبير معتمد لتحسين أداء حملاتك الإعلانية وتقليل تكلفة الاكتساب وزيادة العائد على الاستثمار لوكالتك السياحية.')); ?>
                </p>

                <!-- CTA Buttons -->
                <div class="cc-hero-buttons">
                    <a href="#contact" class="btn btn-hero">
                        <?php echo esc_html(cc_get_mod('hero_cta_text', 'احجز لقاءك الآن')); ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
                    </a>
                    <a href="#video" class="btn btn-hero-outline">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                        <?php echo esc_html(cc_get_mod('hero_cta_secondary_text', 'شاهد الفيديو التوضيحي')); ?>
                    </a>
                </div>

                <!-- Stats Grid -->
                <div class="cc-hero-stats">
                    <div class="cc-stat-card">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                        <div class="cc-stat-value"><?php echo esc_html(cc_get_mod('stat1_value', 'الموعد')); ?></div>
                        <div class="cc-stat-label"><?php echo esc_html(cc_get_mod('stat1_label', '26 يناير - 2 فبراير 2026')); ?></div>
                    </div>
                    <div class="cc-stat-card">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <div class="cc-stat-value"><?php echo esc_html(cc_get_mod('stat2_value', '+500')); ?></div>
                        <div class="cc-stat-label"><?php echo esc_html(cc_get_mod('stat2_label', 'مشارك متوقع')); ?></div>
                    </div>
                    <div class="cc-stat-card">
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                        <div class="cc-stat-value"><?php echo esc_html(cc_get_mod('stat3_value', '+50')); ?></div>
                        <div class="cc-stat-label"><?php echo esc_html(cc_get_mod('stat3_label', 'خبير معتمد')); ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="cc-scroll-indicator">
            <div class="cc-scroll-indicator-inner">
                <div class="cc-scroll-indicator-dot"></div>
            </div>
        </div>
    </section>

    <!-- ========== VIDEO SECTION ========== -->
    <section id="video" class="cc-section cc-video-section">
        <div class="cc-container">
            <div class="cc-section-header">
                <h2><?php echo esc_html(cc_get_mod('video_title', 'ما الذي ستحصل عليه خلال هذا اللقاء؟')); ?></h2>
                <p><?php echo wp_kses_post(cc_get_mod('video_description', 'شاهد هذا الفيديو القصير لتتعرف على كيفية تحسين أداء حملاتك الإعلانية وزيادة عائد الاستثمار لوكالتك السياحية.')); ?></p>
            </div>

            <div class="cc-video-wrapper">
                <div class="cc-video-placeholder" id="video-placeholder">
                    <div class="cc-play-button">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                    </div>
                    <div class="cc-video-info">
                        <p><?php echo esc_html(cc_get_mod('video_duration', 'فيديو توضيحي - 3 دقائق')); ?></p>
                    </div>
                </div>
                <p class="cc-video-note">* المكان مخصص لإضافة فيديو توضيحي يشرح تفاصيل اللقاء والفوائد المتوقعة</p>
            </div>
        </div>
    </section>

    <!-- ========== WHY SECTION ========== -->
    <section id="why" class="cc-section cc-why-section">
        <div class="cc-container">
            <div class="cc-section-header">
                <span class="cc-badge cc-badge-accent"><?php echo esc_html(cc_get_mod('why_badge', 'التحديات')); ?></span>
                <h2><?php echo esc_html(cc_get_mod('why_title', 'لماذا تحتاج وكالتك إلى هذا اللقاء؟')); ?></h2>
                <p><?php echo wp_kses_post(cc_get_mod('why_description', 'قطاع السياحة يواجه تحديات متعددة في التسويق الرقمي. تعرف على المشاكل الأساسية التي نساعدك في حلها.')); ?></p>
            </div>

            <div class="cc-cards-grid">
                <!-- Card 1 -->
                <div class="cc-card">
                    <div class="cc-card-content">
                        <div class="cc-icon-container">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 7V4a1 1 0 0 0-1-1H5a2 2 0 0 0 0 4h15a1 1 0 0 1 1 1v4h-3a2 2 0 0 0 0 4h3a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1"/><path d="M3 5v14a2 2 0 0 0 2 2h15a1 1 0 0 0 1-1v-4"/></svg>
                        </div>
                        <h3><?php echo esc_html(cc_get_mod('why_card1_title', 'ضياع الميزانيات')); ?></h3>
                        <p><?php echo wp_kses_post(cc_get_mod('why_card1_description', 'إنفاق كبير على الإعلانات دون الحصول على نتائج ملموسة')); ?></p>
                        <div class="cc-card-stat">
                            <div class="cc-card-stat-value"><?php echo esc_html(cc_get_mod('why_card1_stat', '+47%')); ?></div>
                            <p class="cc-card-stat-label"><?php echo esc_html(cc_get_mod('why_card1_stat_label', 'ارتفاع تكاليف الإعلانات الرقمية')); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="cc-card">
                    <div class="cc-card-content">
                        <div class="cc-icon-container">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                        </div>
                        <h3><?php echo esc_html(cc_get_mod('why_card2_title', 'غياب الاستراتيجية')); ?></h3>
                        <p><?php echo wp_kses_post(cc_get_mod('why_card2_description', 'نقص التخطيط المنهجي يؤدي إلى حملات عشوائية وغير مستهدفة')); ?></p>
                        <div class="cc-card-stat">
                            <div class="cc-card-stat-value"><?php echo esc_html(cc_get_mod('why_card2_stat', '-38%')); ?></div>
                            <p class="cc-card-stat-label"><?php echo esc_html(cc_get_mod('why_card2_stat_label', 'انخفاض معدلات التحويل للحملات غير المستهدفة')); ?></p>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="cc-card">
                    <div class="cc-card-content">
                        <div class="cc-icon-container">
                            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                        </div>
                        <h3><?php echo esc_html(cc_get_mod('why_card3_title', 'تغيّر سلوك المسافرين')); ?></h3>
                        <p><?php echo wp_kses_post(cc_get_mod('why_card3_description', 'احتياجات وتوقعات المسافرين في تطور مستمر تتطلب استراتيجيات جديدة')); ?></p>
                        <div class="cc-card-stat">
                            <div class="cc-card-stat-value"><?php echo esc_html(cc_get_mod('why_card3_stat', '72%')); ?></div>
                            <p class="cc-card-stat-label"><?php echo esc_html(cc_get_mod('why_card3_stat_label', 'من الوكالات لا تقيس العائد على الاستثمار بدقة')); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== PROBLEM SECTION ========== -->
    <section class="cc-section cc-problem-section">
        <div class="cc-container">
            <div class="cc-section-header">
                <span class="cc-badge cc-badge-destructive">المشكلة</span>
                <h2>التحديات الحقيقية التي تواجه وكالات التسويق السياحي</h2>
                <p>نفهم تمامًا الصعوبات التي تمر بها وكالتك في عالم التسويق الرقمي المتغير باستمرار.</p>
            </div>

            <div class="cc-problem-grid">
                <!-- Problem 1 -->
                <div class="cc-problem-card">
                    <div class="cc-problem-card-inner">
                        <div class="cc-problem-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" x2="12" y1="2" y2="22"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        </div>
                        <div class="cc-problem-content">
                            <h3>صعوبة التحكم في تكلفة الاكتساب</h3>
                            <p>ارتفاع تكاليف الإعلانات الرقمية والمنافسة الشديدة على الكلمات المفتاحية المهمة</p>
                            <div class="cc-problem-stat">
                                <span class="cc-problem-stat-value">+47%</span>
                                <span class="cc-problem-stat-label">ارتفاع تكاليف الإعلانات الرقمية خلال السنتين الماضيتين</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Problem 2 -->
                <div class="cc-problem-card">
                    <div class="cc-problem-card-inner">
                        <div class="cc-problem-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                        </div>
                        <div class="cc-problem-content">
                            <h3>ضعف أداء الحملات الإعلانية</h3>
                            <p>انخفاض معدلات التحويل وصعوبة الوصول إلى الجمهور المستهدف المناسب</p>
                            <div class="cc-problem-stat">
                                <span class="cc-problem-stat-value">-38%</span>
                                <span class="cc-problem-stat-label">متوسط انخفاض معدلات التحويل للحملات غير المستهدفة</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Problem 3 -->
                <div class="cc-problem-card">
                    <div class="cc-problem-card-inner">
                        <div class="cc-problem-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.21 15.89A10 10 0 1 1 8 2.83"/><path d="M22 12A10 10 0 0 0 12 2v10z"/></svg>
                        </div>
                        <div class="cc-problem-content">
                            <h3>غياب تحليل دقيق للنتائج</h3>
                            <p>نقص البيانات والتحليلات الدقيقة لاتخاذ قرارات تسويقية مستنيرة</p>
                            <div class="cc-problem-stat">
                                <span class="cc-problem-stat-value">72%</span>
                                <span class="cc-problem-stat-label">من وكالات السياحة لا تقيس العائد على الاستثمار بدقة</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Problem 4 -->
                <div class="cc-problem-card">
                    <div class="cc-problem-card-inner">
                        <div class="cc-problem-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        </div>
                        <div class="cc-problem-content">
                            <h3>الاعتماد على تجارب غير احترافية</h3>
                            <p>استخدام أساليب قديمة أو غير فعّالة لا تتوافق مع متطلبات السوق الحالية</p>
                            <div class="cc-problem-stat">
                                <span class="cc-problem-stat-value">63%</span>
                                <span class="cc-problem-stat-label">من الوكالات تستخدم استراتيجيات لم تُحدّث منذ أكثر من 3 سنوات</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== SOLUTION SECTION ========== -->
    <section class="cc-section cc-solution-section">
        <div class="cc-solution-bg"></div>
        <div class="cc-container">
            <div class="cc-section-header">
                <span class="cc-badge cc-badge-white">الحل</span>
                <h2>لقاء مهني مع خبير معتمد لتحسين أداء حملاتك فورًا</h2>
                <p>خلال هذا اللقاء، ستحصل وكالتك على استشارة شاملة ومخصصة لتحسين حملاتك الإعلانية.</p>
            </div>

            <div class="cc-solution-grid">
                <!-- Solution 1 -->
                <div class="cc-solution-card">
                    <div class="cc-solution-card-inner">
                        <div class="cc-solution-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        </div>
                        <div class="cc-solution-content">
                            <h3>تحليل أولي للحملات</h3>
                            <p>فهم نقاط القوة والضعف في استراتيجياتك الحالية وتحديد فرص التحسين الفوري</p>
                            <div class="cc-solution-stat">
                                <span class="cc-solution-stat-value">+45%</span>
                                <span class="cc-solution-stat-label">تحسين الأداء بعد التحليل الأولي</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Solution 2 -->
                <div class="cc-solution-card">
                    <div class="cc-solution-card-inner">
                        <div class="cc-solution-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                        </div>
                        <div class="cc-solution-content">
                            <h3>خطة تحسين مخصّصة</h3>
                            <p>استراتيجيات مصممة خصيصًا لتحديات وفرص قطاع السياحة الحالية</p>
                            <div class="cc-solution-stat">
                                <span class="cc-solution-stat-value">+60%</span>
                                <span class="cc-solution-stat-label">زيادة العائد على الاستثمار</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Solution 3 -->
                <div class="cc-solution-card">
                    <div class="cc-solution-card-inner">
                        <div class="cc-solution-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 7 13.5 15.5 8.5 10.5 2 17"/><polyline points="16 7 22 7 22 13"/></svg>
                        </div>
                        <div class="cc-solution-content">
                            <h3>نصائح عملية</h3>
                            <p>تقنيات مجربة ومختبرة لزيادة معدلات التحويل وتحسين العائد على الاستثمار</p>
                            <div class="cc-solution-stat">
                                <span class="cc-solution-stat-value">-35%</span>
                                <span class="cc-solution-stat-label">تخفيض تكلفة اكتساب العميل</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Solution 4 -->
                <div class="cc-solution-card">
                    <div class="cc-solution-card-inner">
                        <div class="cc-solution-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/></svg>
                        </div>
                        <div class="cc-solution-content">
                            <h3>تعاون مستمر</h3>
                            <p>فرصة للاستفادة من دعم مستمر لتنفيذ الاستراتيجيات وتحقيق النتائج المرجوة</p>
                            <div class="cc-solution-stat">
                                <span class="cc-solution-stat-value">90%</span>
                                <span class="cc-solution-stat-label">من العملاء يحققون أهدافهم خلال 3 أشهر</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== PROCESS SECTION ========== -->
    <section class="cc-section cc-process-section">
        <div class="cc-container">
            <div class="cc-section-header">
                <span class="cc-badge cc-badge-secondary">الخطوات</span>
                <h2>كيف تتم العملية؟</h2>
                <p>خمس خطوات بسيطة تفصلك عن تحسين أداء حملاتك الإعلانية وزيادة العائد على الاستثمار.</p>
            </div>

            <div class="cc-process-wrapper">
                <div class="cc-process-line"></div>
                <div class="cc-process-grid">
                    <!-- Step 1 -->
                    <div class="cc-process-step">
                        <div class="cc-process-circle">
                            <span class="cc-process-circle-label">خطوة</span>
                            <span class="cc-process-circle-number">1</span>
                            <div class="cc-process-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7.5L14.5 2z"/><polyline points="14 2 14 8 20 8"/></svg>
                            </div>
                        </div>
                        <h3>تعبئة النموذج</h3>
                        <p>أكمل معلوماتك في نموذج التسجيل البسيط</p>
                        <span class="cc-process-timing">دقيقتان</span>
                    </div>

                    <!-- Step 2 -->
                    <div class="cc-process-step">
                        <div class="cc-process-circle">
                            <span class="cc-process-circle-label">خطوة</span>
                            <span class="cc-process-circle-number">2</span>
                            <div class="cc-process-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </div>
                        </div>
                        <h3>التواصل من الفريق</h3>
                        <p>سيتواصل معك فريقنا للتأكد من المعلومات</p>
                        <span class="cc-process-timing">24 ساعة</span>
                    </div>

                    <!-- Step 3 -->
                    <div class="cc-process-step">
                        <div class="cc-process-circle">
                            <span class="cc-process-circle-label">خطوة</span>
                            <span class="cc-process-circle-number">3</span>
                            <div class="cc-process-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="m9 16 2 2 4-4"/></svg>
                            </div>
                        </div>
                        <h3>تحديد الموعد</h3>
                        <p>اختر الموعد المناسب عبر منصة Coin Carrière</p>
                        <span class="cc-process-timing">3 أيام</span>
                    </div>

                    <!-- Step 4 -->
                    <div class="cc-process-step">
                        <div class="cc-process-circle">
                            <span class="cc-process-circle-label">خطوة</span>
                            <span class="cc-process-circle-number">4</span>
                            <div class="cc-process-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m22 8-6 4 6 4V8Z"/><rect width="14" height="12" x="2" y="6" rx="2" ry="2"/></svg>
                            </div>
                        </div>
                        <h3>إجراء اللقاء</h3>
                        <p>لقاء مباشر مع الخبير لمناقشة وتحليل حملاتك</p>
                        <span class="cc-process-timing">45-60 دقيقة</span>
                    </div>

                    <!-- Step 5 -->
                    <div class="cc-process-step">
                        <div class="cc-process-circle">
                            <span class="cc-process-circle-label">خطوة</span>
                            <span class="cc-process-circle-number">5</span>
                            <div class="cc-process-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="8" height="4" x="8" y="2" rx="1" ry="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4"/><path d="M12 16h4"/><path d="M8 11h.01"/><path d="M8 16h.01"/></svg>
                            </div>
                        </div>
                        <h3>استلام التوصيات</h3>
                        <p>احصل على خطة مفصلة لتحسين حملاتك</p>
                        <span class="cc-process-timing">48 ساعة</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ========== CONTACT SECTION ========== -->
    <section id="contact" class="cc-section cc-contact-section">
        <div class="cc-contact-bg"></div>
        <div class="cc-container">
            <div class="cc-contact-grid">
                <!-- Left Content -->
                <div class="cc-contact-content">
                    <span class="cc-badge cc-badge-white"><?php echo esc_html(cc_get_mod('contact_badge', 'احجز موعدك')); ?></span>
                    <h2><?php echo esc_html(cc_get_mod('contact_title', 'احجز لقاءك مع خبير معتمد الآن')); ?></h2>
                    <p><?php echo wp_kses_post(cc_get_mod('contact_description', 'املأ النموذج وسيتواصل معك فريقنا لتحديد الموعد المناسب لك. الأماكن محدودة، احجز مكانك اليوم.')); ?></p>

                    <ul class="cc-contact-benefits">
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            <span><?php echo esc_html(cc_get_mod('contact_benefit1', 'تحليل شامل لحملاتك الحالية')); ?></span>
                        </li>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            <span><?php echo esc_html(cc_get_mod('contact_benefit2', 'خطة تحسين مخصصة لوكالتك')); ?></span>
                        </li>
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            <span><?php echo esc_html(cc_get_mod('contact_benefit3', 'نصائح عملية من خبراء معتمدين')); ?></span>
                        </li>
                    </ul>

                    <div class="cc-contact-response">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>سيتم التواصل معك في غضون <strong>24 ساعة</strong> لتأكيد الموعد</span>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="cc-contact-form">
                    <form id="contact-form">
                        <div class="cc-form-group">
                            <label for="name">الاسم الكامل *</label>
                            <input type="text" id="name" name="name" class="cc-form-input" placeholder="أدخل اسمك الكامل" required>
                        </div>

                        <div class="cc-form-group">
                            <label for="email">البريد الإلكتروني *</label>
                            <input type="email" id="email" name="email" class="cc-form-input" placeholder="example@agency.com" required dir="ltr">
                        </div>

                        <div class="cc-form-group">
                            <label for="phone">رقم الهاتف *</label>
                            <input type="tel" id="phone" name="phone" class="cc-form-input" placeholder="+212 600 000 000" required dir="ltr">
                        </div>

                        <div class="cc-form-row">
                            <div class="cc-form-group">
                                <label for="agency">اسم الوكالة *</label>
                                <input type="text" id="agency" name="agency" class="cc-form-input" placeholder="اسم وكالتك" required>
                            </div>
                            <div class="cc-form-group">
                                <label for="website">موقع الويب *</label>
                                <input type="url" id="website" name="website" class="cc-form-input" placeholder="www.agency.com" required dir="ltr">
                            </div>
                        </div>

                        <div class="cc-form-group">
                            <label for="message">الموضوع (اختياري)</label>
                            <textarea id="message" name="message" class="cc-form-textarea" placeholder="أخبرنا المزيد عن احتياجاتك..." rows="4"></textarea>
                        </div>

                        <button type="submit" class="btn btn-hero cc-form-submit" id="submit-btn">
                            <?php echo esc_html(cc_get_mod('hero_cta_text', 'احجز لقاءك الآن')); ?>
                        </button>

                        <p class="cc-form-privacy">
                            بالضغط على "احجز لقاءك الآن" أنت توافق على
                            <a href="#">سياسة الخصوصية</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </section>

</main>

<?php
get_footer();
