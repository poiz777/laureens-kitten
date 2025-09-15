<?php get_header(); ?>

<?php
	$id           = get_the_ID();
	$curPage      = get_post( $id );
	$bannerPix    = get_field( "csk_banner_image", $id );
	$bannerSlogan = get_field( "csk_banner_slogan", $id );
	
	$showBanner       = get_field( "csk_show_page_banner", $id );
	$showBannerSlogan = get_field( "csk_show_page_banner_slogan", $id );
	// var_dump(get_defined_vars());
	$catPwwSvg = <<<EOF
<svg preserveAspectRatio="xMidYMid meet" data-bbox="68.676 25.703 62.649 148.593" viewBox="68.676 25.703 62.649 148.593" height="200" width="200" xmlns="http://www.w3.org/2000/svg" data-type="color" role="presentation" aria-hidden="true">
  <defs>
      <style>#comp-jey7kteo svg [data-color="1"] {
              fill: #FFFFFF;
          }</style>
  </defs>
  <g>
      <path d="M69.67 36.232c2.606-2.762 9.521-5.569 10.803-6.122 6.565-2.831 13.532-4.69 20.733-4.371-.667 2.39-2.348 2.515-3.577 3.115-4.845 2.362-9.711 4.681-14.573 7.007-2.816 1.347-9.104 5.755-12.282 4.438-2.662-1.101-2.509-2.577-1.104-4.067z" fill="#1D1E21" data-color="1"></path>
      <path d="M69.434 158.468c3.132-5.217 22.284 8.677 24.778 11.666 1.02 1.222 1.654 2.766 2.466 4.162h-1.776c-1.44-.723-2.853-1.505-4.324-2.158-4.643-2.062-23.611-6.518-21.381-13.151.065-.191.144-.363.237-.519z" fill="#1D1E21" data-color="1"></path>
      <path d="M131.325 96.116c-7.971 3.741-16.462 6.012-23.779 5.835-3.383-.082-6.766-.367-10.01-1.462-1.191-.402-2.092-1.099-2.003-2.541.082-1.321 1.037-1.799 2.105-1.804 9.952-.042 23.916-1.393 33.687-.028z" fill="#1D1E21" data-color="1"></path>
  </g>
</svg>
EOF;
	preg_match( "@<h2 class.*wp-block-heading has-text-align-center.*<\/h2>@", $curPage->post_content, $matches1 );
	preg_match( "@<span class.*cs-banner-inner--center cs-inner-text--centered.*<\/span>@", $curPage->post_content, $matches );
	$pageContent = preg_replace( "@<span class.*cs-banner-inner--center cs-inner-text--centered.*<\/span>@", '', $curPage->post_content );
	$postHeading = $matches[0] ?? __( "ZG MUHLEHORN's<br />Odd EYED BKH UND HEILIGE BIRMA<br />CINNAMON", "csk" );
?>

<?php if ( $showBanner ) { ?>
	<!-- MAIN-CONTENT STARTS HERE -->
	<!-- BANNER -->
	<section id="banner"
	         style="background-image:url('<?php echo $bannerPix; ?>')">
		<header>
			<?php if ( $showBannerSlogan ) { ?>
				<h2>
				<span class="cs-banner-inner-box">
					<span class="cs-banner-inner--left">
						<?php echo $catPwwSvg; ?>
					</span>
					<span
							class="cs-banner-inner--center cs-inner-text--centered"><?php echo $bannerSlogan; ?></span>
					<span class="cs-banner-inner--right">
						<?php echo $catPwwSvg; ?>
					</span>
				</span>
				</h2>
			<?php } ?>
		</header>
	</section>
<?php } ?>

<!-- Highlights -->
<section class="wrapper style1">
	<div class="container">
		<div class="row gtr-200">
			<!-- MAIN CONTENT SECTION -->
			<section class="col-9 col-12-narrower">
				<h3 class="cs-page-title"><?php echo $curPage->post_title; ?></h3>
				<div class="cs-main-content-box"><?php the_content(); ?></div>
				<!-- < ?php echo apply_filters( 'the_content', $curPage->post_content );  ? >-->
			</section>

			<!-- MAIN SIDEBAR SECTION -->
			<?php get_sidebar( 'main' ) ?>
		</div>
	</div>
</section>
<!--
< !-- Gigantic Heading -- >
<section class="wrapper style2">
	<div class="container">
		<header class="major">
			<h2>A gigantic heading you can use for whatever</h2>
			<p>With a much smaller subtitle hanging out just below it</p>
		</header>
	</div>
</section>



< !-- CTA -- >
<section id="cta" class="wrapper style3">
	<div class="container">
		<header>
			<h2>Are you ready to continue your quest?</h2>
			<a href="#">Insert Coin</a>
		</header>
	</div>
</section>-->
<!-- MAIN-CONTENT ENDS HERE -->
<!--
https://www.facebook.com/sandrine.nicole.12   || @sandrine.nicole.12
https://www.facebook.com/sandrone.tch

[display-posts id="1" /]
[recent-posts posts=”5″]
[cloak email=”me@email.com”]
[recent-posts posts=”5″]
[cloak email=”me@email.com”]
-->
<?php get_footer(); ?>
