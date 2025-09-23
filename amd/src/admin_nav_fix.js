// Admin Navigation Fix for RemUI Kids Theme
// Ensures admin navigation is always visible

define(['jquery'], function($) {
    'use strict';

    return {
        init: function() {
            this.forceAdminNavigationVisible();
            this.fixAdminLinks();
            this.addAdminNavigationStyles();
            this.setupAnchorLinkHandling();
        },

        forceAdminNavigationVisible: function() {
            // Force admin navigation block to be visible
            const adminNav = $('.block_navigation');
            if (adminNav.length) {
                adminNav.css({
                    'display': 'block',
                    'visibility': 'visible',
                    'opacity': '1',
                    'position': 'relative',
                    'z-index': '1000',
                    'background': 'white',
                    'border': '1px solid #e9ecef',
                    'border-radius': '8px',
                    'box-shadow': '0 2px 8px rgba(0,0,0,0.1)',
                    'margin': '20px',
                    'padding': '20px'
                });
            }

            // Force admin tree to be visible
            const adminTree = $('.block_navigation .block_tree');
            if (adminTree.length) {
                adminTree.css({
                    'display': 'block',
                    'visibility': 'visible',
                    'opacity': '1'
                });
            }

            // Force all admin navigation elements to be visible
            $('.block_navigation, .admin-tree, .navigation, .admin-sidebar').each(function() {
                $(this).css({
                    'display': 'block',
                    'visibility': 'visible',
                    'opacity': '1'
                });
            });
        },

        fixAdminLinks: function() {
            // Fix admin navigation links
            $('.block_navigation .block_tree a').each(function() {
                const $link = $(this);
                $link.css({
                    'display': 'block',
                    'visibility': 'visible',
                    'color': '#495057',
                    'text-decoration': 'none',
                    'padding': '8px 12px',
                    'border-radius': '6px',
                    'margin': '2px 0',
                    'transition': 'all 0.3s ease'
                });

                // Add hover effect
                $link.hover(
                    function() {
                        $(this).css({
                            'background': 'linear-gradient(90deg, #FF6B35, #FF8C42)',
                            'color': 'white',
                            'transform': 'translateX(3px)',
                            'text-decoration': 'none'
                        });
                    },
                    function() {
                        $(this).css({
                            'background': 'transparent',
                            'color': '#495057',
                            'transform': 'translateX(0)',
                            'text-decoration': 'none'
                        });
                    }
                );
            });

            // Fix anchor links specifically
            this.fixAnchorLinks();
        },

        fixAnchorLinks: function() {
            // Handle anchor links in admin navigation
            $('.block_navigation .block_tree a[href*="#"]').each(function() {
                const $link = $(this);
                const href = $link.attr('href');
                
                // Ensure anchor links are clickable
                $link.css({
                    'pointer-events': 'auto',
                    'cursor': 'pointer'
                });

                // Add click handler for anchor links
                $link.off('click.anchor').on('click.anchor', function(e) {
                    e.preventDefault();
                    
                    // Extract anchor from href
                    const anchor = href.split('#')[1];
                    if (anchor) {
                        // Find the target element
                        const $target = $('#' + anchor);
                        if ($target.length) {
                            // Scroll to the target
                            $('html, body').animate({
                                scrollTop: $target.offset().top - 100
                            }, 500);
                            
                            // Highlight the target briefly
                            $target.css({
                                'background-color': '#FFEAA7',
                                'transition': 'background-color 0.3s ease'
                            });
                            
                            setTimeout(function() {
                                $target.css('background-color', '');
                            }, 2000);
                        } else {
                            // If target not found, try to find it in the page
                            const $pageTarget = $('[id*="' + anchor + '"]');
                            if ($pageTarget.length) {
                                $('html, body').animate({
                                    scrollTop: $pageTarget.first().offset().top - 100
                                }, 500);
                            }
                        }
                    }
                });
            });
        },

        addAdminNavigationStyles: function() {
            // Add custom styles for admin navigation
            const customCSS = `
                <style>
                .block_navigation {
                    display: block !important;
                    visibility: visible !important;
                    opacity: 1 !important;
                    position: relative !important;
                    z-index: 1000 !important;
                    background: white !important;
                    border: 1px solid #e9ecef !important;
                    border-radius: 8px !important;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.1) !important;
                    margin: 20px !important;
                    padding: 20px !important;
                }
                
                .block_navigation .content {
                    display: block !important;
                    visibility: visible !important;
                    opacity: 1 !important;
                }
                
                .block_navigation .block_tree {
                    display: block !important;
                    visibility: visible !important;
                }
                
                .block_navigation .block_tree .tree_item {
                    display: block !important;
                    visibility: visible !important;
                }
                
                .block_navigation .block_tree a {
                    display: block !important;
                    visibility: visible !important;
                    color: #495057 !important;
                    text-decoration: none !important;
                    padding: 8px 12px !important;
                    border-radius: 6px !important;
                    margin: 2px 0 !important;
                    transition: all 0.3s ease !important;
                }
                
                .block_navigation .block_tree a:hover {
                    background: linear-gradient(90deg, #FF6B35, #FF8C42) !important;
                    color: white !important;
                    transform: translateX(3px) !important;
                    text-decoration: none !important;
                }
                </style>
            `;
            
            $('head').append(customCSS);
        },

        setupAnchorLinkHandling: function() {
            // Handle anchor links globally for admin pages
            $(document).on('click', 'a[href*="#"]', function(e) {
                const href = $(this).attr('href');
                const anchor = href.split('#')[1];
                
                if (anchor && href.includes('/admin/')) {
                    e.preventDefault();
                    
                    // Try to find the target element
                    let $target = $('#' + anchor);
                    
                    if ($target.length === 0) {
                        // Try alternative selectors
                        $target = $('[id*="' + anchor + '"]');
                    }
                    
                    if ($target.length === 0) {
                        // Try to find by name attribute
                        $target = $('[name="' + anchor + '"]');
                    }
                    
                    if ($target.length > 0) {
                        // Scroll to the target
                        $('html, body').animate({
                            scrollTop: $target.offset().top - 100
                        }, 500);
                        
                        // Highlight the target
                        $target.css({
                            'background-color': '#FFEAA7',
                            'transition': 'background-color 0.3s ease',
                            'border-radius': '4px',
                            'padding': '4px'
                        });
                        
                        setTimeout(function() {
                            $target.css({
                                'background-color': '',
                                'padding': ''
                            });
                        }, 2000);
                        
                        // Update URL without page reload
                        if (history.pushState) {
                            history.pushState(null, null, href);
                        }
                    } else {
                        // If target not found, try to navigate to the page
                        window.location.href = href;
                    }
                }
            });
            
            // Handle page load with anchor
            if (window.location.hash) {
                setTimeout(function() {
                    const anchor = window.location.hash.substring(1);
                    const $target = $('#' + anchor);
                    if ($target.length > 0) {
                        $('html, body').animate({
                            scrollTop: $target.offset().top - 100
                        }, 500);
                    }
                }, 1000);
            }
        }
    };
});
