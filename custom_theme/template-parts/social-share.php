<?php
    /**
    * @param string $url Absolute URL to share, e.g. "https://example.com/path/to/article?with=params"
    * @param string $text Optional comment to share URL with, e.g. "Check out this article!"
    * @return string Button HTML markup, feel free to modify to your taste
    */
    // function telegramForwardButton($url, $text = '') {
        $prod_url = get_the_permalink();
        $prod_text = get_the_excerpt();
        $prod_title = get_the_title();
        $prod_share_url = 'https://t.me/share/url?url='.rawurlencode($prod_url).'&text='.rawurlencode($prod_text);
        //return "<a href=\"{$share_url}\">Share</a>";
    // }
?>
<div class="socialshare">
    <h4>Compartir:</h4>
    <ul>
        <li>
            <a href="https://wa.me/?text=<?php echo $prod_title ?> - <?php echo $prod_text ?> - <?php echo $prod_url ?>" target="_blank"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/share-whatsapp.svg"></a>
        </li>
        <li>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $prod_url ?>" onClick="window.open(this.href, this.target, 'width=600,height=400'); return false;"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/share-facebook.svg"></a>
        </li>
        <li>
            <a href="https://twitter.com/intent/tweet?url=<?php echo $prod_url ?>&text=<?php echo $prod_title ?> - <?php echo $prod_text ?>" onClick="window.open(this.href, this.target, 'width=600,height=400'); return false;"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/share-twitter.svg"></a>
        </li>
        <li>
            <a href="" class="linkedinshare"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/share-linkedin.svg"></a>
        </li>
        <!-- <li>
            <a href=""><img src="< ?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/share-messenger.svg"></a>
        </li> -->
        <li>
            <a href="<?php echo $prod_share_url ?>" target="_blank"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/img/share-telegram.svg"></a>
        </li>
    </ul>
</div>
<script>
jQuery(document).on('click', '.linkedinshare', function(e){
    e.preventDefault();
    window.open("https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $prod_url ?>&title=<?php echo $prod_title ?>&source=<?php echo wp_title(); ?>", "_blank", "toolbar=yes,scrollbars=yes,resizable=yes,top=500,left=500,width=400,height=500");
});
</script>