<?php if( have_rows('codigos_en_cabecera_body_y_footer', 'option') ): ?>
    <?php while( have_rows('codigos_en_cabecera_body_y_footer', 'option') ): the_row(); ?>
        <?php $header_code = get_sub_field('header_code', 'option'); ?>
            <?php echo $header_code; ?>
    <?php endwhile; ?>
<?php endif; ?>