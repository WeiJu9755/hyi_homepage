<?php

/*
if (!($detect->isMobile() || $detect->isTablet())) {

	//下方循序廣告(footer1920)
	$ads_id = "footer1920";
	$show_ads = "";
	@include $m_pub_modal."/ads_ms/getbanner_clear.php";
	if (!empty($show_ads)) {
$show_footer_banner=<<<EOT
	<div style="width:100%;max-width:1200px;margin: 0 auto;text-align:center;">$show_ads</div>
EOT;
	}

	
	
} else {

	//for行動版面

	//下方循序廣告(footer980)
	$ads_id = "footer980";
	$show_ads = "";
	@include $m_pub_modal."/ads_ms/getbanner_clear.php";
	if (!empty($show_ads)) {
$show_footer_banner=<<<EOT
	<div style="width:100%;max-width:1200px;margin: 0 auto;text-align:center;">$show_ads</div>
EOT;
	}
	
	
}	
*/

	
$footer_copyright=<<<EOT
<style type="text/css">
.copyright {
width:100%;
margin:0 auto;
padding:20px 0 0 0;
vertical-align: top;
}
.copyright li {
	display:inline-block;
	zoom: 1;
	*display: inline;
	position: relative;
	width:auto;
	height:auto;
	padding: 0 10px 0 0;
}
.copyright li:hover {z-index: 99;}
</style>
<div class="copyright size12 bg-white text-center">
	$show_footer_banner
	
	<div style="padding:30px 0 5px 0;">
		<ul>
			<li><a href="/?ch=sview&t=隱私權政策&fm=sdocu02" >隱私權政策</a></li>
			<li><a href="/?ch=sview&t=服務條款&fm=sdocu02" >服務條款</a></li>
		</ul>
	</div>
	<div class="inline">網站設計&維護：<a href="/">詮能資訊(股) i-Powers network co., ltd.</a></div>
	<div class="inline" style="padding-left:15px;"> 版權所有 © 2016 All Rights Reserved.</div>
	<div style="padding-bottom:10px;"></div>
</div>
EOT;

?>