<?php

session_start();
$memberEmail = $_SESSION['memberEmail'];
$memberID = $_SESSION['memberID'];
$memberNickname = $_SESSION['memberNickname'];
$powerkey = $_SESSION['powerkey'];

$m_location		= "/website/smarty/templates/".$site_db."/".$templates;
$m_pub_images	= "/smarty/templates/".$site_db."/pub_images";
$m_pub_modal	= "/website/smarty/templates/".$site_db."/pub_modal";

//載入公用函數
@include_once '/website/include/pub_function.php';


$urlToEncode = $http_host.urlencode($request_uri);
$url_qrcode = generateQRwithGoogle($urlToEncode);

/*
require_once("/website/os/phpqrcode/qrlib.php");

// Path where the images will be saved
$filepath = '/website/webdata/temp.png';
// Image (logo) to be drawn
$logopath = 'https://member.awbmi.com/pwa/awbmi128.png';
// qr code content
$codeContents = $http_host.urlencode($request_uri);
// Create the file in the providen path
// Customize how you want
QRcode::png($codeContents,$filepath , QR_ECLEVEL_H, 10);

// Start DRAWING LOGO IN QRCODE
$QR = imagecreatefrompng($filepath);

// START TO DRAW THE IMAGE ON THE QR CODE
$logo = imagecreatefromstring(file_get_contents($logopath));

//Fix for the transparent background

imagecolortransparent($logo , imagecolorallocatealpha($logo , 0, 0, 0, 127));
imagealphablending($logo , false);
imagesavealpha($logo , true);

$QR_width = imagesx($QR);
$QR_height = imagesy($QR);

$logo_width = imagesx($logo);
$logo_height = imagesy($logo);

// Scale logo to fit in the QR Code
$logo_qr_width = $QR_width/3;
$scale = $logo_width/$logo_qr_width;
$logo_qr_height = $logo_height/$scale;

imagecopyresampled($QR, $logo, $QR_width/3, $QR_height/3, 0, 0, $logo_qr_width, $logo_qr_height, $logo_width, $logo_height);

// Save QR code again, but with logo on it
imagepng($QR,$filepath);


// End DRAWING LOGO IN QR CODE
$qrcode_file = str_replace('/website','',$filepath);


// Ouput image in the browser
$url_qrcode = '<img src="'.$qrcode_file.'" width="250"/>';



$show_url_qrcode = "<div style=\"width:250px;margin:0 auto;\">".$url_qrcode."</div>";
*/



$show_qrcode=<<<EOT
<div class="card border border-success" style="width:100%; margin-bottom:10px;">
	<div class="card-header" style="background-color:#EFFFBF;">
		<div class="size14 weight text-center">本頁連結 QR Code</div>
	</div>
	<ul class="list-group list-group-flush">
		<li class="list-group-item text-center">
			$url_qrcode
		</li>
	</ul>
</div>
EOT;



/*
//錯誤回報
$show_contact_img = "<div class=\"shadow\" style=\"margin: 0 0 15px 0;\"><a href=\"javascript:\" onclick=\"openfancybox_edit('/?mid=$mid&fm=contact01',980,600);\"><img id=\"contactus\" src=\"/pub_images/contactus.jpg\"></a></div>";
*/

//顯示廣告(左側上方循序廣告)
$ads_id = "web200x200LT";
@include '/website/smarty/templates/'.$site_db.'/pub_modal/ads_ms/getbanner_clear.php';
if (!empty($show_ads_pict))
	$show_web200x200LT = "<div style=\"margin: 0 0 10px 0;text-align:center;\">".$show_ads."</div>";

//顯示廣告(左側下方循序廣告)
$ads_id = "web200x200LB";
@include '/website/smarty/templates/'.$site_db.'/pub_modal/ads_ms/getbanner_clear.php';
if (!empty($show_ads_pict))
	$show_web200x200LB = "<div style=\"margin: 0 0 10px 0;text-align:center;\">".$show_ads."</div>";

?>
