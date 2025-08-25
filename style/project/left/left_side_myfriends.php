<?php

$m_location		= "/website/smarty/templates/".$site_db."/".$templates;

//載入公用程序
@include $location.'/left/pub_left.php';


$t=$_GET['t'];
$fm=$_GET['fm'];


if ($mid == $memberID) {

	$show_pjmyfriendsclass_caption = "<div class=\"clearfix\">好友類別</div>";

	@include $m_location."/sub_modal/project/pjmyfriends_ms/show_pjmyfriendsclass.php";

	$show_pjmyfriends = "";
	if (!empty($show_pjmyfriendsclass)) {
		$url = "/index.php?t=".urlencode($t)."&fm=$fm#myScrollspy";
		
$show_pjmyfriends=<<<EOT
<div class="card alert-danger border border-danger" style="width:100%;margin-bottom:10px;">
	<div class="card-header">
		<div class="float-right" style="margin:3px 0 -3px 0;"><a href="$url"><span class="size12 maroon">全部類別</span></a></div>
		<div class="size14 maroon weight text-left">$show_pjmyfriendsclass_caption</div>
	</div>
	<ul class="list-group list-group-flush">
		$show_pjmyfriendsclass
	</ul>
</div>
EOT;
		
	}

}


	//載入公版群組
	@include $m_location."/style/".$skins."/leftmenu_public.php";
	$show_leftmenu_public = $leftmenu_public;

	//載入我常用的專案
	@include $m_location."/style/".$skins."/leftmenu_myhotproject.php";
	$show_leftmenu_myhotproject = $leftmenu_myhotproject;

	//載入我常用的協同專案
	@include $m_location."/style/".$skins."/leftmenu_myhotjoint.php";
	$show_leftmenu_myhotjoint = $leftmenu_myhotjoint;

	
$left_side=<<<EOT
$show_web200x200LT
$show_pjmyfriends
$show_leftmenu_public
$show_leftmenu_myhotproject
$show_leftmenu_myhotjoint
$show_web200x200LB
$show_qrcode
<div class="clearboth" style="height:20px;"></div>
EOT;


?>