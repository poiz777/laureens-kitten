<!-- MAIN SIDEBAR SECTION -->
<?php if ( is_active_sidebar( 'main-sidebar' ) ) { ?>
	<section class="col-3 col-12-narrower">
		<?php dynamic_sidebar('main-sidebar'); ?>
	</section>
<?php } ?>