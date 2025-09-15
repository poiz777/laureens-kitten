<?php
	$hasSideBarLeft = is_active_sidebar('footer-sidebar-left');
	$hasSideBarCenter = is_active_sidebar('footer-sidebar-center');
	$hasSideBarRight = is_active_sidebar('footer-sidebar-right');
	$hasAnyFooterSideBar = $hasSideBarLeft || $hasSideBarCenter || $hasSideBarRight;
?>
<!-- FOOTER SIDEBAR SECTION -->
<?php if($hasAnyFooterSideBar) { ?>
	<div class="row">
		<!-- FOOTER SIDEBAR LEFT -->
		<?php if($hasSideBarLeft) { dynamic_sidebar('footer-sidebar-left'); } ?>
		
		<!-- FOOTER SIDEBAR CENTER -->
		<?php if($hasSideBarCenter) { dynamic_sidebar( 'footer-sidebar-center' ); } ?>
		
		<!-- FOOTER SIDEBAR RIGHT -->
		<?php if($hasSideBarRight) { dynamic_sidebar( 'footer-sidebar-right' ); } ?>
	</div>
<?php } ?>