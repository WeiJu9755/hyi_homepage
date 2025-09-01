<?php


header('Content-Type: application/json; charset=utf-8');


//$site_db = $_GET['site_db'];
$site_db = "eshop";



//載入公用函數
@include_once '/website/include/pub_function.php';

@include_once("/website/class/".$site_db."_info_class.php");


$mDB  = new MywebDB();
$mDB2 = new MywebDB();

// 相對天數（可為負，可為正），預設 0=今天
$offset = isset($_GET['dispatch_date']) ? intval($_GET['dispatch_date']) : 0;

$today = new DateTime('today');
if ($offset !== 0) {
    // PHP 支援 "+2 day" / "-3 day"
    $sign = ($offset > 0) ? '+' : '';
    $today->modify($sign . $offset . ' day');
}
$get_dispatch_date = $today->format('Y-m-d');

$Qry = "SELECT a.*,c.contract_abbreviation, b.employee_name, b.employee_type
FROM dispatch a
LEFT JOIN employee b ON b.member_no = a.makeby
LEFT JOIN contract c ON c.contract_id = a.contract_id
WHERE DATE(a.dispatch_date) = '$get_dispatch_date'
  AND a.content <> ''
  AND a.posted = 'Y'
ORDER BY a.ontop DESC, a.dispatch_date DESC;";
$mDB->query($Qry);



$retval = array();

while($row = $mDB->fetchRow(2)) {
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
    $show_file_size_total = byteConvert($file_size_total); // 轉換成較易讀的單位（KB、MB 等）
    $member_picture = getmemberpict50($m_makeby); // 取得建立人的大頭貼（50x50 像素）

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
$retval[] = array(
    $m_auto_seq,              // 主鍵流水號
    $m_project_id,            // 專案 ID
    $m_auth_id,               // 權限/公司代號
    $m_dispatch_id,           // 派工單號
    $m_dispatch_date,         // 派工日期
    $m_content,               // 公告內容
    $m_task_safety_tips,      // 工作安全提示
    $m_todolist,              // 待辦
    $m_makeby,                // 建立人
    $m_ontop,                 // 是否置頂
    $m_last_modify,           // 最後異動
    $m_viewed,                // 檢視次數
    $n,                       // 附件數量
    $show_file_size_total,    // 附件總容量（人類可讀格式）
    $member_picture,          // 建立人頭像（50x50）
    $employee_name,           // 建立人姓名（優先取員工表，否則會員表）
    $employee_type,           // 建立人職稱 / 未在員工名單
    $employee_team_id,         // 所屬 team_id
    $Qry,
    $show_new,
    $contract_abbreviation
);
    
}



$mDB->remove();

echo json_encode([
  "query_date" => $get_dispatch_date,
  "data" => $retval,
  "offset" => $offset,
  "show_new" => $show_new
]);

?>