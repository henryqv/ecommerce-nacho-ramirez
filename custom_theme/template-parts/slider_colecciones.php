<div class="colections">
    <?php
        $titulo_slider_colecciones = get_field('titulo_slider_colecciones', 'option');
        if( $titulo_slider_colecciones ) {
            echo '<h2>';
            echo wp_kses_post( $titulo_slider_colecciones );
            echo '</h2>';
        } else {
            echo '<h2>Colecciones</h2>';
        }
    ?>
    <div class="slider_colections">
            <?php
                $args = array(
                    'taxonomy' => 'product_cat', // Taxonomía de WooCommerce para categorías de productos
                    'hide_empty' => false, // Mostrar categorías aunque estén vacías
                    'exclude' => array( 59 ),     // Excluir la categoría con ID 59 - "array( 59, 60, 61 ),"  Es para excluir las categorías con ID 59, 60 y 61
                );
                $product_categories = get_categories( $args );
                foreach ( $product_categories as $category ) {
                    $category_link = get_term_link( $category );
                    echo '<div class="item_collection">';
                    echo '<a href="' . esc_url( $category_link ) . '">';
                    echo '<figure>';
                    // Obtener la imagen destacada de la categoría
                    $category_image = get_term_meta( $category->term_id, 'thumbnail_id', true );
                    if ( $category_image ) {
                        echo wp_get_attachment_image( $category_image, 'medium' ); // Ajusta el tamaño de la imagen según tu necesidad
                    } else {
                        echo '<img src="' . esc_url( 'https://www.henryquevedo.com/projects/nachoramirez/wp-content/uploads/2024/03/default.jpg' ) . '" alt="' . esc_attr( $category->name ) . '">';
                    }
                    echo '<figcaption>';
                    echo '<h3>' . esc_html( $category->name ) . '</h3>'; // Muestra el nombre de la categoría
                    echo '</figcaption>';
                    echo '</figure>';
                    echo '</a>';
                    echo '</div>';
                }
            ?>
    </div>
</div>