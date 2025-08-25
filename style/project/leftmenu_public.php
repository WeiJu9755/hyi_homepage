<?

session_start();

$memberID = $_SESSION['memberID'];


//載入公版群組====================================

//從資料庫中讀取主類別資料
$mDB = "";
$mDB = new MywebDB();

$m_public = "";

$Qry="select * from project
where web_id = '$web_id' and project_id = 'public'";

$mDB->query($Qry);
if ($mDB->rowCount() > 0) {
	while ($row=$mDB->fetchRow(2)) {
		$m_project_id = $row['project_id'];
		$m_caption = $row['caption'];
		$m_closed = $row['closed'];
		$m_pre_pict = $row['pre_pict'];
		$m_file_ext = $row['file_ext'];
		$m_seq = $row['auto_seq'];

		$close_mark = "";
		if ($m_closed == "Y") {
			$close_mark = "<span class=\"size08 red text-nowrap\">已結案</span>";
		}

		$close_icon = "";
		if ($m_pre_pict<>"") {
			
			//顯示前置圖片
			$fpath = "/webdata/".$site_db."/".$web_id."/project/".$m_project_id."/pict".$m_seq."/";
			$m_project_pict = $fpath.$m_pre_pict.".".$m_file_ext;
			
			$m_fext = strtolower($m_file_ext);
	
			if (( $m_fext == "jpg" ) || ( $m_fext == "jpeg" ) || ( $m_fext == "png" )) {
				$show_image = "/module/timthumb.php?src=".$m_project_pict."&w=24&h=24&zc=1&a=c";
				$close_icon = "<img class=\"rounded-circle\" src=\"$show_image\" width=\"24\" height=\"24\">";
			} else if ( $m_fext == "gif" ) {
				$close_icon = "<img class=\"rounded-circle\" src=\"$m_project_pict\" width=\"24\" height=\"24\">";
			} else {
				$close_icon = "<i class=\"bi bi-suit-heart-fill size08 red vtop\"></i>";
				if ($m_closed == "Y") {
					$close_icon = "<i class=\"bi bi-lock-fill size08 gray vtop\"></i>";
				}
			}
		} else {
			$close_icon = "<i class=\"bi bi-suit-heart-fill size08 red vtop\"></i>";
			if ($m_closed == "Y") {
				$close_icon = "<i class=\"bi bi-lock-fill size08 gray vtop\"></i>";
			}
		}


		
		$m_url = "/index.php?ch=projectview&project_id=$m_project_id&fm=project#myScrollspy";
		
$m_public.=<<<EOT
<li class="list-group-item">
	<a href="$m_url">
	<div class="size14">
		<div class="mytable">
			<div class="myrow">
				<div class="mycell" style="width:15px;padding:3px 5px 0 0;">
					$close_icon
				</div>
				<div class="mycell" style="width:100%;padding:0 5px 0 0;">
					<span>$m_caption $close_mark</span>
				</div>
			</div>
		</div>
	</div>
	</a>
</li>
EOT;

	}

}

$mDB->remove();


$leftmenu_public = "";

if (!empty($m_public)) {
$leftmenu_public=<<<EOT
<div class="card border border-success" style="width:100%;margin-bottom:10px;">
	<div class="card-header" style="background-color:#EFFFBF;">
		<div class="size14 weight text-start" style="color:#468C00;">工程管理</div>
	</div>
	<ul class="list-group list-group-flush">
		$m_public
	</ul>
</div>
EOT;
}



?>