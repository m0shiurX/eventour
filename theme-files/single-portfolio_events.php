<?php

/**
 * Premium Portfolio Case Study Template
 * Single Portfolio Page with Hero, Journey, Outcomes, and CTA sections
 * Pure CSS version - No Tailwind dependency
 * 
 * ACF Fields (from acf-portfolio-case-study.json):
 * - hero_subheading
 * - snapshot_enabled, snapshot_client, snapshot_type, snapshot_location, snapshot_date, snapshot_guests, snapshot_services
 * - opening_enabled, opening_quote
 * - context_title, context_description, context_image
 * - approach_enabled, approach_title, approach_description, approach_principles (repeater)
 * - journey_blocks (repeater with label, title, image, description)
 * - quotation_enabled, quotation_image, quotation_text
 * - outcomes_enabled, outcomes_paragraph, outcomes_statements (repeater)
 * - why_worked_reasons (repeater)
 * - cta_text, cta_button_text, cta_button_link
 */

get_header();

// Start the Loop
while (have_posts()) : the_post();

    $id = get_the_ID();

    // Featured Image
    $featured_image = wp_get_attachment_image_src(get_post_thumbnail_id($id), 'full');
    $featured_image_url = $featured_image[0] ?? '';
    $featured_image_alt = get_post_meta(get_post_thumbnail_id($id), '_wp_attachment_image_alt', true) ?: get_the_title();

    // Hero
    $hero_subheading = get_field('hero_subheading', $id);

    // Project Snapshot
    $snapshot_enabled = get_field('snapshot_enabled', $id);
    $snapshot_client = get_field('snapshot_client', $id);
    $snapshot_type = get_field('snapshot_type', $id);
    $snapshot_location = get_field('snapshot_location', $id);
    $snapshot_date = get_field('snapshot_date', $id);
    $snapshot_guests = get_field('snapshot_guests', $id);
    $snapshot_services = get_field('snapshot_services', $id);

    // Opening Statement
    $opening_enabled = get_field('opening_enabled', $id);
    $opening_quote = get_field('opening_quote', $id);

    // Context & Objective
    $context_title = get_field('context_title', $id);
    $context_description = get_field('context_description', $id);
    $context_image = get_field('context_image', $id);

    // The Brief
    $brief_title = get_field('brief_title', $id);
    $brief_description = get_field('brief_description', $id);
    $hide_post_content = get_field('hide_post_content', $id);

    // Strategic Approach
    $approach_enabled = get_field('approach_enabled', $id);
    $approach_title = get_field('approach_title', $id) ?: 'Strategic Approach';
    $approach_description = get_field('approach_description', $id);
    $approach_principles = get_field('approach_principles', $id);

    // Experience Journey
    $journey_blocks = get_field('journey_blocks', $id);

    // Featured Quotation
    $quotation_enabled = get_field('quotation_enabled', $id);
    $quotation_image = get_field('quotation_image', $id);
    $quotation_text = get_field('quotation_text', $id);

    // Outcomes & Impact
    $outcomes_enabled = get_field('outcomes_enabled', $id);
    $outcomes_paragraph = get_field('outcomes_paragraph', $id);
    $outcomes_statements = get_field('outcomes_statements', $id);

    // Why It Worked
    $why_worked_reasons = get_field('why_worked_reasons', $id);

    // CTA Section
    $cta_text = get_field('cta_text', $id) ?: 'Looking to design an experience with intention?';
    $cta_button_text = get_field('cta_button_text', $id) ?: 'Start a conversation';
    $cta_button_link = get_field('cta_button_link', $id);

    // Gallery Images
    $gallery_images = get_field('portfolio_gallery', $id);

?>

    <div class="premium-portfolio">
        <!-- HERO SECTION -->
        <header class="section-hero">
            <div class="hero-background">
                <?php if ($featured_image_url) : ?>
                    <img src="<?php echo esc_url($featured_image_url); ?>"
                        alt="<?php echo esc_attr($featured_image_alt); ?>">
                <?php endif; ?>
                <div class="hero-overlay"></div>
            </div>

            <div class="container hero-content reveal active">
                <?php if ($hero_subheading) : ?>
                    <p class="hero-subtitle"><?php echo esc_html($hero_subheading); ?></p>
                <?php endif; ?>
                <h1 class="hero-title"><?php echo esc_html(get_the_title()); ?></h1>
            </div>

            <div class="scroll-indicator">
                <div class="scroll-indicator-line"></div>
                <span class="scroll-indicator-text">Scroll</span>
            </div>
        </header>

        <!-- PROJECT SNAPSHOT -->
        <?php if ($snapshot_enabled) :
            $snapshot_items = [
                'Client' => $snapshot_client,
                'Type' => $snapshot_type,
                'Location' => $snapshot_location,
                'Date' => $snapshot_date,
                'Guests' => $snapshot_guests,
                'Services' => $snapshot_services,
            ];
            $has_snapshot_data = array_filter($snapshot_items);
            if ($has_snapshot_data) :
        ?>
                <section class="section-snapshot">
                    <div class="container">
                        <div class="snapshot-grid">
                            <?php
                            $current_item = 0;
                            foreach ($snapshot_items as $label => $value) :
                                if (!empty($value)) :
                                    $current_item++;
                                    $delay = min($current_item, 6); // Cap delay at 6
                            ?>
                                    <div class="snapshot-item reveal reveal-delay-<?php echo $delay; ?>">
                                        <span class="snapshot-label"><?php echo esc_html($label); ?></span>
                                        <span class="snapshot-value"><?php echo esc_html($value); ?></span>
                                    </div>
                            <?php
                                endif;
                            endforeach;
                            ?>
                        </div>
                    </div>
                </section>
        <?php
            endif;
        endif;
        ?>

        <!-- OPENING STATEMENT -->
        <?php if ($opening_enabled && $opening_quote) : ?>
            <section class="section-opening">
                <div class="container opening-container reveal">
                    <div class="accent-line opening-accent"></div>
                    <p class="opening-quote">
                        "<?php echo esc_html($opening_quote); ?>"
                    </p>
                </div>
            </section>
        <?php endif; ?>

        <!-- CONTEXT & BRIEF -->
        <?php if ($context_title || $context_description || ($context_image && !empty($context_image['url'])) || $brief_title || $brief_description) : ?>
            <section class="section-context">
                <div class="container">
                    <?php if ($context_title || $context_description || ($context_image && !empty($context_image['url']))) : ?>
                        <div class="context-grid">
                            <div class="context-content reveal">
                                <span class="context-eyebrow">The Context</span>
                                <?php if ($context_title) : ?>
                                    <h2 class="context-title"><?php echo esc_html($context_title); ?></h2>
                                <?php endif; ?>

                                <?php if ($context_description) : ?>
                                    <div class="context-description">
                                        <?php echo wp_kses_post($context_description); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php if ($context_image && !empty($context_image['url'])) : ?>
                                <div class="context-image-wrap reveal reveal-delay-1">
                                    <img src="<?php echo esc_url($context_image['url']); ?>"
                                        alt="<?php echo esc_attr($context_image['alt'] ?: $context_title); ?>">
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($brief_title || $brief_description) : ?>
                        <div class="brief-section">
                            <div class="brief-container">
                                <div class="brief-content reveal">
                                    <?php if ($brief_title) : ?>
                                        <h2 class="brief-title"><?php echo esc_html($brief_title); ?></h2>
                                    <?php endif; ?>

                                    <?php if ($brief_description) : ?>
                                        <div class="brief-description">
                                            <?php echo wp_kses_post($brief_description); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- Fallback Original Content -->
        <?php
        if (!$hide_post_content) :
            $post_content = get_the_content();
            if (!empty(trim(strip_tags($post_content)))) :
        ?>
                <div class="container post-body context-description">
                    <?php the_content(); ?>
                </div>
        <?php
            endif;
        endif;
        ?>

        <!-- STRATEGIC APPROACH -->
        <?php if ($approach_enabled) : ?>
            <section class="section-approach">
                <div class="container">
                    <div class="approach-header reveal">
                        <span class="approach-eyebrow">Strategic Approach</span>
                        <?php if ($approach_title) : ?>
                            <h2 class="approach-title"><?php echo esc_html($approach_title); ?></h2>
                        <?php endif; ?>
                        <?php if ($approach_description) : ?>
                            <div class="approach-description">
                                <?php echo wp_kses_post($approach_description); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if ($approach_principles && is_array($approach_principles) && count($approach_principles) > 0) : ?>
                        <div class="principles-grid">
                            <?php
                            $principle_num = 1;
                            foreach ($approach_principles as $principle) :
                            ?>
                                <div class="principle-item reveal reveal-delay-<?php echo $principle_num; ?>">
                                    <p class="principle-number"><?php echo str_pad($principle_num, 2, '0', STR_PAD_LEFT); ?></p>
                                    <?php if (!empty($principle['title'])) : ?>
                                        <h3 class="principle-title"><?php echo esc_html($principle['title']); ?></h3>
                                    <?php endif; ?>
                                    <?php if (!empty($principle['description'])) : ?>
                                        <p class="principle-description"><?php echo esc_html($principle['description']); ?></p>
                                    <?php endif; ?>
                                </div>
                            <?php
                                $principle_num++;
                            endforeach;
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- EXPERIENCE JOURNEY -->
        <?php if ($journey_blocks && is_array($journey_blocks)) : ?>
            <section class="section-journey">
                <div class="container">
                    <div class="journey-blocks">
                        <?php
                        $block_index = 0;
                        foreach ($journey_blocks as $block) :
                            $is_reverse = ($block_index % 2 !== 0);
                            $block_image = $block['image'] ?? null;
                            $block_title = $block['title'] ?? '';
                            $block_label = $block['label'] ?? '';
                            $block_description = $block['description'] ?? '';
                        ?>
                            <div class="journey-block<?php echo $is_reverse ? ' reverse' : ''; ?>">
                                <div class="journey-image-wrap reveal">
                                    <?php if ($block_image) : ?>
                                        <img src="<?php echo esc_url($block_image['url']); ?>"
                                            alt="<?php echo esc_attr($block_image['alt'] ?: $block_title); ?>"
                                            class="journey-image">
                                    <?php endif; ?>
                                </div>
                                <div class="journey-content reveal reveal-delay-1">
                                    <?php if ($block_label) : ?>
                                        <span class="journey-label"><?php echo esc_html($block_label); ?></span>
                                    <?php endif; ?>
                                    <?php if ($block_title) : ?>
                                        <h3 class="journey-title"><?php echo esc_html($block_title); ?></h3>
                                    <?php endif; ?>
                                    <?php if ($block_description) : ?>
                                        <div class="journey-description">
                                            <?php echo wp_kses_post($block_description); ?>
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

        <!-- FEATURED QUOTATION -->
        <?php if ($quotation_enabled && ($quotation_text || $quotation_image)) : ?>
            <section class="section-quotation">
                <div class="quotation-background">
                    <?php if ($quotation_image) : ?>
                        <img src="<?php echo esc_url($quotation_image['url']); ?>"
                            alt="<?php echo esc_attr($quotation_image['alt'] ?: 'Featured moment'); ?>">
                    <?php elseif ($featured_image_url) : ?>
                        <img src="<?php echo esc_url($featured_image_url); ?>"
                            alt="<?php echo esc_attr($featured_image_alt); ?>">
                    <?php endif; ?>
                    <div class="quotation-overlay"></div>
                </div>
                <?php if ($quotation_text) : ?>
                    <div class="quotation-content reveal">
                        <div class="accent-line accent-line--light accent-line--center quotation-accent"></div>
                        <p class="quotation-text">
                            "<?php echo esc_html($quotation_text); ?>"
                        </p>
                    </div>
                <?php endif; ?>
            </section>
        <?php endif; ?>

        <!-- OUTCOMES & IMPACT -->
        <?php if ($outcomes_enabled && ($outcomes_paragraph || $outcomes_statements)) : ?>
            <section class="section-outcomes">
                <div class="container outcomes-container">
                    <div class="reveal">
                        <span class="outcomes-eyebrow">Results</span>
                        <h2 class="outcomes-title">Outcomes & Impact</h2>
                    </div>

                    <?php if ($outcomes_paragraph) : ?>
                        <p class="outcomes-paragraph reveal"><?php echo esc_html($outcomes_paragraph); ?></p>
                    <?php endif; ?>

                    <?php if ($outcomes_statements && is_array($outcomes_statements)) : ?>
                        <div class="outcomes-grid">
                            <?php
                            $outcome_num = 1;
                            foreach ($outcomes_statements as $outcome) :
                                $statement = $outcome['statement'] ?? '';
                                if ($statement) :
                            ?>
                                    <div class="outcome-item reveal reveal-delay-<?php echo $outcome_num; ?>">
                                        <div class="outcome-line"></div>
                                        <p class="outcome-number"><?php echo str_pad($outcome_num, 2, '0', STR_PAD_LEFT); ?></p>
                                        <p class="outcome-statement"><?php echo esc_html($statement); ?></p>
                                    </div>
                            <?php
                                    $outcome_num++;
                                endif;
                            endforeach;
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
            </section>
        <?php endif; ?>

        <!-- WHY IT WORKED -->
        <?php if ($why_worked_reasons && is_array($why_worked_reasons)) : ?>
            <section class="section-why-worked">
                <div class="container why-worked-container">
                    <div class="why-worked-header reveal">
                        <span class="why-worked-eyebrow">Reflection</span>
                        <h2 class="why-worked-title">Why This Worked</h2>
                    </div>
                    <ul class="reasons-list reveal">
                        <?php foreach ($why_worked_reasons as $reason_item) :
                            $reason = $reason_item['reason'] ?? '';
                            if ($reason) :
                        ?>
                                <li class="reason-item">
                                    <span class="reason-marker">✓</span>
                                    <span class="reason-text"><?php echo esc_html($reason); ?></span>
                                </li>
                        <?php
                            endif;
                        endforeach;
                        ?>
                    </ul>
                </div>
            </section>
        <?php endif; ?>

        <!-- GALLERY -->
        <?php if ($gallery_images):
            $total_images = count($gallery_images);
            $display_limit = 4;
            $visible_images = array_slice($gallery_images, 0, $display_limit);

            // Prepare JSON data for JS Lightbox
            $gallery_data = [];
            foreach ($gallery_images as $img) {
                $id = is_array($img) ? $img['ID'] : $img;
                $url = wp_get_attachment_image_url($id, 'full');
                $gallery_data[] = ['src' => $url];
            }
        ?>
            <section class="section-gallery">
                <div class="container gallery-container">
                    <div class="gallery-header reveal">
                        <span class="gallery-eyebrow">Visuals</span>
                        <h2 class="gallery-title">Gallery</h2>
                    </div>

                    <div class="gallery-grid-compact">
                        <?php foreach ($visible_images as $index => $image):
                            $img_id = is_array($image) ? $image['ID'] : $image;
                            // Check if this is the last visible item AND we have more images hidden
                            $is_last_visible = ($index === $display_limit - 1) && ($total_images > $display_limit);
                            $more_count = $total_images - $display_limit;
                        ?>
                            <div class="gallery-item-compact reveal <?php echo $is_last_visible ? 'gallery-trigger-more' : ''; ?>"
                                data-index="<?php echo $index; ?>">

                                <?php echo wp_get_attachment_image($img_id, 'large', false, ['class' => 'gallery-image']); ?>

                                <?php if ($is_last_visible): ?>
                                    <div class="gallery-more-overlay">
                                        <span class="gallery-more-count">+<?php echo $more_count + 1; // Include this one in the count 
                                                                            ?></span>
                                        <span class="gallery-more-text">More</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <script>
                    window.portfolioGalleryImages = <?php echo json_encode($gallery_data); ?>;
                </script>
            </section>
        <?php endif; ?>

        <!-- FINAL CTA -->
        <footer class="section-cta">
            <div class="container reveal">
                <div class="accent-line accent-line--center cta-accent"></div>
                <?php if ($cta_text) : ?>
                    <p class="cta-text"><?php echo esc_html($cta_text); ?></p>
                <?php endif; ?>

                <?php $button_url = !empty($cta_button_link) ? $cta_button_link : '#contact'; ?>
                <a href="<?php echo esc_url($button_url); ?>" class="cta-button">
                    <?php echo esc_html($cta_button_text); ?>
                </a>
            </div>
        </footer>

    </div><!-- end premium-portfolio -->

<?php
endwhile; // End the Loop

get_footer();
?>