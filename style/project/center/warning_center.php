<?php


if (!($detect->isMobile() || $detect->isTablet())) {

$show_center=<<<EOT
<div class="table-responsive" style="width:100%;margin: 0 auto;padding: 0;">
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

//for ��ʪ���

$show_center = $show_view;

}


if ((isset($xajax)) && ($xajax != "")) {
	$xajax->processRequest();
	$smarty->assign('xajax_javascript', $xajax->getJavascript('/xajax/'));
}


?>