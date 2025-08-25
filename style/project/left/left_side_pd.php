<?php


$m_location		= "/website/smarty/templates/".$site_db."/".$templates;


//載入公用程序
@include $location.'/left/pub_left.php';


$t=$_GET['t'];
//$pro_id=$_GET['pro_id'];
$sid=$_GET['sid'];
$fm=$_GET['fm'];



if (!($detect->isMobile() || $detect->isTablet())) {


$show_pdclass_caption = "<div class=\"clearfix\">商品分類</div>";
	
$url = "/index.php?t=".urlencode($t)."&sid=$sid&fm=$fm#myScrollspy";


//取得商品類別
@include $m_location.'/sub_modal/mall/products_ms/category.php';


if (!empty($show_category)) {

$category_list=<<<EOT
<table class="table table-bordered shadow" style="width:300px;">
	<tr>
		<td class="bg_red01" style="width:280px;height:32px;padding:10px;color:#fff;">
			$show_pdclass_caption
			<div style="float:right;"><a href="$url"><span style="color:#fff">ALL</span></a></div>
		</td>
	</tr>
	<tr>
		<td style="min-height:50px;vertical-align:top;margin:0;color:#000;background-color:#fff;">
			<div style="width:300px;padding:0;margin: -8px;">$show_category</div>
		</td>
	</tr>
</table>
EOT;

}


$left_side=<<<EOT
$show_web200x200LT
$category_list
$show_web200x200LB
$show_qrcode
EOT;

}


?>