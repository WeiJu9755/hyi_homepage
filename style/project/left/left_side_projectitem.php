<?php

$m_location		= "/website/smarty/templates/".$site_db."/".$templates;

//載入公用程序
@include $location.'/left/pub_left.php';


$t=$_GET['t'];


if (!empty($memberID)) {



	$pjt=$_GET['pjt'];
	$project_id=$_GET['project_id'];
	$auth_id=$_GET['auth_id'];
	$fm=$_GET['fm'];
	
	if (empty($pjt)) {
	
		//取得專案項目列表
		$pj_titem = getkeyvalue2($site_db."_info","projectitem","web_id = '$web_id' and project_id = '$project_id' and auth_id = '$auth_id' and enabled = 'Y'","caption");
		$pjt =$pj_titem['caption'];
		
	}
	
	if (!(($fm== 'project') || ($fm == 'pjchat') || ($fm == 'pjcale'))) {

		$show_pjinfoclass_caption = "<div class=\"inline\"><b>".$pjt."</b></div>";
			
		@include $m_location."/sub_modal/project/pjinfoclass_ms/show_pjinfoclass.php";
		
		$show_pjinfo = "";
		if (!empty($show_pjinfoclass)) {
			$pjinfo_url = "/index.php?pjt=".urlencode($pjt)."&project_id=$project_id&auth_id=$auth_id&fm=$fm#myScrollspy";
		
		
$show_pjinfo=<<<EOT
<div class="card alert-danger border border-danger" style="width:100%;margin-bottom:10px;">
	<div class="card-header">
		<div class="float-end" style="margin:3px 0 -3px 0;"><a href="$pjinfo_url"><span class="size12 maroon">全部功能</span></a></div>
		<div class="size14 maroon weight text-start">$show_pjinfoclass_caption</div>
	</div>
	<ul class="list-group list-group-flush">
		$show_pjinfoclass
	</ul>
</div>
EOT;
		
		
		}

	}
	




	$show_projectitem_caption = "<div class=\"inline\">功能選單</div>";

	@include $m_location."/sub_modal/project/show_projectitem.php";

	$show_project = "";
	if (!empty($show_projectitem)) {
		$projectitem_url = "/index.php?ch=projectview&project_id=$project_id&fm=project#myScrollspy";
		
$show_project=<<<EOT
<div class="card alert-danger border border-danger" style="width:100%;margin-bottom:10px;">
	<div class="card-header">
		<div class="size16 black text-center pb-1 weight">$project_caption</div>
		<div>
			<div class="float-end" style="margin:3px 0 -3px 0;"><a href="$projectitem_url"><span class="size12 maroon">回專頁</span></a></div>
			<div class="size14 maroon weight text-start">$show_projectitem_caption</div>
		</div>
	</div>
	<ul class="list-group list-group-flush">
		$show_projectitem
	</ul>
</div>
EOT;
		
		
		
	}


}


	/*
	//載入公版群組
	@include $m_location."/style/".$skins."/leftmenu_public.php";
	$show_leftmenu_public = $leftmenu_public;

	//載入我常用的專案
	@include $m_location."/style/".$skins."/leftmenu_myhotproject.php";
	$show_leftmenu_myhotproject = $leftmenu_myhotproject;

	//載入我常用的協同專案
	@include $m_location."/style/".$skins."/leftmenu_myhotjoint.php";
	$show_leftmenu_myhotjoint = $leftmenu_myhotjoint;
	*/



$left_side=<<<EOT
$show_web200x200LT
$show_pjinfo
$show_project
$show_web200x200LB
EOT;


?>