
<?php

session_start();

$memberID = $_SESSION['memberID'];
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


$show_To_dolist = "";


$show_share_title = "工程任務分配 - 公告區";

$mDB = "";
$mDB = new MywebDB();

$mDB2 = "";
$mDB2 = new MywebDB();

//================================================================
//公告區
//================================================================
// 抓60天內的公告
// $Qry="SELECT a.*,b.employee_name,b.employee_type
// FROM dispatch a
// LEFT JOIN employee b ON b.member_no = a.makeby
// WHERE (a.dispatch_date <= NOW() AND date_add(a.dispatch_date, interval 60 day) >= NOW()) 
// AND not (content = '') AND posted = 'Y'
// ORDER BY a.ontop DESC,a.dispatch_date DESC";

$dispatch_date = isset($_GET['dispatch_date']) ? $_GET['dispatch_date'] : date('Y-m-d');
// 抓代辦事項公告
$Qry = "SELECT a.*,c.contract_abbreviation, b.employee_name, b.employee_type
FROM dispatch a
LEFT JOIN employee b ON b.member_no = a.makeby
LEFT JOIN contract c ON c.contract_id = a.contract_id
WHERE DATE(a.dispatch_date) = '$dispatch_date'
  AND a.content <> ''
  AND a.posted = 'Y'
ORDER BY a.ontop DESC, a.dispatch_date DESC;
";
$mDB->query($Qry);

$show_public_pjshare = "";
$to_do_list_share = "";


// 非同步抓去當日工單
$show_public_pjshare =<<<EOT
<div class="mx-auto pt-3 text-center" style="width:100%;max-width:1800px;margin-bottom:-20px;">
  <div class="size24 weight text-center mb-4">$show_share_title</div>
	<div class="d-flex justify-content-center align-items-center my-3">

    <div class="btn-group" role="group" aria-label="Date navigation">
      <button type="button" class="btn btn-outline-primary" id="btn-prev">« 前一天</button>
      <button type="button" class="btn btn-outline-success" id="btn-today">今天</button>
      <button type="button" class="btn btn-outline-primary" id="btn-next">後一天 »</button>
    </div>
    <div id="loading" class="ms-3" style="display:none;">
      <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
      <span class="ms-1">載入中…</span>
    </div>
  </div>

<div class="container my-4">

  <div id="show_public_pjshare"></div>
</div>
</div>
EOT;


$to_do_list_share=<<<EOT
<div class="mx-auto pt-3 text-center" style="width:100%;max-width:1800px;margin-bottom:-20px;">
  <div class="size24 weight text-center" style="margin-bottom:-15px;">代辦事項</div>
	
</div>
<div class="mx-auto text-center" style="width:100%;">
EOT;

if ($mDB->rowCount() > 0) {
	
    //已找到符合資料
// 逐筆處理查詢結果（fetchRow(2) 依你的 DB wrapper 取回關聯陣列）
while ($row = $mDB->fetchRow(2)) {

    // 1) 取出本筆派工主檔欄位
    $m_auto_seq             = $row['auto_seq'];        // 主鍵流水號
    $m_project_id           = $row['project_id'];      // 專案 ID
    $m_auth_id              = $row['auth_id'];         // 權限/公司(或部門)代號
    $m_dispatch_id          = $row['dispatch_id'];     // 派工單號
    $m_dispatch_date        = $row['dispatch_date'];   // 派工日期
    // 內容、工作安全提示、待辦：先做 HTML decode，再以自訂的 nl2br_skip_html 處理換行（保留內嵌 HTML）
    $m_content              = nl2br_skip_html(htmlspecialchars_decode($row['content']));
    $m_task_safety_tips     = nl2br_skip_html(htmlspecialchars_decode($row['task_safety_tips']));
    $m_todolist             = nl2br_skip_html(htmlspecialchars_decode($row['todolist']));
    $m_makeby               = $row['makeby'];          // 建立人（member_no）
    $m_ontop                = $row['ontop'];           // 是否置頂(Y/N)
    $m_last_modify          = date2before2(strtotime($row['last_modify']));
    $show_new               = strtotime($row['last_modify']) > strtotime('-1 day') ? 'Y' : 'N';
    $contract_abbreviation  = $row['contract_abbreviation']; // 合約簡稱
    $m_viewed               = $row['viewed'];          // 檢視次數

    // 2) 檢視次數區塊：>0 才顯示眼睛圖標與數字
    $show_viewed = "";
    if ($m_viewed > 0) {
        $show_viewed = "<div class=\"inline size12 me-3\"><i class=\"bi bi-eye\"></i>&nbsp;$m_viewed</div>";
    }

    // 3) 新貼圖標（根據最後修改時間判斷是否顯示）
    $show_new = "";
    // 注意：$m_last_modify 是人類可讀字串，與 $time（應為時間戳）比較可能有型別/語意問題，見文末建議
    if ($m_last_modify >= $time) {
        $show_new = "<img src=\"images/png/New18a.png\"><span class=\"inline weight text-start text-nowrap me-2 mb-2\">$m_dispatch_date</span>";
    }else{
        $show_new = "<span class=\"inline weight text-start text-nowrap me-2 mb-2\">$m_dispatch_date</span>";
    }

    // 4) 詳細頁連結 URL（帶入主鍵、專案、權限與來源 fm=dispatch）
    $m_url = "/index.php?ch=view&pjt=派工作業&auto_seq=$m_auto_seq&project_id=$m_project_id&auth_id=$m_auth_id&fm=dispatch#myScrollspy";
    
    // 5) 查詢本派工的附件清單（以 pjfiles_caption 表為準），並計算檔案數與總容量
    $Qry2 = "select file_id,caption,orderby
             from pjfiles_caption
             where web_id = '$web_id'
               and project_id = '$m_project_id'
               and auth_id = '$m_auth_id'
               and ftype = 'dispatch'
               and localpath = 'attach'
               and seq = '$m_auto_seq'
             order by orderby";
    $mDB2->query($Qry2);

    $files_list = "";        // 目前未使用的變數（見文末建議）
    $n = 0;                  // 檔案數
    $file_size_total = 0;    // 檔案總容量（位元組）

    if ($mDB2->rowCount() > 0) {
        while ($row2 = $mDB2->fetchRow(2)) {
            $o_file = $row2['file_id'];     // 檔案的路徑或 ID（依你的系統而定）
            $file_size = filesize($o_file); // 讀取檔案大小（建議先 file_exists 檢查，見文末）
            $file_size_total += $file_size;
            $n++;
        }
    }

    // 人類可讀的容量顯示（例如轉成 KB/MB）
    $show_file_size_total = "<span style=\"white-space: pre;\">(".byteConvert($file_size_total).")</span>";

    // 若有附件，顯示附件圖標、數量 badge 與總容量；否則為空字串
    if ($n > 0)
        $show_files_total = "<div><i class=\"bi bi-file-earmark-medical blue01 me-1\" title=\"附加檔案\"></i><span class=\"badge text-bg-info me-1\">$n</span><span class=\"red weight me-2\">".$show_file_size_total."</span></div>";
    else 
        $show_files_total = "";

    // 6) 取得使用者員工資訊與頭像
    $member_picture = getmemberpict50($m_makeby); // 50px 頭像圖片 URL

    // 會員姓名（memberinfo.member.member_name）
    $member_row  = getkeyvalue2("memberinfo", "member", "member_no = '$m_makeby'", "member_name");
    $member_name = $member_row['member_name'];

    // 員工表：查是否在員工名單內，並取姓名/職務/所屬 team
    $employee_row = getkeyvalue2($site_db."_info", "employee", "member_no = '$m_makeby'", "count(*) as manager_count,employee_name,employee_type,team_id");
    $manager_count   = $employee_row['manager_count'];
    $employee_team_id= $employee_row['team_id'];

    // 若存在員工資料，用員工姓名與類型；否則 fallback 到會員姓名，並標示「未在員工名單」
    if ($manager_count > 0) {
        $employee_name = $employee_row['employee_name'];
        $employee_type = $employee_row['employee_type'];
    } else {
        $employee_name = $member_name;
        $employee_type = "未在員工名單";
    }

    // 7) 員工頭像/姓名/職稱區塊（HEREDOC：純 HTML 片段，供卡片 footer 使用）
    $member_logo = <<<EOT
<div class="float-start text-nowrap size14 weight">
    <div class="inline mytable rounded">
        <div class="myrow">
            <div class="mycell text-center text-nowrap">
                <img src="$member_picture" height="32" class="inline rounded">
            </div>
            <div class="mycell text-start ps-1 w-auto">
                <div class="size08 blue02 weight text-nowrap">$employee_name</div>
                <div class="size06 weight text-nowrap">$employee_type</div>
            </div>
        </div>
    </div>
</div>
EOT;

    // 8) 內容摘要，只有在 content 不為空時才輸出
    $show_excerpt = "";
    if (!empty($m_content))
        $show_excerpt .= "<div class=\"text-start fs-5 fw-bold\">$m_content</div>";
      

    // 9) 小型預覽區（目前此變數未被使用）
    $pre_image = <<<EOT
<div class="p-2" style="width:345px;height:202px;border: 1px solid #ccc;overflow:hidden;">
    <div class="text-start size14 weight">$m_dispatch_date (#{$m_dispatch_id})</div>
    $show_excerpt
</div>
EOT;

    // 10) 卡片右上角工具按鈕（僅作者 / 超管 / A 權限可見）
    $toolsbtn = "";
    if (($m_makeby == $memberID) || ($powerkey == "A") || ($super_admin == "Y")) {

        $toolsbtn = <<<EOT
<div class="float-end" style="margin-right: -12px;">
    <div class="dropdown">
        <button type="button" class="btn btn-secondary btn-sm" id="dropdownMenuButton" aria-expanded="false"><i class="bi bi-three-dots"></i></button>
        <ul class="dropdown-menu dropdown-menu-rtl">
            <li><a class="dropdown-item" href="javascript:void(0);" onclick="set_ontop('$site_db','$templates','$m_auto_seq','Y');">置頂</a></li>
            <li><a class="dropdown-item" href="javascript:void(0);" onclick="set_ontop('$site_db','$templates','$m_auto_seq','N');">取消置頂</a></li>
        </ul>
    </div>
</div>
EOT;

    }

    // 11) 置頂樣式：若為 Y，於卡片 footer 顯示紅框「置頂」並套用 header 背景/邊框色
    $show_ontop   = "";
    $bg_color     = "";
    $border_color = "";
    if ($m_ontop == "Y") {
        $show_ontop   = "<div class=\"inline me-1 px-2 border border-danger red weight pb-1\">置頂</div>";
        $bg_color     = "bg-yellow";
        $border_color = "border-warning";
    }

    // 12) 最終卡片 HTML：標題列（派工日期與單號）、內文摘要、底部人員資訊、附件資訊、檢視數、置頂標記等
    $to_do_list_share .= <<<EOT
<div class="card inline m-2 mt-4 p-0 border $border_color" style="width:100%;max-width:360px;">
    <div class="card-body p-0">
        <div class="card-header $bg_color">
            <div class="p-1">
                $toolsbtn
                <a href="$m_url">
                <div class="text-start vbottom">
                  <span class="size16 weight vbottom" style="color:#e6821fff; font-weight:600;"
                    <i class="bi bi-list-task me-1"></i> 
                    $contract_abbreviation
                  </span>
                </div>
                </a>
            </div>
        </div>
        <a href="$m_url">
        <div class="p-2" style="width:100%;height:202px;overflow:hidden;">$show_excerpt</div>
        <div class="card-footer text-start">
            <div class="mytable w-100">
                <div class="myrow">
                    <div class="mycell">$member_logo</div>
                    <div class="mycell">
                        <div class="text-start">
                            <div class="inline weight text-start text-nowrap me-2 mb-2">$m_last_modify</div>
                            <div class="inline float-end me-3">$show_new</div>
                            $show_viewed
                            $show_ontop
                        </div>
                        $show_files_total
                    </div>
                </div>
            </div>
        </div>
        </a>
    </div>
</div>
EOT;

}
	
$to_do_list_share.=<<<EOT
</div>
EOT;
	
}else{
    // 無符合資料
    $to_do_list_share .= "
    <div class=\"alert alert-warning text-center fw-bold shadow-sm rounded-3 p-4 my-3\" style=\"font-size:16px;\">
        📢 目前無任何公告資料！
    </div>";
}


$mDB2->remove();
$mDB->remove();



/*
	//載入公版群組
	@include $m_location."/style/".$skins."/leftmenu_public.php";
	$show_leftmenu_public = $leftmenu_public;

	//載入我常用的群組
	@include $m_location."/style/".$skins."/leftmenu_myhotproject.php";
	$show_leftmenu_myhotproject = $leftmenu_myhotproject;

	//載入我常用的協同群組
	@include $m_location."/style/".$skins."/leftmenu_myhotjoint.php";
	$show_leftmenu_myhotjoint = $leftmenu_myhotjoint;

	
	//載入最新動態
	$latestnews_new = 0;
	@include $m_location."/sub_modal/project/project_latestnews.php";
	if (!empty($project_latestnews))
		$show_project_latestnews = $project_latestnews;
	else
		$show_project_latestnews = "<div class=\"text-center size14 p-3\">嘖！居然沒什麼新鮮事兒！</div>";
	
	if ($latestnews_new > 0)
		$show_latestnews_new = "<div class=\"float-end\" style=\"margin: -26px 0 -12px -50px;\"><img src=\"images/png/New18a.png\">&nbsp;<span class=\"badge badge-error white\">$latestnews_new</span></div>";
	
			

	@include $m_location."/sub_modal/project/myhomefavorites.php";
	$show_myhomefavorites_list = $myhomefavorites_list;
*/	

/*		
if (!($detect->isMobile() || $detect->isTablet())) {
	
	
	//載入延遲事件
	$delay_total = 0;
	@include $m_location."/sub_modal/project/project_delay.php";
	if (!empty($project_delay))
		$show_project_delay = $project_delay;
	else
		$show_project_delay = "<div class=\"text-center size14 p-3\">很好，目前無任何延遲資料！</div>";


	if ($delay_total > 0)
		$show_delay_total = "<div class=\"float-end\" style=\"margin: -26px 0 -12px -50px;\"><i class=\"bi bi-clock size14 red\"></i>&nbsp;<span class=\"badge badge-error white\">$delay_total</span></div>";


	//載入 Today 即將到來
	$today_total = 0;
	@include $m_location."/sub_modal/project/project_today.php";
	if (!empty($project_today))
		$show_project_today = $project_today;
	else
		$show_project_today = "<div class=\"text-center size14 p-3\">蛤，蝦燬！今天沒事情做！</div>";	
	
	if ($today_total > 0)
		$show_today_total = "<div class=\"float-end\" style=\"margin: -26px 0 -12px -50px;\"><i class=\"bi bi-alarm size14 red\"></i>&nbsp;<span class=\"badge badge-error white\">$today_total</span></div>";
	
	
	//我的行事曆	
	@include $m_location."/sub_modal/project/mycalendar/mycalendar_home.php";
	$show_mycalendar_home = $mycalendar_home;
		
	//if ($powerkey == "A") {
	//	$cale_list = "<button type=\"button\" class=\"btn btn-info\" style=\"position: relative;float: right;margin: 17px 150px -57px 0;\" onclick=\"openfancybox_edit('/index.php?ch=list&fm=mycalendar','100%','100%',false);\">行事項目列表</button>";
	//}

}
*/

/*
//首頁左側上方循序廣告(HomeLeftTop300)
$ads_id = "HomeLeftTop300";
$show_ads = "";
$rec_limit = 10;
@include $m_pub_modal."/ads_ms/getbanner_clear.php";
if (!empty($show_ads)) {
	$show_HomeLeftTop300 = "<div class=\"mx-auto p-0 mb-2 text-center\">".$show_ads."</div>";
}

//首頁左側下方循序廣告(HomeLeftBootom300)
$ads_id = "HomeLeftBootom300";
$show_ads = "";
$rec_limit = 10;
@include $m_pub_modal."/ads_ms/getbanner_clear.php";
if (!empty($show_ads)) {
	$show_HomeLeftBootom300 = "<div class=\"mx-auto p-0 mb-2 text-center\">".$show_ads."</div>";
}



//首頁左側下方及宣傳區循序區塊廣告(block480x480)
$show_block480x480 = "";
$ads_id = "block480x480";
$show_ads = "";
$rec_limit = 10;
@include $m_pub_modal."/ads_ms/getbanner_clear.php";
if (!empty($show_ads)) {
	$show_block480x480 = "<div class=\"mx-auto p-0 mb-2 text-center\">".$show_ads."</div>";
}
*/

//首頁上方隨機廣告(homeTop1920)
$ads_id = "homeTop1920";
$show_ads = "";
$rec_limit = 10;
@include $m_pub_modal."/ads_ms/getbanner_clear.php";
if (!empty($show_ads)) {
	$show_homeTop1920 = "<div class=\"w-auto pt-3 mb-3 text-center\">".$show_ads."</div>";
}


//首頁上方輪播看板(slider1920x540)
//$slider_w = 1920;
//$slider_h = 540;
$ads_id = "slider1920x540";
$show_ads = "";
$rec_limit = 10;
@include $m_pub_modal."/ads_ms/getbanner_carousel.php";
if (!empty($show_ads)) {
$show_slider=<<<EOT
	<div class="w-100 m-auto" style="min-height:240px;overflow-y: auto;">$show_ads</div>
EOT;
}



if (!($detect->isMobile() || $detect->isTablet())) {


	//上方重要事項跑馬燈
	//$mw = "900px";
	$maq_id = "maq02";
	@include '/website/smarty/templates/'.$site_db.'/pub_modal/marquee_ms/marquee_important.php';

	$pub_marquee_important = "";

	if (!empty($pub_marquee_important)) {
$show_pub_marquee_important=<<<EOT
<div id="marquee_bar_importance" class="text-center w-100 vmiddle px-3 pt-3 size14" style="color:#B20000;">$pub_marquee_important</div>
EOT;
	}
	
	
	
	
$frist_container=<<<EOT
<script src="https://cdnjs.cloudflare.com/ajax/libs/masonry/4.2.2/masonry.pkgd.min.js"></script>

$shortcuts

<div class="w-100">
	$show_homeTop1920
</div>


<div class="w-100 pb-5">
  $show_public_pjshare 
	$to_do_list_share

</div>




$show_slider

<div class="w-100 p-2">
	$show_pub_marquee_important
</div>

<script>
  // Initialize Masonry after all images have loaded
  window.onload = function() {
    var elem = document.querySelector('#masonry-grid');
    var msnry = new Masonry(elem, {
      itemSelector: '.grid-item',
      columnWidth: '.grid-item',
      percentPosition: true
    });
  };
</script>
EOT;

	
	
} else {

//行動版面

//上方重要事項跑馬燈
//$mw = "900px";
$maq_id = "maq02";
@include '/website/smarty/templates/'.$site_db.'/pub_modal/marquee_ms/marquee_important.php';

$pub_marquee_important = "";

if (!empty($pub_marquee_important)) {
$show_pub_marquee_important=<<<EOT
<div id="marquee_bar_importance" style="width:100%;vertical-align: middle;padding:0;margin: 0 auto;padding: 5px 10px;font-size:1.2em;color:#B20000;">$pub_marquee_important</div>
EOT;
}



$frist_container=<<<EOT
<div style="margin: 0 0 10px 0;">$shortcuts</div>
  $show_homeTop1920
  $show_public_pjshare
  $to_do_list_share

<div class="w-100 p-2">
	$show_pub_marquee_important
</div>
<div style="width:100%;margin: 0 auto;">$show_HomeLeftBootom300</div>
<div style="width:100%;margin: 0 auto;">$show_block480x480</div>
</div>
EOT;
	
}




$show_center=<<<EOT

<script src="/os/slimScroll/jquery.slimscroll.min.js"></script>

<style>

.card-blue01 { background:#7FDBFF;}
.card-blue01 > .card-header {
	background: #7FDBFF;
	color:white;
}
.card-blue01 > .card-body {
	padding: 5px 10px;
}

.dropdown-menu.dropdown-menu-rtl {
  left: auto;
  right: 0;
  transform-origin: top right;
}

</style>

$frist_container

<script>

$(function(){

    $('#pjmyfriends_div').slimScroll({
        height: '340px'
    });
	/*
    $('#project_delay_div').slimScroll({
        height: '$delay_slimScroll'
    });
	*/
	
    $('#project_latestnews_div').slimScroll({
        height: '340px'
    });
	
    $('#project_delay_div').slimScroll({
        height: '340px'
    });
	
    $('#come_soon_div').slimScroll({
        height: '340px'
    });	
	
});

</script>

<script>




var del_pjshare = function(site_db,templates,auto_seq) {				

	Swal.fire({
	title: "您確定要移除此分享訊息嗎?",
	text: "",
	icon: "question",
	showCancelButton: true,
	confirmButtonColor: "#3085d6",
	cancelButtonColor: "#d33",
	confirmButtonText: "移除"
	}).then((result) => {
		if (result.isConfirmed) {
			do_del_pjshare(site_db,templates,auto_seq);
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

// 進頁就載入今天（offset=0）
let currentOffset = 0;

$(function () {
  bindButtons();
  loadDispatch(0);
});

function bindButtons() {
  $("#btn-prev").on("click", function () {
    currentOffset -= 1;
    loadDispatch(currentOffset);
  });

  $("#btn-today").on("click", function () {
    currentOffset = 0;
    loadDispatch(0);
  });

  $("#btn-next").on("click", function () {
    currentOffset += 1;
    loadDispatch(currentOffset);
  });
}

function setLoading(isLoading) {
  $("#loading").toggle(isLoading);
  $("#btn-prev, #btn-today, #btn-next").prop("disabled", isLoading);
}

function loadDispatch(dayOffset) {
  setLoading(true);

  $.ajax({
    url: "/smarty/templates/$site_db/$templates/style/project/ajax_content_first.php",
    method: "GET",
    dataType: "json",
    data: { dispatch_date: dayOffset }, // 以「今天」為基準的相對天數，可正可負
    success: function (res) {
      console.log("實際查詢日期：", res.query_date, "offset：", res.offset,);


          // 空資料
      if (!res || !res.data || res.data.length === 0) {
        $("#show_public_pjshare").empty()
          .append('<div class="text-muted p-3 fs-5 fw-bold">目前沒有資料!</div>');
        return;
      }

      // 清空容器
      $("#show_public_pjshare").empty();

      // 逐筆渲染
      res.data.forEach(function (aData) {
        const m_auto_seq                       = aData[0]  || "";
        const m_project_id                     = aData[1]  || "";
        const m_auth_id                        = aData[2]  || "";
        const m_dispatch_id                    = aData[3]  || "";
        const m_dispatch_date                  = aData[4]  || "";
        const m_content                        = aData[5]  || "";
        const m_task_safety_tips               = aData[6]  || "";
        const m_todolist                       = aData[7]  || "";
        const m_makeby                         = aData[8]  || "";
        const m_ontop                          = aData[9]  || "";
        const m_last_modify                    = aData[10] || "";
        const m_viewed                         = aData[11] || "";
        const n                                = aData[12] || "";
        const file_size_total                  = aData[13] || "";
        const member_picture                   = aData[14] || "";
        const employee_name                    = aData[15] || "";
        const employee_type                    = aData[16] || "";
        const employee_team_id                 = aData[17] || "";
        const Qry                              = aData[18] || "";
        const show_new                         = aData[19] || "";
        const contract_abbreviation            = aData[20] || "";




        // 目標 URL
        let m_url = "";
        if (m_auto_seq && m_project_id && m_auth_id) {
          m_url = "/index.php?ch=view&pjt=派工作業"
                + "&auto_seq="   + encodeURIComponent(m_auto_seq)
                + "&project_id=" + encodeURIComponent(m_project_id)
                + "&auth_id="    + encodeURIComponent(m_auth_id)
                + "&fm=dispatch#myScrollspy";
        }

        // 附件顯示
        var show_file_size_total = file_size_total
          ? '<span style="white-space: pre;">' + file_size_total + '</span>'
          : '';

        var show_files_total = (parseInt(n, 10) > 0)
          ? '<div>'
              + '<i class="bi bi-file-earmark-medical blue01 me-1" title="附加檔案"></i>'
              + '<span class="badge text-bg-info me-1">' + n + '</span>'
              + '<span class="red weight me-2">' + show_file_size_total + '</span>'
            + '</div>'
          : '';

        // 人員頭像/姓名/職務
        var member_logo = '';
        if (member_picture && employee_name && employee_type) {
          member_logo =
            '<div class="float-start text-nowrap size14 weight">'
              + '<div class="inline mytable rounded">'
                + '<div class="myrow">'
                  + '<div class="mycell text-center text-nowrap">'
                    + '<img src="' + member_picture + '" height="32" class="inline rounded" alt="member" />'
                  + '</div>'
                  + '<div class="mycell text-start ps-1 w-auto">'
                    + '<div class="size08 blue02 weight text-nowrap">' + employee_name + '</div>'
                    + '<div class="size06 weight text-nowrap">' + employee_type + '</div>'
                  + '</div>'
                + '</div>'
              + '</div>'
            + '</div>';
        }

        // 內容摘要 / 檢視次數 / 置頂
        var show_excerpt = m_content ? '<div class="text-start fs-5 fw-bold">' + m_content + '</div>' : '';

        var show_viewed = m_viewed
          ? '<div class="inline size12 me-3"><i class="bi bi-eye"></i>&nbsp;' + m_viewed + '</div>'
          : '';
        var show_ontop = "";
        var bg_color        = "";
        var border_color    = "";
        if (m_ontop == "Y") {
          show_ontop = '<div class=\"inline me-1 px-2 border border-danger red weight pb-1\">置頂</div>';
          bg_color        = "bg-yellow";
          border_color    = "border-primary";
        }

var new_label = "";
if (show_new == "Y") {
  new_label = '<img src="images/png/New18a.png">'+'<span class="inline weight text-start text-nowrap me-2 mb-2">' + m_dispatch_date + '</span>';
}

var cardHtml =
  '<div class="card inline m-2 mt-4 p-0 border ' + border_color + '" style="width:100%;max-width:360px;">'
+ '  <div class="card-body p-0">'
+ '    <div class="card-header ' + bg_color + '">'
+ '      <div class="p-1">'
+ '        <a href="' + m_url + '">'
+ '          <div class="text-start vbottom">'
+ '            <span class="size16 blue02 weight vbottom">' + contract_abbreviation + '</span>'

+ '            &nbsp;&nbsp;'
+ '            <span class="size12 red weight vbottom">(#' + m_dispatch_id + ')</span>'
+ '          </div>'
+ '        </a>'
+ '      </div>'
+ '    </div>'
+ '    <a href="' + m_url + '">'
+ '      <div class="p-2" style="width:100%;height:202px;overflow:hidden;">'
+           show_excerpt
+ '      </div>'
+ '      <div class="card-footer text-start">'
+ '        <div class="mytable w-100">'
+ '          <div class="myrow">'
+ '            <div class="mycell">'
+                 member_logo
+ '            </div>'
+ '            <div class="mycell">'
+ '              <div class="text-start">'
+ '                <div class="inline weight text-start text-nowrap me-2 mb-2">'
+                   m_last_modify
+ '                </div>'
+ '                <div class="inline float-end me-3">'
+                   new_label
+ '                </div>'
+                   show_viewed
+                   show_ontop
+ '              </div>'
+                 show_files_total
+ '            </div>'
+ '          </div>'
+ '        </div>'
+ '      </div>'
+ '    </a>'
+ '  </div>'
+ '</div>';

        $("#show_public_pjshare").append(cardHtml);

      });
    },
    error: function (xhr, status, error) {
      console.error("Ajax 發生錯誤：", error);
      $("#show_public_pjshare")
        .empty()
        .append('<div class="text-danger p-3">載入失敗，請稍後再試。</div>');
    },
    complete: function () {
      setLoading(false);
    }
  });
}
</script>


EOT;

if ((isset($xajax)) && ($xajax != "")) {
	$xajax->processRequest();
	$smarty->assign('xajax_javascript', $xajax->getJavascript('/xajax/'));
}


?>