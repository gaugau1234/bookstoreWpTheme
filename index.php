<?php
/**
 * File fallback mặc định cho Theme Lumina
 */
get_header(); ?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <div class="prose prose-indigo max-w-none">
        <?php
        if (have_posts()) :
            while (have_posts()) : the_post();
                the_content();
            endwhile;
        endif;
        ?>
    </div>
</main>

<?php get_footer(); ?>
