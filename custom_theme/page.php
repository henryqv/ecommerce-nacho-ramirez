<?php
get_header();
?>
<?php if ( have_posts() ) : the_post(); ?>
    <main class="page-<?php echo( basename(get_permalink($post->ID)) ); ?>">
        <?php 
            include("template-parts/banner.php");
        ?>
        <div class="content_default_page">
            <div class="container">
                <div class="row justify-content-center g-0"> 
                    <div class="col-sm-10">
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