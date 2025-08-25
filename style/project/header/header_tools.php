<?php

session_start();
$memberID = $_SESSION['memberID'];

//載入公用函數
@include_once '/website/include/pub_function.php';


$m_pub_images	= "/smarty/templates/".$site_db."/pub_images";


$website_ms = getlang("網站管理");
$logout = getlang("登出");
$login = getlang("登入");
$signup = getlang("註冊");
$forgot_password = getlang("密碼忘了");
$administrator = getlang("管理員");
$myaccount = getlang("我的帳戶");
$Personal_basic_information = getlang("個人基本資料");
$Change_password = getlang("變更密碼");
$Editing_headshot = getlang("編輯大頭照");
$Setting = getlang("站台設定");
$Membership = getlang("會員管理");
$Privacy_Policy = getlang("隱私政策");
$Terms_of_Service = getlang("服務條款");
$sure_logout = getlang("您確定要登出嗎?");

$Sun = getlang("星期日");
$Mon = getlang("星期一");
$Tue = getlang("星期二");
$Wed = getlang("星期三");
$Thu = getlang("星期四");
$Fri = getlang("星期五");
$Sat = getlang("星期六");
$NowTime = getlang("目前時間");

$Prompt = getlang("提示訊息");
$Confirm = getlang("確認");
$Cancel = getlang("取消");


$administrator = getlang("管理員");

//檢查是否為管理員及進階會員
$super_admin = "N";
$super_advanced = "N";
$mem_row = getkeyvalue2('memberinfo','member',"member_no = '$memberID'",'admin,advanced,checked,luck,admin_readonly,advanced_readonly,salary');
$super_admin = $mem_row['admin'];
$super_advanced = $mem_row['advanced'];
$super_checked = $mem_row['checked'];
$super_luck = $mem_row['luck'];
$admin_readonly = $mem_row['admin_readonly'];
$advanced_readonly = $mem_row['advanced_readonly'];
$supper_salary = $mem_row['salary'];

if (($powerkey=="A") || ($super_admin=="Y") || ($super_advanced=="Y") || ($supper_salary=="Y")) {
	if ($powerkey=="A") {
		$show_admin = "Master";
	} else if ($super_admin=="Y") {
		$show_admin = $administrator;
	} else if ($super_advanced=="Y") {
		$show_admin = "VIP";
	} else if ($supper_salary=="Y") {
		$show_admin = "SVIP";
	}
}

//預設 $ads_menu = "ads_menu.php";
$ads_menu = empty($row_web['ads_menu']) ? 'ads_menu.php' : $row_web['ads_menu'];


$web_logo_image = empty($row_web['logo']) ? "/pub_images/logo.png" : $row_web['logo'];
if (file_exists("/website".$web_logo_image)) {
	$site_logo = $web_logo_image;
} else {
	$site_logo = "/pub_images/logo.png";
}



//今天日期
$today = getdate();
$year = $today['year'];
$mday = $today['mday'];
$month = $today['mon'];
$showdate = $year.".".$month.".".$mday;


//會員登入/登出
$login_mess = "";
if (!empty($memberID)) {

	$member_picture = getmemberpict160($memberID);

	$header_tools_menu = "";

	$show_self_picture = "<a id=\"member_pict\" class=\"btn btn-light text-nowrap\" role=\"button\" data-bs-toggle=\"modal\" href=\"#mySelfModal\"><img class=\"rounded\" src=\"$member_picture\" height=\"30\" alt=\"會員圖像\">&nbsp;$show_admin</a>";
			
$header_self_menu=<<<EOT
<div class="modal fade" id="mySelfModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title" id="myModalLabel">$myaccount</h4>
		<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
		<div class="mytable">
		<div class="myrow">
			<div class="mycell text-center" style="width:180px;">
				<div style="padding:3px;width:160px;margin: 0 auto;"><img class="rounded" src="$member_picture"></div>
			</div>
			<div class="mycell" style="padding:5px 5px 5px 15px;width:75%;">
				<!--
				<button class="btn btn-outline-dark" type="button" style="width:100%;margin-bottom:3px;" onclick="openfancybox_edit('/?ch=ac&fm=myaccount',880,400,false);" aria-label="$Personal_basic_information">$Personal_basic_information</button>
				-->
				<button class="btn btn-outline-dark" type="button" style="width:100%;margin-bottom:3px;" onclick="openfancybox_edit('/?ch=chpass&fm=opt01',400,370,false);" aria-label="$Change_password">$Change_password</button>
				<button class="btn btn-outline-dark" type="button" style="width:100%;margin-bottom:20px;" onclick="openfancybox_edit('/?ch=logo&fm=opt01',1200,'96%',true);" aria-label="$Editing_headshot">$Editing_headshot</button>
				<button class="btn btn-danger" type="button" onclick="myLogoutConfirm();return false;" style="width:100%;">$logout</button>
			</div>
		</div>
		</div>
      </div>
    </div>
  </div>
</div>
EOT;
			
	
	if (($powerkey=="A") || ($super_admin=="Y") || ($super_advanced=="Y")) {
	
		if (!($detect->isMobile() || $detect->isTablet())) {
			$show_advance_ms = "<a href=\"/?fm=mb10\" class=\"btn btn-danger size14\" role=\"button\" style=\"padding: 9px 10px;\" aria-label=\"管理員專區\"><i class=\"bi bi-shield-check\"></i>&nbsp;".getlang("管理員專區")."</a>";
		} else {
			$show_advance_ms = "<a href=\"/?fm=mb10\" class=\"btn btn-danger size14\" role=\"button\" style=\"padding: 10px 20px;\" aria-label=\"管理員專區\"><i class=\"bi bi-shield-check\"></i></a>";
		}
		
	}
		

	
	
		
//已登入,顯示登出按鈕
if (!($detect->isMobile() || $detect->isTablet())) {
	
$login_mess.=<<<EOT
<div class="btn-group" role="group" aria-label="Group of buttons">
	<button class="btn btn-light size14" type="button" onclick="javascript:window.location.href='/first.php';" style="padding: 0 10px 0 20px;" aria-label="$Home"><img class="rounded" src="$site_logo" class="img-fluid" style="min-width:80px;max-height:40px;"></button>
	<button class="btn btn-light size14" type="button" onclick="javascript:window.location.href='/';" style="padding: 5px 20px;" aria-label="回首頁"><i class="bi bi-house-fill"></i></button>
	<button class="btn btn-light size14 text-nowrap" type="button" onclick="javascript:myLogoutConfirm();return false;" style="padding: 5px 10px;">$logout</button>
	$show_self_picture
</div>
EOT;

} else {
	
$login_mess.=<<<EOT
<div class="btn-group" role="group" aria-label="Group of buttons">
	<button id="sidebarCollapse" class="btn btn-light size14" type="button" onclick="javascript:void(0);" style="width:60px;padding: 10px 20px;" aria-label="主功能表"><i class="bi bi-list" id="sidebar_ion"></i></button>
	<button class="btn btn-light size14" type="button" onclick="javascript:window.location.href='/';" style="padding: 10px 20px;" aria-label="回首頁"><i class="bi bi-house-fill"></i></button>
</div>
EOT;

}
	
} else {

if (!($detect->isMobile() || $detect->isTablet())) {

$login_mess.=<<<EOT
<div class="btn-group" role="group" aria-label="Group of buttons">
	<button class="btn btn-light size14" type="button" onclick="javascript:window.location.href='/';" style="padding: 0 10px 0 20px;" aria-label="$Home"><img class="rounded" src="$site_logo" class="img-fluid" style="min-width:80px;max-height:40px;"></button>
	<button class="btn btn-light size14" type="button" onclick="javascript:window.location.href='/';" style="padding: 8px 20px;" aria-label="回首頁"><i class="bi bi-house-fill"></i></button>
	<button class="btn btn-light size14 text-nowrap" type="button" onclick="javascript:window.location.href='/pub_style/header/member_register.php';" style="padding: 8px 15px;" aria-label="$signup">$signup</button>
	<button class="btn btn-light size14 text-nowrap" type="button" onclick="javascript:window.location.href='/pub_style/header/forgotpasswd.php';" style="padding: 8px 15px;" aria-label="$forgot_password">$forgot_password</button>
	<button class="btn btn-light size14 text-nowrap" type="button" onclick="javascript:window.location.href='/first.php';" style="padding: 8px 15px;" aria-label="$login">$login</button>
</div>
EOT;

} else {

$login_mess.=<<<EOT
<div class="btn-group" role="group" aria-label="Group of buttons">
	<button id="sidebarCollapse" class="btn btn-light size14" type="button" onclick="javascript:void(0);" style="width:60px;padding: 10px 20px;" aria-label="主功能表"><i class="bi bi-list" id="sidebar_ion"></i></button>
	<button class="btn btn-light size14" type="button" onclick="javascript:window.location.href='/';" style="padding: 10px 20px;" aria-label="回首頁"><i class="bi bi-house-fill"></i></button>
</div>
EOT;

}
	
	
}



$web_logo = $row_web['logo'];
$web_logo_image = "";
if (!empty($web_logo)) {
	$web_logo_image = "<a href=\"/\"><img src=\"$web_logo\" style=\"max-height:58px;\" class=\"img-fluid\"></a>";
}




if (!($detect->isMobile() && !$detect->isTablet())) {
	$isMobile = 0;
	$eventType = "hover";
} else {
	$isMobile = 1;
	$eventType = "click";
}





//預設 $webmenu = "central_topbar.php";
$webmenu = empty($row_web['webmenu']) ? 'central_topbar.php' : $row_web['webmenu'];

@include "/website/smarty/templates/$site_db/$templates/menu/$skins/".$webmenu;
$show_menu = "<div class=\"clearboth center-block\" style=\"width:100%;\">".$topbar."</div>";



if (!($detect->isMobile() || $detect->isTablet())) {


//上方公版跑馬燈
//$mw = "550px";
//$maq_id = "maq01";
//@include '/website/smarty/templates/'.$site_db.'/pub_modal/marquee_ms/marquee.php';

//if (!empty($show_pub_marquee)) {
/*
$show_marquee=<<<EOT
<marquee behavior="scroll" direction="left" class="size14">Honda 兩大運動休旅 腹背受敵 CR-V被豐田新RAV4壓制 HR-V被日產Kicks蠶食</marquee>
EOT;
*/
//}
//<div id="marquee_bar" class="vmiddle" style="padding:5px;"></div>

//$show_marquee = "";


//取得類別
@include_once '/website/smarty/templates/'.$site_db.'/pub_modal/infoclass_ms/get_infoclass.php';

//$aboutus_list = get_infoclass($site_db,$web_id,"info","aboutus","關於我們","info07");


//$hide_height = "165px";

$show_header_tools_bar=<<<EOT
<style>
.hide_to_title {
	display:block;
}
@media (max-width: 1024px) {
	.hide_to_title {
		display:none;
	}
}
</style>
<div style="background-color:$panel_bgcolor;">
	<div class="container-fluid" style="width:100%;padding: 0;">
		<div class="row" style="height:60px;">
			<div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-3 my-auto" style="padding-left: 10px;">
				$login_mess
			</div>
			<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-6 my-auto size20 black weight text-center">
				<div class="hide_to_title">$web_title</div>
			</div>
			<div class="col-xl-3 col-lg-3 col-md-3 col-sm-3 col-3 my-auto text-nowrap">
				<div style="float:right;padding-right: 10px;">
					<div class="btn-group">
						<button type="button" class="btn btn-light size14" data-dismiss="modal" onclick="window .history.back();" style="padding: 8px 20px;" aria-label="回到上一頁"><i class="bi bi-arrow-left"></i></button>
						<button type="button" class="btn btn-light size14" data-dismiss="modal" onclick="window.history.go(1);" style="padding: 8px 20px;" aria-label="前進下一頁"><i class="bi bi-arrow-right"></i></button>
						<button type="button" class="btn btn-light size14" data-dismiss="modal" onclick="window.location.reload();" style="padding: 8px 20px;" aria-label="重新載入目前頁面"><i class="bi bi-arrow-clockwise"></i></button>
						$show_advance_ms
					</div>
				</div>
			</div>
		</div>
		<div class="row" style="height:105px;">
			<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12 my-auto text-center">
				$show_menu
			</div>
		</div>
	</div>
</div>
EOT;


} else {

//以下為行動版功能表

//$hide_height = "60px";

if (!empty($memberID)) {

$show_sidebar_login=<<<EOT
		<div class="text-center">
			<div class="btn-group" role="group" aria-label="Group of buttons">
				<button class="btn btn-light size14" type="button" onclick="javascript:myLogoutConfirm();return false;" style="padding: 5px 10px;" aria-label="$logout">$logout</button>
				$show_self_picture
			</div>
		</div>
EOT;

} else {
	
$show_sidebar_login=<<<EOT
		<div class="text-center">
			<div class="btn-group" role="group" aria-label="Group of buttons">
				<button class="btn btn-light size14 text-nowrap" type="button" onclick="javascript:window.location.href='/pub_style/header/member_register.php';" style="padding: 8px 10px;" aria-label="$signup">$signup</button>
				<button class="btn btn-light size14 text-nowrap" type="button" onclick="javascript:window.location.href='/pub_style/header/forgotpasswd.php';" style="padding: 8px 10px;" aria-label="$forgot_password">$forgot_password</button>
				<button class="btn btn-light size14 text-nowrap" type="button" onclick="javascript:window.location.href='/first.php';" style="padding: 8px 10px;" aria-label="$login">$login</button>
			</div>
		</div>
EOT;
	
}

$show_header_tools_bar=<<<EOT
<div style="background-color:$panel_bgcolor;">
	<div class="container-fluid p-2">
		<div class="row">
			<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-4 my-auto">
				$login_mess
			</div>
			<div class="col-xl-8 col-lg-8 col-md-8 col-sm-8 col-8 my-auto">
				<div class="float-end">
					<div class="btn-group">
						<button type="button" class="btn btn-light size14" data-dismiss="modal" onclick="window .history.back();" style="padding: 10px 20px;" aria-label="回到上一頁"><i class="bi bi-arrow-left"></i></button>
						<button type="button" class="btn btn-light size14" data-dismiss="modal" onclick="window.history.go(1);" style="padding: 10px 20px;" aria-label="前進下一頁"><i class="bi bi-arrow-right"></i></button>
						<button type="button" class="btn btn-light size14" data-dismiss="modal" onclick="window.location.reload();" style="padding: 10px 20px;" aria-label="重新載入目前頁面"><i class="bi bi-arrow-clockwise"></i></button>
						$show_advance_ms
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
EOT;


}


//載入 sidebar_menu
$m_location		= "/website/smarty/templates/".$site_db."/".$templates;
@include_once $m_location."/menu/".$skins."/sidebar_menu.php";



$top_bar=<<<EOT
<style>

.card-default > .card-heading-custom {
	background:$panel_bgcolor; color:$panel_fontcolor;
}

.menu_top {
	margin: 0;
	padding: 0;
/*	background-color: #3366CC; */
	float: left;
}
.menu_top a {
	display: inline-block;
	color: white;
	text-align: center;
	padding: 12px 16px;
	text-decoration: none;
}

.menu_top a:hover {
	background-color: #00B0F0;
	color: #fff;
}

.menu_sub {
	width:100%;
	min-width: 300px;
	color: #000;
	margin: 0;
	padding: 0;
	background-color: #fff;
	float: left;
}
.menu_sub a {
	display: inline-block;
	color: #000;
	text-align: left;
	padding: 12px 16px;
	text-decoration: none;
	width:100%;
}

.menu_sub a:hover {
	background-color: #00B0F0;
	color: #000;
	width:100%;
}


.dropdown:hover>.dropdown-menu {
  display: block;
}

.dropdown>.dropdown-toggle:active {
  /*Without this, clicking will make it sticky*/
    pointer-events: none;
}

.modal {
   position: absolute;
   top: 10px;
   right: 100px;
   bottom: 0;
   left: 0;
   z-index: 10040;
   overflow: auto;
   overflow-y: auto;
}
</style>


$show_header_tools_bar

$show_sidebar

<div class="overlay"></div>

<script>

var myLogoutConfirm = function(){

	Swal.fire({
		title: "您確定要登出嗎?",
		text: "",
		icon: "question",
		showCancelButton: true,
		confirmButtonColor: "#3085d6",
		cancelButtonColor: "#d33",
		cancelButtonText: "取消",
		confirmButtonText: "確定"
	}).then((result) => {
		if (result.isConfirmed) {
			location.href = '/?pid=logout';
		}
	});	
}

</script>

<link rel="stylesheet" href="/css/jquery.mCustomScrollbar.min.css">
<script src="/js/jquery.mCustomScrollbar.concat.min.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
		$("#sidebar").mCustomScrollbar({
			theme: "minimal"
		});

		$('#dismiss, .overlay').on('click', function () {
			$('#sidebar').removeClass('active');
			$('.overlay').removeClass('active');
			$('#sidebar_ion').removeClass('ion-chevron-left');
			$('#sidebar_ion').addClass('ion-navicon-round');
		});

		$('#sidebarCollapse').on('click', function () {
			$('#sidebar').addClass('active');
			$('.overlay').addClass('active');
			$('.collapse.in').toggleClass('in');
			$('a[aria-expanded=true]').attr('aria-expanded', 'false');
			
			var bool = $('#sidebar').hasClass('active');
			if (bool) {
				$('#sidebar_ion').removeClass('ion-navicon-round');
				$('#sidebar_ion').addClass('ion-chevron-left');
			} else {
				$('#sidebar_ion').removeClass('ion-chevron-left');
				$('#sidebar_ion').addClass('ion-navicon-round');
			}
			
		});
	});
</script>

<script src="/js/auto_hide.js"></script>

EOT;


//$smarty->assign('hide_height',$hide_height);
$smarty->assign('top_bar',$top_bar);


?>