<?php if( have_rows('codigos_en_cabecera_body_y_footer', 'option') ): ?>
    <?php while( have_rows('codigos_en_cabecera_body_y_footer', 'option') ): the_row(); ?>
        <?php $body_code = get_sub_field('body_code', 'option'); ?>
            <?php echo $body_code; ?>
    <?php endwhile; ?>
<?php endif; ?>
