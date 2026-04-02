<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="theme-color" content="#000000">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title><?php echo wp_title(); ?></title>
<?php 
    include("template-parts/into-head.php");
?>
<?php wp_head(); ?>

</head>
<body <?php body_class(); ?> >
    <?php 
        include("template-parts/open-body.php");
    ?>
    <div id="preloader">
        <div id="loader"></div>
    </div>
    
    <header <?php
                if(is_front_page()){ }
                else {
                    echo ' class="intheader"';
                }
            ?> >
        
        <div class="row g-0 menu-header">
            <div class="col-sm-2 col-2">
                <?php
                    if(is_front_page()){    
                        echo '<div class="logo">';
                    }
                    else {
                        echo '<a href="';
                        echo esc_url( home_url( '/' ) );
                        echo '" class="logo">';
                    }
                ?>
                    <figure>
                        <img src="<?php 
                            $custom_logo_id = get_theme_mod( 'custom_logo' );
                            $image = wp_get_attachment_image_src( $custom_logo_id , 'medium' );
                            echo $image[0];
                        ?>" alt="<?php bloginfo('name'); ?>">
                    </figure>
                    <?php
                    if(is_front_page()){    
                        echo '</div>';
                    }
                    else {
                        echo '</a>';
                    }
                ?>
            </div>
            <div class="col-sm-4 col-lg-10 mainmenu">
                <nav>
                    <?php
                        wp_nav_menu( array(
                            'theme_location' => 'menu_principal'
                        ) );
                    ?>
                    <div class="icons_menu">
                        <ul>
                            <li>
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>mi-cuenta">
                                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/user.svg" alt="">
                                </a>
                            </li>
                            <li>
                                <a href="#" id="open_search">
                                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/lupa.svg" alt="">
                                </a>
                            </li>
                            <li>
                                <a href="<?php echo esc_url( home_url( '/' ) ); ?>carrito">
                                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/carrito.svg" alt="">
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="languageswitch">
                        <ul><?php pll_the_languages(array('show_flags'=>1,'show_names'=>0)); ?></ul>
                    </div>
                </nav>
            </div>
        </div>
        <div class="burgermenu">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </header>

    <!-- buscador -->
    <div class="layer_search">
        <a href="#" class="close_search"></a>
        <div class="wrap_search">
            <?php echo do_shortcode('[wpdreams_ajaxsearchpro id=1]'); ?>
        </div>
    </div>
    <!-- fin buscador -->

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
        <div class="category_description">
            <?php
                // Obtener la descripción de la categoría actual
                $category_description = category_description();

                // Mostrar la descripción si está disponible
                if ( ! empty( $category_description ) ) {
                    echo '<div class="container">' . wpautop( $category_description ) . '</div>';
                }
            ?>
            <script>
                setTimeout(function() { 
                    jQuery('.woocommerce-products-header').remove();
                }, 500);
            </script>

        </div>
    <?php } elseif( is_shop() ) { ?>
        <!-- // yay, we are on a product category page! -->
        <div class="banner">
            <figure>
                <?php $shop_page = get_post( wc_get_page_id( 'shop' ) ); ?>
                <?php 
                    $shop_page_id = wc_get_page_id( 'shop' ); // Obtener el ID de la página de la tienda
                    $thumbnail = get_the_post_thumbnail( $shop_page_id, 'large' ); // Obtener la miniatura de la página de la tienda

                    if ( $thumbnail ) {
                        // Mostrar la miniatura de la página de la tienda
                        echo $thumbnail;
                    }
                ?>
                <figcaption>
                    <h1 class="animate__animated animate__fadeInUp animate__slow animate__delay-1s">
                        <?php echo esc_html( $shop_page->post_title );  ?>
                    </h1>
                </figcaption>
            </figure>
        </div>
        <div class="category_description">
            <?php echo apply_filters( 'the_content', $shop_page->post_content ); ?>
            <script>
                setTimeout(function() { 
                    jQuery('.woocommerce-products-header').remove();
                }, 500);
            </script>

        </div>
    <?php } else { ?>
        <!-- sin banner -->
    <?php } ?>