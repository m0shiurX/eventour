<?php

/**
 * Premium Portfolio Case Study Template
 * Single Portfolio Page with Hero, Journey, Outcomes, and CTA sections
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
?>

<!-- Tailwind Config (can be removed when migrating to pure CSS) -->
<script>
    if (typeof tailwind !== 'undefined') {
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Playfair Display"', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        'off-white': '#F9F9F7',
                        'charcoal': '#1A1A1A',
                        'subtle-gray': '#F0F0EE',
                    },
                    spacing: {
                        '128': '32rem',
                    }
                }
            }
        }
    }
</script>

<?php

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
$context_title = get_field('context_title', $id) ?: 'Context';
$context_description = get_field('context_description', $id);
$context_image = get_field('context_image', $id);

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
$cta_text = get_field('cta_text', $id);
$cta_button_text = get_field('cta_button_text', $id) ?: 'Start a conversation';
$cta_button_link = get_field('cta_button_link', $id);

?>

<div class="premium-portfolio antialiased overflow-x-hidden">

    <!-- 1️⃣ HERO SECTION -->
    <header class="relative w-full h-screen flex items-end pb-20 md:pb-32 overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <?php if ($featured_image_url) : ?>
                <img src="<?php echo esc_url($featured_image_url); ?>"
                    alt="<?php echo esc_attr($featured_image_alt); ?>"
                    class="w-full h-full object-cover opacity-90">
            <?php endif; ?>
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
        </div>

        <div class="container mx-auto px-6 md:px-12 relative z-10 text-white reveal active">
            <p class="text-sm md:text-base tracking-[0.2em] uppercase font-light mb-6 opacity-80">Case Study</p>
            <h1 class="font-serif text-5xl md:text-7xl lg:text-8xl leading-tight mb-4"><?php echo esc_html(get_the_title()); ?></h1>
            <?php if ($hero_subheading) : ?>
                <p class="text-xl md:text-2xl font-light opacity-90 max-w-xl"><?php echo esc_html($hero_subheading); ?></p>
            <?php endif; ?>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce text-white/50">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
            </svg>
        </div>
    </header>

    <!-- 2️⃣ PROJECT SNAPSHOT -->
    <?php if ($snapshot_enabled) :
        $snapshot_items = [
            'Client' => $snapshot_client,
            'Type' => $snapshot_type,
            'Location' => $snapshot_location,
            'Date' => $snapshot_date,
            'Guests' => $snapshot_guests,
            'Services' => $snapshot_services,
        ];

        // Check if any snapshot item has a value
        $has_snapshot_data = array_filter($snapshot_items);

        if ($has_snapshot_data) :
    ?>
            <section class="py-16 border-b border-gray-200">
                <div class="container mx-auto px-6 md:px-12">
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-8 text-sm font-sans tracking-wide">
                        <?php foreach ($snapshot_items as $label => $value) :
                            if (!empty($value)) :
                        ?>
                                <div class="reveal">
                                    <span class="block text-gray-400 mb-1 text-xs uppercase"><?php echo esc_html($label); ?></span>
                                    <span class="block font-medium"><?php echo esc_html($value); ?></span>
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

    <!-- 3️⃣ OPENING STATEMENT -->
    <?php if ($opening_enabled && $opening_quote) : ?>
        <section class="py-24 md:py-36">
            <div class="container mx-auto px-6 md:px-12 max-w-4xl">
                <p class="font-serif text-3xl md:text-4xl leading-relaxed text-charcoal reveal">
                    "<?php echo esc_html($opening_quote); ?>"
                </p>
            </div>
        </section>
    <?php endif; ?>

    <!-- 4️⃣ CONTEXT & OBJECTIVE -->
    <section class="pb-24">
        <div class="container mx-auto px-6 md:px-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">
                <div class="max-w-xl self-center reveal">
                    <h2 class="font-serif text-3xl mb-8"><?php echo esc_html($context_title); ?></h2>
                    <?php if ($context_description) : ?>
                        <div class="context-description space-y-6">
                            <?php echo wp_kses_post($context_description); ?>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if ($context_image && !empty($context_image['url'])) : ?>
                    <div class="h-[600px] w-full bg-gray-200 overflow-hidden reveal">
                        <img src="<?php echo esc_url($context_image['url']); ?>"
                            alt="<?php echo esc_attr($context_image['alt'] ?: $context_title); ?>"
                            class="w-full h-full object-cover hover:scale-105 transition-transform duration-1000">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 5️⃣ STRATEGIC APPROACH -->
    <?php if ($approach_enabled) : ?>
        <section class="py-24 bg-subtle-gray">
            <div class="container mx-auto px-6 md:px-12">
                <div class="mb-16 reveal">
                    <span class="text-xs font-bold tracking-widest uppercase text-gray-400 block mb-4">Strategic Approach</span>
                    <?php if ($approach_description) : ?>
                        <h2 class="font-serif text-5xl"><?php echo esc_html($approach_description); ?></h2>
                    <?php endif; ?>
                </div>

                <?php if ($approach_principles && is_array($approach_principles) && count($approach_principles) > 0) : ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 reveal">
                        <?php
                        $principle_num = 1;
                        foreach ($approach_principles as $principle) :
                        ?>
                            <div class="border-t border-gray-300 pt-6">
                                <p class="font-serif text-xl italic mb-2"><?php echo str_pad($principle_num, 2, '0', STR_PAD_LEFT); ?></p>
                                <?php if (!empty($principle['title'])) : ?>
                                    <h3 class="font-medium text-lg mb-2"><?php echo esc_html($principle['title']); ?></h3>
                                <?php endif; ?>
                                <?php if (!empty($principle['description'])) : ?>
                                    <p class="text-sm text-gray-500 font-light"><?php echo esc_html($principle['description']); ?></p>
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

    <!-- 6️⃣ EXPERIENCE JOURNEY -->
    <?php if ($journey_blocks && is_array($journey_blocks)) : ?>
        <section class="py-32">
            <div class="container mx-auto px-6 md:px-12 space-y-32">
                <?php
                $block_index = 0;
                foreach ($journey_blocks as $block) :
                    $is_reverse = ($block_index % 2 !== 0);
                    $block_image = $block['image'] ?? null;
                    $block_title = $block['title'] ?? '';
                    $block_label = $block['label'] ?? '';
                    $block_description = $block['description'] ?? '';
                ?>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                        <?php if ($is_reverse) : ?>
                            <!-- Content First (reversed) -->
                            <div class="lg:pr-12 lg:order-1 reveal">
                                <?php if ($block_label) : ?>
                                    <span class="block text-xs font-bold tracking-widest uppercase text-gray-400 mb-4"><?php echo esc_html($block_label); ?></span>
                                <?php endif; ?>
                                <?php if ($block_title) : ?>
                                    <h3 class="font-serif text-3xl mb-6"><?php echo esc_html($block_title); ?></h3>
                                <?php endif; ?>
                                <?php if ($block_description) : ?>
                                    <div class="text-gray-600 font-light leading-relaxed space-y-6">
                                        <?php echo wp_kses_post($block_description); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <!-- Image Second (reversed) -->
                            <div class="lg:order-2 reveal">
                                <?php if ($block_image) : ?>
                                    <img src="<?php echo esc_url($block_image['url']); ?>"
                                        alt="<?php echo esc_attr($block_image['alt'] ?: $block_title); ?>"
                                        class="w-full h-[500px] object-cover grayscale hover:grayscale-0 transition-all duration-700">
                                <?php endif; ?>
                            </div>
                        <?php else : ?>
                            <!-- Image First -->
                            <div class="reveal">
                                <?php if ($block_image) : ?>
                                    <img src="<?php echo esc_url($block_image['url']); ?>"
                                        alt="<?php echo esc_attr($block_image['alt'] ?: $block_title); ?>"
                                        class="w-full h-[500px] object-cover grayscale hover:grayscale-0 transition-all duration-700">
                                <?php endif; ?>
                            </div>
                            <!-- Content Second -->
                            <div class="lg:pl-12 reveal">
                                <?php if ($block_label) : ?>
                                    <span class="block text-xs font-bold tracking-widest uppercase text-gray-400 mb-4"><?php echo esc_html($block_label); ?></span>
                                <?php endif; ?>
                                <?php if ($block_title) : ?>
                                    <h3 class="font-serif text-3xl mb-6"><?php echo esc_html($block_title); ?></h3>
                                <?php endif; ?>
                                <?php if ($block_description) : ?>
                                    <div class="text-gray-600 font-light leading-relaxed space-y-6">
                                        <?php echo wp_kses_post($block_description); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php
                    $block_index++;
                endforeach;
                ?>
            </div>
        </section>
    <?php endif; ?>

    <!-- 7️⃣ FEATURED QUOTATION -->
    <?php if ($quotation_enabled && ($quotation_text || $quotation_image)) : ?>
        <section class="h-[80vh] relative flex items-center justify-center text-center px-6 overflow-hidden">
            <div class="absolute inset-0 z-0">
                <?php if ($quotation_image) : ?>
                    <img src="<?php echo esc_url($quotation_image['url']); ?>"
                        alt="<?php echo esc_attr($quotation_image['alt'] ?: 'Featured moment'); ?>"
                        class="w-full h-full object-cover">
                <?php elseif ($featured_image_url) : ?>
                    <img src="<?php echo esc_url($featured_image_url); ?>"
                        alt="<?php echo esc_attr($featured_image_alt); ?>"
                        class="w-full h-full object-cover">
                <?php endif; ?>
                <div class="absolute inset-0 bg-black/40"></div>
            </div>
            <?php if ($quotation_text) : ?>
                <div class="relative z-10 max-w-4xl reveal">
                    <p class="font-serif text-3xl md:text-5xl text-white leading-tight">
                        "<?php echo esc_html($quotation_text); ?>"
                    </p>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <!-- 8️⃣ OUTCOMES & IMPACT -->
    <?php if ($outcomes_enabled && ($outcomes_paragraph || $outcomes_statements)) : ?>
        <section class="py-32">
            <div class="container mx-auto px-6 md:px-12 text-center max-w-4xl reveal">
                <h2 class="font-serif text-4xl mb-12">Outcomes & Impact</h2>

                <?php if ($outcomes_paragraph) : ?>
                    <p class="text-gray-600 font-light leading-relaxed mb-12"><?php echo esc_html($outcomes_paragraph); ?></p>
                <?php endif; ?>

                <?php if ($outcomes_statements && is_array($outcomes_statements)) : ?>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                        <?php
                        $outcome_num = 1;
                        foreach ($outcomes_statements as $outcome) :
                            $statement = $outcome['statement'] ?? '';
                            if ($statement) :
                        ?>
                                <div>
                                    <p class="text-5xl font-serif text-gray-200 mb-4"><?php echo str_pad($outcome_num, 2, '0', STR_PAD_LEFT); ?></p>
                                    <p class="font-light text-gray-700"><?php echo esc_html($statement); ?></p>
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

    <!-- 9️⃣ WHY IT WORKED -->
    <?php if ($why_worked_reasons && is_array($why_worked_reasons)) : ?>
        <section class="py-24 bg-white">
            <div class="container mx-auto px-6 md:px-12">
                <div class="max-w-3xl mx-auto">
                    <h2 class="font-serif text-3xl mb-10 text-center">Why This Worked</h2>
                    <ul class="space-y-6 reveal">
                        <?php foreach ($why_worked_reasons as $reason_item) :
                            $reason = $reason_item['reason'] ?? '';
                            if ($reason) :
                        ?>
                                <li class="flex items-start">
                                    <span class="text-xl mr-4 text-gray-300">✓</span>
                                    <span class="font-light text-lg"><?php echo esc_html($reason); ?></span>
                                </li>
                        <?php
                            endif;
                        endforeach;
                        ?>
                    </ul>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- 🔟 FINAL CTA -->
    <footer class="py-32 bg-subtle-gray text-center">
        <div class="container mx-auto px-6 reveal">
            <?php if ($cta_text) : ?>
                <p class="font-serif text-2xl md:text-3xl mb-10 text-charcoal"><?php echo esc_html($cta_text); ?></p>
            <?php endif; ?>

            <?php
            $button_url = !empty($cta_button_link) ? $cta_button_link : '#contact';
            ?>
            <a href="<?php echo esc_url($button_url); ?>"
                class="inline-block px-8 py-4 border border-charcoal text-charcoal hover:bg-charcoal hover:text-white transition-colors duration-300 tracking-wide text-sm uppercase">
                <?php echo esc_html($cta_button_text); ?>
            </a>
        </div>
    </footer>

</div><!-- end premium-portfolio -->

<?php get_footer(); ?>