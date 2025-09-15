<?php

/**
 *
 * @package templates/default
 */

defined('ABSPATH') || defined('DUPXABSPATH') || exit;

use Duplicator\Installer\Core\Hooks\HooksMng;

$archiveConfig = DUPX_ArchiveConfig::getInstance();

/* Variables */
/* @var $paramView string */

$pzLogo = <<<LOG
<svg width="24" height="24" version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
	 viewBox="0 0 33.8 41.9" style="enable-background:new 0 0 33.8 41.9;" xml:space="preserve">
<style type="text/css">
	.st0{fill:#004892;}
</style>
<g>
	<g>
		<path class="st0" d="M24.2,41.7H13.6c-1,0-1.8-0.8-1.8-1.8V34c0-1,0.8-1.8,1.8-1.8h7.1v-2.4h-8.9v-3.5h10.6c1,0,1.8,0.8,1.8,1.8
			V34c0,1-0.8,1.8-1.8,1.8h-7.1v2.4h8.8v3.5H24.2z M13.6,32.9c-0.6,0-1.2,0.5-1.2,1.2V40c0,0.6,0.5,1.2,1.2,1.2h10v-2.4h-8.8v-3.5
			h7.7c0.6,0,1.2-0.5,1.2-1.2v-5.9c0-0.6-0.5-1.2-1.2-1.2h-10v2.4h8.8v3.5H13.6z"/>
		<path class="st0" d="M24.4,41.9H13.6c-1.1,0-2-0.9-2-2V34c0-1.1,0.9-2,2-2h6.9v-2h-8.8v-3.9h10.8c1.1,0,2,0.9,2,2V34
			c0,1.1-0.9,2-2,2h-6.9v2h8.8C24.4,38,24.4,41.9,24.4,41.9z M13.6,32.5c-0.9,0-1.6,0.7-1.6,1.6V40c0,0.9,0.7,1.6,1.6,1.6H24v-3.1
			h-8.8v-2.8h7.3c0.9,0,1.6-0.7,1.6-1.6v-5.9c0-0.9-0.7-1.6-1.6-1.6H12v3.1h8.8v2.8H13.6z M23.8,41.3H13.6c-0.8,0-1.4-0.6-1.4-1.4
			V34c0-0.8,0.6-1.4,1.4-1.4h7.5v-3.1h-8.8v-2.7h10.2c0.8,0,1.4,0.6,1.4,1.4v5.9c0,0.8-0.6,1.4-1.4,1.4H15v3.1h8.8V41.3z M13.6,33.1
			c-0.5,0-1,0.4-1,1V40c0,0.5,0.4,1,1,1h9.8v-2h-8.8v-3.9h7.9c0.5,0,1-0.4,1-1v-5.9c0-0.5-0.4-1-1-1h-9.8v2h8.8v3.9
			C21.5,33.1,13.6,33.1,13.6,33.1z"/>
	</g>
	<path class="st0" d="M9.6,41.9H0V4.8C0,2.1,2.2,0,4.8,0H29c2.7-0.1,4.8,2.1,4.8,4.8v16.1c0,2.7-2.2,4.8-4.8,4.8H9.6V41.9z
		 M1.6,40.3H8V24.1h21c1.8,0,3.2-1.4,3.2-3.2V4.8c0-1.8-1.4-3.2-3.2-3.2H4.8C3,1.6,1.6,3,1.6,4.8V40.3z M25.8,17.7H8V8h17.8V17.7z
		 M9.6,16.1h14.5V9.7H9.6V16.1z"/>
</g>
</svg>
LOG;

$pzLogoBanner =<<<LOGO_BANNER
<svg version="1.1" 
     id="LOGO-ICON" 
     xmlns="http://www.w3.org/2000/svg" 
     x="0px" y="0px"
     width="236"
     height="48"
	 viewBox="0 0 158.6 41.9" 
	 style="enable-background:new 0 0 158.6 41.9;" 
	 xml:space="preserve">
<style type="text/css">
	.st1{fill:#004892;}
	.st2{fill:#B8860B;}
	.st3{display:none; fill:#B8860B;}
</style>
<g id="MIGRATOR_1_" class="st0" >
	<path class="st1" d="M52.5,37.4h-2.2V20.6c0-0.2,0.1-0.9,0.2-2.1l-4.3,16.4h-0.5l-4.3-16.4c0.2,1.2,0.2,1.9,0.2,2.1v16.8h-2.2V10.9
		h2.2l4.3,17.2c0,0.1,0,0.3,0.1,0.8c0-0.2,0-0.4,0.1-0.8l4.3-17.2h2.2V37.4z"/>
	<path class="st1" d="M61,37.4h-2.4V10.9H61V37.4z"/>
	<path class="st1" d="M77.9,35.5c0,0.6-0.2,1-0.5,1.4c-0.3,0.4-0.8,0.5-1.4,0.5h-7c-0.6,0-1-0.2-1.4-0.5c-0.4-0.3-0.5-0.8-0.5-1.4
		V12.8c0-0.6,0.2-1,0.5-1.4c0.3-0.3,0.8-0.5,1.4-0.5h7c0.6,0,1,0.2,1.4,0.5c0.3,0.3,0.5,0.8,0.5,1.4V19h-2.4v-6h-6v22.3h6v-9.2h-2.8
		v-2h5.2V35.5z"/>
	<path class="st1" d="M95.2,37.4h-2.5l-4.9-14.2l0.3-0.5h4.2V13h-6v24.4h-2.4V10.9h8.9c0.6,0,1,0.2,1.4,0.5c0.3,0.3,0.5,0.8,0.5,1.4
		v10.1c0,1.3-0.9,1.9-2.6,1.9c-0.2,0-0.4,0-0.7,0c-0.3,0-0.6,0-0.7,0C92.2,28.9,93.7,33.2,95.2,37.4z"/>
	<path class="st2" d="M111.2,37.4h-2.3l-0.9-5.9h-5.3l-0.9,5.9h-2.3v-0.1l4.7-26.5h2.3L111.2,37.4z M107.6,29.4l-2.3-14.4L103,29.4
		H107.6z"/>
	<path class="st2" d="M125.3,13h-4.1v24.4h-2.4V13h-4.1v-2.1h10.6V13z"/>
	<path class="st2" d="M141.1,35.5c0,0.6-0.2,1-0.5,1.4c-0.4,0.4-0.8,0.5-1.4,0.5h-7.4c-0.6,0-1-0.2-1.4-0.5
		c-0.4-0.3-0.5-0.8-0.5-1.4V12.8c0-0.6,0.2-1,0.5-1.4c0.3-0.3,0.8-0.5,1.4-0.5h7.4c0.6,0,1,0.2,1.4,0.5s0.5,0.8,0.5,1.4V35.5z
		 M138.7,35.3V13h-6.5v22.3H138.7z"/>
	<path class="st2" d="M158.4,37.4h-2.5L151,23.2l0.3-0.5h4.2V13h-6v24.4h-2.4V10.9h8.9c0.6,0,1,0.2,1.4,0.5c0.4,0.3,0.5,0.8,0.5,1.4
		v10.1c0,1.3-0.9,1.9-2.6,1.9c-0.2,0-0.4,0-0.7,0c-0.3,0-0.6,0-0.7,0C155.4,28.9,156.9,33.2,158.4,37.4z"/>
</g>
<rect id="OVERLINE-2" x="38.9" y="6.7" class="st1" width="55.8" height="3"/>
<rect id="OVERLINE-1" x="94.8" y="6.7" class="st2" width="63.8" height="3"/>
<path id="Z--VAR-2" class="st2" d="M21.5,33.1v-3.9h-8.8v-2h9.8c0.6,0,1,0.5,1,1v5.9c0,0.6-0.5,1-1,1h-4.1l0.5,0.9h3.6
	c1.1,0,2-0.9,2-2v-5.9c0-1.1-0.9-2-2-2H11.7V30h8.8v2h-3.9l0.6,1.1H21.5z"/>
<path id="Z--VAR-1" class="st1" d="M15.6,36h3.3l-0.5-0.9h-3.8V39h8.8v2h-9.8c-0.6,0-1-0.5-1-1v-5.9c0-0.6,0.5-1,1-1h3.6L16.6,32h-3
	c-1.1,0-2,0.9-2,2v5.9c0,1.1,0.9,2,2,2h10.8V38h-8.8V36z"/>
<polygon id="P--VAR-5" class="st1" points="25.8,8 18,8 18,9.7 24.1,9.7 24.1,16.1 18,16.1 18,17.7 25.8,17.7 "/>
<path id="P--VAR-4" class="st1" d="M29,0H18v1.6h11c1.8,0,3.2,1.4,3.2,3.2v16.1c0,1.8-1.4,3.2-3.2,3.2H18v1.6h11
	c2.6,0,4.8-2.1,4.8-4.8V4.8C33.8,2.1,31.7-0.1,29,0z"/>
<polygon id="P--VAR-3" class="st2" points="8,17.7 18,17.7 18,16.1 9.6,16.1 9.6,9.7 18,9.7 18,8 8,8 "/>
<path id="P--VAR-2" class="st2" d="M0,4.8v37.1h9.6V25.7H18v-1.6H8v16.2H1.6V4.8C1.6,3,3,1.6,4.8,1.6H18V0H4.8C2.2,0,0,2.1,0,4.8z"
	/>
<path id="P--VAR-1" class="st3" d="M1.6,4.8v35.5H8V24.1h10v-6.4H8V8h10V1.6H4.8C3,1.6,1.6,3,1.6,4.8z"/>
</svg>
LOGO_BANNER;

?>
<table cellspacing="0" class="header-wizard">
    <tr>
        <td style="width:100%;">
            <!--
            <div class="dupx-branding-header">
                <i class="fa fa-bolt fa-sm"></i>
                < ?php echo HooksMng::getInstance()->applyFilters('dupx_main_header', 'Poiz Migrator');  ? >
            </div>
            -->
            <div class="dupx-branding-header" style="display:flex;align-items:center;">
                <span style="display:flex;align-items:center;gap:0.75rem; margin-left:-1.25rem;">
                    <span><?php echo $pzLogoBanner; ?></span>
                    <!-- <span>&nbsp;Poiz Migrator</span> -->
                </span>
                <?php echo HooksMng::getInstance()->applyFilters('dupx_main_header', 'Poiz Migrator');  ?>
            </div>
        </td>
        <td class="wiz-dupx-version">
            <a href="javascript:void(0)" onclick="DUPX.openServerDetails()">version:<?php echo $archiveConfig->version_dup; ?></a>
            <?php DUPX_View_Funcs::helpLockLink(); ?>
            <div style="padding: 6px 0">
                <?php if ($paramView !== 'help') { ?>
                    <?php
                        DUPX_View_Funcs::installerLogLink();
                        echo '<span>&nbsp;|&nbsp;</span>';
                        DUPX_View_Funcs::helpLink($paramView, 'Help<i class="fas fa-question-circle main-help-icon fa-sm"></i>');
                    ?>
                <?php } else { ?>
                    &nbsp;
                <?php } ?>
            </div>
        </td>
    </tr>
</table>
<?php
dupxTplRender('pages-parts/head/server-details');
