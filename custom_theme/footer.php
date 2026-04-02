    <?php
        if(is_front_page() || is_home() || is_page( 44 ) ){    
            // 
        }
        else {
            include("template-parts/slider_colecciones.php");
        }
    ?>
    <?php 
        include("template-parts/talleres.php");
    ?>
    <footer>
        <div class="main_foot">
            <div class="row">
                <div class="col-md-4">
                    <figure class="logo_footer">
                        <img src="<?php 
                            $custom_logo_id = get_theme_mod( 'custom_logo' );
                            $image = wp_get_attachment_image_src( $custom_logo_id , 'medium' );
                            echo $image[0];
                        ?>" alt="<?php bloginfo('name'); ?>">
                    </figure>
                </div>
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-3">
                            <?php dynamic_sidebar('footer_1'); ?>
                        </div>
                        <div class="col-md-3">
                            <?php dynamic_sidebar('footer_2'); ?>
                        </div>
                        <div class="col-md-3">
                            <?php dynamic_sidebar('footer_3'); ?>
                        </div>
                        <div class="col-md-3">
                            <?php dynamic_sidebar('footer_4'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright">
            <div class="row">
                <div class="col-md-4">
                    <?php 
                        $copyright = get_field('copyright', 'option');
                        if( $copyright ) {
                            echo $copyright; 
                        }
                    ?>
                </div>
                <div class="col-md-8">
                    <?php
                        wp_nav_menu( array(
                            'theme_location' => 'menu_legal'
                        ) );
                    ?>
                </div>
            </div>
        </div>
    </footer>
<?php wp_footer(); ?>
<?php 
    include("template-parts/close-body.php");
?>
</body>
</html>