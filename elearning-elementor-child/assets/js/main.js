/**
 * eLearning Elementor Child Theme - Main JavaScript
 * 
 * @package eLearning_Elementor_Child
 */

(function($) {
    'use strict';

    // Document ready
    $(document).ready(function() {
        initSmoothScroll();
        initStickyHeader();
        initCounterAnimation();
        initTestimonialsSlider();
    });

    /**
     * Smooth scroll for anchor links
     */
    function initSmoothScroll() {
        $('a[href*="#"]:not([href="#"])').on('click', function(e) {
            var target = $(this.hash);
            if (target.length) {
                e.preventDefault();
                $('html, body').animate({
                    scrollTop: target.offset().top - 80
                }, 800);
            }
        });
    }

    /**
     * Sticky header on scroll
     */
    function initStickyHeader() {
        var header = $('.site-header');
        var headerOffset = header.offset().top;
        
        $(window).scroll(function() {
            if ($(this).scrollTop() > headerOffset) {
                header.addClass('sticky-header');
            } else {
                header.removeClass('sticky-header');
            }
        });
    }

    /**
     * Counter animation for statistics
     */
    function initCounterAnimation() {
        var $counters = $('.stat-number[data-count]');
        var animated = false;

        function animateCounters() {
            if (animated) return;

            var windowHeight = $(window).height();
            var scrollTop = $(window).scrollTop();
            
            $counters.each(function() {
                var $this = $(this);
                var elementTop = $this.offset().top;
                
                if (scrollTop + windowHeight > elementTop + 50) {
                    animated = true;
                    var target = parseInt($this.data('count'));
                    var suffix = $this.text().replace(/[0-9]/g, '');
                    
                    $({ count: 0 }).animate({ count: target }, {
                        duration: 2000,
                        easing: 'swing',
                        step: function() {
                            $this.text(Math.floor(this.count) + suffix);
                        },
                        complete: function() {
                            $this.text(target + suffix);
                        }
                    });
                }
            });
        }

        $(window).scroll(animateCounters);
        animateCounters();
    }

    /**
     * Testimonials slider/carousel
     */
    function initTestimonialsSlider() {
        if ($('.testimonials-slider').length && typeof $.fn.slick !== 'undefined') {
            $('.testimonials-slider').slick({
                dots: true,
                arrows: true,
                infinite: true,
                speed: 500,
                slidesToShow: 3,
                slidesToScroll: 1,
                autoplay: true,
                autoplaySpeed: 5000,
                responsive: [
                    {
                        breakpoint: 992,
                        settings: {
                            slidesToShow: 2
                        }
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 1
                        }
                    }
                ]
            });
        }
    }

    /**
     * Course filter functionality
     */
    window.filterCourses = function(category) {
        var $cards = $('.course-card');
        
        if (category === 'all') {
            $cards.fadeIn(300);
        } else {
            $cards.hide();
            $cards.filter('[data-category="' + category + '"]').fadeIn(300);
        }
    };

    /**
     * Search form handling
     */
    $('.hero-search-form').on('submit', function(e) {
        var searchValue = $(this).find('input[type="text"]').val().trim();
        if (!searchValue) {
            e.preventDefault();
            $(this).find('input[type="text"]').focus();
        }
    });

    /**
     * Newsletter AJAX submission
     */
    $(document).on('submit', '#elearning-newsletter-form', function(e) {
        e.preventDefault();
        
        var $form = $(this);
        var $message = $('#newsletter-message');
        var email = $form.find('input[type="email"]').val();
        
        $form.find('button').prop('disabled', true).text('Subscribing...');
        
        $.ajax({
            url: elearningData.ajaxUrl,
            type: 'POST',
            data: {
                action: 'elearning_newsletter_subscribe',
                email: email,
                nonce: elearningData.nonce
            },
            success: function(response) {
                if (response.success) {
                    $message.removeClass('error').addClass('success').show().text(response.data.message);
                    $form[0].reset();
                } else {
                    $message.removeClass('success').addClass('error').show().text(response.data.message);
                }
            },
            error: function() {
                $message.removeClass('success').addClass('error').show().text('Something went wrong. Please try again.');
            },
            complete: function() {
                $form.find('button').prop('disabled', false).text('Subscribe');
            }
        });
    });

    /**
     * Lazy load images
     */
    if ('IntersectionObserver' in window) {
        var lazyImages = document.querySelectorAll('img[data-src]');
        var imageObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(function(img) {
            imageObserver.observe(img);
        });
    }

})(jQuery);
