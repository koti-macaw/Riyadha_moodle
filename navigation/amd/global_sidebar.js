// Global Sidebar JavaScript for RemUI Kids Theme
// Appears on all pages
define(['jquery'], function($) {
    'use strict';

    return {
        init: function() {
            // Initialize global sidebar functionality
            this.initSidebarToggle();
            this.initResponsiveBehavior();
            this.initActiveStates();
            this.initSmoothScrolling();
            this.initContentAdjustment();
        },

        initSidebarToggle: function() {
            // Add sidebar toggle button if not exists
            if (!$('.global-sidebar-toggle-btn').length) {
                $('body').prepend('<button class="global-sidebar-toggle-btn" style="position: fixed; top: 20px; left: 20px; z-index: 1001; background: #FF6B35; color: white; border: none; padding: 10px; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.2);"><i class="fas fa-bars"></i></button>');
            }

            // Toggle sidebar on button click
            $('.global-sidebar-toggle-btn').on('click', function() {
                $('.global-sidebar-navigation').toggleClass('sidebar-open');
                $('body').toggleClass('sidebar-open');
            });

            // Close sidebar when clicking outside on mobile
            $(document).on('click', function(e) {
                if ($(window).width() <= 768) {
                    if (!$(e.target).closest('.global-sidebar-navigation, .global-sidebar-toggle-btn').length) {
                        $('.global-sidebar-navigation').removeClass('sidebar-open');
                        $('body').removeClass('sidebar-open');
                    }
                }
            });
        },

        initResponsiveBehavior: function() {
            // Handle window resize
            $(window).on('resize', function() {
                if ($(window).width() > 768) {
                    $('.global-sidebar-navigation').removeClass('sidebar-open');
                    $('body').removeClass('sidebar-open');
                }
            });

            // Auto-close sidebar on mobile when navigating
            $('.global-sidebar-navigation .nav-link').on('click', function() {
                if ($(window).width() <= 768) {
                    setTimeout(function() {
                        $('.global-sidebar-navigation').removeClass('sidebar-open');
                        $('body').removeClass('sidebar-open');
                    }, 300);
                }
            });
        },

        initActiveStates: function() {
            // Update active states based on current URL
            var currentPath = window.location.pathname;
            
            $('.global-sidebar-navigation .nav-link').each(function() {
                var linkUrl = $(this).attr('href');
                var linkPath = new URL(linkUrl, window.location.origin).pathname;
                
                // Remove existing active class
                $(this).removeClass('active');
                $(this).parent().removeClass('active');
                
                // Add active class if current path matches
                if (currentPath === linkPath || 
                    (linkPath !== '/' && currentPath.startsWith(linkPath))) {
                    $(this).addClass('active');
                    $(this).parent().addClass('active');
                }
            });
        },

        initSmoothScrolling: function() {
            // Smooth scroll for internal links
            $('.global-sidebar-navigation .nav-link[href^="#"]').on('click', function(e) {
                e.preventDefault();
                var target = $(this.getAttribute('href'));
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 800);
                }
            });
        },

        initContentAdjustment: function() {
            // Add body class for global sidebar
            $('body').addClass('global-sidebar-active');
            
            // Adjust main content areas
            var contentSelectors = [
                '.main-content',
                '.main-content-wrapper', 
                '.page-content',
                '.content-area',
                '#page-content',
                '#region-main-box',
                '#region-main',
                '.container-fluid',
                '.container'
            ];
            
            contentSelectors.forEach(function(selector) {
                $(selector).each(function() {
                    if (!$(this).hasClass('sidebar-adjusted')) {
                        $(this).addClass('sidebar-adjusted');
                    }
                });
            });
        },

        // Public method to toggle sidebar
        toggleSidebar: function() {
            $('.global-sidebar-navigation').toggleClass('sidebar-open');
            $('body').toggleClass('sidebar-open');
        },

        // Public method to close sidebar
        closeSidebar: function() {
            $('.global-sidebar-navigation').removeClass('sidebar-open');
            $('body').removeClass('sidebar-open');
        },

        // Public method to open sidebar
        openSidebar: function() {
            $('.global-sidebar-navigation').addClass('sidebar-open');
            $('body').addClass('sidebar-open');
        }
    };
});
