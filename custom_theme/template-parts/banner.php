<?php
    if(is_front_page() || is_home()){ ?>
        <div class="banner">
            <figure>
                <?php the_post_thumbnail('full'); ?>
                <figcaption>
                    <?php if( have_rows('banner_home', $post->ID) ): ?>
                        <?php while( have_rows('banner_home', $post->ID) ): the_row(); ?>
                            <?php 
                                $titulo_bnhome = get_sub_field('titulo_bnhome');
                                $subtitulo_bnhome = get_sub_field('subtitulo_bnhome');
                                $texto_bnhome = get_sub_field('texto_bnhome');
                            ?>
                            <h1 class="animate__animated animate__fadeInUp animate__slow animate__delay-1s"><?php echo $titulo_bnhome; ?></h1>
                            <h2 class="animate__animated animate__fadeInUp animate__slow animate__delay-2s"><?php echo $subtitulo_bnhome; ?></h2>
                            <p class="animate__animated animate__fadeIn animate__slow animate__delay-3s"><?php echo $texto_bnhome; ?></p>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </figcaption>
            </figure>
        </div>
    <?php }
    else { ?>
        <div class="banner">
            <figure>
                <?php the_post_thumbnail('full'); ?>
                <figcaption>
                    <h1 class="animate__animated animate__fadeInUp animate__slow animate__delay-1s"><?php echo get_the_title(); ?></h1>
                </figcaption>
            </figure>
        </div>
    <?php }
?>