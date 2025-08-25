<?php

//error_reporting(E_ALL); 
//ini_set('display_errors', '1');

$m_location		= "/website/smarty/templates/".$site_db."/".$templates;


//載入公用程序
@include $location.'/left/pub_left.php';


$t=$_GET['t'];
$fm=$_GET['fm'];


if ($mid == $memberID) {

//連結資料
@include_once("/website/class/".$site_db."_info_class.php");

//讀取我的好友名單
$mDB = "";
$mDB=new MywebDB();

/*
$Qry="select b.member_no,b.lastname,b.firstname,b.nickname,b.gender,b.localtion,b.self_picture_id,b.file_ext,b.latitude,b.longitude,b.geolocation_address,b.geolocation_time,b.last_login
from pjmyfriends a
left join memberinfo.member b on b.reg_email = a.reg_email
where a.web_id = '$web_id' and a.mid = '$memberID' 
order by b.last_login desc";
*/
$Qry="
SELECT a.member_no,c.last_modify,m.lastname,m.firstname,m.nickname
FROM pjmyfriends a
LEFT JOIN myfriendchat b ON b.web_id = a.web_id AND ((b.makeby = a.mid AND b.chat_to = a.member_no) OR (b.makeby = a.member_no AND b.chat_to = a.mid))
LEFT JOIN myfriendchat c ON c.web_id = a.web_id AND c.mychat_id = b.mychat_id AND c.auto_seq = 
(SELECT auto_seq FROM myfriendchat WHERE web_id = a.web_id AND mychat_id = b.mychat_id ORDER BY last_modify DESC LIMIT 0,1)
LEFT JOIN memberinfo.member m ON m.member_no = a.member_no
WHERE a.web_id = '$web_id' AND a.mid = '$memberID' 
GROUP BY a.mid,a.reg_email
ORDER BY last_modify DESC
";

$mDB->query($Qry);
$m_pjmyfriends = "";

if ($mDB->rowCount() > 0) {
	while ($row=$mDB->fetchRow(2)) {
		$member_no = $row['member_no'];
		$lastname = $row['lastname'];
		$firstname = $row['firstname'];
		$nickname = $row['nickname'];
		/*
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
		*/
		if (!(empty($row['last_modify']) || is_null($row['last_modify'])))
			$last_modify = "<span style=\"color:#4D7AFF;\">".date("Y-m-d H:i",strtotime($row['last_modify']))."</span>"; 
		else
			$last_modify = ""; 
		
		$pjmyfriends_name = $lastname.$firstname;
		if (empty($pjmyfriends_name))
			$pjmyfriends_name = $nickname;
			
		if (empty($pjmyfriends_name))
			$pjmyfriends_name = $member_no;
		
		
		$pjmyfriends_pict = getmemberpict50($member_no);
			
		$show_pjmyfriends_img = "<img class=\"rounded-circle\" src=\"$pjmyfriends_pict\" width=\"30\" border=\"0\">";
			
			
$m_pjmyfriends.=<<<EOT
<div>
	<a href="/index.php?chat_to=$member_no&fm=myfriendchat#myScrollspy">
	<div class="mytable" style="width:100%;margin: 0 0 5px 0;">
		<div class="row">
			<div class="cell" style="width:35px;padding: 0 5px;">$show_pjmyfriends_img</div>
			<div class="cell" style="text-align:left;padding: 0 5px;">
				<div style="font-size:1.4em;margin: 0;"><b>$pjmyfriends_name</b></div>
				<div style="margin: 0;">$last_modify</div>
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
<table class="table table-bordered shadow" style="width:300px;">
	<tr>
		<td class="bg_red01" style="width:280px;height:32px;padding:10px;color:#fff;">
			好友名單
		</td>
	</tr>
	<tr>
		<td style="min-height:50px;vertical-align:top;margin:0;color:#000;background-color:#fff;">
			<div style="width:300px;padding:5px;margin: -8px;">
				$m_pjmyfriends
			</div>
		</td>
	</tr>
</table>
EOT;
		


}

	//載入我常用的專案
	@include $m_location."/style/".$skins."/leftmenu_myhotproject.php";
	$show_leftmenu_myhotproject = $leftmenu_myhotproject;

	//載入我常用的協同專案
	@include $m_location."/style/".$skins."/leftmenu_myhotjoint.php";
	$show_leftmenu_myhotjoint = $leftmenu_myhotjoint;


$left_side=<<<EOT
$show_web200x200LT
$show_pjmyfriends
$show_leftmenu_myhotproject
$show_leftmenu_myhotjoint
<div style="width:300px;">
	$show_web200x200LB
	<div style="margin: 0 0 15px 0;">$show_qrcode</div>
</div>
<div class="clearboth" style="height:20px;"></div>
EOT;


?>