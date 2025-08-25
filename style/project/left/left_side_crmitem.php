<?php

$m_location		= "/website/smarty/templates/".$site_db."/".$templates;

//載入公用程序
@include $location.'/left/pub_left.php';


$t=$_GET['t'];


if (!empty($memberID)) {


	$crmt=$_GET['crmt'];
	$crmc=$_GET['crmc'];
	$crm_id=$_GET['crm_id'];
	$auth_id=$_GET['auth_id'];
	$auth_no=$_GET['auth_no'];
	$fm=$_GET['fm'];

	if (!($fm == 'crm')) {

		if (!empty($crmc)) 
			$show_crminfoclass_caption = "<div class=\"clearfix\"><b>".$crmc."</b></div>";
		else
			$show_crminfoclass_caption = "<div class=\"clearfix\"><b>".$crmt."</b></div>";
			
		@include $m_location."/sub_modal/crm/crminfoclass_ms/show_crminfoclass.php";
		
		$show_crminfo = "";
		if (!empty($show_crminfoclass)) {
			$crminfo_url = "/index.php?crmt=".urlencode($crmt)."&crmc=".urlencode($crmc)."&crm_id=$crm_id&auth_id=$auth_id&auth_no=$auth_no&fm=$fm#myScrollspy";
		
		
$show_crminfo=<<<EOT
<div class="crm_menubar">
	<table class="table table-bordered" style="width:300px;">
		<tr>
			<td class="bg_red01" style="width:100%;height:32px;padding:10px;color:#fff;text-align:left;">
				$show_crminfoclass_caption
				<div style="float:right;"><a href="$crminfo_url"><span style="color:#fff;font-size:0.8em;">All</span></a></div>
			</td>
		</tr>
		<tr>
			<td style="min-height:50px;vertical-align:top;margin:0;color:#000;background-color:#fff;">
				<div style="width:300px;padding:0;margin: -8px;">
					$show_crminfoclass
				</div>
			</td>
		</tr>
	</table>
</div>
EOT;
		
		
		}

	}
	



	$show_crm_module_caption = "<div class=\"clearfix\">CRM項目</div>";

	@include $m_location."/sub_modal/crm/show_crm_module.php";


	$show_crm = "";
	if (!empty($show_crm_module)) {
		$crmitem_url = "/index.php?crm_id=$crm_id&fm=crm#myScrollspy";
		
		
$show_crm=<<<EOT
<div class="crm_menubar">
	<table class="table table-bordered" style="width:300px;">
		<tr>
			<td class="bg_red01" style="width:100%;height:32px;padding:10px;color:#fff;text-align:left;">
				$show_crm_module_caption
				<div style="float:right;"><a href="$crmitem_url"><span style="color:#fff;font-size:0.8em;">回CRM專區</span></a></div>
			</td>
		</tr>
		<tr>
			<td style="min-height:50px;vertical-align:top;margin:0;color:#000;background-color:#fff;">
				<div style="width:300px;padding:0;margin: -8px;">
					$show_crm_module
				</div>
			</td>
		</tr>
	</table>
</div>
EOT;
		
		
		
	}


}


	//載入我常用的專案
	@include $m_location."/style/".$skins."/leftmenu_myhotproject.php";
	$show_leftmenu_myhotproject = $leftmenu_myhotproject;

	//載入我常用的協同專案
	@include $m_location."/style/".$skins."/leftmenu_myhotjoint.php";
	$show_leftmenu_myhotjoint = $leftmenu_myhotjoint;




$left_side=<<<EOT
<style>
.crm_menubar {
	width:auto;
	display: block;
	overflow: hidden;
	font-size:1.4em;
	line-height: 18px;
	text-decoration: none;
	padding: 0;
	margin: 0;
}
.crm_bar01 {
width:100%;
height:auto;
background-color: #FDFDFF;
padding: 3px 0 8px 0;
border-bottom: 1px solid #ddd;
}
.crm_bar02 {
width:100%;
height:auto;
background-color: #FDFDFF;
padding: 5px 0 10px 0;
border-bottom: 1px solid #ddd;
}
</style>
$show_web200x200LT
$show_crminfo
$show_crm
$show_leftmenu_myhotproject
$show_leftmenu_myhotjoint
<div style="width:300px;">
	$show_web200x200LB
	<div style="margin: 0 0 15px 0;">$show_qrcode</div>
</div>
<div class="clearboth" style="height:20px;"></div>
EOT;


?>