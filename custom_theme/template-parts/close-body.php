<?php if( have_rows('codigos_en_cabecera_body_y_footer', 'option') ): ?>
    <?php while( have_rows('codigos_en_cabecera_body_y_footer', 'option') ): the_row(); ?>
        <?php $footer_code = get_sub_field('footer_code', 'option'); ?>
            <?php echo $footer_code; ?>
    <?php endwhile; ?>
<?php endif; ?>

