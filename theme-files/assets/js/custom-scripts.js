jQuery(document).ready(function () {
	var height = jQuery(window).scrollTop();
	if (height > 100 ) {
		jQuery('header.has_ae_slider').removeClass('scrolling_up').addClass('scrolling_down');
	}else{
		jQuery('header.has_ae_slider').removeClass('scrolling_down').addClass('scrolling_up');
	}
//This code for not downloading website images
	jQuery("body").on("contextmenu", "img", function(e) {
		return false;
	});
});
jQuery(document).on('click','.card.service:last',function(e){
	jQuery('body').addClass('body-overflow');
	jQuery("html, body").animate({scrollTop: jQuery(document).innerHeight()}, 200);
	var RedirectURL = jQuery(".portfolio_events-template-default .cards.services:last .last_anchortag").val();
	window.location.replace(RedirectURL);
});
jQuery(document).ready(function() {
    jQuery('body').attr('id', 'site-custom-font-family-option');
	    jQuery(document).ready(function(){
      jQuery('.site-main-wrap-custom-link-attached').wrap('<a href="https://eventoir.com/event-destinations/"></a>');
    });
});
jQuery(document).ready(function() {
jQuery(".sbi_header_text.sbi_no_bio .sbi_header_img img").attr("alt", "Instagram Profile Logo");
});

jQuery(document).ready(function($) {
    // Handle scroll override and setup MutationObserver
    var targetNodes = document.querySelectorAll('.ae-outer-wrapper');

    targetNodes.forEach(function(node) {
        node.setAttribute('data-disable_scroll_on_ajax_load', 'yes');

        const observer = new MutationObserver(() => {
            node.setAttribute('data-disable_scroll_on_ajax_load', 'yes');
        });

        observer.observe(node, { attributes: true });
    });

    // Create and append a global loader if not already there
    if ($('#custom-ajax-loader').length === 0) {
        $('body').append('<div id="custom-ajax-loader" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(255,255,255,0.6);z-index:9999;text-align:center;"><div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);font-size:18px;">Loading...</div></div>');
    }

    // Show loader on pagination/filter click
    $(document).on('click', '.elementor-widget-ae-post-blocks-adv .ae-pagination-wrapper a, .elementor-widget-ae-post-blocks-adv .filter-items a', function() {
        $('#custom-ajax-loader').fadeIn(200);
    });

    // Hide loader after AJAX success (hook into global handler)
    $(document).ajaxComplete(function(event, xhr, settings) {
        if (settings.data && settings.data.includes('action=ae_post_adv_data')) {
            $('#custom-ajax-loader').fadeOut(200);
        }
    });
});
