<div class="talleres">
    <?php if( have_rows('talleres', 'option') ): ?>
        <?php while( have_rows('talleres', 'option') ): the_row(); ?>
            <?php 
                $titulo_talleres = get_sub_field('titulo_talleres');
                $subtitulo_talleres = get_sub_field('subtitulo_talleres');
                $enlace_talleres = get_sub_field('enlace_talleres');
                $imagen_talleres = get_sub_field('imagen_talleres');
            ?>
            <a href="<?php echo $enlace_talleres['url']; ?>" target="<?php $link_target = $enlace_talleres['target'] ? $enlace_talleres['target'] : '_self'; echo esc_attr( $link_target ); ?>">
                <figure>
                    <img src="<?php echo $imagen_talleres['url'] ?>" alt="<?php echo $imagen_talleres['title'] ?>">
                    <figcaption>
                        <h3><?php echo $titulo_talleres; ?></h3>
                        <?php echo $subtitulo_talleres; ?>
                    </figcaption>
                </figure>
            </a>
        <?php endwhile; ?>
    <?php endif; ?>
    
</div>