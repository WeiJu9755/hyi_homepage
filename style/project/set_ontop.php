<?php

session_start();
$memberID = $_SESSION['memberID'];

$site_db = $_POST['site_db'];
$auto_seq = $_POST['auto_seq'];
$check = $_POST['check'];

//載入公用函數
@include_once '/website/include/pub_function.php';

@include_once("/website/class/".$site_db."_info_class.php");

//@include_once '/website/module/GCMPushMessage.php';


//$return_val = array();


$mDB = "";
$mDB = new MywebDB();

$Qry="UPDATE dispatch SET ontop = '$check'
where auto_seq = '$auto_seq'";
$mDB->query($Qry);

if ($check == "Y") {
	$return_val=array(
		"status"=>"ok"
		,"info"=>"已置頂！"
	);
} else {
	$return_val=array(
		"status"=>"ok"
		,"info"=>"已取消置頂！"
	);
}

$mDB->remove();


/*
@include_once '/website/include/gcm_function.php';
$retval = gcm_push($site_db,$to_ok,$reply);
*/


echo json_encode($return_val);


?>