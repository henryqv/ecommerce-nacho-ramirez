<div class="galeria_fisica">
    <?php if( have_rows('galeria_fisica', 'option') ): ?>
        <?php while( have_rows('galeria_fisica', 'option') ): the_row(); ?>
            <?php 
                $titulo_galeriaf = get_sub_field('titulo_galeriaf');
                $descripcion_galeriaf = get_sub_field('descripcion_galeriaf');
                $imagen_galeriaf = get_sub_field('imagen_galeriaf');
                $link_galeriaf = get_sub_field('link_galeriaf');
            ?>
            <a href="<?php echo $link_galeriaf['url']; ?>" target="<?php $link_target = $link_galeriaf['target'] ? $link_galeriaf['target'] : '_self'; echo esc_attr( $link_target ); ?>">
                <figure>
                    <img src="<?php echo $imagen_galeriaf['url'] ?>" alt="<?php echo $imagen_galeriaf['title'] ?>">
                    <figcaption>
                        <div class="row g-0">
                            <div class="col-lg-7 offset-lg-5 col-xl-5 offset-xl-7 col-sm-10 offset-sm-1 col-10 offset-1">
                                <div class="box_details">
                                    <h3><?php echo $titulo_galeriaf; ?></h3>
                                    <?php echo $descripcion_galeriaf; ?>
                                </div>
                            </div>
                        </div>
                    </figcaption>
                </figure>
            </a>
        <?php endwhile; ?>
    <?php endif; ?>
    
</div>