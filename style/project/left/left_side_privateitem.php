<?php

$m_location		= "/website/smarty/templates/".$site_db."/".$templates;

//載入公用程序
@include $location.'/left/pub_left.php';


$t=$_GET['t'];


if (!empty($memberID)) {



	$prit=$_GET['prit'];
	$private_id=$_GET['private_id'];
	$auth_id=$_GET['auth_id'];
	$fm=$_GET['fm'];
	
	if (!(($fm== 'private') || ($fm == 'prichat') || ($fm == 'pricale'))) {

		$show_priinfoclass_caption = "<div class=\"clearfix\"><b>".$prit."</b></div>";
			
		@include $m_location."/sub_modal/private/priinfoclass_ms/show_priinfoclass.php";
		
		$show_priinfo = "";
		if (!empty($show_priinfoclass)) {
			$priinfo_url = "/index.php?prit=".urlencode($prit)."&auth_id=$auth_id&fm=$fm#myScrollspy";
		
		
$show_priinfo=<<<EOT
<!--
<div class="private_menubar">
	<table class="table table-bordered" style="width:300px;">
		<tr>
			<td class="bg_red01" style="width:100%;height:32px;padding:10px;color:#fff;text-align:left;">
				$show_priinfoclass_caption
				<div style="float:right;"><a href="$priinfo_url"><span style="color:#fff;font-size:0.8em;">All</span></a></div>
			</td>
		</tr>
		<tr>
			<td style="min-height:50px;vertical-align:top;margin:0;color:#000;background-color:#fff;">
				<div style="width:300px;padding:0;margin: -8px;">
					$show_priinfoclass
				</div>
			</td>
		</tr>
	</table>
</div>
-->
<div class="card alert-danger border border-danger" style="width:100%;margin-bottom:10px;">
	<div class="card-header">
		<div class="float-right" style="margin:3px 0 -3px 0;"><a href="$priinfo_url"><span class="size12 maroon">全部群組</span></a></div>
		<div class="size14 maroon weight text-left">$show_priinfoclass_caption</div>
	</div>
	<ul class="list-group list-group-flush">
		$show_priinfoclass
	</ul>
</div>
EOT;
		
		
		}

	}
	




	$show_privateitem_caption = "<div class=\"clearfix\">私人項目</div>";

	@include $m_location."/sub_modal/private/show_privateitem.php";

	$show_private = "";
	if (!empty($show_privateitem)) {
		$privateitem_url = "/index.php?private_id=PRIVATE&fm=private#myScrollspy";
		
		
$show_private=<<<EOT
<div class="private_menubar">
	<table class="table table-bordered" style="width:300px;">
		<tr>
			<td class="bg_red01" style="width:100%;height:32px;padding:10px;color:#fff;text-align:left;">
				$show_privateitem_caption
				<div style="float:right;"><a href="$privateitem_url"><span style="color:#fff;font-size:0.8em;">回私人專區</span></a></div>
			</td>
		</tr>
		<tr>
			<td style="min-height:50px;vertical-align:top;margin:0;color:#000;background-color:#fff;">
				<div style="width:300px;padding:0;margin: -8px;">
					$show_privateitem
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
.private_menubar {
	width:auto;
	display: block;
	overflow: hidden;
	font-size:1.4em;
	line-height: 18px;
	text-decoration: none;
	padding: 0;
	margin: 0;
}
.private_bar01 {
width:100%;
height:auto;
background-color: #FDFDFF;
padding: 3px 0 8px 0;
border-bottom: 1px solid #ddd;
}
.private_bar02 {
width:100%;
height:auto;
background-color: #FDFDFF;
padding: 5px 0 10px 0;
border-bottom: 1px solid #ddd;
}
</style>
$show_web200x200LT
$show_priinfo
$show_private
$show_leftmenu_myhotproject
$show_leftmenu_myhotjoint
<div style="width:300px;">
	$show_web200x200LB
	<div style="margin: 0 0 15px 0;">$show_qrcode</div>
</div>
<div class="clearboth" style="height:20px;"></div>
EOT;


?>