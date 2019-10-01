jQuery(function () {
    initCarousel();
    initExtra();
});


/************* init Carousel ************/
function initCarousel() {
    const schoolsCarousel = $('.schools-carousel'),
          coursesCarousel = $('.courses-carousel');

    if (schoolsCarousel.length > 0) {
        schoolsCarousel.slick({
            infinite: false,
            slidesToShow: 4,
            slidesToScroll: 4,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 3,
                    }
                },
                {
                    breakpoint: 991,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 2,
                    }
                },
                {
                    breakpoint: 575,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                    }
                }
            ]
        });
    }

    if (coursesCarousel.length > 0) {
        coursesCarousel.slick({
            infinite: true,
            slidesToShow: 4,
            slidesToScroll: 4,
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 3,
                    }
                },
                {
                    breakpoint: 991,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 2,
                    }
                },
                {
                    breakpoint: 767,
                    settings: {
                        slidesToScroll: 1,
                        variableWidth: true,
                    }
                }
            ]
        });
    }
}

/************* init Extra ************/
function initExtra() {
    const schoolLikeIcon = $('.like-icon'),
          rating = $('.default_rating'),
          categoriesGrid = $('.categories'),
          hamburger = $('.hamburger'),
          nav = $('.nav'),
          password_field = $('.password_field');

    // Like Button
    if (schoolLikeIcon.length > 0) {
        schoolLikeIcon.click(function () {
            $(this).toggleClass('active');
        });
    }

    // Masonry Grid
    if (categoriesGrid.length > 0) {
        categoriesGrid.masonry({
            itemSelector: '.category',
            columnWidth: '.category',
            percentPosition: true,
            horizontalOrder: true,
        });
        setTimeout(function () {
            window.dispatchEvent(new Event('resize'));
        }, 300);
    }

    // Rating
    if (rating.length > 0) {
        rating.rating({
            hoverOnClear: false,
            theme: 'krajee-fas',
            containerClass: 'default-rating',
            step: 1,
            showCaption: false,
            displayOnly: true,
            filledStar: '<i class="fas fa-star"></i>',
            emptyStar: '<i class="fas fa-star filled"></i>'
        });
    }

    // Nav
    if (nav.length > 0) {
        hamburger.click(function () {
           $(this).toggleClass('active');
           $('body').toggleClass('menu-opened');
        });
    }

    // Toggle password fie
    if (password_field.length > 0) {
        $(document).on('click', '.togglePassword', function () {
            let field = $(this).closest('.password_field').find('.form-control');
            if (field.attr('type') === 'password') {
                field.attr('type', 'text');
                $(this).removeClass('fa-eye').addClass('active fa-eye-slash');
            } else {
                field.attr('type', 'password');
                $(this).removeClass('active fa-eye-slash').addClass('fa-eye');
            }
        });
    }

    // View port fix
    let vh = window.innerHeight * 0.01;
    // Then we set the value in the --vh custom property to the root of the document
    document.documentElement.style.setProperty('--vh', `${vh}px`);

    // We listen to the resize event
    window.addEventListener('resize', () => {
        // We execute the same script as before
        let vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
    });

    // Scroll to section
    let header = $('#header').outerHeight();
    $('a[href^="#"]').on('click', function(event) {
        let target = $(this.getAttribute('href'));
        if( target.length ) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - header - 20
            }, 1000);
        }
    });

    // Course Profile Toggle
    $('.profile-tab .toggleIcon').click(function () {
       $(this).toggleClass('active').closest('.profile-tab').find('.profile-tab-inner') .slideToggle();
    });

    $('#contact-tab li').click(function(e) {
        e.preventDefault();
        $('#contact-tab li').removeClass('active');
        $(this).addClass('active');
    });
}
