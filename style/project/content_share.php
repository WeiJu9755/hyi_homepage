<?php

//error_reporting(E_ALL); 
//ini_set('display_errors', '1');


session_start();

$memberEmail = $_SESSION['memberEmail'];
$memberID = $_SESSION['memberID'];
$memberNickname = $_SESSION['memberNickname'];
$powerkey = $_SESSION['powerkey'];


global $localpath;
$pre_id = $row_web['pre_id'];
$localpath = "photo";
if ($pre_id == "IPOWER")
	$localpath = "attach";


$m_location		= "/website/smarty/templates/".$site_db."/".$templates;
$m_pub_modal	= "/website/smarty/templates/".$site_db."/pub_modal";

$m_pub_images	= "/smarty/templates/".$site_db."/pub_images";


//連結資料
@include_once("/website/class/".$site_db."_info_class.php");

/* 使用xajax */
@include_once '/website/xajax/xajax_core/xajax.inc.php';

if ((!isset($xajax)) && ($xajax == ""))
	$xajax = new xajax();


$glat_time = sub_date(0);


$time = sub_date(3);


$mDB = "";
$mDB = new MywebDB();

//================================================================
//綜合分享專區 影片、相片、報名
//================================================================

$Qry="SELECT a.*,b.lastname,b.firstname,b.nickname,b.gender,b.localtion,b.self_picture_id,b.file_ext
,c.caption as project_caption 
,d.caption as item_caption
,e.auto_seq as video_seq,e.caption as video_caption,e.excerpt as video_excerpt,e.pre_pict as video_pre_pict,e.fext as video_fext,e.last_modify as video_last_modify,e.viewed as video_viewed
,f.auto_seq as photo_seq,f.caption as photo_caption,f.excerpt as photo_excerpt,f.pre_pict as photo_pre_pict,f.fext as photo_fext,f.last_modify as photo_last_modify,f.viewed as photo_viewed
,g.auto_seq as enroll_seq,g.caption as enroll_caption,g.notice as enroll_excerpt,g.pre_pict as enroll_pre_pict,g.fext as enroll_fext,g.last_modify as enroll_last_modify,g.viewed as enroll_viewed
,h.auto_seq as files_seq,h.caption as files_caption,h.excerpt as files_excerpt,(select i.file_id from pjfiles_caption i where h.project_id = i.project_id and h.auth_id = i.auth_id and i.ftype = 'pjfiles' and h.auto_seq = i.seq limit 1) as files_pre_pict,h.fext as files_fext,h.last_modify as files_last_modify,h.viewed as files_viewed
,i.auto_seq as info_seq,i.caption as info_caption,i.excerpt as info_excerpt,i.info_content,i.pre_pict as info_pre_pict,i.fext as info_fext,i.last_modify as info_last_modify,i.viewed as info_viewed
FROM pjshare a
LEFT JOIN memberinfo.member b ON b.member_no = a.makeby
LEFT JOIN project c ON c.project_id = a.project_id
LEFT JOIN projectitem d ON d.project_id = a.project_id AND d.auth_id = a.auth_id
LEFT JOIN pjvideo e ON e.auto_seq = a.pj_seq AND a.pjfm = 'pjvideo'
LEFT JOIN pjphoto f ON f.auto_seq = a.pj_seq AND a.pjfm = 'pjphoto'
LEFT JOIN pjenroll g ON g.auto_seq = a.pj_seq AND a.pjfm = 'pjenroll'
LEFT JOIN pjfiles h ON h.auto_seq = a.pj_seq AND a.pjfm = 'pjfiles'
LEFT JOIN pjinfo i ON i.auto_seq = a.pj_seq AND a.pjfm = 'pjinfo'
WHERE a.project_id <> 'public' AND (a.post_date <= NOW() and date_add(a.post_date, interval 30 day) >= NOW()) 
ORDER BY a.ontop DESC,rand(),a.post_date DESC limit 0,120";

$mDB->query($Qry);

$show_other_pjshare = "";

if ($mDB->rowCount() > 0) {

$show_other_pjshare=<<<EOT
<div class="mx-auto pt-4 text-center" style="width:100%;max-width:1200px;">
	<div class="size16 text-center" style="margin-bottom:-10px;">綜合分享區<span class="size08">(群組、個人分享)</span></div>
	<hr class="style_a"></hr>
</div>
<div class="mx-auto text-center" style="width:100%;">
EOT;
	
    //已找到符合資料
    while ($row=$mDB->fetchRow(2)) {

		$m_auto_seq 	= $row['auto_seq'];
		$m_project_id 	= $row['project_id'];
		$m_auth_id 		= $row['auth_id'];
		$m_pjfm 		= $row['pjfm'];
		$m_makeby 		= $row['makeby'];
		$m_ontop 		= $row['ontop'];

		if ($m_pjfm == "pjvideo") {
			$i_seq 	= $row['video_seq'];
			$i_caption 	= $row['video_caption'];
			$i_excerpt 	= str_replace("\n","<br>",htmlspecialchars_decode($row['video_excerpt']));
			$i_last_modify 	= $row['video_last_modify'];
			$m_last_modify = date2before2(strtotime($i_last_modify));
	
			$show_new = "";
			if ($i_last_modify >= $time) {
				$show_new = "<img src=\"images/png/New18a.png\">";
			}

			$i_pre_pict 	= $row['video_pre_pict'];
			$i_fext 		= $row['video_fext'];

			$i_url = "/index.php?ch=videoview&auto_seq=$i_seq&project_id=$m_project_id&auth_id=$m_auth_id&fm=pjshare#myScrollspy";
		
			$pre_image = "";
			if (!empty($i_pre_pict)) {
				$i_img = "/webdata/$site_db/".$web_id."/pjvideo/".$m_project_id."/".$m_auth_id."/pict".$i_seq."/".$i_pre_pict.".".$i_fext;
				$show_i_img = "/module/timthumb.php?src=".$i_img."&w=360&h=202&zc=1&a=c";
				$pre_image = "<img src=\"".$show_i_img."\" class=\"img-fluid\" style=\"width:360px;height:202px;\">";
			}

			$m_viewed 		= $row['video_viewed'];
	
		} else if ($m_pjfm == "pjphoto") {
			$i_seq 	= $row['photo_seq'];
			$i_caption 	= $row['photo_caption'];
			$i_excerpt 	= str_replace("\n","<br>",htmlspecialchars_decode($row['photo_excerpt']));
			$i_last_modify 	= $row['photo_last_modify'];
			$m_last_modify = date2before2(strtotime($i_last_modify));
	
			$show_new = "";
			if ($i_last_modify >= $time) {
				$show_new = "<img src=\"images/png/New18a.png\">";
			}

			$i_pre_pict 	= $row['photo_pre_pict'];
			$i_fext 		= $row['photo_fext'];

			$i_url = "/index.php?ch=photoview&auto_seq=$i_seq&project_id=$m_project_id&auth_id=$m_auth_id&fm=pjshare#myScrollspy";
		
			$pre_image = "";
			if (!empty($i_pre_pict)) {
				$i_img = "/webdata/$site_db/".$web_id."/pjphoto/".$m_project_id."/".$m_auth_id."/".$localpath.$i_seq."/".$i_pre_pict.".".$i_fext;
				$show_i_img = "/module/timthumb.php?src=".$i_img."&w=360&h=202&zc=1&a=c";
				$pre_image = "<img src=\"".$show_i_img."\" class=\"img-fluid\" style=\"width:360px;height:202px;\">";
			}

			$m_viewed 		= $row['photo_viewed'];
	
		} else if ($m_pjfm == "pjenroll") {
			$i_seq 	= $row['enroll_seq'];
			$i_caption 	= $row['enroll_caption'];
			$i_excerpt 	= str_replace("\n","<br>",htmlspecialchars_decode($row['enroll_excerpt']));
			$i_last_modify 	= $row['enroll_last_modify'];
			$m_last_modify = date2before2(strtotime($i_last_modify));
	
			$show_new = "";
			if ($i_last_modify >= $time) {
				$show_new = "<img src=\"images/png/New18a.png\">";
			}

			$i_pre_pict 	= $row['enroll_pre_pict'];
			$i_fext 		= $row['enroll_fext'];

			$i_url = "/index.php?ch=enrollview&auto_seq=$i_seq&project_id=$m_project_id&auth_id=$m_auth_id&fm=pjshare#myScrollspy";
		
			$pre_image = "";
			if (!empty($i_pre_pict)) {
				$i_img = "/webdata/$site_db/".$web_id."/pjenroll/".$m_project_id."/".$m_auth_id."/pict".$i_seq."/".$i_pre_pict.".".$i_fext;
				$show_i_img = "/module/timthumb.php?src=".$i_img."&w=360&h=202&zc=1&a=c";
				$pre_image = "<img src=\"".$show_i_img."\" class=\"img-fluid\" style=\"width:360px;height:202px;\">";
			}

			$m_viewed 		= $row['enroll_viewed'];
	
		} else if ($m_pjfm == "pjfiles") {
			$i_seq 	= $row['files_seq'];
			$i_caption 	= $row['files_caption'];
			$i_excerpt 	= str_replace("\n","<br>",htmlspecialchars_decode($row['files_excerpt']));
			$i_last_modify 	= $row['files_last_modify'];
			$m_last_modify = date2before2(strtotime($i_last_modify));
	
			$show_new = "";
			if ($i_last_modify >= $time) {
				$show_new = "<img src=\"images/png/New18a.png\">";
			}

			$i_url = "/index.php?ch=filesview&auto_seq=$i_seq&project_id=$m_project_id&auth_id=$m_auth_id&fm=pjshare#myScrollspy";

			$i_pre_pict 	= $row['files_pre_pict'];
			$pre_image = "";
			if (!empty($i_pre_pict)) {
				//取得附檔型態
				$attach_ext = strtolower(pathinfo($i_pre_pict, PATHINFO_EXTENSION));
				if ($attach_ext == 'pdf') {
					$i_img = "/images/files_pdf.jpg";
				} else if ($attach_ext == 'doc') {
					$i_img = "/images/files_doc.jpg";
				} else if ($attach_ext == 'docx') {
					$i_img = "/images/files_docx.jpg";
				} else {
					$i_img = "/images/files.jpg";
				}
				$show_i_img = "/module/timthumb.php?src=".$i_img."&w=360&h=202&zc=1&a=c";
				$pre_image = "<img src=\"".$show_i_img."\" class=\"img-fluid\" style=\"width:360px;height:202px;\">";
			}

			$m_viewed 		= $row['files_viewed'];

		} else if ($m_pjfm == "pjinfo") {
			$i_seq 	= $row['info_seq'];
			$i_caption 	= $row['info_caption'];
			$i_excerpt 	= str_replace("\n","<br>",htmlspecialchars_decode($row['info_excerpt']));
			$i_info_content	= $row['info_content'];
			$i_last_modify 	= $row['info_last_modify'];
			$m_last_modify = date2before2(strtotime($i_last_modify));
	
			$show_new = "";
			if ($i_last_modify >= $time) {
				$show_new = "<img src=\"images/png/New18a.png\">";
			}

			$i_pre_pict 	= $row['info_pre_pict'];
			$i_fext 		= $row['info_fext'];

			$i_url = "/index.php?ch=infoview&auto_seq=$i_seq&project_id=$m_project_id&auth_id=$m_auth_id&fm=pjshare#myScrollspy";
		
			$pre_image = "";
			if (!empty($i_pre_pict)) {
				$i_img = "/webdata/$site_db/".$web_id."/pjinfo/".$m_project_id."/".$m_auth_id."/pict".$i_seq."/".$i_pre_pict.".".$i_fext;
				$show_i_img = "/module/timthumb.php?src=".$i_img."&w=360&h=202&zc=1&a=c";
				$pre_image = "<img src=\"".$show_i_img."\" class=\"img-fluid\" style=\"width:360px;height:202px;\">";
			} else {
				$show_excerpt = "";
				if (!empty($i_excerpt))
					$show_excerpt .= "<div class=\"text-left\">$i_excerpt</div>";
				if (!empty($i_info_content))
					$show_excerpt .= "<div class=\"text-left\">$i_info_content</div>";

$pre_image=<<<EOT
<div class="p-1" style="width:345px;height:202px;border: 1px solid #ccc;overflow:hidden;">
    <div class="text-left size14 weight">$i_caption</div>
    $show_excerpt
</div>
EOT;
			}



			$m_viewed 		= $row['info_viewed'];
		}


		//分享人的資訊
		$i_lastname 	= $row['lastname'];
		$i_firstname 	= $row['firstname'];
		$i_nickname 	= $row['nickname'];
		$i_gender 		= $row['gender'];
		$i_localtion 	= $row['localtion'];
		$i_self_picture_id 	= $row['self_picture_id'];
		$i_file_ext 	= $row['file_ext'];
		
		$makeby_name = $i_lastname.$i_firstname;
		if (empty($makeby_name))
			$makeby_name = $i_nickname;
		if (empty($makeby_name))
			$makeby_name = $m_makeby;

		$makeby_img = "";
		$file_ext = strtolower($i_file_ext);
		if (($file_ext=='jpg') || ($file_ext=='jepg') || ($file_ext=='png') || ($file_ext=='gif')) {
			$pict = $i_localtion.$i_self_picture_id."_w80.".$i_file_ext;
			$img = str_replace("/website","",$pict);
		} else {
			if ($i_gender == "1")
				$img = "/pub_images/default_female_avatar.png";
			else
				$img = "/pub_images/male_avatar.png";
		}
		$show_image = "/module/timthumb.php?src=".$img."&w=50&h=50&zc=3&a=c";
		$makeby_img = "<img class=\"rounded\" src=\"".$show_image."\" border=\"0\" width=\"30\" title=\"By：".$makeby_name."\">";
		
		$delbtn = "";
		if (($m_makeby == $memberID) || ($powerkey == "A") || ($super_admin == "Y")) {

$delbtn=<<<EOT
<div class="float-right" style="position:relative;margin: 2px 2px -45px -20px;">
	<div class="dropdown">
		<button type="button" class="btn btn-secondary btn-sm" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="bi bi-three-dots"></i></button>
		<div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink" style="margin-top:-2px;">
			<a class="dropdown-item" href="javascript:void(0);" onclick="del_pjshare('$site_db','$templates','$m_auto_seq');">移除</a>
			<a class="dropdown-item" href="javascript:void(0);" onclick="set_ontop('$site_db','$templates','$m_auto_seq','Y');">置頂</a>
			<a class="dropdown-item" href="javascript:void(0);" onclick="set_ontop('$site_db','$templates','$m_auto_seq','N');">取消置頂</a>
		</div>
	</div>
</div>
EOT;

		}

		$show_ontop = "";
		if ($m_ontop == "Y") {
			$show_ontop = "<div class=\"inline ml-1 px-2 border border-danger red weight pb-1\">置頂</div>";
		}

$show_other_pjshare.=<<<EOT
<div class="inline mt-3 p-2 pb-3 text-center" style="width:100%;max-width:360px;">
	$delbtn
	<a href="$i_url">
	<div>$pre_image</div>
	<div>
		<div class="size14 weight p-2 text-left" style="height:62px;overflow-y:hidden;"><div class="inline float-right ml-1">$show_new</div>$i_caption</div>
		<div class="mytable">
			<div class="myrow">
				<div class="mycell px-2">$makeby_img</div>
				<div class="mycell pr-2">
					<div class="text-left">
						<div class="inline black text-left text-nowrap mr-2 mb-2">$makeby_name</div>
						<div class="inline red text-left text-nowrap mr-2 mb-2">$m_last_modify</div>
						<div class="inline size12 mr-3"><i class="bi bi-eye"></i>&nbsp;$m_viewed</div>
						$show_ontop
					</div>
					<div class="black text-left block-with-text mr-2">$i_excerpt</div>
				</div>
			</div>
		</div>
	</div>
	</a>
</div>
EOT;
	
	}
	
$show_other_pjshare.=<<<EOT
</div>
EOT;
	
}


$mDB->remove();



$show_view=<<<EOT

$show_other_pjshare

<script>

var del_pjshare = function(site_db,templates,auto_seq) {				
	art.dialog({
		lock: true,
		icon: 'confirm',
		skin: 'default',
		content: '您確定要移除此分享訊息嗎?',
		yesFn: function(){
			do_del_pjshare(site_db,templates,auto_seq);
			return true;
		},
		noFn: function(){
			return true;
		}
	});
};


function do_del_pjshare(site_db,templates,auto_seq) {
	
	$.post("/smarty/templates/"+site_db+"/"+templates+"/style/project/del_pjshare.php",{
			"site_db": site_db,
			"auto_seq": auto_seq
			},
		function(data){
			var status = data.status;
			var info = data.info;
			if (status == "ok") {
				$("#sh_"+auto_seq).remove();
				jAlert('Success', info, 'green', 'reload', 1000);
			} else {
				jAlert('警示', '不明原因！', 'red', '', 2000);
			}
				
			window.location.reload();
		},
		"json"
	);
}

var set_ontop = function(site_db,templates,auto_seq,check) {
	$.post("/smarty/templates/"+site_db+"/"+templates+"/style/project/set_ontop.php",{
			"site_db": site_db,
			"auto_seq": auto_seq,
			"check": check
			},
		function(data){
			var status = data.status;
			var info = data.info;
			if (status == "ok") {
				$("#sh_"+auto_seq).remove();
				jAlert('Success', info, 'green', 'reload', 1000);
			} else {
				jAlert('警示', '不明原因！', 'red', '', 2000);
			}
				
			window.location.reload();
		},
		"json"
	);
};

</script>

EOT;

if ((isset($xajax)) && ($xajax != "")) {
	$xajax->processRequest();
	$smarty->assign('xajax_javascript', $xajax->getJavascript('/xajax/'));
}

?>