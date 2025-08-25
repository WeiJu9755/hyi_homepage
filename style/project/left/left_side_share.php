<?php

$m_location		= "/website/smarty/templates/".$site_db."/".$templates;

//載入公用程序
@include $location.'/left/pub_left.php';


$t=$_GET['t'];
$fm=$_GET['fm'];


if ($mid == $memberID) {

//讀取我的好友名單
$mDB = "";
$mDB=new MywebDB();


$Qry="select b.member_no,b.lastname,b.firstname,b.nickname,b.gender,b.localtion,b.self_picture_id,b.file_ext,b.latitude,b.longitude,b.geolocation_address,b.geolocation_time,b.last_login
from pjmyfriends a
left join memberinfo.member b on b.reg_email = a.reg_email
where a.web_id = '$web_id' and a.mid = '$memberID' 
order by b.last_login desc";
$mDB->query($Qry);
$m_pjmyfriends = "";

if ($mDB->rowCount() > 0) {
	while ($row=$mDB->fetchRow(2)) {
		$member_no = $row['member_no'];
		$lastname = $row['lastname'];
		$firstname = $row['firstname'];
		$nickname = $row['nickname'];
		$gender = $row['gender'];
		$localtion = $row['localtion'];
		$pre_pict = $row['self_picture_id'];
		$file_ext = $row['file_ext'];
		$latitude = $row['latitude'];
		$longitude = $row['longitude'];
		$geolocation_address = $row['geolocation_address'];
		if (!is_null($row['geolocation_time']))
			$geolocation_time = date("Y-m-d H:i",strtotime($row['geolocation_time'])); 
		else
			$geolocation_time = ""; 
		
		$last_login = date("Y-m-d H:i",strtotime($row['last_login'])); 
		
		$pjmyfriends_name = $lastname.$firstname;
		if (empty($pjmyfriends_name))
			$pjmyfriends_name = $nickname;
			
		if (empty($pjmyfriends_name))
			$pjmyfriends_name = $member_no;
		
		
		$pjmyfriends_pict = getmemberpict50($member_no);
			
		$show_pjmyfriends_img = "<img src=\"$pjmyfriends_pict\" width=\"30\" border=\"0\">";
			
			
$m_pjmyfriends.=<<<EOT
<div>
	<a href="/index.php?chat_to=$member_no&fm=myfriendchat#myScrollspy">
	<div class="mytable" style="width:100%;margin: 0 0 5px 0;">
		<div class="row">
			<div class="cell" style="width:35px;padding: 0 5px;">$show_pjmyfriends_img</div>
			<div class="cell" style="text-align:left;padding: 0 5px;">
				<div style="font-size:1.4em;margin: 0;"><b>$pjmyfriends_name</b></div>
				<div style="margin: 0;">$last_login</div>
			</div>
		</div>
	</div>
	</a>
</div>
EOT;

		
	}
	


}

$mDB->remove();
	
		
$show_pjmyfriends=<<<EOT
<div class="thumbnail" style="width:100%;height:auto;padding: 10px;background-color:#EFFFBF;">
	<div style="font-size:1.4em;width:100%;text-align:left;color:#468C00"><b>好友名單</b></div>
	<hr class="half-rule" style="margin:5px 0;padding:0;border-color:#85B200;">
	<div>
		$m_pjmyfriends
	</div>
</div>
EOT;



}



$show_companyfunc=<<<EOT
<table class="table table-bordered" style="width:300px;">
	<tr>
		<td class="bg_red01" style="width:100%;height:32px;padding:10px;color:#fff;">
			進階管理項目
			<div style="float:right;"><a href="javascript:void(0);" onclick="window.location.reload();"><span style="color:#fff;font-size:0.8em;">重新整理</span></a></div>
		</td>
	</tr>
	<tr>
		<td style="min-height:50px;vertical-align:top;margin:0;color:#000;background-color:#fff;">
			<div style="width:300px;padding:0;margin: -8px;">
				<div style="clear:both;display:block;text-align:left;">
					<a href="#"><div class="bar01"><div class="clearfix" style="padding:8px 5px 0 22px;line-height:1.2em;"><img src="/images/gif/blue.gif" style="padding-bottom:3px;"></div><span><b>管理部公告</b></span></div></a>
				</div>
				<div style="clear:both;display:block;text-align:left;">
					<a href="#"><div class="bar01"><div class="clearfix" style="padding:8px 5px 0 22px;line-height:1.2em;"><img src="/images/gif/blue.gif" style="padding-bottom:3px;"></div><span><b>資訊部訊息通告</b></span></div></a>
				</div>
				<div style="clear:both;display:block;text-align:left;">
					<a href="#"><div class="bar01"><div class="clearfix" style="padding:8px 5px 0 22px;line-height:1.2em;"><img src="/images/gif/blue.gif" style="padding-bottom:3px;"></div><span><b>倉庫訊息通告</b></span></div></a>
				</div>
			</div>
		</td>
	</tr>
</table>
EOT;


	//首頁左側循序廣告(HomeLeft250A)
	$ads_id = "HomeLeft250A";
	$show_ads = "";
	$rec_limit = 10;
	@include $m_pub_modal."/ads_ms/getbanner_clear.php";
	if (!empty($show_ads)) {
		$show_HomeLeft250A = "<div style=\"margin:0 auto;padding:0;\">".$show_ads."</div>";
	}



$left_side=<<<EOT
<style>
.menubar {
	width:auto;
	display: block;
	overflow: hidden;
	font-size:1.4em;
	line-height: 18px;
	text-decoration: none;
	padding: 0 0 0 0;
}
.bar01 {
width:100%;
height:auto;
background-color: #FDFDFF;
padding: 10px 0 15px 0;
border-bottom: 1px solid #ddd;
}

</style>
<div class="menubar">
	$show_companyfunc
</div>
$show_pjmyfriends
$show_HomeLeft250A
<div style="width:300px;">
	<div style="margin: 15px 0;">$show_qrcode</div>
</div>
<div class="clearboth" style="height:20px;"></div>
EOT;


?>