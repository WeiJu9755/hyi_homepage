<?php


if ($sid<>"view01") {

if (!($detect->isMobile() || $detect->isTablet())) {

$show_center=<<<EOT
<div class="table-responsive" style="width:100%;margin: 0 auto;padding: 0;">
	<table class="table">
		<tr>
			<td style="width:300px;">
				$left_side
			</td>
			<td>
				$show_view
			</td>
		</tr>
	</table>
</div>
EOT;

} else {

//for 行動版面
/*
$show_center=<<<EOT
$show_view
<div style="width:100%;margin: 0 auto;padding: 10px;">
	$left_side
</div>
EOT;
*/

$show_center = $show_view;



}

}

if ((isset($xajax)) && ($xajax != "")) {
	$xajax->processRequest();
	$smarty->assign('xajax_javascript', $xajax->getJavascript('/xajax/'));
}


?>