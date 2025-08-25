<?php

session_start();

$memberID = $_SESSION['memberID'];
$powerkey = $_SESSION['powerkey'];


require_once '/website/os/Mobile-Detect-2.8.34/Mobile_Detect.php';
$detect = new Mobile_Detect;


//載入公用函數
@include_once '/website/include/pub_function.php';


$administrator = getlang("管理員");

//檢查是否為管理員及進階會員
$super_admin = "N";
$super_advanced = "N";
$mem_row = getkeyvalue2('memberinfo','member',"member_no = '$memberID'",'admin,advanced,checked,luck,admin_readonly,advanced_readonly');
$super_admin = $mem_row['admin'];
$super_advanced = $mem_row['advanced'];
$super_checked = $mem_row['checked'];
$super_luck = $mem_row['luck'];
$admin_readonly = $mem_row['admin_readonly'];
$advanced_readonly = $mem_row['advanced_readonly'];

if (($powerkey=="A") || ($super_admin=="Y") || ($super_advanced=="Y")) {
	if ($powerkey=="A") {
		$show_admin = "Master";
	} else if ($super_admin=="Y") {
		$show_admin = $administrator;
	} else if ($super_advanced=="Y") {
		$show_admin = "VIP";
	}
} else {
	echo"<script>alert('Sorry, 您沒有執行管理的權限!');window.location.replace('/');</script>";
	exit;
}



//預設 $header_tools = "header_tools.php";
$header_tools = empty($row_web['header_tools']) ? 'header/header_tools.php' : $row_web['header_tools'];
@include $location.'/'.$header_tools;


/*
$myLang = $_COOKIE["lang"];

if ($myLang == "zh_TW") {
	$admin_logo = "/pub_images/greenpower/admin_logo.png";
} else if ($myLang == "zh_CN") {
	$admin_logo = "/pub_images/greenpower/admin_logo_CN.png";
} else if ($myLang == "ja_JP") {
	$admin_logo = "/pub_images/greenpower/admin_logo_JP.png";
} else if ($myLang == "en_US") {
	$admin_logo = "/pub_images/greenpower/admin_logo_US.png";
} else {
	$admin_logo = "/pub_images/greenpower/admin_logo.png";
}
*/

$admin_logo = "/pub_images/admin_logo.png";

if (!($detect->isMobile() && !$detect->isTablet())) {

$top_center=<<<EOT
<div class="w-100" style="max-width:400px;margin: 120px auto 0 auto;"><a href="/?fm=admin"><img src="$admin_logo" class="img-fluid"></a></div>
$header_mobile_menu
$header_self_menu
$header_tools_menu
EOT;

} else {

$top_center=<<<EOT
<div class="w-100 py-3 px-1 m-auto" style="max-width:400px;"><a href="/?fm=admin"><img src="$admin_logo" class="img-fluid"></a></div>
$header_mobile_menu
$header_self_menu
$header_tools_menu
EOT;

}

?>