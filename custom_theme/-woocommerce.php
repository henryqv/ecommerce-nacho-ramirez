<?php
get_header();
?>
<?php //if ( have_posts() ) : the_post(); ?>
    <main class="woocommerce_page page-<?php echo( basename(get_permalink($post->ID)) ); ?>">
        <?php if( is_product_category() ) { ?>
            <!-- // yay, we are on a product category page! -->
            <div class="banner">
                <figure>
                    <?php
                        // Obtén la ID de la categoría actual
                        $category = get_queried_object();
                        $category_id = $category->term_id;

                        // Obtén la URL de la imagen asociada con la categoría
                        $image_url = get_term_meta($category_id, 'thumbnail_id', true);
                        $image_url = wp_get_attachment_url($image_url);

                        // Muestra la imagen si existe
                        if ($image_url) {
                            echo '<img src="' . $image_url . '" alt="' . $category->name . '" />';
                        }
                    ?>
                    <figcaption>
                        <h1 class="animate__animated animate__fadeInUp animate__slow animate__delay-1s">
                            <?php single_term_title();  ?>
                        </h1>
                    </figcaption>
                </figure>
            </div>
        <?php } else { ?>
            <!-- sin banner -->
        <?php } ?>
        <div class="content_woocommerce_page">
            <div class="container">
                <div class="row g-0"> 
                    <div class="col-lg-12">
                        <?php woocommerce_content(); ?>
                    </div>
                    <div class="col-lg-12">
                        <?php //the_content(); ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php //endif; ?>
<?php
get_footer();
?>