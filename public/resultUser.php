<?php
require_once('auth.php');
require_once('config.php');
//Expire the session if user is inactive for 30
//minutes or more.
$expireAfter = 120;
//Check to see if our "last action" session
//variable has been set.
if(isset($_SESSION['last_action'])){
    //Figure out how many seconds have passed
    //since the user was last active.
    $secondsInactive = time() - $_SESSION['last_action'];
    
    //Convert our minutes into seconds.
    $expireAfterSeconds = $expireAfter * 60;
    
    //Check to see if they have been inactive for too long.
    if($secondsInactive >= $expireAfterSeconds){
        //User has been inactive for too long.
        //Kill their session.
        session_unset();
        session_destroy();
		header('Location: login.php?logout=true');
    }    
}
$_SESSION['last_action'] = time();
	$user_id = $_SESSION['user_id'];
    $quiz_id = $_GET['quizID']; 
    $time=$_GET['time'];
    $takenNumber=0;
	$sql = "SELECT count(*) as score FROM `a1_user_answers` WHERE `user_answer`=`correct_answer` AND `quiz_id` = $quiz_id AND `user_id` = $user_id ";
	$result = mysqli_query($dbConn, $sql);
    $score = mysqli_fetch_object($result)->score;
    $takenNumber=($score*0.5);
	$sql1 = "SELECT u.name,e.name FROM a1_users as u,a1_exam as e WHERE u.exam_id=e.exam_id AND u.id = $user_id ";
	$result1 = mysqli_query($dbConn, $sql1);
	$row1=mysqli_fetch_row($result1);
	$sql2 = "INSERT INTO a1_users_result (user_id,score,subject,quiz_id) VALUES('" .$user_id . "','" . $score*0.5 . "','" .$row1[1] ."','".$quiz_id. "')";
	$query = "UPDATE a1_users SET islogin = '1' WHERE ID = '$user_id'";
	if($_SESSION['insert']==1){
	$result2 = mysqli_query($dbConn, $sql2);
	$result3 = mysqli_query($dbConn, $query);
	$_SESSION['insert'] = 1+1;
    }
    // date_default_timezone_set('Asia/Tehran');
    $now = new DateTime();

    // $formatter = new IntlDateFormatter(
    //                 "fa_IR@calendar=persian", 
    //                 IntlDateFormatter::FULL, 
    //                     IntlDateFormatter::FULL, 
    //                 'Asia/Kabul', 
    //                 IntlDateFormatter::TRADITIONAL, 
    //                 "yyyy/MM/dd");

    // It is now: 1396-12-14
    //echo 'It is now: ' . convert_to_number($formatter->format($now)) ."<br />"; 

    // It is now: ۱۳۹۶-۱۲-۱۴
    // echo 'It is now: ' . $formatter->format($now) ."<br />"; 
    // convert to number
    function convert_to_number($string) {
        $persian = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
        $arabic = ['٩', '٨', '٧', '٦', '٥', '٤', '٣', '٢', '١','٠'];
        $num = range(0, 9);
        $convertedPersianNums = str_replace($persian, $num, $string);
        $englishNumbersOnly = str_replace($arabic, $num, $convertedPersianNums);

        return $englishNumbersOnly;
    }
        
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
    html , body{
        width:100%;
    }
    img.center{
        display : block;
        margin : 0 auto;
    } 
    li{
        font-weight: normal;
    }
    .featureList, .featureList ul {
    margin-top: 0;
    list-style-type: none;
    }
    .featureList li:before {
    font-weight: bold;
    }
    .featureList li.tick:before {
    content: "\2713";
    color: #4DB6AC;
    }
    .featureList li.cross:before {
    content: "\2717";
    color: #4DB6AC;
    }
     @media print {
        html, body{
            height: 95vh;
            margin-top:20px;
            overflow: hidden;
        }
    }
    </style>
</head>
<!-- /header content -->
<body class="nav-md">
<div class="container body">
    <div class="main_container">
		<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:14px">
                <div class="x_panel" style="min-height:100vh;">
						<img src="../build/images/logo.png" class="img-fluid center" alt="Responsive image" style="width:200px;">		
                        <br>
                        <div style="text-align:center;font-size:medium">ادارۀ ملی احصائیه و معلومات</div>
                        <div style="text-align:center;font-size:medium">سیستم امتحانات الکترونیکی</div>
                        <br>					
						<h5>به راهنمایی های ذیل توجه نمایید :</h5>
                        <ul class="featureList">
                             <li class="tick"> نتیجه شما براساس مقایسه جواب شما همراه جواب درست محاسبه شده است . </li>
                             <li class="tick"> نمره کامیابی در مرحله تحریری ۲۵ نمره می باشد. </li>
                             <li class="tick"> مطابق ماده ۱۹ طرز العمل تعیینات از جمع متفاضیان که نمرات کامیابی را کسب نموده اند به ترتیب ۵ کاندید که دارای بلند ترین نمره هستند به مصاحبه دعوت خواهند شد.</li>
                        </ul>				
                        <p class="lead" style="font-weight: bold;color: #4DB6AC;text-align: center;">نتیجه امتحان </p>
                        <div class="col-xs-6 col-md-3 col-md-pull-2"></div>
                        <div class="col-md-6 col-sm-6 col-xs-12">
                            <table class="table table-bordered" style="color:#263238;text-align:center;">
                                <tbody>

                                            <tr>
                                                <th style="width:50%">نام و تخلص</th>
                                                <td><?php echo $row1[0]; ?></td>
                                            </tr>
											<tr>
                                                <th>بست</th>
                                                <td><?php echo $row1[1]; ?></td>
                                            </tr>
                                            <tr>
                                                <th>مدت مجموعی برای امتحان</th>
                                                <td>2:00:00 ساعت</td>
                                                
                                            </tr>
                                            <tr>
                                                <th>مدت سپری شده</th>
                                        <td><?php  echo $time;?> دقیقه </td>
                                            </tr>
                                            <tr>
                                                <th>تعداد مجموعی سوالات</th>
                                                <td>100</td>
                                            </tr>
                                           
                                            <tr>
                                                <th>تعداد جوابات درست</th>
                                                <td><?php echo $score; ?></td>
                                            </tr>
                                            <tr>
                                                <th>نمره هر سوال</th>
                                                <td><?php echo 0.5; ?></td>
                                            </tr>
                                              <tr>
                                                <th> مجموع نمره</th>
                                                <td><?php echo 50; ?></td>
                                            </tr> 
                                            <tr>
                                                <th> مجموع نمره اخذ شده</th>
                                                <td><?php  echo $takenNumber;?></td>
                                            </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="row">
                            <div class="col-md-12 col-sm-12 col-xs-12" style="text-align:center"><br><br>
                                <p>
                                            اینجانب ...........................فرزند............................در امتحان تحریری بست فوق الذکر به تاریخ <?php echo $formatter->format($now)?> اشتراک نموده ام به نمره ای که در نتیجه پاسخ به سوالات چند گزینه ای کسب نموده ام قناعت دارم.
                                </p><br><br>
                                <p>
                                با احترام<br>
                                امضای کاندید
                                </p>
                            </div>
                        </div>
						<div class="row no-print hidden-print" style="text-align: center;">
                             <br/><button class="btn btn-success" onclick="window.print();"><i
                                            class="fa fa-print"></i> چاپ
                             </button>
                        </div>
                        <div>
                </div>
                <a onclick ="clearSession()" href="logout.php" class = "no-print hidden-print" style="bottom: 0px;position: fixed;">
                        <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
                 </a>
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
        function clearSession(){
             sessionStorage.clear();
             localStorage.clear();
        } 
</script>