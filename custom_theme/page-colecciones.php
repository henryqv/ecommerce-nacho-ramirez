<?php
/**
 * Template name: Colecciones
 */
get_header();
?>
<?php if ( have_posts() ) : the_post(); ?>
    <main class="page-<?php echo( basename(get_permalink($post->ID)) ); ?>">
        <?php 
            include("template-parts/banner.php");
        ?>
        <div class="content_default_page">
            <div class="grid_collections">
                <div class="container">
                    <div class="row">
                    <?php
                        $args = array(
                            'taxonomy' => 'product_cat', // Taxonomía de WooCommerce para categorías de productos
                            'hide_empty' => false, // Mostrar categorías aunque estén vacías
                            'exclude' => array( 59 ),     // Excluir la categoría con ID 59 - "array( 59, 60, 61 ),"  Es para excluir las categorías con ID 59, 60 y 61
                        );
                        $product_categories = get_categories( $args );
                        foreach ( $product_categories as $category ) {
                            $category_link = get_term_link( $category );
                            echo '<div class="col-sm-4"">';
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
            </div>
        </div>
    </main>
<?php endif; ?>
<?php
get_footer();
?>