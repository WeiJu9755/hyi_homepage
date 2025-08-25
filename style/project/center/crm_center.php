<?php


if ($sid<>"view01") {

if (!($detect->isMobile() || $detect->isTablet())) {

//上方重要事項跑馬燈
//$mw = "900px";
$maq_id = "maq02";
@include '/website/smarty/templates/'.$site_db.'/pub_modal/marquee_ms/marquee_important.php';

if (!empty($pub_marquee_important)) {
$show_pub_marquee_important=<<<EOT
<div id="marquee_bar_importance" style="width:900px;vertical-align: middle;padding:0;margin: 5px auto;font-size:1.4em;color:#B20000;">$pub_marquee_important</div>
EOT;
}


$show_center=<<<EOT
<div class="clearboth" style="width:100%;"></div>
$shortcuts
<div class="table-responsive" style="width:100%;margin: 0 auto;padding: 0;">
	$show_pub_marquee_important
	<div class="mytable" style="width:100%;">
		<div class="row">
			<div class="cell" style="width:300px;">
				$left_side
			</div>
			<div class="cell" style="width:1100px;">
				<div style="text-align:center;margin-top:10px;padding: 0 0 10px 0;"><h3><b>CRM專區</b></h3></div>
				$show_view
			</div>
		</div>
	</div>
</div>
EOT;

} else {

//for 行動版面

//上方重要事項跑馬燈
//$mw = "900px";
$maq_id = "maq02";
@include '/website/smarty/templates/'.$site_db.'/pub_modal/marquee_ms/marquee_important.php';


if (!empty($pub_marquee_important)) {
$show_pub_marquee_important=<<<EOT
<div id="marquee_bar_importance" style="width:100%;vertical-align: middle;padding:0;margin: 5px auto;font-size:1.2em;color:#B20000;">$pub_marquee_important</div>
EOT;
}

$show_center=<<<EOT
<div class="clearboth" style="width:100%;"></div>
$shortcuts
<div>
	$show_pub_marquee_important
	<div style="text-align:center;margin:0;padding: 10px 0 20px 0;"><h3><b>CRM專區</b></h3></div>
	$show_view
</div>
EOT;

}

}

if ((isset($xajax)) && ($xajax != "")) {
	$xajax->processRequest();
	$smarty->assign('xajax_javascript', $xajax->getJavascript('/xajax/'));
}


?>