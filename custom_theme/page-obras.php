<?php
/**
 * Template name: Obras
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
                                'taxonomy' => 'product_tag', // Taxonomía para las etiquetas
                                'hide_empty' => false, // Mostrar etiquetas aunque estén vacías
                            );
                            $tags = get_tags($args);
                            foreach ($tags as $tag) {
                                $tag_link = get_term_link($tag);
                                echo '<div class="col-sm-4">';
                                echo '<a href="' . esc_url($tag_link) . '">';
                                echo '<figure>';
                                // Obtener la imagen destacada de la etiqueta (tag)
                                $tag_image = get_term_meta($tag->term_id, 'thumbnail_id', true);
                                if ($tag_image) {
                                    echo wp_get_attachment_image($tag_image, 'medium'); // Ajusta el tamaño de la imagen según tu necesidad
                                } else {
                                    echo '<img src="' . esc_url('https://www.henryquevedo.com/projects/nachoramirez/wp-content/uploads/2024/03/default.jpg') . '" alt="' . esc_attr($tag->name) . '">';
                                }
                                echo '<figcaption>';
                                echo '<h3>' . esc_html($tag->name) . '</h3>'; // Muestra el nombre de la etiqueta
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