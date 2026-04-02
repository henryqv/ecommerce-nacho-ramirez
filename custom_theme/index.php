<?php
get_header();
$page_for_posts = get_option( 'page_for_posts' );
?>
<?php if ( have_posts() ) : the_post(); ?>
    <main class="page-<?php echo( basename(get_permalink($post->ID)) ); ?>">
        <div class="banner">
            <figure>
                <?php 
                    echo '<img src="';
                    echo wp_get_attachment_url( get_post_thumbnail_id($page_for_posts) );
                    echo '">';
                ?>
                <figcaption>
                    <h1 class="animate__animated animate__fadeInUp animate__slow animate__delay-1s"><?php echo get_the_title($page_for_posts); ?></h1>
                </figcaption>
            </figure>
        </div>
        <div class="grid_collections">
            <div class="container">
                <div class="row">
                    <?php
                        $paged = ( get_query_var( 'paged' ) ) ? get_query_var( 'paged' ) : 1;
                        $loop = new WP_Query( array( 'post_type' => 'post',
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