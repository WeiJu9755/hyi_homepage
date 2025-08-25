<?php

$m_location		= "/website/smarty/templates/".$site_db."/".$templates;

//載入公用程序
@include $location.'/left/pub_left.php';


$t=$_GET['t'];


if (!empty($memberID)) {



	$pubt=$_GET['pubt'];
	$public_id=$_GET['public_id'];
	$auth_id=$_GET['auth_id'];
	$fm=$_GET['fm'];
	
	if (!(($fm== 'public') || ($fm == 'pubchat') || ($fm == 'pubcale'))) {

		$show_pubinfoclass_caption = "<div class=\"clearfix\"><b>".$pubt."</b></div>";
			
		@include $m_location."/sub_modal/public/pubinfoclass_ms/show_pubinfoclass.php";
		
		$show_pubinfo = "";
		if (!empty($show_pubinfoclass)) {
			$pubinfo_url = "/index.php?pubt=".urlencode($pubt)."&auth_id=$auth_id&fm=$fm#myScrollspy";
		
		
$show_pubinfo=<<<EOT
<div class="public_menubar">
	<table class="table table-bordered" style="width:300px;">
		<tr>
			<td class="bg_red01" style="width:100%;height:32px;padding:10px;color:#fff;text-align:left;">
				$show_pubinfoclass_caption
				<div style="float:right;"><a href="$pubinfo_url"><span style="color:#fff;font-size:0.8em;">All</span></a></div>
			</td>
		</tr>
		<tr>
			<td style="min-height:50px;vertical-align:top;margin:0;color:#000;background-color:#fff;">
				<div style="width:300px;padding:0;margin: -8px;">
					$show_pubinfoclass
				</div>
			</td>
		</tr>
	</table>
</div>
EOT;
		
		
		}

	}
	




	$show_publicitem_caption = "<div class=\"clearfix\">公版項目</div>";

	@include $m_location."/sub_modal/public/show_publicitem.php";

	$show_public = "";
	if (!empty($show_publicitem)) {
		$publicitem_url = "/index.php?public_id=PUBLIC&fm=public#myScrollspy";
		
$show_public=<<<EOT
<div class="public_menubar">
	<table class="table table-bordered" style="width:300px;">
		<tr>
			<td class="bg_red01" style="width:100%;height:32px;padding:10px;color:#fff;text-align:left;">
				$show_publicitem_caption
				<div style="float:right;"><a href="$publicitem_url"><span style="color:#fff;font-size:0.8em;">回公版專區</span></a></div>
			</td>
		</tr>
		<tr>
			<td style="min-height:50px;vertical-align:top;margin:0;color:#000;background-color:#fff;">
				<div style="width:300px;padding:0;margin: -8px;">
					$show_publicitem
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
.public_menubar {
	width:auto;
	display: block;
	overflow: hidden;
	font-size:1.4em;
	line-height: 18px;
	text-decoration: none;
	padding: 0;
	margin: 0;
}
.public_bar01 {
width:100%;
height:auto;
background-color: #FDFDFF;
padding: 3px 0 8px 0;
border-bottom: 1px solid #ddd;
}
.public_bar02 {
width:100%;
height:auto;
background-color: #FDFDFF;
padding: 5px 0 10px 0;
border-bottom: 1px solid #ddd;
}
</style>
$show_web200x200LT
$show_pubinfo
$show_public
$show_leftmenu_myhotproject
$show_leftmenu_myhotjoint
<div style="width:300px;">
	$show_web200x200LB
	<div style="margin: 0 0 15px 0;">$show_qrcode</div>
</div>
<div class="clearboth" style="height:20px;"></div>
EOT;


?>