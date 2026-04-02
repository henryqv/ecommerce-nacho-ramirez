<?php
get_header();
?>
<?php if ( have_posts() ) : the_post(); ?>
    <main class="page-<?php echo( basename(get_permalink($post->ID)) ); ?>">
        <div class="row g-0">
            <div class="titlebar col-sm-6 text-center">
                <h1><?php the_title(); ?></h1>
            </div>
        </div>
        <div class="content_default_page">
            <div class="container">
                <div class="row g-0"> 
                    <div class="col-lg-12">
                        <?php the_content(); ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php endif; ?>
<?php
get_footer();
?>