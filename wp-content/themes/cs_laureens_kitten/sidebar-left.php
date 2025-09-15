<!-- LEFT SIDEBAR SECTION -->
<?php if ( is_active_sidebar( 'left-sidebar' ) ) { ?>
	<section class="col-3 col-12-narrower">
		<?php dynamic_sidebar('left-sidebar'); ?>
	</section>
<?php } ?>