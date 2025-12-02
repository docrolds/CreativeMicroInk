/**
 * Mobile Menu Functionality
 * Handles mobile navigation toggle for Creative Micro Ink theme
 */

(function() {
    'use strict';

    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {

        // Get the mobile menu toggle button
        const mobileToggle = document.querySelector('.mobile-menu-toggle');
        const mobileOverlay = document.querySelector('.mobile-nav-overlay');
        const body = document.body;

        // Exit if elements don't exist
        if (!mobileToggle || !mobileOverlay) {
            console.warn('Mobile menu elements not found');
            return;
        }

        // Toggle mobile menu
        mobileToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            // Toggle aria-expanded for accessibility
            const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
            mobileToggle.setAttribute('aria-expanded', !isExpanded);

            // Toggle active classes
            mobileToggle.classList.toggle('active');
            mobileOverlay.classList.toggle('active');
            body.classList.toggle('mobile-menu-open');
        });

        // Close menu when clicking on a navigation link
        const mobileLinks = mobileOverlay.querySelectorAll('.mobile-navigation a');
        mobileLinks.forEach(function(link) {
            link.addEventListener('click', function() {
                closeMobileMenu();
            });
        });

        // Close menu when clicking on the overlay background
        mobileOverlay.addEventListener('click', function(e) {
            // Only close if clicking the overlay itself, not its children
            if (e.target === mobileOverlay) {
                closeMobileMenu();
            }
        });

        // Close menu on ESC key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && mobileOverlay.classList.contains('active')) {
                closeMobileMenu();
                mobileToggle.focus(); // Return focus to toggle button
            }
        });

        // Function to close mobile menu
        function closeMobileMenu() {
            mobileToggle.classList.remove('active');
            mobileOverlay.classList.remove('active');
            body.classList.remove('mobile-menu-open');
            mobileToggle.setAttribute('aria-expanded', 'false');
        }

        // Close menu on window resize if viewport becomes larger
        let resizeTimer;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(function() {
                if (window.innerWidth > 768 && mobileOverlay.classList.contains('active')) {
                    closeMobileMenu();
                }
            }, 250);
        });

    });

})();
