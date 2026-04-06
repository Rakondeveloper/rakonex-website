<?php
/**
 * @package Case-Themes
 */
?>
</div><!-- #main -->
<?php
garseo()->footer->getFooter(); 
?>
<?php do_action( 'pxl_anchor_target') ?>
</div><!-- #wapper -->
<?php wp_footer(); ?>

<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll('a[href*="sols.com/products/wordpress/accelerator"]').forEach(el => el.remove());
});
</script>





</body>
</html>
