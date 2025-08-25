<?php


if ($sid<>"view01") {

if (!($detect->isMobile() || $detect->isTablet())) {

$show_center=<<<EOT
<div class="table-responsive" style="width:100%;margin: 0 auto;padding: 0;">
	$show_view
</div>
EOT;

} else {

//for 行動版面

$show_center = $show_view;

}

}

if ((isset($xajax)) && ($xajax != "")) {
	$xajax->processRequest();
	$smarty->assign('xajax_javascript', $xajax->getJavascript('/xajax/'));
}


?>