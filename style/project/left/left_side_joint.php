<?php

session_start();

$memberEmail = $_SESSION['memberEmail'];
$memberID = $_SESSION['memberID'];
$memberNickname = $_SESSION['memberNickname'];
$powerkey = $_SESSION['powerkey'];


$m_location		= "/website/smarty/templates/".$site_db."/".$templates;

//載入公用程序
@include $location.'/left/pub_left.php';


$t=$_GET['t'];
$mc=$_GET['mc'];
$fm=$_GET['fm'];


if (!empty($memberID)) {
	
	$mDB = "";
	$mDB = new MywebDB();
	
	$Qry="select count(*) as closed_count from project a left join pjmyjoint b on b.web_id = a.web_id and b.project_id = a.project_id where a.web_id = '$web_id' and a.makeby <> '$memberID' and a.jointed = 'Y' and a.closed = 'Y' and b.reg_email = '$memberEmail'";
		

	$mDB->query($Qry);
	if ($mDB->rowCount() > 0) {
		$row=$mDB->fetchRow(2);
		$m_closed_count = $row['closed_count'];
		
		$show_closed_count = "";
		if ($m_closed_count > 0) {
			$show_closed_count = "(<b>".$m_closed_count."</b>)";
				
			if ($mc == "已結案協同群組")
				$closed_selected = "background-color:#fffb008a;color:#000;";
			else
				$closed_selected = "";
		
			$url_closed = "/index.php?ch=jointclosed&t=".urlencode("其他群組")."&mc=".urlencode("已結案協同群組")."&fm=$fm#myScrollspy";
			
			
$closed_projectclass.=<<<EOT
<li class="list-group-item" style="$closed_selected">
	<a href="$url_closed">
	<div class="size14">
		<div class="mytable">
			<div class="myrow">
				<div class="mycell" style="width:15px;padding:0 5px 0 0;">
					<i class="bi bi-lock-fill gray"></i>
				</div>
				<div class="mycell" style="width:100%;padding:0 5px 0 0;">
					<span>已結案協同群組&nbsp;$show_closed_count</span>
				</div>
			</div>
		</div>
	</div>
	</a>
</li>
EOT;
			
			
$show_closed=<<<EOT
<div class="card alert-danger border border-danger" style="width:100%;margin-bottom:10px;">
	<div class="card-header">
		<div class="size14 maroon weight text-left">其他群組</div>
	</div>
	<ul class="list-group list-group-flush">
		$closed_projectclass
	</ul>
</div>
EOT;
			
			
		}
	}
	$mDB->remove();
	

}


	//載入公版群組
	@include $m_location."/style/".$skins."/leftmenu_public.php";
	$show_leftmenu_public = $leftmenu_public;

	//載入我常用的群組
	@include $m_location."/style/".$skins."/leftmenu_myhotproject.php";
	$show_leftmenu_myhotproject = $leftmenu_myhotproject;

	//載入我常用的協同群組
	@include $m_location."/style/".$skins."/leftmenu_myhotjoint.php";
	$show_leftmenu_myhotjoint = $leftmenu_myhotjoint;


$left_side=<<<EOT
$show_web200x200LT
$show_leftmenu_public
$show_leftmenu_myhotproject
$show_leftmenu_myhotjoint
$show_closed
$show_web200x200LB
$show_qrcode
<div class="clearboth" style="height:20px;"></div>
EOT;


?>