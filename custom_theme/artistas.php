<?php
/** 
* Template name: Artistas
*/
get_header();
?>
<?php if ( have_posts() ) : the_post(); ?>
    <main class="page-<?php echo( basename(get_permalink($post->ID)) ); ?>">
        <?php 
            include("template-parts/banner.php");
        ?>
        <div class="grid_collections">
            <div class="container">
                <div class="row">
                    <?php
                        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                        $loop = new WP_Query( array( 'post_type' => 'artista',
                                'posts_per_page' => 12,
                                'paged'          => $paged )
                        );
                        if ( $loop->have_posts() ):
                            while ( $loop->have_posts() ) : $loop->the_post(); ?>
                            <?php
                                $idpage = get_the_ID();
                                $catID = the_category_ID($echo=false);
                                //echo $catID;
                                $currentslug = basename(get_permalink());
                                //echo $currentslug;
                            ?>

                                <div class="col-sm-4">
                                    <a href="<?php the_permalink(); ?>">
                                        <figure>
                                            <?php the_post_thumbnail('medium_large') ?>
                                            <figcaption>
                                                <h3><?php the_title(); ?></h3>
                                            </figcaption>
                                        </figure>
                                    </a>
                                </div>

                            <?php endwhile; ?>
                
                            <div class="boxpagination">
                                <nav class="pagination btn-paginador">
                                    <?php pagination_bar( $loop ); ?>
                                </nav>
                            </div>    
                        <?php wp_reset_postdata(); 
                    endif; ?>

                </div>
            </div>
        </div>
    </main>
<?php endif; ?>
<?php
get_footer();
?>