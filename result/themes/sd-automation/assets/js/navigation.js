/**
 * Navigation JavaScript
 *
 * @package SD_Automation
 */

(function() {
    'use strict';

    // DOM Elements
    const header = document.querySelector('.site-header');
    const mobileToggle = document.querySelector('.mobile-menu-toggle');
    const mobileMenu = document.querySelector('.mobile-navigation');
    const navLinks = document.querySelectorAll('.nav-link-primary');

    /**
     * Handle scroll events for sticky header
     */
    function handleScroll() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
        } else {
            header.classList.remove('scrolled');
        }
    }

    /**
     * Toggle mobile menu
     */
    function toggleMobileMenu() {
        const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
        
        mobileToggle.setAttribute('aria-expanded', !isExpanded);
        mobileMenu.classList.toggle('hidden');
        
        // Update icon
        const icon = mobileToggle.querySelector('.material-symbols-outlined');
        icon.textContent = isExpanded ? 'menu' : 'close';
        
        // Prevent body scroll when menu is open
        document.body.style.overflow = isExpanded ? '' : 'hidden';
    }

    /**
     * Close mobile menu when clicking outside
     */
    function handleOutsideClick(event) {
        if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
            if (!mobileMenu.contains(event.target) && !mobileToggle.contains(event.target)) {
                toggleMobileMenu();
            }
        }
    }

    /**
     * Handle keyboard navigation
     */
    function handleKeydown(event) {
        if (event.key === 'Escape' && mobileMenu && !mobileMenu.classList.contains('hidden')) {
            toggleMobileMenu();
            mobileToggle.focus();
        }
    }

    /**
     * Smooth scroll for anchor links
     */
    function handleAnchorClick(event) {
        const href = event.currentTarget.getAttribute('href');
        
        if (href && href.startsWith('#')) {
            const target = document.querySelector(href);
            
            if (target) {
                event.preventDefault();
                
                const headerHeight = header.offsetHeight;
                const targetPosition = target.getBoundingClientRect().top + window.scrollY - headerHeight - 20;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });

                // Close mobile menu if open
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    toggleMobileMenu();
                }
            }
        }
    }

    /**
     * Initialize navigation
     */
    function init() {
        // Scroll handler
        if (header) {
            window.addEventListener('scroll', handleScroll, { passive: true });
            handleScroll(); // Check initial state
        }

        // Mobile menu toggle
        if (mobileToggle && mobileMenu) {
            mobileToggle.addEventListener('click', toggleMobileMenu);
            document.addEventListener('click', handleOutsideClick);
            document.addEventListener('keydown', handleKeydown);
        }

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', handleAnchorClick);
        });

        // Add active class to current nav item
        navLinks.forEach(link => {
            if (link.href === window.location.href) {
                link.closest('li').classList.add('active');
            }
        });
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
