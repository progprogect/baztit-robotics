// Navigation Component JavaScript
(function() {
    'use strict';

    document.addEventListener('DOMContentLoaded', function() {
        initMobileMenu();
        initHeaderScroll();
        initSmoothScroll();
    });

    // Mobile Menu Toggle
    function initMobileMenu() {
        const menuButton = document.querySelector('.mobile-menu-button');
        const mobileMenu = document.querySelector('.mobile-menu');
        const closeButton = document.querySelector('.mobile-menu-close');

        function closeMenu() {
            if (mobileMenu) {
                mobileMenu.classList.remove('mobile-menu-open');
                mobileMenu.classList.add('mobile-menu-closed');
                // Also set inline styles as backup
                mobileMenu.style.display = 'none';
                mobileMenu.style.visibility = 'hidden';
                mobileMenu.style.opacity = '0';
                document.body.style.overflow = '';
            }
            if (menuButton) {
                menuButton.classList.remove('active');
                menuButton.setAttribute('aria-expanded', 'false');
            }
        }

        function openMenu() {
            if (mobileMenu) {
                // Remove closed class and add open class
                mobileMenu.classList.remove('mobile-menu-closed');
                mobileMenu.classList.add('mobile-menu-open');
                // Also set inline styles as backup
                mobileMenu.style.display = 'block';
                mobileMenu.style.visibility = 'visible';
                mobileMenu.style.opacity = '1';
                mobileMenu.style.zIndex = '9999';
                document.body.style.overflow = 'hidden';
            }
            if (menuButton) {
                menuButton.classList.add('active');
                menuButton.setAttribute('aria-expanded', 'true');
            }
        }

        if (menuButton && mobileMenu) {
            // Open menu
            menuButton.addEventListener('click', function() {
                if (mobileMenu.classList.contains('mobile-menu-closed') || !mobileMenu.classList.contains('mobile-menu-open')) {
                    openMenu();
                } else {
                    closeMenu();
                }
            });

            // Close button
            if (closeButton) {
                closeButton.addEventListener('click', function() {
                    closeMenu();
                });
            }

            // Close menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!mobileMenu.contains(e.target) && !menuButton.contains(e.target) && mobileMenu.classList.contains('mobile-menu-open')) {
                    closeMenu();
                }
            });

            // Close menu when clicking on a link
            const menuLinks = mobileMenu.querySelectorAll('a');
            menuLinks.forEach(link => {
                link.addEventListener('click', function() {
                    closeMenu();
                });
            });
        }
    }

    // Header Scroll Effect
    function initHeaderScroll() {
        const header = document.querySelector('header');
        if (!header) return;

        let lastScroll = 0;
        window.addEventListener('scroll', function() {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            lastScroll = currentScroll;
        });
    }

    // Smooth Scroll for Anchor Links
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                if (href !== '#' && href.length > 1) {
                    e.preventDefault();
                    const target = document.querySelector(href);
                    if (target) {
                        const headerHeight = document.querySelector('header')?.offsetHeight || 0;
                        const targetPosition = target.offsetTop - headerHeight;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });
    }

})();

