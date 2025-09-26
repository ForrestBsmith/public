<?php
/**
 * Minimal index.php for child theme
 */

get_header(); // Loads header.php from child theme (or parent if missing)
?>

<div id="content" class="site-content">
    <main id="main" class="site-main">
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) : the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <h2 class="entry-title"><?php the_title(); ?></h2>
                    <div class="entry-content">
                        <?php the_content(); ?>
                    </div>
                </article>
                <?php
            endwhile;
        else :
            ?>
            <p><?php esc_html_e( 'Sorry, no posts matched your criteria.', 'yourtheme-child' ); ?></p>
        <?php endif; ?>
    </main>
</div>


