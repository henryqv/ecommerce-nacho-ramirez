<?php 
    $enlace_producto = get_field('enlace_producto');
    if ($enlace_producto) : ?>
        <a target="_blank" href="<?php echo $enlace_producto['url']; ?>">VER PRODUCTO -> <?php echo $enlace_producto['title']; ?></a> 
<?php endif; ?>