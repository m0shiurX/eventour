<?php

/**
 * Theme functions and definitions
 *
 * @package HelloElementorChild
 */

/**
 * Load child theme css and optional scripts
 *
 * @return void
 */
function hello_elementor_child_enqueue_scripts()
{

    // Main theme style
    wp_enqueue_style('hello-elementor-child-style', get_stylesheet_directory_uri() . '/style.css', array(), '1.0.0');

    // Google Fonts for all pages
    wp_enqueue_style('google-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600&display=swap', array(), '1.0.0');

    // Scroll popup styles
    wp_register_style('scroll-popup', get_stylesheet_directory_uri() . '/assets/css/scroll-popup.css', array(), '1.0.0');
    wp_enqueue_style('scroll-popup');

    // Portfolio Events single page styles (Pure CSS - no Tailwind)
    if (is_single() && 'portfolio_events' == get_post_type()) {
        wp_enqueue_style('premium-portfolio-styles', get_stylesheet_directory_uri() . '/assets/css/premium-portfolio-styles.css', array(), '2.0.14');
    }

    // Inspiration page styles
    if (is_page('inspiration')) {
        wp_enqueue_style('inspiration-style', get_stylesheet_directory_uri() . '/assets/css/inspiration-style.css', array(), '1.0.0');
    }
}
add_action('wp_enqueue_scripts', 'hello_elementor_child_enqueue_scripts', 20);

/**
 * Add premium-portfolio body class for portfolio event single pages
 */
function add_premium_portfolio_body_class($classes)
{
    if (is_single() && 'portfolio_events' == get_post_type()) {
        $classes[] = 'premium-portfolio-page';
    }
    return $classes;
}
add_filter('body_class', 'add_premium_portfolio_body_class');


function wwt_custom_scripts()
{
    wp_enqueue_script('custom-scripts', get_stylesheet_directory_uri() . '/assets/js/custom-scripts.js', array(), '1.0.0');
    wp_enqueue_script('inspiration-scripts', get_stylesheet_directory_uri() . '/assets/js/inspiration.js', array(), '1.0.0');
    wp_register_script('scroll-popup', get_stylesheet_directory_uri() . '/assets/js/scroll-popup.js', array(), '1.0.0');
    wp_enqueue_script('scroll-popup');

    // Portfolio Events scroll animations
    if (is_single() && 'portfolio_events' == get_post_type()) {
        wp_enqueue_script('portfolio-scripts', get_stylesheet_directory_uri() . '/assets/js/portfolio-scripts.js', array(), '1.0.0', true);
    }

    wp_localize_script(
        'inspiration-scripts',
        'front_public_ajax',
        array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'home_url' => home_url()
        )
    );
}
add_action('wp_enqueue_scripts', 'wwt_custom_scripts');

function wp_get_inspiration_posts()
{

    global $post;
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 10,
        'order'     => 'DESC',
        'orderby'   => 'date',
    );

    $my_posts = get_posts($args);

    $html = '';

    if (! empty($my_posts)) {
        $html .= '<div class="inspiration-heading-wrap">';
        foreach ($my_posts as $post_details) {
            $char_limit = 100;
            $content = $post_details->post_content;
            $post_contents = substr(strip_tags($content), 0, $char_limit);
            $html .= '<div class="inspiration-heading-container">
        <div class="inspiration-items">
        <div class="inspiration-image">
        <a href="' . get_bloginfo('url') . '/' . $post_details->post_name . '">
        <img src="' . wp_get_attachment_url(get_post_thumbnail_id($post_details->ID)) . '" alt="' . $post_details->post_name . '">
        </div>
        <div class="inspiration-heading-text">
        <h5><a href="' . get_bloginfo('url') . '/' . $post_details->post_name . '">' . $post_details->post_title . '</a></h5>
        <p>' . $post_contents . '</p>
        <a class="site-know-more" href="' . get_bloginfo('url') . '/' . $post_details->post_name . '">LEARN MORE</a>
        </a>
        </div>
        </div>
        </div>';
        }
        $html .= '</div>';
    }
    return $html;
}
add_shortcode('wp_inspiration_posts', 'wp_get_inspiration_posts');

/*J-Dev- code start */

/* get site destinations lists start*/

if (! function_exists('wp_site_destination_list')) {
    function wp_site_destination_list()
    {
        global $post;
        $args = array(
            'post_type' => 'destination',
            'post_status' => 'publish',
            'posts_per_page' => -1,
            'order'     => 'DESC',
            'orderby'   => 'title',
        );
        $my_posts = get_posts($args);
        $html = '';
        if (! empty($my_posts)) {
            $html .= '<div class="inspiration-heading-wrap-site-sections">';
            foreach ($my_posts as $post_details) {
                $html .= ' <p class="site-destination-post-titles-wrap"><a href="' . get_permalink($post_details->ID) . '" target="_blank">' . $post_details->post_title . '</a></p>';
            }
            $html .= '</div>';
        }
        return $html;
    }
}
add_shortcode('destination-list', 'wp_site_destination_list');

/* get site destinations lists end*/

/* site destinations popup contact form title & feature image start*/

if (! function_exists('wp_site_destination_get_title')) {
    function wp_site_destination_get_title()
    {
        global $post;
        $html = '';
        $html .= ' <h2 class="site-destination-post-titles-wrap">More About ' . strtoupper($post->post_title) . '?</h2>';
        return $html;
    }
}
add_shortcode('show-destination-title', 'wp_site_destination_get_title');


if (! function_exists('wp_site_destination_get_feature_image')) {
    function wp_site_destination_get_feature_image()
    {
        global $post;
        $html = '';
        $post_id = get_the_ID();
        $post_title = get_the_title($post_id);
        $post_thumbnail_url = get_the_post_thumbnail_url($post_id);

        // $sadas = get_the_post_thumbnail( $post_id, 'large', array( 'srcset' => $post_thumbnail_url ) );
        if (!empty($post_thumbnail_url)) {
            $html .= '<div class="site-popup-feature-image-wrap-section main-section-mobile-popup-feature-image-wrap">';
            $html .= '<img width="460" height="506" src="' . $post_thumbnail_url . '" data-src="' . $post_thumbnail_url . '" class="attachment-large size-large wp-post-image lazy" alt="' . $post_title . '" decoding="async" data-srcset="' . $post_thumbnail_url . '">';
            $html .= '</div>';
        }
        return $html;
    }
}
add_shortcode('show-destination-show-feature-image', 'wp_site_destination_get_feature_image');

/* site destinations popup contact form title & feature image end*/

/*J-Dev- code end */

/**
 * Filters heading widgets and change their content.
 *
 * @since 1.0.0
 * @param string                 $widget_content The widget HTML output.
 * @param \Elementor\Widget_Base $widget         The widget instance.
 * @return string The changed widget content.
 */
// function change_heading_widget_content( $widget ) {

//  $settings = $widget->get_settings();

//     echo '<pre>';
//     print_r( $settings );
//     die;

// }
// add_filter( 'elementor/widget/google_maps/skins_init', 'change_heading_widget_content', 10, 2 );

function category_filter_grid_shortcode($atts)
{
    ob_start();
?>
    <div id="category-filter">
        <div class="category-grid">
            <div class="category-item">
                <a href="?cat=" class="<?php echo (isset($_GET['cat']) && $_GET['cat'] == '') ? 'active' : 'active'; ?>">All Categories</a>
            </div>
            <?php
            $categories = get_categories();
            foreach ($categories as $category) {
                $category_link = add_query_arg('cat', $category->term_id, get_permalink());
                $active_class = (isset($_GET['cat']) && $_GET['cat'] == $category->term_id) ? 'active' : '';
            ?>
                <div class="category-item">
                    <a href="<?php echo esc_url($category_link); ?>" class="<?php echo esc_attr($active_class); ?>"><?php echo esc_html($category->name); ?></a>
                </div>
            <?php
            }
            ?>
        </div>
    </div>

    <div id="category-posts-grid">
    </div>

    <script>
        (function($) {
            $(document).ready(function() {
                // Add click event to category links
                $('.category-item a').on('click', function(e) {
                    e.preventDefault();

                    // Remove active class from all category links
                    $('.category-item a').removeClass('active');

                    // Add active class to the clicked category link
                    $(this).addClass('active');

                    // Get the category ID from the href attribute
                    var catID = $(this).attr('href').split('cat=')[1] || '';

                    // Perform AJAX request to fetch and display the corresponding posts
                    $.ajax({
                        url: '<?php echo esc_js(admin_url('admin-ajax.php')); ?>',
                        type: 'GET',
                        data: {
                            action: 'category_filter_grid',
                            cat: catID
                        },
                        success: function(response) {
                            $('#category-posts-grid').html(response);
                        }
                    });
                });

                // Trigger click event on the "All Categories" link to show all posts by default
                $('.category-item a[href="?cat="]').trigger('click');
            });
        })(jQuery);
    </script>
<?php

    return ob_get_clean();
}
add_shortcode('category_filter_grid', 'category_filter_grid_shortcode');

// AJAX handler for category filter grid
add_action('wp_ajax_category_filter_grid', 'category_filter_grid_ajax_handler');
add_action('wp_ajax_nopriv_category_filter_grid', 'category_filter_grid_ajax_handler');

function category_filter_grid_ajax_handler()
{
    $query_args = array();

    // Check if a specific category is selected
    if (isset($_GET['cat']) && $_GET['cat'] != '') {
        $query_args['cat'] = $_GET['cat'];
    } else {
        $query_args['cat'] = '';
    }

    $query = new WP_Query($query_args);

    ob_start();
?>
    <section class="has_ae_slider elementor-section elementor-top-section elementor-element elementor-element-7776a34 elementor-section-boxed elementor-section-height-default elementor-section-height-default ae-bg-gallery-type-default" data-id="7776a34" data-element_type="section" data-settings="{&quot;background_background&quot;:&quot;classic&quot;,&quot;_ha_eqh_enable&quot;:false}">
        <div class="elementor-container elementor-column-gap-default">
            <div class="has_ae_slider elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-1c71cdb ae-bg-gallery-type-default" data-id="1c71cdb" data-element_type="column">
                <div class="elementor-widget-wrap elementor-element-populated">
                    <div class="elementor-element elementor-element-5be2076 elementor-grid-3 elementor-grid-tablet-2 elementor-grid-mobile-1 elementor-posts--thumbnail-top elementor-card-shadow-yes elementor-posts__hover-gradient elementor-widget elementor-widget-posts" data-id="5be2076" data-element_type="widget" data-settings="{&quot;cards_columns&quot;:&quot;3&quot;,&quot;cards_columns_tablet&quot;:&quot;2&quot;,&quot;cards_columns_mobile&quot;:&quot;1&quot;,&quot;cards_row_gap&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:35,&quot;sizes&quot;:[]},&quot;cards_row_gap_tablet&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]},&quot;cards_row_gap_mobile&quot;:{&quot;unit&quot;:&quot;px&quot;,&quot;size&quot;:&quot;&quot;,&quot;sizes&quot;:[]}}" data-widget_type="posts.cards">
                        <div class="elementor-widget-container">
                            <div class="elementor-posts-container elementor-posts elementor-posts--skin-cards elementor-grid elementor-has-item-ratio">
                                <?php
                                if ($query->have_posts()) {
                                    while ($query->have_posts()) {
                                        $query->the_post();
                                ?>
                                        <article <?php post_class('elementor-post elementor-grid-item'); ?>>
                                            <div class="elementor-post__card">
                                                <a class="elementor-post__thumbnail__link" href="<?php the_permalink(); ?>">
                                                    <div class="elementor-post__thumbnail">
                                                        <?php
                                                        if (has_post_thumbnail()) {
                                                            the_post_thumbnail('medium');
                                                        } else {
                                                            echo '<img src="' . get_template_directory_uri() . '/placeholder-image.jpg" alt="Placeholder Image">';
                                                        }
                                                        ?>
                                                    </div>
                                                </a>
                                                <div class="elementor-post__badge"><?php the_category(', '); ?></div>
                                                <div class="elementor-post__text">
                                                    <h3 class="elementor-post__title">
                                                        <a href="<?php the_permalink(); ?>">
                                                            <?php the_title(); ?>
                                                        </a>
                                                    </h3>
                                                    <div class="elementor-post__excerpt">
                                                        <?php the_excerpt(); ?>
                                                    </div>
                                                    <a class="elementor-post__read-more" href="<?php the_permalink(); ?>" aria-label="Read more about <?php the_title(); ?>">
                                                        Read More »
                                                    </a>
                                                </div>
                                                <div class="elementor-post__meta-data">
                                                    <span class="elementor-post-date">
                                                        <?php the_date(); ?>
                                                    </span>
                                                </div>
                                            </div>
                                        </article>
                                <?php
                                    }
                                } else {
                                    echo '<p>No posts found.</p>';
                                }

                                wp_reset_postdata();
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php
    $response = ob_get_clean();
    echo $response;
    die();
}
function add_meta_tag_to_header()
{
    echo '<meta name="p:domain_verify" content="38562cd7a390151b7c82219f6a2e0108" />';
}
add_action('wp_head', 'add_meta_tag_to_header', 999);

function site_our_work_slider_carousal_list()
{
?>
    <script type="text/javascript">
        jQuery(document).ready(function() {
            jQuery('button.owl-dot').each(function() {
                if (!jQuery(this).attr('title')) {
                    jQuery(this).attr('title', 'Carousel Dot');
                }
                jQuery(this).attr('aria-label', jQuery(this).attr('title'));
            });
        });
    </script>
<?php
}
add_action('wp_footer', 'site_our_work_slider_carousal_list');

add_action('template_redirect', 'redirect_missing_images');

function redirect_missing_images()
{
    if (is_404() && strpos($_SERVER['REQUEST_URI'], '/wp-content/uploads/') !== false) {
        wp_redirect(home_url('/'), 301);
        exit;
    }
}
/** handle the inspiration page searchform ajax callback function start - DEV*/
function handle_ajax_search()
{
    global $wpdb;
    $query = isset($_POST['query']) ? sanitize_text_field($_POST['query']) : '';

    $sql = $wpdb->prepare(
        "SELECT ID FROM $wpdb->posts 
        WHERE post_title LIKE %s 
        AND post_type = 'post' 
        AND post_status = 'publish'",
        '%' . $wpdb->esc_like($query) . '%'
    );

    $post_ids = $wpdb->get_col($sql);

    $html = '';

    if (!empty($post_ids)) {
        foreach ($post_ids as $post_id) {
            $post_details = get_post($post_id);
            $char_limit = 100;
            $content = $post_details->post_content;
            $post_contents = substr(strip_tags($content), 0, $char_limit);
            $categories = get_the_category($post_details->ID);
            $category_names = array();

            if (!empty($categories)) {
                foreach ($categories as $category) {
                    $category_names[] = esc_html($category->name);
                }
            }
            $category_list = implode(', ', $category_names);
            $formatted_date = get_the_date('F j, Y', $post_details->ID);
            $html .= '<div class="np-inspiration-heading-wrap-container">';
            $html .= '<div class="np-inspiration-heading-container">
            <div class="np-inspiration-items">
            <p class="np-post-categories">Categories: ' . $category_list . '</p>
            <div class="np-inspiration-image">
            <a href="' . get_permalink($post_details->ID) . '">
            <img src="' . wp_get_attachment_url(get_post_thumbnail_id($post_details->ID)) . '" alt="' . esc_attr($post_details->post_title) . '">
            </a>
            </div>
            <div class="np-inspiration-heading-text">
            <h5><a href="' . get_permalink($post_details->ID) . '">' . esc_html($post_details->post_title) . '</a></h5>
            <p>' . esc_html($post_contents) . '</p>
            <div class="np-read-more-main"><a class="np-site-know-more" href="' . get_permalink($post_details->ID) . '">READ MORE</a><i class="fa fa-angle-double-right"></i></div>
            </div>
            <div> <p class="np-post-date">' . esc_html($formatted_date) . '</p></div>
            </div>
            </div>';
            $html .= '</div>';
        }
    } else {
        $html .= '<p>No results found.</p>';
    }

    wp_send_json_success($html);
}

add_action('wp_ajax_ajax_search', 'handle_ajax_search');
add_action('wp_ajax_nopriv_ajax_search', 'handle_ajax_search');
/** handle the inspiration page searchform ajax callback function end - DEV*/
