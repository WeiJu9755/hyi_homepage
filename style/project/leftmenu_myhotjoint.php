<?

session_start();

$memberID = $_SESSION['memberID'];


$m_myhotjoint = "";

//從資料庫中讀取主類別資料
$mDB = "";
$mDB = new MywebDB();

//$Qry="select * from myhotjoint where web_id = '$web_id' and member_no = '$memberID' order by auto_seq desc";

$Qry="
select a.auto_seq,a.project_id,b.caption,b.closed,b.pre_pict,b.file_ext,b.auto_seq as seq
,(SELECT last_modify FROM project WHERE web_id = a.web_id and project_id = a.project_id order by last_modify DESC limit 0,1) last_modify
from myhotjoint a
left join project b on b.project_id = a.project_id
where a.web_id = '$web_id' and a.member_no = '$memberID'
order by last_modify DESC
";

$mDB->query($Qry);
if ($mDB->rowCount() > 0) {
	while ($row=$mDB->fetchRow(2)) {
		$m_auto_seq = $row['auto_seq'];
		$m_project_id = $row['project_id'];
		$m_caption = $row['caption'];
		$m_closed = $row['closed'];
		$m_pre_pict = $row['pre_pict'];
		$m_file_ext = $row['file_ext'];
		$m_seq = $row['seq'];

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
		
$m_myhotjoint.=<<<EOT
<li class="list-group-item">
	<div class="float-right text-right" style="width:20px;">
		<button type="button" class="close" data-dismiss="modal" onclick="delhotjoint('$site_db','$templates','$m_auto_seq');">&times;</button>
	</div>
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


$myhotjoint_url = "/index.php?ch=joint&t=".urlencode("協同群組")."&fm=project#myScrollspy";

$leftmenu_myhotjoint = "";

if (!empty($m_myhotjoint)) {
$leftmenu_myhotjoint=<<<EOT
<div class="card border border-success" style="width:100%;margin-bottom:10px;">
	<div class="card-header" style="background-color:#EFFFBF;">
		<div class="float-right" style="margin:3px 0 -3px 0;"><a href="$myhotjoint_url"><span class="size12 black">所有協同</span></a></div>
		<div class="size14 weight text-left" style="color:#468C00">常用協同群組</div>
	</div>
	<ul class="list-group list-group-flush">
		$m_myhotjoint
	</ul>
</div>
EOT;
}



?>