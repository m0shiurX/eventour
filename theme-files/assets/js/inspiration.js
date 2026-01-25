    // jQuery(document).ready(function($) {
    //     if ($(window).width() < 3000) {
    //         $('.site-review-section-wrap .elementor-widget-container .elementor-widget-wrap').addClass("owl-carousel owl-theme");
    //         $('.site-review-section-wrap .elementor-widget-container .eael-post-grid-container').owlCarousel({
    //             loop: true,
    //             margin: 0,
    //             items:1,
    //             nav: false,
    //             dots:false,
    //             autoplay:true,
    //             autoplayTimeout:3000,
    //             autoplayHoverPause:true,
    //             responsive: {
    //                0: {
    //                    items: 1
    //                },
    //                600: {
    //                    items: 1
    //                },
    //                800: {
    //                    items: 1
    //                },
    //                1025: {
    //                    items: 1
    //                }
    //            }
    //        })
    //     }
    // });
jQuery(document).ready(function($) {
    $('#reset-searchform-blog svg#Layer_1').hide();
    $('#search-input').on('input', function() {
        $('#reset-searchform-blog svg#Layer_1').show();
        var querys = $(this).val().trim();
        $('#overlay').show();
        $('#loader').show();

        if (querys.length === 0) {
            $('#overlay').hide();
            $('#loader').hide();
            $('#reset-searchform-blog svg#Layer_1').hide();
            $('#reset-searchform-blog svg#Layer_1').trigger('click');
            return;
        }
    // if (querys.length > 3) {
        var query = $(this).val();
        $('#overlay').show();
        $('#loader').show();

        // AJAX request
        $.ajax({
            url: front_public_ajax.ajaxurl,
            method: 'POST',
            data: {
                action: 'ajax_search',
                query: query
            },
            dataType: 'json',
            success: function(response) {
                $('#loader').hide();
                $('#overlay').hide();
                if (response.success) {
                    $('.site-custom-size-h2-element.grid-class.lite-size-font-customize-wrap .ae-post-collection').html(response.data);
                    if ($('.section-load-More-button-wrap').length === 0) {
                        $('.site-custom-size-h2-element.grid-class.lite-size-font-customize-wrap .ae-post-collection').after('<div class="section-load-More-button-wrap"><button id="load-more-custom-button" style="display: none;">Load More</button></div>');
                    }
                    showFirstNineItems();
                } else {
                    $('.site-custom-size-h2-element.grid-class.lite-size-font-customize-wrap .ae-post-collection').html('<p>No results found.</p>');
                }
            },
            error: function() {
                console.error('Error fetching data');
                $('#loader').hide();
                $('#overlay').hide();
            }
        });
         // } else {
      // $('#overlay').hide();
      // $('#loader').hide();
    // }
    });

    function showFirstNineItems() {
        var items = $('.ae-post-collection > .np-inspiration-heading-wrap-container');
        var totalItems = items.length;

        // Show only the first 9 items
        items.hide().slice(0, 9).show();

        // Show the Load More button if there are more than 9 items
        if (totalItems > 9) {
            $('#load-more-custom-button').show().off('click').on('click', function() {
                var currentlyVisible = items.filter(':visible').length;

                // Show the next 9 items
                items.slice(currentlyVisible, currentlyVisible + 9).show();

                // Hide the Load More button if all items are visible
                if (currentlyVisible + 9 >= totalItems) {
                    $(this).hide();
                }
            });
        } else {
            $('#load-more-custom-button').hide();
        }
    }
    $('#reset-searchform-blog svg#Layer_1').on('click', function() {
     $('#overlay').show();
     $('#loader').show();
     $('.filter-items.active a').trigger('click');
     setTimeout(function () {
         $('#search-input').val('');
         $('#reset-searchform-blog svg#Layer_1').hide();
         $('#overlay').hide();
         $('#loader').hide();
     }, 4000);
 });
    $('body').on('click','.filter-items',function(){
        $('#search-input').val('');
        $('#reset-searchform-blog svg#Layer_1').hide();
    });
});