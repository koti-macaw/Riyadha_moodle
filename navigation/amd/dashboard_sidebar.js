// Dashboard Sidebar JavaScript for RemUI Kids Theme
define(['jquery'], function($) {
    'use strict';

    return {
        init: function() {
            // Initialize dashboard sidebar functionality
            this.initSidebarToggle();
            this.initResponsiveBehavior();
            this.initActiveStates();
            this.initSmoothScrolling();
        },

        initSidebarToggle: function() {
            // Add sidebar toggle button if not exists
            if (!$('.sidebar-toggle-btn').length) {
                $('body').prepend('<button class="sidebar-toggle-btn" style="position: fixed; top: 20px; left: 20px; z-index: 1001; background: #FF6B35; color: white; border: none; padding: 10px; border-radius: 50%; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.2);"><i class="fas fa-bars"></i></button>');
            }

            // Toggle sidebar on button click
            $('.sidebar-toggle-btn').on('click', function() {
                $('.dashboard-sidebar-navigation').toggleClass('sidebar-open');
                $('body').toggleClass('sidebar-open');
            });

            // Close sidebar when clicking outside on mobile
            $(document).on('click', function(e) {
                if ($(window).width() <= 768) {
                    if (!$(e.target).closest('.dashboard-sidebar-navigation, .sidebar-toggle-btn').length) {
                        $('.dashboard-sidebar-navigation').removeClass('sidebar-open');
                        $('body').removeClass('sidebar-open');
                    }
                }
            });
        },

        initResponsiveBehavior: function() {
            // Handle window resize
            $(window).on('resize', function() {
                if ($(window).width() > 768) {
                    $('.dashboard-sidebar-navigation').removeClass('sidebar-open');
                    $('body').removeClass('sidebar-open');
                }
            });

            // Auto-close sidebar on mobile when navigating
            $('.dashboard-sidebar-navigation .nav-link').on('click', function() {
                if ($(window).width() <= 768) {
                    setTimeout(function() {
                        $('.dashboard-sidebar-navigation').removeClass('sidebar-open');
                        $('body').removeClass('sidebar-open');
                    }, 300);
                }
            });
        },

        initActiveStates: function() {
            // Update active states based on current URL
            var currentPath = window.location.pathname;
            
            $('.dashboard-sidebar-navigation .nav-link').each(function() {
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
            $('.dashboard-sidebar-navigation .nav-link[href^="#"]').on('click', function(e) {
                e.preventDefault();
                var target = $(this.getAttribute('href'));
                if (target.length) {
                    $('html, body').animate({
                        scrollTop: target.offset().top - 100
                    }, 800);
                }
            });
        },

        // Public method to toggle sidebar
        toggleSidebar: function() {
            $('.dashboard-sidebar-navigation').toggleClass('sidebar-open');
            $('body').toggleClass('sidebar-open');
        },

        // Public method to close sidebar
        closeSidebar: function() {
            $('.dashboard-sidebar-navigation').removeClass('sidebar-open');
            $('body').removeClass('sidebar-open');
        },

        // Public method to open sidebar
        openSidebar: function() {
            $('.dashboard-sidebar-navigation').addClass('sidebar-open');
            $('body').addClass('sidebar-open');
        }
    };
});
