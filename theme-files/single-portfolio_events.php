<?php

/**
 * Premium Portfolio Case Study Template
 * Single Portfolio Page with Hero, Journey, Outcomes, and CTA sections
 * Supports ACF fields with Tailwind CDN for responsive design
 */

get_header();
$id = get_the_ID();

// Featured Image
$image = wp_get_attachment_image_src(get_post_thumbnail_id($id), 'full');
$image_id = get_post_thumbnail_id($id);
$alt_text = get_post_meta($image_id, '_wp_attachment_image_alt', true);
$image_url = (!empty($image) ? $image[0] : '');

// ACF Fields - Try new premium fields first, then fallback to old fields
$hero = get_field('hero_section', $id);
if (empty($hero)) {
    // Fallback for old portfolio structure
    $hero = [
        'eyebrow_text' => 'CASE STUDY',
        'subheading' => get_field('subtitle', $id) ?: get_field('event_type', $id) ?: '',
        'overlay_opacity' => 50
    ];
}

$snapshot = get_field('project_snapshot', $id);
if (empty($snapshot)) {
    // Fallback to old fields
    $snapshot = [
        'client' => get_field('client', $id) ?: '',
        'event_type' => get_field('event_type', $id) ?: '',
        'location' => get_field('location', $id) ?: '',
        'date' => get_field('date', $id) ?: '',
        'guests' => get_field('guests', $id) ?: '',
        'services' => get_field('services', $id) ?: ''
    ];
}

$opening = get_field('opening_statement', $id);
if (empty($opening)) {
    // Fallback to old description
    $opening = get_field('description', $id) ?: '';
}

$context = get_field('context_section', $id);
if (empty($context)) {
    $context = [
        'title' => 'Context',
        'eyebrow' => 'The Brief',
        'paragraphs' => get_field('context', $id) ?: '',
        'image' => get_post_thumbnail_id($id) ? wp_get_attachment_image_src(get_post_thumbnail_id($id), 'full') : null
    ];
}

$approach = get_field('strategic_approach', $id);
if (empty($approach)) {
    $approach = [
        'eyebrow' => 'Strategic Approach',
        'headline' => 'Our Approach',
        'background_color' => 'subtle-gray',
        'principles' => []
    ];
}

$journey = get_field('experience_journey', $id);
if (empty($journey)) {
    // Fallback for old structure
    $journey = get_field('journey', $id) ?: [];
}

$featured = get_field('featured_moment', $id);
if (empty($featured)) {
    $featured = [
        'image' => get_post_thumbnail_id($id) ? wp_get_attachment_image_src(get_post_thumbnail_id($id), 'full') : null,
        'quote' => get_field('highlight', $id) ?: '',
        'overlay_opacity' => 50
    ];
}

$outcomes = get_field('outcomes_impact', $id);
if (empty($outcomes)) {
    $outcomes = [
        'eyebrow' => 'Results',
        'title' => 'Outcomes & Impact',
        'items' => (array) get_field('outcomes', $id) ?: []
    ];
}

$why = get_field('why_it_worked', $id);
if (empty($why)) {
    $why = [
        'eyebrow' => 'Reflection',
        'title' => 'Why This Worked',
        'reasons' => []
    ];
}

$cta = get_field('cta_section', $id);
if (empty($cta)) {
    $cta = [
        'text' => 'Ready to create something extraordinary?',
        'button_text' => 'Start a conversation',
        'button_link' => ['url' => '#contact', 'title' => 'Contact Us']
    ];
}
?>

<?php get_header(); ?>

<style>
    /* Inline CSS Variables for Premium Portfolio */
    :root {
        --off-white: #FAFAF8;
        --charcoal: #232323;
        --warm-gray: #6B6B6B;
        --light-gray: #E8E8E6;
        --subtle-gray: #F3F3F1;
    }
</style>

<div class="premium-portfolio antialiased overflow-x-hidden" style="background-color: var(--off-white); color: var(--charcoal);">

    <!-- 1️⃣ HERO SECTION -->
    <header class="section-hero">
        <div class="hero-background">
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($alt_text); ?>" loading="lazy">
        </div>
        <div class="hero-overlay" style="<?php echo isset($hero['overlay_opacity']) ? 'opacity: ' . ($hero['overlay_opacity'] / 100) . ';' : ''; ?>"></div>

        <div class="container hero-content">
            <div class="reveal active">
                <?php if (!empty($hero['eyebrow_text'])): ?>
                    <p class="hero-eyebrow"><?php echo esc_html($hero['eyebrow_text']); ?></p>
                    <div class="accent-line" style="background-color: rgba(255,255,255,0.4); margin-bottom: 1.5rem;"></div>
                <?php endif; ?>

                <h1 class="hero-headline"><?php echo esc_html(get_the_title($id)); ?></h1>

                <?php if (!empty($hero['subheading'])): ?>
                    <p class="hero-subheading"><?php echo esc_html($hero['subheading']); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <div class="scroll-indicator">
            <div class="scroll-line"></div>
            <span class="text-xs tracking-ultra-wide uppercase">Scroll</span>
        </div>
    </header>

    <!-- 2️⃣ PROJECT SNAPSHOT -->
    <?php if (!empty($snapshot)): ?>
        <section class="section-snapshot">
            <div class="container mx-auto px-8 md:px-16 lg:px-24">
                <div class="snapshot-grid">
                    <?php
                    $snapshot_items = [
                        'Client' => $snapshot['client'] ?? '',
                        'Type' => $snapshot['event_type'] ?? '',
                        'Location' => $snapshot['location'] ?? '',
                        'Date' => $snapshot['date'] ?? '',
                        'Guests' => $snapshot['guests'] ?? '',
                        'Services' => $snapshot['services'] ?? '',
                    ];

                    $delay = 1;
                    foreach ($snapshot_items as $label => $value):
                        if (!empty($value)):
                    ?>
                            <div class="snapshot-item reveal reveal-delay-<?php echo min($delay, 6); ?>">
                                <p class="snapshot-label"><?php echo esc_html($label); ?></p>
                                <p class="snapshot-value"><?php echo esc_html($value); ?></p>
                            </div>
                    <?php
                            $delay++;
                        endif;
                    endforeach;
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- 3️⃣ OPENING STATEMENT -->
    <?php if (!empty($opening)): ?>
        <section class="section-opening">
            <div class="container mx-auto px-8 md:px-16 lg:px-24">
                <div class="opening-container reveal">
                    <div class="accent-line mb-10" style="background-color: var(--charcoal);"></div>
                    <p class="opening-statement"><?php echo esc_html($opening); ?></p>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- 4️⃣ CONTEXT & OBJECTIVE -->
    <?php if (!empty($context)): ?>
        <section class="section-context">
            <div class="container mx-auto px-8 md:px-16 lg:px-24">
                <div class="context-grid">
                    <div class="context-content reveal">
                        <?php if (!empty($context['eyebrow'])): ?>
                            <p class="eyebrow-text mb-4"><?php echo esc_html($context['eyebrow']); ?></p>
                        <?php endif; ?>

                        <h2><?php echo esc_html($context['title'] ?? 'Context'); ?></h2>

                        <?php if (!empty($context['paragraphs'])): ?>
                            <div class="mt-6">
                                <?php
                                $paragraphs = explode("\n\n", $context['paragraphs']);
                                foreach ($paragraphs as $para):
                                    if (!empty(trim($para))):
                                        echo '<p class="context-paragraph">' . wp_kses_post(nl2br($para)) . '</p>';
                                    endif;
                                endforeach;
                                ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($context['image'])): ?>
                        <div class="context-image-wrap reveal reveal-delay-1">
                            <img src="<?php echo esc_url($context['image']['url']); ?>" alt="<?php echo esc_attr($context['image']['alt']); ?>" loading="lazy" class="img-hover">
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- 4️⃣.5️⃣ PORTFOLIO GALLERY AS EXPERIENCE JOURNEY (Legacy Portfolio Items from "Portfolio Events Extra" ACF Group) -->
    <?php
    // Load from legacy ACF field: portfolio_single_gallery (from "Portfolio Events Extra" group)
    // Display as alternating journey blocks matching the Experience Journey design pattern
    if (have_rows('portfolio_single_gallery', $id)):
    ?>
        <section class="section-gallery-journey">
            <div class="container mx-auto px-8 md:px-16 lg:px-24">
                <div class="gallery-journey-blocks">
                    <?php
                    $gallery_index = 0;
                    while (have_rows('portfolio_single_gallery', $id)) : the_row();
                        $is_template = get_sub_field('is_template');
                        $img = get_sub_field('image');
                        $image_link = (!empty($img) ? $img['url'] : '');
                        $image_alt = (!empty($img) ? $img['alt'] : '');
                        $title = get_sub_field('title');
                        $description = get_sub_field('description', false, false);

                        // Alternate layout: even indices left image, odd indices right image
                        $is_reverse = ($gallery_index % 2 === 1);
                    ?>
                        <div class="gallery-journey-block <?php echo $is_reverse ? 'reverse' : ''; ?>">
                            <!-- Image -->
                            <?php if (!empty($image_link) && $is_template !== 'youtube'): ?>
                                <div class="gallery-journey-image reveal">
                                    <img src="<?php echo esc_url($image_link); ?>" alt="<?php echo esc_attr($image_alt); ?>" loading="lazy" class="img-hover">
                                </div>
                            <?php endif; ?>

                            <!-- Content -->
                            <div class="gallery-journey-content reveal reveal-delay-1">
                                <?php if (!empty($title)): ?>
                                    <h3 class="gallery-journey-title"><?php echo esc_html($title); ?></h3>
                                <?php endif; ?>

                                <?php if (!empty($description)): ?>
                                    <div class="gallery-journey-description">
                                        <?php echo wp_kses_post($description); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php
                        $gallery_index++;
                    endwhile;
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- 5️⃣ STRATEGIC APPROACH -->
    <?php if (!empty($approach)): ?>
        <section class="section-approach <?php echo 'bg-' . ($approach['background_color'] ?? 'subtle'); ?>">
            <div class="container mx-auto px-8 md:px-16 lg:px-24">
                <div class="approach-header reveal">
                    <?php if (!empty($approach['eyebrow'])): ?>
                        <p class="eyebrow-text mb-4"><?php echo esc_html($approach['eyebrow']); ?></p>
                    <?php endif; ?>
                    <h2 class="approach-headline"><?php echo esc_html($approach['headline'] ?? 'Strategic Approach'); ?></h2>
                </div>

                <?php if (!empty($approach['principles'])): ?>
                    <div class="principles-grid">
                        <?php
                        $delay = 1;
                        foreach ($approach['principles'] as $principle):
                        ?>
                            <div class="principle-item reveal reveal-delay-<?php echo min($delay, 6); ?>">
                                <p class="principle-number"><?php echo esc_html($principle['number']); ?></p>
                                <h3 class="principle-title"><?php echo esc_html($principle['title']); ?></h3>
                                <p class="principle-description"><?php echo esc_html($principle['description']); ?></p>
                            </div>
                        <?php
                            $delay++;
                        endforeach;
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- 6️⃣ EXPERIENCE JOURNEY -->
    <?php if (!empty($journey) && is_array($journey)): ?>
        <section class="section-journey">
            <div class="container mx-auto px-8 md:px-16 lg:px-24">
                <div class="journey-blocks">
                    <?php
                    $block_index = 0;
                    foreach ($journey as $block):
                        $is_reverse = ($block['image_position'] === 'right') || ($block_index % 2 === 1);
                    ?>
                        <div class="journey-block <?php echo $is_reverse ? 'reverse' : ''; ?>">
                            <!-- Image -->
                            <?php if (!empty($block['image'])): ?>
                                <div class="journey-image-wrap reveal">
                                    <img src="<?php echo esc_url($block['image']['url']); ?>" alt="<?php echo esc_attr($block['image']['alt']); ?>" loading="lazy" class="img-hover">
                                </div>
                            <?php endif; ?>

                            <!-- Content -->
                            <div class="journey-content reveal reveal-delay-1">
                                <?php if (!empty($block['timing_label'])): ?>
                                    <span class="journey-timing"><?php echo esc_html($block['timing_label']); ?></span>
                                <?php endif; ?>

                                <h3><?php echo esc_html($block['title']); ?></h3>

                                <?php if (!empty($block['paragraphs'])): ?>
                                    <div class="journey-text">
                                        <?php
                                        $paragraphs = explode("\n\n", $block['paragraphs']);
                                        foreach ($paragraphs as $para):
                                            if (!empty(trim($para))):
                                                echo '<p class="journey-paragraph">' . wp_kses_post(nl2br($para)) . '</p>';
                                            endif;
                                        endforeach;
                                        ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php
                        $block_index++;
                    endforeach;
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- 7️⃣ FEATURED MOMENT -->
    <?php if (!empty($featured)): ?>
        <section class="section-featured">
            <div class="featured-background">
                <img src="<?php echo esc_url($featured['image']['url']); ?>" alt="<?php echo esc_attr($featured['image']['alt']); ?>" loading="lazy">
            </div>
            <div class="featured-overlay" style="<?php echo isset($featured['overlay_opacity']) ? 'opacity: ' . ($featured['overlay_opacity'] / 100) . ';' : ''; ?>"></div>

            <div class="featured-content reveal">
                <div class="featured-accent" style="background-color: rgba(255,255,255,0.4);"></div>
                <p class="featured-quote"><?php echo esc_html($featured['quote']); ?></p>
            </div>
        </section>
    <?php endif; ?>

    <!-- 8️⃣ OUTCOMES & IMPACT -->
    <?php if (!empty($outcomes)): ?>
        <section class="section-outcomes">
            <div class="container mx-auto px-8 md:px-16 lg:px-24">
                <div class="outcomes-header reveal">
                    <?php if (!empty($outcomes['eyebrow'])): ?>
                        <p class="eyebrow-text mb-4"><?php echo esc_html($outcomes['eyebrow']); ?></p>
                    <?php endif; ?>
                    <h2 class="outcomes-title"><?php echo esc_html($outcomes['title']); ?></h2>
                </div>

                <?php if (!empty($outcomes['items'])): ?>
                    <div class="outcomes-grid">
                        <?php
                        $delay = 1;
                        foreach ($outcomes['items'] as $item):
                        ?>
                            <div class="outcome-item reveal reveal-delay-<?php echo min($delay, 6); ?>">
                                <div class="outcome-divider"></div>
                                <p class="outcome-number"><?php echo esc_html($item['number']); ?></p>
                                <p class="outcome-text"><?php echo esc_html($item['text']); ?></p>
                            </div>
                        <?php
                            $delay++;
                        endforeach;
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- 9️⃣ WHY IT WORKED -->
    <?php if (!empty($why)): ?>
        <section class="section-why">
            <div class="container mx-auto px-8 md:px-16 lg:px-24">
                <div class="why-header reveal">
                    <?php if (!empty($why['eyebrow'])): ?>
                        <p class="eyebrow-text mb-4"><?php echo esc_html($why['eyebrow']); ?></p>
                    <?php endif; ?>
                    <h2 class="why-title"><?php echo esc_html($why['title']); ?></h2>
                </div>

                <?php if (!empty($why['reasons'])): ?>
                    <ul class="reasons-list reveal reveal-delay-1">
                        <?php foreach ($why['reasons'] as $reason): ?>
                            <li class="reason-item">
                                <span class="reason-marker"></span>
                                <span class="reason-text"><?php echo esc_html($reason['text']); ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- 🔟 FINAL CTA -->
    <?php if (!empty($cta)): ?>
        <section class="section-cta">
            <div class="container mx-auto px-8 md:px-16 lg:px-24 reveal">
                <div class="cta-accent" style="background-color: var(--charcoal);"></div>

                <?php if (!empty($cta['text'])): ?>
                    <p class="cta-text"><?php echo esc_html($cta['text']); ?></p>
                <?php endif; ?>

                <?php if (!empty($cta['button_link'])): ?>
                    <a href="<?php echo esc_url($cta['button_link']['url']); ?>"
                        class="cta-button"
                        <?php echo !empty($cta['button_link']['target']) ? 'target="' . esc_attr($cta['button_link']['target']) . '"' : ''; ?>>
                        <?php echo esc_html($cta['button_text'] ?? 'Start a conversation'); ?>
                    </a>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- Related Projects (Optional Legacy Section) -->
    <?php
    $related_query = new WP_Query(array(
        'post_type' => 'portfolio_events',
        'posts_per_page' => 2,
        'post__not_in' => array($id),
    ));

    if ($related_query->have_posts()):
    ?>
        <section class="section-related py-32 md:py-44 bg-subtle-gray">
            <div class="container mx-auto px-8 md:px-16 lg:px-24">
                <h2 class="text-3xl md:text-4xl font-serif mb-12 reveal">Relevant Projects</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <?php
                    $delay = 1;
                    while ($related_query->have_posts()):
                        $related_query->the_post();
                        $rel_id = get_the_ID();
                        $rel_image = wp_get_attachment_image_src(get_post_thumbnail_id($rel_id), 'large');
                        $rel_image_url = !empty($rel_image) ? $rel_image[0] : '';
                        $rel_alt = get_post_meta(get_post_thumbnail_id($rel_id), '_wp_attachment_image_alt', true);
                    ?>
                        <a href="<?php echo esc_url(get_permalink($rel_id)); ?>" class="related-item reveal reveal-delay-<?php echo min($delay, 6); ?>">
                            <div class="relative overflow-hidden h-80 mb-4">
                                <img src="<?php echo esc_url($rel_image_url); ?>" alt="<?php echo esc_attr($rel_alt); ?>" class="w-full h-full object-cover img-hover">
                            </div>
                            <h3 class="text-xl font-serif"><?php echo esc_html(get_the_title($rel_id)); ?></h3>
                        </a>
                    <?php
                        $delay++;
                    endwhile;
                    wp_reset_postdata();
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</div><!-- end premium-portfolio -->

<?php get_footer(); ?>