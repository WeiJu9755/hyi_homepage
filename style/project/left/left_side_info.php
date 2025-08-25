<?php

//載入公用程序
@include $location.'/left/pub_left.php';


$t=$_GET['t'];
$pro_id=$_GET['pro_id'];
$sid=$_GET['sid'];
$fm=$_GET['fm'];


if (!($detect->isMobile() || $detect->isTablet())) {


$show_infoclass_caption = "<div class=\"clearfix\">".$t."</div>";
	

if (empty($tb))
	$tb = "info";

	
	@include '/website/smarty/templates/'.$site_db.'/pub_modal/infoclass_ms/show_infoclass.php';
	if (!empty($show_infoclass)) {
		$url = "/index.php?t=".urlencode($t)."&pro_id=$pro_id&sid=$sid&fm=$fm#myScrollspy";
//		$show_info = "<div style=\"margin: 0 0 15px 0;\">".myStdBox('102b',$show_infoclass_caption,"<a href=\"$url\"><span style=\"color:#fff;\">ALL</span></a>","<div style=\"margin:-10px;\">".$show_infoclass."</div>",180)."</div>";


$show_info=<<<EOT
<table class="table table-bordered shadow" style="width:300px;">
	<tr>
		<td class="bg_red01" style="width:280px;height:32px;padding:10px;color:#fff;">
			$show_infoclass_caption
			<div style="float:right;"><a href="$url"><span style="color:#fff">ALL</span></a></div>
		</td>
	</tr>
	<tr>
		<td style="min-height:50px;vertical-align:top;margin:0;color:#000;background-color:#fff;">
			<div style="width:300px;padding:0;margin: -8px;">$show_infoclass</div>
		</td>
	</tr>
</table>
EOT;

	}

$left_side=<<<EOT
$show_web200x200LT
$show_info
$show_web200x200LB
$show_qrcode
EOT;

}


?>