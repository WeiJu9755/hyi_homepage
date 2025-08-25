<?php


session_start();

//$memberEmail = $_SESSION['memberEmail'];
$memberID = $_SESSION['memberID'];
$powerkey = $_SESSION['powerkey'];


require_once '/website/os/Mobile-Detect-2.8.34/Mobile_Detect.php';
$detect = new Mobile_Detect;

if (!($detect->isMobile() && !$detect->isTablet())) {
	$isMobile = "0";
} else {
	$isMobile = "1";
}



//預設 $header_tools = "header_tools.php";
$header_tools = empty($row_web['header_tools']) ? 'header/header_tools.php' : $row_web['header_tools'];
@include $location.'/'.$header_tools;



	
//顯示結果
if (!($detect->isMobile() && !$detect->isTablet())) {

$show_title_bar=<<<EOT
<div id="web_title">
</div>
EOT;


$top_box=<<<EOT
$show_title_bar

<script>

function doReSize() {

	var s_width = $('#top_center').width();
	var s_height = $('#myheader_tools').height();
	
	if (s_width<1200) {
		$("#web_title").width(1920);
	} else {
		$("#web_title").width(s_width);
	}

	$("#web_title").height(s_height+10);


	var pub_marquee_width=s_width-450;
	

}

//載入HTML時執行
$(document).ready(function(){
	doReSize();
});

//載入HTML完成後執行
$(window).load(function() {
	doReSize();
});

//以下會隨視窗大小變化
$(document).ready(function(){
	$(window).resize(function(){
		doReSize();
	});
});

</script>

EOT;

} else {

//for 行動版面

if (!isset($_GET['fm'])) {

$show_title_bar=<<<EOT
$show_menu
EOT;

} else {

$show_title_bar=<<<EOT
$show_menu
EOT;
}
	
$top_box=<<<EOT

$show_title_bar

<script>


function doReSize() {

	var s_width= $("#top_center").width();
	var pub_marquee_width=s_width-10;
	
	if (s_width<640)
		s_width=640;
	/*
	var container_width=s_width-230;
	var marquee_width=s_width-250;
	var gantt_width=s_width-25;
	*/
	
	
	//$("#member_title").width(s_width);
	$("#pub_marquee").width(pub_marquee_width);
	
	/*
	$("#member_footer9777").width(s_width);
	$("#container9777").width(container_width);
	$("#marquee_topic").width(marquee_width);
	$("#member_gantt").width(gantt_width);
	$("#gantt_iframe").width(gantt_width);
	*/
	
}

//載入HTML時執行
$(document).ready(function(){
	doReSize();
});

//載入HTML完成後執行
$(window).load(function() {
	doReSize();
});

//以下會隨視窗大小變化
$(document).ready(function(){
	$(window).resize(function(){
		doReSize();
	});
});

</script>

EOT;

}


$top_center=<<<EOT
<style>
#web_logo:hover .show_logo {display: block;}

.mynotify img {
	width:auto;
	height:auto;
	max-width: 100%;
	max-height: 100%;
}

</style>

$top_box
$header_mobile_menu
$header_self_menu
$header_tools_menu
EOT;



?>