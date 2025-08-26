<?php


header('Content-Type: application/json; charset=utf-8');


//$site_db = $_GET['site_db'];
$site_db = "eshop";


//載入公用函數
@include_once '/website/include/pub_function.php';

@include_once("/website/class/".$site_db."_info_class.php");


$mDB = "";
$mDB = new MywebDB();



$dispatch_date =  isset($_GET['dispatch_date']) ? $_GET['dispatch_date'] : '';



$Qry = "SELECT a.*,c.contract_abbreviation, b.employee_name, b.employee_type
FROM dispatch a
LEFT JOIN employee b ON b.member_no = a.makeby
LEFT JOIN contract c ON c.contract_id = a.contract_id
WHERE a.dispatch_date = CURDATE()
  AND a.content <> ''
  AND a.posted = 'Y'
ORDER BY a.ontop DESC, a.dispatch_date DESC;";
//   a.status1 = '已簽約' AND a.ContractingModel != '租賃(RH)'
//  ORDER BY a.auto_seq";

// 如果有指定 status1，加上條件
if ($m_auto_seq !== '') {
    $Qry .= " AND a.auto_seq = '$m_auto_seq'";
}


$Qry .= " ORDER BY a.auto_seq";

$mDB->query($Qry);

$retval = array();

if ($mDB->rowCount() > 0) {
    while ($row=$mDB->fetchRow(2)) {

		$m_auto_seq 		= $row['auto_seq'];
		$m_project_id 		= $row['project_id'];
		$m_auth_id 			= $row['auth_id'];
		$m_dispatch_id 			= $row['dispatch_id'];
		$m_dispatch_date 	= $row['dispatch_date'];
		$m_content 			= nl2br_skip_html(htmlspecialchars_decode($row['content']));
		$m_task_safety_tips = nl2br_skip_html(htmlspecialchars_decode($row['task_safety_tips']));
		$m_todolist 		= nl2br_skip_html(htmlspecialchars_decode($row['todolist']));
		$m_makeby 			= $row['makeby'];
		$m_ontop 			= $row['ontop'];
		$m_last_modify 		= date2before2(strtotime($row['last_modify']));

	

		$retval[] = array(
		    $m_auto_seq,
		    $m_project_id,
		    $m_auth_id,
		    $m_dispatch_id,
		    $m_dispatch_date,
		    $m_content,
		    $m_task_safety_tips,
		    $m_todolist,
		    $m_makeby,
		    $m_ontop,
		    $m_last_modify
			
		 
		);





	}
}

$mDB->remove();

echo json_encode([
    "data" => $retval
]);

?>