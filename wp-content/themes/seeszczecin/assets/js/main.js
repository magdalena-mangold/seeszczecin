/**
 * SeeSzczecin Theme - Main JavaScript
 *
 * @package SeeSzczecin
 * @since 1.0.0
 */

(function() {
    'use strict';

    /**
     * DOM Ready
     */
    document.addEventListener('DOMContentLoaded', function() {
        initMobileNav();
        initFaqAccordion();
        initSmoothScroll();
        initStickyHeader();
    });

    /**
     * Mobile Navigation
     */
    function initMobileNav() {
        const menuToggle = document.getElementById('menu-toggle');
        const nav = document.getElementById('site-nav');
        
        if (!menuToggle || !nav) return;

        menuToggle.addEventListener('click', function() {
            const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
            
            menuToggle.setAttribute('aria-expanded', !isOpen);
            nav.classList.toggle('is-open');
            document.body.classList.toggle('menu-open');
            
            // Update aria-label
            const strings = window.seeszczecin?.strings || {};
            menuToggle.setAttribute('aria-label', isOpen 
                ? (strings.menuOpen || 'Otwórz menu') 
                : (strings.menuClose || 'Zamknij menu')
            );
        });

        // Close menu on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && nav.classList.contains('is-open')) {
                menuToggle.click();
                menuToggle.focus();
            }
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (nav.classList.contains('is-open') && 
                !nav.contains(e.target) && 
                !menuToggle.contains(e.target)) {
                menuToggle.click();
            }
        });

        // Handle focus trap in mobile menu
        nav.addEventListener('keydown', function(e) {
            if (!nav.classList.contains('is-open')) return;
            
            if (e.key === 'Tab') {
                const focusableElements = nav.querySelectorAll(
                    'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
                );
                
                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];

                if (e.shiftKey && document.activeElement === firstElement) {
                    e.preventDefault();
                    menuToggle.focus();
                } else if (!e.shiftKey && document.activeElement === lastElement) {
                    e.preventDefault();
                    menuToggle.focus();
                }
            }
        });
    }

    /**
     * FAQ Accordion
     */
    function initFaqAccordion() {
        const faqItems = document.querySelectorAll('.faq-item');
        
        if (!faqItems.length) return;

        faqItems.forEach(function(item) {
            const button = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');
            
            if (!button || !answer) return;

            // Generate unique ID for answer
            const answerId = 'faq-answer-' + Math.random().toString(36).substr(2, 9);
            answer.id = answerId;
            button.setAttribute('aria-controls', answerId);

            button.addEventListener('click', function() {
                const isOpen = item.classList.contains('is-open');
                
                // Close all other items (optional - for accordion behavior)
                // faqItems.forEach(function(otherItem) {
                //     otherItem.classList.remove('is-open');
                //     otherItem.querySelector('.faq-question').setAttribute('aria-expanded', 'false');
                // });

                // Toggle current item
                item.classList.toggle('is-open');
                button.setAttribute('aria-expanded', !isOpen);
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
                
                if (target) {
                    e.preventDefault();
                    
                    const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 20;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });

                    // Update URL without jumping
                    if (history.pushState) {
                        history.pushState(null, null, targetId);
                    }

                    // Set focus to target for accessibility
                    target.setAttribute('tabindex', '-1');
                    target.focus();
                }
            });
        });
    }

    /**
     * Sticky Header Enhancement
     */
    function initStickyHeader() {
        const header = document.getElementById('site-header');
        
        if (!header) return;

        let lastScrollY = window.scrollY;
        let ticking = false;

        function updateHeader() {
            const currentScrollY = window.scrollY;
            
            if (currentScrollY > 100) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }

            // Optional: Hide header on scroll down, show on scroll up
            // if (currentScrollY > lastScrollY && currentScrollY > 200) {
            //     header.classList.add('is-hidden');
            // } else {
            //     header.classList.remove('is-hidden');
            // }

            lastScrollY = currentScrollY;
            ticking = false;
        }

        window.addEventListener('scroll', function() {
            if (!ticking) {
                window.requestAnimationFrame(updateHeader);
                ticking = true;
            }
        });
    }

    /**
     * Lazy Load Images (native fallback)
     */
    function initLazyLoad() {
        // Check for native lazy loading support
        if ('loading' in HTMLImageElement.prototype) {
            // Browser supports native lazy loading
            document.querySelectorAll('img[loading="lazy"]').forEach(function(img) {
                img.src = img.dataset.src || img.src;
            });
        } else {
            // Fallback for older browsers - simple IntersectionObserver
            if ('IntersectionObserver' in window) {
                const imageObserver = new IntersectionObserver(function(entries) {
                    entries.forEach(function(entry) {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src || img.src;
                            img.classList.add('loaded');
                            imageObserver.unobserve(img);
                        }
                    });
                });

                document.querySelectorAll('img[data-src]').forEach(function(img) {
                    imageObserver.observe(img);
                });
            }
        }
    }

    /**
     * Form Validation Enhancement
     */
    function initFormValidation() {
        const forms = document.querySelectorAll('.contact-form');
        
        forms.forEach(function(form) {
            form.addEventListener('submit', function(e) {
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(function(field) {
                    // Remove previous error state
                    field.classList.remove('has-error');
                    
                    if (!field.value.trim()) {
                        isValid = false;
                        field.classList.add('has-error');
                    }

                    // Email validation
                    if (field.type === 'email' && field.value) {
                        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!emailRegex.test(field.value)) {
                            isValid = false;
                            field.classList.add('has-error');
                        }
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    // Focus first invalid field
                    const firstError = form.querySelector('.has-error');
                    if (firstError) {
                        firstError.focus();
                    }
                }
            });
        });
    }

    /**
     * Attractions Filter (Front-end enhancement)
     */
    function initAttractionsFilter() {
        const filterForm = document.getElementById('attractions-filter-form');
        
        if (!filterForm) return;

        // Auto-submit on select change (optional)
        const selects = filterForm.querySelectorAll('select');
        selects.forEach(function(select) {
            select.addEventListener('change', function() {
                // Uncomment for auto-submit
                // filterForm.submit();
            });
        });

        // Toggle switch handling
        const toggleSwitch = filterForm.querySelector('.toggle-switch input');
        if (toggleSwitch) {
            toggleSwitch.addEventListener('change', function() {
                // Visual feedback or auto-submit
            });
        }
    }

    /**
     * Skip Link Focus Fix
     */
    function initSkipLinkFix() {
        // Helps with skip link focus in Chrome
        const skipLink = document.querySelector('.skip-link');
        
        if (!skipLink) return;

        skipLink.addEventListener('click', function(e) {
            const target = document.getElementById(
                this.getAttribute('href').substring(1)
            );
            
            if (target) {
                target.setAttribute('tabindex', '-1');
                target.focus();
            }
        });
    }

    // Initialize additional features
    document.addEventListener('DOMContentLoaded', function() {
        initLazyLoad();
        initFormValidation();
        initAttractionsFilter();
        initSkipLinkFix();
    });

})();

