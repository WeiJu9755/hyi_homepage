<?php

/*
$show_center=<<<EOT
<div style="margin:0 auto;padding-top:0;width:auto;;min-height:100px;">
	<div style="padding-top:10px;">
		$show_view
	</div>
	<div class="clearboth"></div>
</div>
EOT;
*/

if (!($detect->isMobile() || $detect->isTablet())) {

$show_center=<<<EOT
<div class="table-responsive" style="max-width:1200px;margin: 0 auto;padding: 0;">
	<table class="table">
		<tr>
			<td>
				$show_view
			</td>
		</tr>
	</table>
</div>
EOT;

} else {

//for ¦æ°Êª©­±

$show_center = $show_view;

}


if ((isset($xajax)) && ($xajax != "")) {
	$xajax->processRequest();
	$smarty->assign('xajax_javascript', $xajax->getJavascript('/xajax/'));
}


?>