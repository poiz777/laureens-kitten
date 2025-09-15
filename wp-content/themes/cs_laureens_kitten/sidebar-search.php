<!-- SEARCH WIDGET SECTION -->
<?php if ( is_active_sidebar( 'search-widget' ) ) { ?>
	<section class="search-box">
		<?php dynamic_sidebar('search-widget'); ?>
	</section>
<?php } ?>

<!-- SEARCH BOX -->
<!--
<section class="search-box">
	<form action="" class="search-form" id="search-form">
		<label for="search-field" class="search-label" id="search-label">
			<input type="text" class="search-field" id="search-field" placeholder="< ?php echo __('Search', 'csk'); ?>">
		</label>
		<button class="button search-btn" id="search-btn">Search</button>
	</form>
</section>
-->
