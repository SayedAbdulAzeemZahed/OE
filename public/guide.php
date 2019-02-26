<?php
require_once('auth.php');
require_once('config.php');
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="fontiran.com:license" content="Y68A9">
    <link rel="icon" href="../build/images/favicon.png" type="image/ico"/>
    <title>ادارۀ ملی احصائیه و معلومات</title>

    <!-- Bootstrap -->
    <link href="../vendors/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../vendors/bootstrap-rtl/dist/css/bootstrap-rtl.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="../vendors/font-awesome/css/font-awesome.min.css" rel="stylesheet">
    <!-- iCheck -->
    <link href="../vendors/iCheck/skins/flat/green.css" rel="stylesheet">   
	<!-- Select2 -->
	<link href="../vendors/select2/dist/css/select2.min.css" rel="stylesheet">
    <!-- Custom Theme Style -->
    <link href="../build/css/custom.min.css" rel="stylesheet">
	<style>
	#image{
		position: absolute;
		margin-top: 8%;
		left: 39%;
		margin-left: -(X/2)px;
		margin-top: -(Y/2)px;
	}
	#text{
		margin-top: 18%;
	}
	input[type=checkbox]{
		transform: scale(2);
		
	}
	</style>
</head>
<!-- /header content -->
<body class="nav-md">
<div class="container body">
    <div class="main_container">
		<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:medium">
                <div class="x_panel" style="height:920px;">
                    <div class="x_title" style="margin-right:10px">
						<img src="../build/images/logo.png" class="img-fluid" id="image" style="width:20%;">						
						<div id="text">
							<h3 style="text-align:center;color:#1abb9c">رهنمود های پیش از امتحان</h3><br/>	
							<h4>به راهنمایی های ذیل توجه نمایید :</h4>
							<div class="checkbox">
									<div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> مجموع سوالات ۱۰۰ سوال می باشد.
								</div>
								<div class="checkbox">
									<div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> هر سوال دارای ۰.۵ نمره می باشد.
								</div>
								<div class="checkbox">
									<div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> برای حل سوالات ۲ ساعت وقت دارید.
								</div>
								<div class="checkbox">
									<div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> در باکس بازبینی در سمت چپ صفحه سوالات , سوالات پاسخ داده شده به رنگ آبی و سوالاتی که پاسخ داده نشده باشد به رنگ سبز می باشد. 
								</div>
								<div class="checkbox">
									<div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> در هر صفحه به تعداد ۲۰ سوال برای شما نشان داده می شود که برای دسترسی سریع به صفحات می توانید از دسترسی سریع در پایین صفحه استفاده نمایید. 
								</div>
								<div class="checkbox">
									<div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> پیش از تمام شدن زمان جواب سوالات خود را انتخاب نمایید و فرم را ارسال کنید.
								</div>
								<div class="checkbox">
									<div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> بعد از ختم شدن زمان فرم سوالات بسته می شود و نتیجه به شما نشان داده می شود.
								</div>
								<div class="checkbox">
									<div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> نتیجه شما براساس مقایسه جواب شما همراه جواب درست محاسبه می شود.
								</div>
								<form>
									<input type="checkbox" name="checkbox" value="check" id="agree" style="width:40px;margin-top:50px;margin-right:42%;"/>
									<label > باتمام موارد فوق موافقم</label>									
								</form>
								<a onclick="show_confirm()" class="btn btn-success" style="width:210px;margin-top:60px;margin-right:42%;margin-bottom:2.5%">شروع امتحان</a>
						</div>
                    </div>
						<div class="modal fade" id="confirmModal" role="dialog">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="modal-header">
									  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
									</div>
									<div class="modal-body">
									  <p>آیا مطمن هستید که می خواهید امتحان را شروع کنید.</p>
									</div>
									<div class="modal-footer">
									  <button type="button" class="btn btn-default" aria-hidden="true" data-dismiss="modal">نخیر</button>
									  <button type="button" class="btn btn-success" onclick="ok_hit()">بله</button>
									</div>
								</div>
							</div>
					  </div>
					  <div class="modal fade"  role="dialog" id="pleaseConfirmModle">
							<div class="modal-dialog">
								<div class="modal-content">
									<div class="modal-header">
									<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
									<h3 class="modal-title" style="color:red" > قابل توجه !</h3>
									</div>
									<div class="modal-body">
									  <p>لطفا قبل از شروع امتحان با تمام موارد موافقت نمایید</p>
									</div>
									<div class="modal-footer">
									  
									  
									</div>
								</div>
							</div>
					  </div>
				</div>
        </div>
    </div>								
</div>
<!-- jQuery -->
<script src="../vendors/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="../vendors/iCheck/icheck.min.js"></script>
<script src="../vendors/select2/dist/js/select2.full.min.js"></script>
<!-- Custom Theme Scripts -->
<script src="../build/js/custom.min.js"></script>
	<script>
		history.pushState(null, null, document.URL);
		window.addEventListener('popstate', function () {
		history.pushState(null, null, document.URL);
		});
		function show_confirm(){
			if(document.getElementById('agree').checked){
				$('#confirmModal').modal('show');
			}
			else{
				$('#pleaseConfirmModle').modal('show');
				setTimeout(function(){ $('#pleaseConfirmModle').modal('hide'); }, 3500);
			}
		
		}
		function ok_hit(){
			$('#confirmModal').modal('hide');
			window.location.href = 'startQuiz.php';
		}
	</script>
</body>
</html>