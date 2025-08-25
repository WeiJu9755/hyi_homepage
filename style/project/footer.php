<?php

session_start();

$memberID = $_SESSION['memberID'];
$powerkey = $_SESSION['powerkey'];


/*
//首頁循序廣告(banner980)
$show_ads = "";
$ads_id = "footer980";
@include $m_pub_modal."/ads_ms/getbanner_clear5.php";
$show_banner980 = $show_ads;
*/


//最下方循序廣告(BannerBootom1920)
$ads_id = "BannerBootom1920";
$show_ads = "";
$rec_limit = 10;
@include $m_pub_modal."/ads_ms/getbanner_clear.php";
if (!empty($show_ads)) {
	$show_BannerBootom1920 = "<div class=\"mx-auto p-0 mb-2\">".$show_ads."</div>";
}


/*
$website_val = getkeyvalue2("memberinfo","member_website","member_no = '$mid' and web_id = '$web_id'","footer_img");
$member_footer_img = $website_val['footer_img'];

if (!empty($member_footer_img)) {
	$show_footer980 = "<div style=\"padding:0;width:1200px;text-align:center;\"><img id=\"member_footer9777\" src=\"$member_footer_img\"></div>";
}
*/

//預設 $footer_copyright = "footer_copyright_ipowers.php";
$footer_copyright_php = empty($row_web['footer_copyright']) ? 'footer_copyright_ipowers.php' : $row_web['footer_copyright'];
//顯示上方功能選單
if (!empty($row_web['footer_copyright']))
	$footer_copyright_php = $row_web['footer_copyright'];
@include "/website/smarty/templates/$site_db/$templates/style/$skins/".$footer_copyright_php;
$show_footer_copyright = $footer_copyright;



$m_location		= "/smarty/templates/".$site_db."/".$templates;
$ajax_notice_count = $m_location."/sub_modal/project/mynotices/ajax_notice_count.php";
$ajax_chat_count = $m_location."/sub_modal/project/mynotices/ajax_chat_count.php";


$ajax_postPlayerID = $m_location."/sub_modal/project/mynotices/ajax_postPlayerID.php";


$PushMessage_info = "Y";

//if (!($detect->isSafari()))

if (!($detect->isiOS()))
	$isSafari = 0;
else
	$isSafari = 1;

/*
if ($powerkey == "A") {
$show_alarm=<<<EOT
<!--
<div>
	<audio autoplay="autoplay"><source src="https://sales.shareblog.com.tw/demo/A01.mp3" type="audio/mpeg"/></audio>
	<button tyle="button" class="btn btn-default" onclick="sound.pause();sound.currentTime = 0;">Pause</button>
</div>
-->
<script type="text/javascript">

function incoming_call(){
	openfancybox_edit('/index.php?ch=incoming_call&fm=myfriendchat',320,240,'');
}

incoming_call();

</script>
EOT;

}
*/

/*
//數字輸出網頁計數器
$max_len = 9;
$CounterFile = "/website/counter.dat";
if(!file_exists($CounterFile)){  //如果計數器檔案不存在
$counter = 0;     
$cf = fopen($CounterFile,"w"); //開啟檔案
fputs($cf,'0');     //初始化計數器
fclose($cf);     //關閉檔案
}
else{          //取回當前計數器的值
$cf = fopen($CounterFile,"r");
$counter = trim(fgets($cf,$max_len));
fclose($cf);
}
$counter++;         //計數器加一
$cf = fopen($CounterFile,"w");    //寫入新的資料
fputs($cf,$counter);
fclose($cf);
*/


//取得 mynotices 未讀總數
$mynotices_row = getkeyvalue2($site_db."_info","mynotices","web_id ='$web_id' and  member_no = '$memberID' and read_time is null AND last_time >= DATE_SUB(NOW(), INTERVAL 15 DAY)","count(*) as mynotices_count");
$mynotices_count = $mynotices_row['mynotices_count'];
if ($mynotices_count <= 0)
	$mynotices_count = 0;

//$mynotices_count = 10;

/*
if ($mynotices_count <= 0) {
	$mynotices_count_badge = "<span id=\"mynotices_count\" class=\"position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger\"><span class=\"visually-hidden\">unread messages</span></span>";
} else {
	$mynotices_count_badge = "<span id=\"mynotices_count\" class=\"position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger\">$mynotices_count<span class=\"visually-hidden\">unread messages</span></span>";
}
*/

$mynotices_count_badge = "<span id=\"mynotices_count\" class=\"position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger\">$mynotices_count<span class=\"visually-hidden\">unread messages</span></span>";


if (!($detect->isMobile() && !$detect->isTablet())) {

$style_css=<<<EOT
<style>

	.toolbar {
		position: fixed;
		bottom: 0;
		left: 0;
		width: 100%;
		height: 70px;
		background-color: #fff;
		color: black;
		font-size: 16px;
		text-align: center;
		padding: 10px 0;
		display: flex;
		justify-content: space-around;
		border-top: 1px solid #ccc;
	}
		
</style>
<div class="toolbar" style="z-index: 998;">
	<div class="inline">
		<a href="/">
		<div><i class="bi bi-house-door-fill"></i></div>
		<div>首頁</div>
		</a>
	</div>
	<div class="inline">
		<a href="/index.php?t=我的行事曆&fm=mycalendar#myScrollspy">
		<div><i class="bi bi-calendar-week"></i></div>
		<div>行事</div>
		</a>
	</div>
	<div class="inline" style="width:70px;height:70px;margin-top: -18px; margin-bottom:-10px;background-image: url('/pub_images/box01.png');">
		<a href="/index.php?fm=engineering#myScrollspy">
		<div class="mt-2"><i class="bi bi-bricks"></i></div>
		<div>工程</div>
		</a>
	</div>
	<div class="inline">
		<a href="javascript:void(0);" onclick="openfancybox_edit('/index.php?ch=powernotices&fm=project','98%','98%',true);">
		<div class="position-relative"><i class="bi bi-bell"></i>$mynotices_count_badge</div>
		<div>通知</div>
		</a>
	</div>
	<div class="inline">
		<a href="/index.php?t=我的帳戶&fm=myaccount#myScrollspy">
		<div><img src="$member_picture" height="24" class="rounded"></div>
		<div>我的</div>
		</a>
	</div>
</div>
EOT;

} else {

$style_css=<<<EOT
<style>
    .toolbar {
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
	  height: 70px;
      background-color: #fff;
      color: black;
	  font-size: 16px;
      text-align: center;
      padding: 10px 0;
      display: flex;
      justify-content: space-around;
	  border-top: 1px solid #ccc;
    }
</style>
<div class="toolbar" style="z-index: 998;">
	<div class="inline">
		<a href="/">
		<div><i class="bi bi-house-door-fill"></i></div>
		<div>首頁</div>
		</a>
	</div>
	<div class="inline">
		<a href="/index.php?t=我的行事曆&fm=mycalendar#myScrollspy">
		<div><i class="bi bi-calendar-week"></i></div>
		<div>行事</div>
		</a>
	</div>
	<div class="inline" style="width:70px;height:70px;margin-top: -18px; margin-bottom:-10px;background-image: url('/pub_images/box01.png');">
		<a href="/index.php?fm=engineering#myScrollspy">
		<div class="mt-2"><i class="bi bi-bricks"></i></div>
		<div>工程</div>
		</a>
	</div>
	<div class="inline">
		<a href="javascript:void(0);" onclick="openfancybox_edit('/index.php?ch=powernotices&fm=project','98%','98%',true);">
		<div class="position-relative"><i class="bi bi-bell"></i>$mynotices_count_badge</div>
		<div>通知</div>
		</a>
	</div>
	<div class="inline">
		<a href="/index.php?t=我的帳戶&fm=myaccount#myScrollspy">
		<div><img src="$member_picture" height="24" class="rounded"></div>
		<div>我的</div>
		</a>
	</div>
</div>
EOT;

}





//<script src="/js/socket.io.js"></script>
	
$show_footer=<<<EOT
<link rel="stylesheet" href="/os/jsNaranja/css/naranja.css">
<script type="text/javascript" src="/os/jsNaranja/js/naranja.js"></script>


<style>
#mynotify img {
	width:auto;
	height:auto;
	max-width: 100%;
	max-height: 100%;
}
</style>


<script src="/os/bootstrap-notify/bootstrap-notify.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/socket.io/2.1.1/socket.io.js"></script>
<script>

	var socket = io.connect('$FOREVER'); 
	socket.on('notice',function(web_id,to,message) {
		
		if (web_id == '$web_id') {
			//alert('notice');
			for(var i = 0; i < to.length; i++) {
				var to_id = to[i];
				if (to_id == '$memberID') {
					//alert(to_id);
					//從資料庫讀取資料未讀總數
					$.ajax({
						type: "GET",
						url: "$ajax_notice_count",
						data:  { "site_db": '$site_db', "web_id": '$web_id', "mid": '$memberID' },
						dataType: "text",
						cache: false,
						success: function(data){
							//alert(data);
							if (data > 0) {
								$('#mynotices_count').show();
								$('#mynotices_count').html(data);
								if ('$PushMessage_info' == "Y") {
									
									mynotify('<div class="px-2">'+nl2br(message)+'</div>');
									//narn('success', message);

								}
							} else {
								$('#mynotices_count').hide();
							}
						}
					});
					break;
				}
			}
		}
		
		
	});
	
	socket.on('mychat',function(web_id,to,message) {
		if (web_id == '$web_id') {
			//alert('mychat');
			for(var i = 0; i < to.length; i++) {
				var to_id = to[i];
				if (to_id == '$memberID') {
					//從資料庫讀取資料未讀總數
					$.ajax({
						type: "GET",
						url: "$ajax_chat_count",
						data:  { "site_db": '$site_db', "web_id": '$web_id', "mid": '$memberID' },
						dataType: "text",
						cache: false,
						success: function(data){
							if (data > 0) {
								$('#mychat_count').html(data);
								if (message == "") {
								} else {
									if ('$PushMessage_info' == "Y") {
									
										mynotify('<div class="px-2">'+message+'</div>');
										//narn('success', message);
									
									}
								}
							} else {
								$('#mychat_count').html('');
							}
						}
					});
					break;
				}
			}

		}
	});
	
	
	socket.on('notice2',function(myJson) {
		var obj = JSON.parse(myJson);
		var web_id = obj['web_id'];
		var to = obj['to'];
		var message = obj['message'];
		
		if (web_id == '$web_id') {
			if (to == '$memberID') {
		
				//從資料庫讀取資料未讀總數
				$.ajax({
					type: "GET",
					url: "$ajax_notice_count",
					data:  { "site_db": '$site_db', "web_id": '$web_id', "mid": '$memberID' },
					dataType: "text",
					cache: false,
					success: function(data){
						//alert(data);
						if (data > 0) {
							$('#mynotices_count').show();
							$('#mynotices_count').html(data);
							if ('$PushMessage_info' == "Y") {
								
								mynotify('<div class="px-2">'+nl2br(message)+'</div>');
								//narn('success', message);

							}
						} else {
							$('#mynotices_count').hide();
						}
					}
				});
			}
		}
		
	});
	
	socket.on('mychat2',function(myJson) {
		var obj = JSON.parse(myJson);
		var web_id = obj['web_id'];
		var to = obj['to'];
		var message = obj['message'];
		if (web_id == '$web_id') {
			if (to == '$memberID') {
		
				//從資料庫讀取資料未讀總數
				$.ajax({
					type: "GET",
					url: "$ajax_chat_count",
					data:  { "site_db": '$site_db', "web_id": '$web_id', "mid": '$memberID' },
					dataType: "text",
					cache: false,
					success: function(data){
						if (data > 0) {
							$('#mychat_count').html(data);
							if ('$PushMessage_info' == "Y") {
								
								mynotify('<div class="px-2">'+message+'</div>');
								//narn('success', message);
								
							}
						} else {
							$('#mychat_count').html('');
						}
					}
				});
				
			}
		}
		
	});	
	
	
	socket.on('reply2018',function(myJson) {
		
		var web_id = myJson.web_id;
		var table = myJson.table;
		var auto_seq = myJson.auto_seq;
		var to = myJson.to;
		var message = myJson.message;
		
		if (web_id == '$web_id') {
			//alert('notice');
			for(var i = 0; i < to.length; i++) {
				var to_id = to[i];
				if (to_id == '$memberID') {
					//從資料庫讀取資料未讀總數
					$.ajax({
						type: "GET",
						url: "$ajax_notice_count",
						data:  { "site_db": '$site_db', "web_id": '$web_id', "mid": '$memberID' },
						dataType: "text",
						cache: false,
						success: function(data){
							if (data > 0) {
								$('#mynotices_count').html(data);
								if ('$PushMessage_info' == "Y") {
									
									mynotify('<div class="px-2">'+message+'</div>');
									//narn('success', message);

								}
							} else {
								$('#mynotices_count').html('');
							}
						}
					});
					break;
				}
			}
		}
		
		
	});	
	
	
</script>


<script type="text/javascript">

    function hours_with_leading_zeros(dt) { 
        return (dt.getHours() < 10 ? '0' : '') + dt.getHours();
    }

    function minutes_with_leading_zeros(dt) { 
        return (dt.getMinutes() < 10 ? '0' : '') + dt.getMinutes();
    }



    function narn(type,message) {

        var today=new Date();
        //var currentDateTime = today.getFullYear()+'-'+(today.getMonth()+1)+'-'+today.getDate()+' '+today.getHours()+':'+today.getMinutes();
        //var currentTime = today.getHours()+':'+today.getMinutes();
        var currentTime = hours_with_leading_zeros(today)+':'+minutes_with_leading_zeros(today);

        naranja()[type]({
          title: '有新的訊息  '+currentTime,
          text: message,
          timeout: 'keep',
          buttons: [{
            text: '關閉',
            click: function (e) {
                /*
              naranja().success({
                title: '通知',
                text: '通知被接受'
              })
                  */
            }
          }
          /*
          ,{
            text: '取消',
            click: function (e) {
              e.closeNotification()
            }
          }*/
          ]
        })
      }
</script>




<link rel="stylesheet" href="/os/jquery.qtip2/jquery.qtip.css" />
<script src="/os/jquery.qtip2/jquery.qtip.js"></script>

<script>
$(document).ready(function() {
	
	$('img[prompt]').each(function() {
		var atipthis = $(this);
		var prompt = $(this).attr('prompt');
		
		$(atipthis).qtip({
			content: {
				text: prompt+' &nbsp;'
			},
			position: {
				viewport: $(window)
			},
			style: {
				tip: true,
				classes: 'qtip-dark qtip-youtube qtip-shadow'
			}
		});
	});

	$('a[prompt]').each(function() {
		var atipthis = $(this);
		var prompt = $(this).attr('prompt');
		
		$(atipthis).qtip({
			content: {
				text: prompt+' &nbsp;'
			},
			position: {
				viewport: $(window)
			},
			style: {
				tip: true,
				classes: 'qtip-dark qtip-youtube qtip-shadow'
			}
		});
	});
	
});	



function mynotify(message) {

$.notify({
	// options
	message: message
},{
	// settings
	element: 'body',
	position: null,
	type: "info",
	allow_dismiss: true,
	newest_on_top: true,
	showProgressbar: false,
	placement: {
		from: "top",
		align: "right"
	},
	offset: 0,
	spacing: 0,
	z_index: 1031,
	delay: 30000,
	timer: 1000,
	url_target: '_blank',
	mouse_over: null,
	animate: {
		enter: 'animated fadeInDown',
		exit: 'animated fadeOutUp'
	},
	onShow: null,
	onShown: null,
	onClose: null,
	onClosed: null,
	icon_type: 'class',
	template: '<div data-notify="container" class="col-xs-11 col-sm-3 alert alert-{0}" role="alert">' +
		'<button type="button" aria-hidden="true" class="btn btn-light close" data-notify="dismiss"><i class="bi bi-x-circle"></i></button>' +
		'<span data-notify="icon"></span> ' +
		'<span data-notify="title">{1}</span> ' +
		'<span id="mynotify" data-notify="message">{2}</span>' +
		'<div class="progress" data-notify="progressbar">' +
			'<div class="progress-bar progress-bar-{0}" role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%;"></div>' +
		'</div>' +
		'<a href="{3}" target="{4}" data-notify="url"></a>' +
	'</div>' 
});

}	
	
	
	

</script>
<div id="salesfooter" style="text-align:center;width:100%;margin: 0 auto;padding-bottom: 90px;">
	$show_alarm
	$show_BannerBootom1920
	$show_footer_copyright
</div>

$style_css

<script>

var del_shortcuts = function(site_db,templates,auto_seq){
	/*
	Swal.fire({
	title: "您確定要移除此快捷鍵嗎?",
	text: "",
	icon: "question",
	showCancelButton: true,
	confirmButtonColor: "#3085d6",
	cancelButtonColor: "#d33",
	confirmButtonText: "移除"
	}).then((result) => {
		if (result.isConfirmed) {
			do_del_shortcuts(site_db,templates,auto_seq);
		}
	});
	*/
	do_del_shortcuts(site_db,templates,auto_seq);
};


function do_del_shortcuts(site_db,templates,auto_seq){
	
	$.post("/smarty/templates/"+site_db+"/"+templates+"/sub_modal/project/del_shortcuts.php",{
			"site_db": site_db,
			"auto_seq": auto_seq
			},
		function(data){
			var status = data.status;
			var info = data.info;
			if (status == "ok") {
				$("#sh_"+auto_seq).remove();
				jAlert('Success', info, 'green', 'reload', 500);
			} else {
				jAlert('警示', '不明原因！', 'red', '', 2000);
			}
				
			//window.location.reload();
		},
		"json"
	);
	
	
}


function add_shortcuts(site_db,web_id,templates,project_id,auth_id,project_caption,item_caption,fm,memberID){
	//存入訊息
	$.post("/smarty/templates/"+site_db+"/"+templates+"/sub_modal/project/add_shortcuts.php",{
			"site_db": site_db,
			"web_id": web_id,
			"project_id": project_id,
			"auth_id": auth_id,
			"project_caption": project_caption,
			"item_caption": item_caption,
			"fm": fm,
			"memberID": memberID
			},
		function(data){
			var status = data.status;
			var info = data.info;
			if (status == "error")
				jAlert('警示', info, 'red', '', 2000);
			else if (status == "ok")
				jAlert('Success', info, 'green', 'reload', 1000);
			else
				jAlert('警示', '不明原因！', 'red', '', 2000);
		},
		"json"
	);
}


function add_myhomefavorites(site_db,web_id,templates,project_id,auth_id,project_caption,item_caption,fm,memberID){
	//存入訊息
	$.post("/smarty/templates/"+site_db+"/"+templates+"/sub_modal/project/add_myhomefavorites.php",{
			"site_db": site_db,
			"web_id": web_id,
			"project_id": project_id,
			"auth_id": auth_id,
			"project_caption": project_caption,
			"item_caption": item_caption,
			"fm": fm,
			"memberID": memberID
			},
		function(data){
			var status = data.status;
			var info = data.info;
			if (status == "error")
				jAlert('警示', info, 'red', '', 2000);
			else if (status == "ok")
				jAlert('Success', info, 'green', 'reload', 1000);
			else
				jAlert('警示', '不明原因！', 'red', '', 2000);
		},
		"json"
	);
}

var del_myhomefavorites = function(site_db,templates,auto_seq){			

	Swal.fire({
	title: "您確定要移除首頁我的最愛嗎?",
	text: "",
	icon: "question",
	showCancelButton: true,
	confirmButtonColor: "#3085d6",
	cancelButtonColor: "#d33",
	confirmButtonText: "移除"
	}).then((result) => {
		if (result.isConfirmed) {
			do_del_myhomefavorites(site_db,templates,auto_seq);
		}
	});

};


function do_del_myhomefavorites(site_db,templates,auto_seq){
	
	$.post("/smarty/templates/"+site_db+"/"+templates+"/sub_modal/project/del_myhomefavorites.php",{
			"site_db": site_db,
			"auto_seq": auto_seq
			},
		function(data){
			var status = data.status;
			var info = data.info;
			if (status == "ok") {
				$("#sh_"+auto_seq).remove();
				jAlert('Success', info, 'green', 'reload', 1000);
			} else {
				jAlert('警示', '不明原因！', 'red', '', 2000);
			}
				
			window.location.reload();
		},
		"json"
	);
	
	
}


function add_pjshare(site_db,web_id,templates,project_id,auth_id,auto_seq,fm,makeby){
	//存入訊息
	$.post("/smarty/templates/"+site_db+"/"+templates+"/sub_modal/project/add_pjshare.php",{
			"site_db": site_db,
			"web_id": web_id,
			"project_id": project_id,
			"auth_id": auth_id,
			"auto_seq": auto_seq,
			"fm": fm,
			"makeby": makeby
			},
		function(data){
			var status = data.status;
			var info = data.info;
			if (status == "error")
				jAlert('警示', info, 'red', '', 2000);
			else if (status == "ok")
				jAlert('Success', info, 'green', 'reload', 1000);
			else
				jAlert('警示', '不明原因！', 'red', '', 2000);
		},
		"json"
	);
}


 if ('$mynotices_count' <= 0)
	$('#mynotices_count').hide();

</script>

<script>


window.OneSignal = window.OneSignal || [];
OneSignal.push(function() {

  // 訂閱用戶並取得 User ID
  OneSignal.on('subscriptionChange', function (isSubscribed) {
    if (isSubscribed) {
      OneSignal.getUserId().then(function(userId) {
        console.log("OneSignal User ID:", userId);
        // 您可以在此處保存或使用 User ID

		$.post("$ajax_postPlayerID",
			{ "site_db" : '$site_db'
			,"web_id" : '$web_id'
			,"member_no" : '$memberID'
			,"player_id" : userId
			},
			function(data){
				console.log(data);
			}
		);


      });
    }
  });

});

</script>

EOT;

//last_view($memberID);   //要設定在本站會員下，資料才正確

if ((isset($xajax)) && ($xajax != "")) {
	$xajax->processRequest();
	$smarty->assign('xajax_javascript', $xajax->getJavascript('/xajax/'));
}


?>