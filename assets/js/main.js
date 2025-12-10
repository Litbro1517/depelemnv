/**
 * Coin Carrière Theme JavaScript
 * Vanilla JS implementation (no React)
 * 
 * @package Coin_Carriere
 * @version 1.0.0
 */

(function() {
    'use strict';

    // DOM Ready
    document.addEventListener('DOMContentLoaded', function() {
        initMobileMenu();
        initSmoothScroll();
        initContactForm();
        initHeaderScroll();
        initAnimations();
    });

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const toggle = document.getElementById('mobile-menu-toggle');
        const menu = document.getElementById('mobile-menu');

        if (!toggle || !menu) return;

        toggle.addEventListener('click', function() {
            menu.classList.toggle('active');
            
            // Toggle icon
            const isOpen = menu.classList.contains('active');
            toggle.innerHTML = isOpen 
                ? `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>`
                : `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>`;
            
            toggle.setAttribute('aria-label', isOpen ? 'إغلاق القائمة' : 'فتح القائمة');
        });

        // Close menu when clicking links
        menu.querySelectorAll('a').forEach(function(link) {
            link.addEventListener('click', function() {
                menu.classList.remove('active');
                toggle.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>`;
            });
        });
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function(anchor) {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;

                const target = document.querySelector(targetId);
                if (!target) return;

                e.preventDefault();
                
                const headerHeight = document.querySelector('.cc-header')?.offsetHeight || 80;
                const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;

                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            });
        });
    }

    /**
     * Contact Form Handler
     */
    function initContactForm() {
        const form = document.getElementById('contact-form');
        if (!form) return;

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.textContent;
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.textContent = 'جاري الإرسال...';

            // Collect form data
            const formData = new FormData(form);
            formData.append('action', 'coin_carriere_contact');
            formData.append('nonce', typeof coinCarriere !== 'undefined' ? coinCarriere.nonce : '');

            // Send AJAX request
            fetch(typeof coinCarriere !== 'undefined' ? coinCarriere.ajaxUrl : '/wp-admin/admin-ajax.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin'
            })
            .then(function(response) {
                return response.json();
            })
            .then(function(data) {
                if (data.success) {
                    showToast(data.data.message, 'success');
                    form.reset();
                } else {
                    showToast(data.data.message || 'حدث خطأ. يرجى المحاولة مرة أخرى.', 'error');
                }
            })
            .catch(function(error) {
                console.error('Form submission error:', error);
                showToast('حدث خطأ في الاتصال. يرجى المحاولة مرة أخرى.', 'error');
            })
            .finally(function() {
                submitBtn.disabled = false;
                submitBtn.textContent = originalText;
            });
        });
    }

    /**
     * Toast Notification
     */
    function showToast(message, type) {
        // Remove existing toast
        const existingToast = document.querySelector('.cc-toast');
        if (existingToast) {
            existingToast.remove();
        }

        // Create toast element
        const toast = document.createElement('div');
        toast.className = 'cc-toast cc-toast-' + type;
        toast.innerHTML = `
            <span>${message}</span>
            <button class="cc-toast-close">&times;</button>
        `;

        // Add styles if not exists
        if (!document.getElementById('toast-styles')) {
            const style = document.createElement('style');
            style.id = 'toast-styles';
            style.textContent = `
                .cc-toast {
                    position: fixed;
                    bottom: 2rem;
                    right: 2rem;
                    padding: 1rem 1.5rem;
                    border-radius: 0.75rem;
                    display: flex;
                    align-items: center;
                    gap: 1rem;
                    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
                    z-index: 9999;
                    animation: slideIn 0.3s ease-out;
                    font-family: var(--font-body);
                }
                .cc-toast-success {
                    background: linear-gradient(135deg, hsl(68 99% 53%), hsl(67 97% 50%));
                    color: hsl(199 79% 19%);
                }
                .cc-toast-error {
                    background: hsl(0 84% 60%);
                    color: white;
                }
                .cc-toast-close {
                    background: none;
                    border: none;
                    font-size: 1.5rem;
                    cursor: pointer;
                    color: inherit;
                    opacity: 0.7;
                    line-height: 1;
                }
                .cc-toast-close:hover {
                    opacity: 1;
                }
                @keyframes slideIn {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
            `;
            document.head.appendChild(style);
        }

        document.body.appendChild(toast);

        // Close button
        toast.querySelector('.cc-toast-close').addEventListener('click', function() {
            toast.remove();
        });

        // Auto remove after 5 seconds
        setTimeout(function() {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 5000);
    }

    /**
     * Header Scroll Effect
     */
    function initHeaderScroll() {
        const header = document.querySelector('.cc-header');
        if (!header) return;

        let lastScroll = 0;

        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;

            if (currentScroll > 100) {
                header.style.boxShadow = '0 2px 20px rgba(0, 0, 0, 0.1)';
            } else {
                header.style.boxShadow = 'none';
            }

            lastScroll = currentScroll;
        }, { passive: true });
    }

    /**
     * Scroll Animations (Intersection Observer)
     */
    function initAnimations() {
        const animatedElements = document.querySelectorAll('.cc-card, .cc-stat-card, .cc-process-step, .cc-solution-card');
        
        if (!animatedElements.length) return;

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        animatedElements.forEach(function(el) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            observer.observe(el);
        });
    }

    /**
     * Video Play Button Handler
     */
    document.addEventListener('click', function(e) {
        if (e.target.closest('#play-video') || e.target.closest('.cc-play-button')) {
            // This would open a modal or embed video
            // For now, just show a placeholder alert
            alert('سيتم تشغيل الفيديو هنا. قم بتضمين رابط YouTube أو Vimeo.');
        }
    });

})();
