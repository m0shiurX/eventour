jQuery(document).ready(function($) {
    var popupDisplayed = false;
    
    jQuery(window).scroll(function() {
        if( jQuery(window).scrollTop() > 500 && !popupDisplayed ) {
            // display the pop-up message
            jQuery('#scroll-popup').fadeIn();
            popupDisplayed = true;
        }
    });
    /*close popup*/
    jQuery('#scroll-popup .close').click(function() {
        jQuery('#scroll-popup').fadeOut();
    });
});
