<?php
require_once('auth.php');
require_once('config.php');
	$user_id = $_SESSION['user_id'];
	$query= "select islogin from a1_users where id ='".$user_id."'";
	$resultq1 = mysqli_query($dbConn, $query);
	$rowq1 = mysqli_fetch_assoc($resultq1);
	if($rowq1['islogin'] == 1){
		header("location: logout.php");
		exit();
	}
	$sql1= "select subject_id from a1_users where id ='".$user_id."'";
	$result1 = mysqli_query($dbConn, $sql1);
	$row1 = mysqli_fetch_assoc($result1);
    $limit = 8;
    $sql = "SELECT a.question as question, a.question_id, a.opt1 as opt1, a.opt2 as opt2, a.opt3 as opt3, a.opt4 as opt4, a.correct_answer"
            . " FROM a1_question_bank a WHERE a.subject_id = '" .$row1['subject_id'] . "' ORDER BY rand() LIMIT " .$limit;  
    $result = mysqli_query($dbConn, $sql);
	$limit1 = 2;
	$sql2= "select * from a1_descriptive_question_bank where subject_id ='".$row1['subject_id']."' ORDER BY rand() LIMIT " .$limit1;
	$result2 = mysqli_query($dbConn, $sql2);
	$_SESSION['insert'] = 1;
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
    <link rel="icon" href="../build/images/logo.png" type="image/ico"/>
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
</head>
<!-- /header content -->
<body class="nav-md">
			<script type="text/javascript">
            var count = 60*1; // number of seconds for timer
            var redirect = "resultUser.php";
            function countDown(){
                var timer = document.getElementById("timer");
                if(count > 0){
                    count--;
                    var hour = Math.floor(count/(60*60));
                    var min = Math.floor((count/60)-(hour*60));
                    var sec = Math.floor(count - (hour*60*60) - (min*60));
                    if (min < 10) min = '0' + min;
                    if (sec < 10) sec = '0' +sec;
                    timer.innerHTML = sec+" : "+min; 
                    setTimeout("countDown()", 1000);
                }else{
                    qID = quiz_id;
                    delete quiz_id;
                    window.location.href = redirect+"?quizID="+qID;
                }
            }
        </script>
<div class="container body">
    <div class="main_container">
		<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:medium">
                <div class="x_panel">
                    <div class="x_title" style="margin-right:10px">
						<img src="../build/images/logo.png" class="img-fluid pull-left" alt="Responsive image" style="width:200px;">
						<h1>سوالات امتحان</h1><br/>							
						<div style="margin-right:50px">
						<h4>به راهنمایی های ذیل توجه نمایید :</h4>
                            <div class="checkbox">
                                <div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> مجموع سوالات ده سوال می باشد.
							</div>
							<div class="checkbox">
                                <div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> هر سوال دارای ۵ نمره می باشد.
                            </div>
							<div class="checkbox">
                                <div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> برای حل سوالات ۶۰ دقیقه زمان دارید.
                            </div>
							<div class="checkbox">
                                <div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> پیش از تمام شدن زمان فرم را ارسال نمایید.
                            </div>
							<div class="checkbox">
                                <div class="icheckbox_flat-green checked" style="position: relative;"><ins class="iCheck-helper" style="position: absolute; top: 0%; left: 0%; display: block; width: 100%; height: 100%; margin: 0px; padding: 0px; background: rgb(255, 255, 255); border: 0px; opacity: 0;"></ins></div> بعد از ختم شدن زمان فرم سوالات بسته می شود و نتیجه به شما نشان داده می شود.
                            </div>
							
						</div>
                    </div>
                    <div class="x_content">		
						<h3 class="pull-right" style="color:#4DB6AC;font-size:large;margin-right:20px">
								سوالات چهار جوابه:<span>
							</span>
						</h3>					
						<h3 class="pull-left" style="color:#4DB6AC;font-size:large">
								زمان باقی مانده - <span id="timer">
									<script type="text/javascript">
										countDown();
									</script>
							</span>
						</h3>
                        <br/><br/><br/>
                        <form class="form-horizontal form-label-left">              
							<?php
							if (mysqli_num_rows($result) > 0 ) {
								$number=1;
							while ($row = mysqli_fetch_array($result)){
                            echo '<div class="form-group" style="color:black;margin-right:30px;">
                                <label control-label">'.$number."- ".$row['question'].'  
                                </label><br/><br/>
                                <input type="radio" value="'.$row['opt1'].'" name="'.$number.'"> '."  ".$row['opt1'].'<br/><br/>
                                <input type="radio" value="'.$row['opt2'].'" name="'.$number.'"> '."  ".$row['opt2'].'<br/><br/>
                                <input type="radio" value="'.$row['opt3'].'" name="'.$number.'"> '."  ".$row['opt3'].'<br/><br/>
                                <input type="radio" value="'.$row['opt4'].'" name="'.$number.'"> '."  ".$row['opt4'].'<br/><br/>
								<input type="hidden" id="question_id'.$number.'" value="'.$row['question_id'].'">
								<input type="hidden" id="correct_answer'.$number.'" value="'.$row['correct_answer'].'">
								<input type="hidden" id="user_id" value="'.$_SESSION['user_id'].'">
								<input type="hidden" id="id'.$number.'">
							</div>';
							$number++;
							}
							}
							?>
							<label class="pull-right" style="color:#4DB6AC;font-size:large;margin-right:20px">
								سوالات تشریحی:<span>
							</span>
							</label><br/><br/>
							<?php
							if (mysqli_num_rows($result2) > 0 ) {
								$number=1;
								while ($row = mysqli_fetch_array($result2)){
									echo '<div class="form-group" style="color:black;margin-right:20px;">
										<label control-label">'.$number."- ".$row['question'].'  
										</label><br/><br/>
										<div class="col-md-9 col-sm-9 col-xs-12">
											<textarea class="form-control" rows="5" id="uanswer'.$number.'" placeholder="جواب خود را وارد کنید"></textarea>
										</div>
										<input type="hidden" id="qid'.$number.'" value="'.$row['question_id'].'">
										<input type="hidden" id="uid'.$number.'" value="'.$_SESSION['user_id'].'">
										<input type="hidden" id="canswer'.$number.'" value="'.$row['answer'].'">
										<input type="hidden" id="idDes'.$number.'">
									</div>';
									$number++;
								}
							}
							?>
                            <div class="ln_solid"></div>
                            <div class="form-group">
                                <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                                    <a href="resultUser.php" onclick="location.href=this.href+'?quizID='+quiz_id;return false;" class="btn btn-success" style="width:210px;">ارسال</a>
                                </div>
                            </div>

                        </form>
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
<script type="text/javascript">
		history.pushState(null, null, document.URL);
		window.addEventListener('popstate', function () {
		history.pushState(null, null, document.URL);
		});
		function disableF5(e) { if ((e.which || e.keyCode) == 116 || (e.which || e.keyCode) == 82) e.preventDefault(); };
        $(document).ready(function(){
			$(document).on("keydown", disableF5);
            quiz_id = Date.now();
			console.log(quiz_id);
			$('input[type="radio"]').click(function(){
				var user_answer = $(this).val();
				var name = this.name;
				var id = $('#id'+name).val();
				var question_id = $('#question_id'+name).val();
				var user_id = $('#user_id').val();
				var correct_answer = $('#correct_answer'+name).val();
				if(user_answer != ''){
					$.ajax({
						url: 'saveChoice.php',
						type: 'POST',
						data: 
						{
							id : id,
							question_id : question_id,
							user_id : user_id,
							user_answer : user_answer,
							correct_answer : correct_answer,
							quiz_id : quiz_id
						},
						success:function(data){
							if(data != '')
							{
								$('#id'+name).val(data)
							}
						}
					});
				}
				
			});
			function autoSave(){
				var id1 = $('#idDes1').val();
				var question_id1 = $('#qid1').val();
				var user_id1 = $('#uid1').val();
				var user_answer1 = $('#uanswer1').val();
				var correct_answer1 = $('#canswer1').val();
				var id2 = $('#idDes2').val();
				var question_id2 = $('#qid2').val();
				var user_id2 = $('#uid2').val();
				var user_answer2 = $('#uanswer2').val();
				var correct_answer2 = $('#canswer2').val();
				if(user_answer1 != ''){
					$.ajax({
						url: 'saveDes.php',
						type: 'POST',
						data: 
						{
							id : id1,
							question_id : question_id1,
							user_id : user_id1,
							user_answer : user_answer1,
							correct_answer : correct_answer1,
							quiz_id : quiz_id
						},
						success:function(data){
							if(data != '')
							{
								$('#idDes1').val(data)
							}
						}
					});
				}
				if(user_answer2 != ''){
					console.log(user_answer2);
					$.ajax({
						url: 'saveDes.php',
						type: 'POST',
						data: 
						{
							id :id2,
							question_id : question_id2,
							user_id : user_id2,
							user_answer : user_answer2,
							correct_answer : correct_answer2,
							quiz_id : quiz_id
						},
						success:function(data){
							if(data != '')
							{
								$('#idDes2').val(data)
							}
						}
					});
				}
			}
		setInterval(function(){
				autoSave();
		},10000);
     });		
</script>
</body>
</html>