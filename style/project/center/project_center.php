<?php

$CanRun = true;
if (isset($_REQUEST['project_id'])) {
	//檢查 project_id 是否存在

	//取得群組資訊
	$project_row = getkeyvalue2($site_db."_info","project","web_id = '$web_id' and project_id = '$project_id'","count(*) as icount");
	$icount =$project_row['icount'];

	if ($icount <= 0) {
		$CanRun = false;
	}
}


if ($CanRun == true) {

	$ads_hided = "";
	//右側循序廣告(block480x480)
	$ads_id = "block480x480";
	$show_ads = "";
	$rec_limit = 10;
	@include $m_pub_modal."/ads_ms/getbanner_clear.php";
	if (!empty($show_ads)) {
		$show_block480x480 = "<div style=\"margin:0 auto;padding:0;\">".$show_ads."</div>";
	} else {
		$ads_hided = "style=\"display:none;\"";
	}

$show_ads=<<<EOT
								<div style="width:100%;padding:8px 0 0 0;">
									<div class="size12">宣傳</div>
									<hr class="style_a" style="margin: 8px 0 10px 0;"></hr>
									<div style="width:100%;height:100vh;">
										$show_block480x480
									</div>
								</div>
EOT;



if ($sid<>"view01") {

//載入廣告

if (!($detect->isMobile() || $detect->isTablet())) {

$show_center=<<<EOT
<style>
.hide_sidemenu {
	width:300px;
	display:block;
}
.show_sidemenu {
	display:none;
}
.hide_ads {
	width:200px;
	display:block;
}
@media screen and (max-width:1600px) { 

	@media screen and (max-width:1024px) { 
		.hide_sidemenu {
			display:none;
		}
		.show_sidemenu {
			width:auto;
			display:block;
			padding: 0;
			margin: 0;
		}
	}
	@media screen and (max-width:1400px) { 
		.hide_ads {
			display:none;
		}
	}
}

</style>

$shortcuts
<div style="width:100%;margin: 0 auto;padding: 20px;">
	<div class="mytable" style="width:100%;">
		<div class="myrow">
			<div class="mycell hide_sidemenu">
				$left_side
			</div>
			<div class="mycell show_sidemenu">
				$left_menu
			</div>
			<div class="mycell" style="width:99%;padding-left:15px;">
				<div class="mytable" style="width:100%;">
					<div class="myrow">
						<div class="mycell" style="width:90%;padding-right: 10px;">
							$show_view
						</div>
						<div class="mycell hide_ads" $ads_hided>
							<div class="float-right text-center" style="width:100%;min-width:200px;min-height:600px;">
								$show_ads
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
EOT;

} else {

//for 行動版面


$show_center=<<<EOT
<div style="margin: -20px 0 10px 0;">$shortcuts</div>
$show_view
EOT;


}

}

if ((isset($xajax)) && ($xajax != "")) {
	$xajax->processRequest();
	$smarty->assign('xajax_javascript', $xajax->getJavascript('/xajax/'));
}

} else {

	$show_center = mywarning2("無符合的資料，群組可能已移除","<a role=\"button\" class=\"btn btn-danger\" href=\"/\"><i class=\"bi bi-house\"></i>&nbsp;回首頁</a>");

}


?>