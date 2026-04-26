<?php get_header(); ?>

<main id="main-content" class="site-main">
    <div class="page-content section">
        <div class="container">
            <?php while ( have_posts() ) : the_post(); ?>
                <h1 class="page-content__title"><?php the_title(); ?></h1>
                <div class="page-content__body">
                    <?php the_content(); ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>
