<?php
get_header();
?>
<?php if ( have_posts() ) : the_post(); ?>
    <main class="page-<?php echo( basename(get_permalink($post->ID)) ); ?>">
        <div class="banner">
            <figure>
                <?php the_post_thumbnail(); ?>
                <figcaption>
                    <h1 class="animate__animated animate__fadeInUp animate__slow animate__delay-1s"><?php echo get_the_title(); ?></h1>
                </figcaption>
            </figure>
        </div>
        <div class="grid_collections">
            <div class="container">
                <?php if( have_rows('grid_home', $post->ID) ): ?>
                    <?php while( have_rows('grid_home', $post->ID) ): the_row(); ?>
                        <?php 
                            $titulo_grid = get_sub_field('titulo_grid');
                            $items = get_sub_field('items');
                        ?>
                        <?php
                            if( $titulo_grid ) {
                                echo '<h3>';
                                echo wp_kses_post( $titulo_grid );
                                echo '</h3>';
                            } else {
                            }
                        ?>
                        <div class="row">
                            <?php if( have_rows('items', $post->ID) ): ?>
                                <?php while( have_rows('items', $post->ID) ): the_row(); ?>
                                    <?php 
                                        $imagen_item = get_sub_field('imagen_item');
                                        $enlace_item = get_sub_field('enlace_item');
                                    ?>
                                    <div class="col-sm-4">
                                        <a href="<?php echo $enlace_item['url']; ?>" target="<?php $link_target = $enlace_item['target'] ? $enlace_item['target'] : '_self'; echo esc_attr( $link_target ); ?>">
                                            <figure>
                                                <img src="<?php echo $imagen_item['url'] ?>" alt="<?php echo $imagen_item['title'] ?>">
                                                <figcaption>
                                                    <h3><?php echo $enlace_item['title']; ?></h3>
                                                </figcaption>
                                            </figure>
                                        </a>
                                    </div>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>
<?php endif; ?>
<?php
get_footer();
?>