/**
 * Gallery Filter Functionality
 * Handles portfolio filtering on the Gallery page
 */

(function() {
    'use strict';

    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function() {

        // Get filter buttons and gallery items
        const filterButtons = document.querySelectorAll('.gallery-filter-btn a');
        const galleryItems = document.querySelectorAll('.gallery-item');

        // Exit if elements don't exist
        if (!filterButtons.length || !galleryItems.length) {
            return;
        }

        // Filter function
        function filterGallery(category) {
            galleryItems.forEach(function(item) {

                // Show all items if "all" is selected
                if (category === 'all') {
                    item.style.display = 'block';
                    // Fade in animation
                    setTimeout(function() {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                }
                // Show items that match the category
                else if (item.classList.contains(category)) {
                    item.style.display = 'block';
                    // Fade in animation
                    setTimeout(function() {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    }, 10);
                }
                // Hide items that don't match
                else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.9)';
                    // Wait for animation to complete before hiding
                    setTimeout(function() {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        }

        // Add click event to each filter button
        filterButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                // Remove active class from all buttons
                filterButtons.forEach(function(btn) {
                    btn.parentElement.classList.remove('active');

                    // Update button styles for inactive state
                    btn.style.backgroundColor = 'transparent';
                    btn.style.color = 'var(--color-accent-rose, #D4A574)';
                });

                // Add active class to clicked button
                this.parentElement.classList.add('active');

                // Update button styles for active state
                this.style.backgroundColor = 'var(--color-accent-rose, #D4A574)';
                this.style.color = 'var(--color-white, #FFFFFF)';

                // Get category from href (e.g., "#eyebrows" -> "eyebrows")
                const category = this.getAttribute('href').substring(1);

                // Filter gallery
                filterGallery(category);

                // Update URL hash without scrolling
                if (history.pushState) {
                    history.pushState(null, null, '#' + category);
                } else {
                    window.location.hash = category;
                }
            });
        });

        // Initialize gallery items with transition styles
        galleryItems.forEach(function(item) {
            item.style.transition = 'opacity 0.3s ease, transform 0.3s ease';
            item.style.opacity = '1';
            item.style.transform = 'scale(1)';
        });

        // Check URL hash on page load
        const hash = window.location.hash.substring(1);
        if (hash) {
            const matchingButton = Array.from(filterButtons).find(function(btn) {
                return btn.getAttribute('href') === '#' + hash;
            });

            if (matchingButton) {
                matchingButton.click();
            }
        }

    });

})();
