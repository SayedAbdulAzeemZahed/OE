<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');

$subject = $department = $deputy = $gender = $errorMsg = '';
$name = $pass = $emailID = $message = '';
$nameErr = $emailErr = '';
$error = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $validObj = new validator();
	if (isset($_POST['subject'])) {
        $subject = $_POST['subject'];
    }
	else{
            $errorMsg = "یک بست را انتخاب نمایید" ;
            $error = 1 ;
    } 
	
	if (isset($_POST['department'])) {
        $department = $_POST['department'];
    }
	else{
            $errorMsg = "یک معاونیت را انتخاب کنید" ;
            $error = 1 ;
    } 
	
    if (isset($_POST['deputy'])) {
        $deputy = $_POST['deputy'];
    }
	else{
            $errorMsg = "یک ریاست را انتخاب کنید" ;
            $error = 1 ;
    }
	if (isset($_POST['gender'])) {
        $gender = $_POST['gender'];
    }
	else{
            $errorMsg = "جنسیت را انتخاب کنید" ;
            $error = 1 ;
    } 
	if (isset($_POST['exam']) && $_POST['exam'] != 0) {
        $exam = $_POST['exam'];
    }
	else{
            $errorMsg = "امتحان را انتخاب کنید" ;
            $error = 1 ;
    } 
    //validate name
    $name = $validObj -> sanitize((isset($_POST["name"])) ? $_POST["name"] : " ");
   
    //validate email ID
    $emailID = $validObj ->sanitize((isset($_POST["email"])) ? $_POST["email"] : "");
    if (!filter_var($emailID,FILTER_VALIDATE_EMAIL)) {
        $emailErr = "ایمیل آدرس اشتباه است";
        $error = 1;
    }
	
    function randomPassword() {
		$alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
		$pass = array(); //remember to declare $pass as an array
		$alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
		for ($i = 0; $i < 8; $i++) {
			$n = rand(0, $alphaLength);
			$pass[] = $alphabet[$n];
		}
		return implode($pass); //turn the array into a string
	}
    $pass = randomPassword();
	
    if ($error == 0) {
        $hashpass = $pass;
        $sql = "INSERT INTO a1_users (name,emailID,hashpass,gender,subject_id,department_id,deputy_id,exam_id) VALUES('" .$name . "','" .$emailID . "','" .$hashpass ."','" .$gender ."','".$subject. "' ,'".$department."', '".$deputy."', '".$exam."')";
        $result = mysqli_query($dbConn, $sql);
        if($result) {
			$query_last_id="SELECT MAX(ID) as ID FROM a1_users";
			$result_last_id = mysqli_query($dbConn, $query_last_id);
			$row_last_id = mysqli_fetch_assoc($result_last_id);
			$last_id=$row_last_id['ID'] ;
			$query_last_id2 = "UPDATE a1_users SET hashpass = CONCAT(hashpass,'$last_id') WHERE ID = $last_id ";
			$result_last_id2 = mysqli_query($dbConn, $query_last_id2);
			unset($_POST['name'],$_POST['email']);
			$message="کاربر موفقانه به سیستم اضافه شد.";

        } else if(mysqli_errno($dbConn) == 1062) {
            $message = "ثبت نام موفقانه صورت نگرفت" .$emailID . " قبلا به سیستم راجستر شده است  ";
        } else {
            $message = "ثبت نام موفقانه نبود لطفا با مدیر به تماس شوید." .  mysqli_error($dbConn) ."<br /> شماره اشتباه: " .  mysqli_errno($dbConn);
        }
    }
			
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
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
    <!-- Custom Theme Style -->
    <link href="../build/css/custom.min.css" rel="stylesheet">
</head>
<!-- /header content -->
<body class="nav-md">
<div class="container body">
    <div class="main_container">
        <?php require("header.php");?>
		<!-- page content -->
		<div class="right_col" role="main">
			<div class="x_title">
                        <h2>اضافه کردن کاربر
                            <small>شما می توانید به کمک این بخش درخواست دهنده را اضافه نمایید. </small>
                        </h2>          
            </div>
			<div class="row"> 
				<div class="col-md-12 col-sm-12 col-xs-12">
					<br/>
					<div class="x_panel">
						<div class="col-md-6 col-sm-12 col-xs-12 col-sm-offset-3">
							<div class="panel panel-default" >
								<div class="panel-heading">
									<h2 class="panel-title text-center">اضافه کردن کاربر</h2>
								</div>
								<div class="panel-body text-center">
									<form role="form" class="form-horizontal" id="register-form" method="post" action=<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?> accept-charset="utf-8">
										<div class="col-sm-12">
											<input type="text" name="name" class="form-control" autofocus="autofocus" required="required" <?php if (isset($_POST["name"])) { echo 'value="' .$name. '"'; } else {echo "placeholder='نام و تخلص'"; }?>/>
											<span class="text-error" style="color:red"><small><?php echo $nameErr ?></small></span><br />
										</div>
										<div class="col-sm-12">
											<input type="text" name="email" class="form-control" required="required" <?php if (isset($_POST["email"])) { echo 'value="' .$emailID. '"'; } else {echo "placeholder='ایمیل آدرس'"; }?>/>
											<span class="text-error" style="color:red"><small><?php echo $emailErr ?></small></span><br />
										</div>
										<div class="row" style="margin-right:10px;">
										<div style="width:70%">
											<select id="gender" name="gender" class="form-control" required>
												<option value="">جنسیت را انتخاب کنید</option>
												<option value="F">زن</option>
												<option value="M">مرد</option>
											</select><br>
											<select id="exam" name="exam" class="form-control"  required>
													<option value="">امتحان را انتخاب کنید</option>
													<?php 
														$sql = "SELECT * FROM a1_exam WHERE DATE(exam_date) >= DATE(NOW()) ORDER BY exam_id";
														$result = mysqli_query($dbConn, $sql) or die ('مشکل در ارتباط با ادمین در تماس شوید.' .mysqli_errno($dbConn));										
														if(mysqli_num_rows($result) > 0){
															while ($row = mysqli_fetch_array($result)) {
																echo '<option value="' .$row['exam_id'] .'">'.$row['name'].'</option>';
															}
														}
														else
														echo '<option value="0">امتحان وجود ندارد</option>';
													?>
											</select><br>
											<select id="department" name="department" class="form-control"  required>
													<option value="">معاونیت را انتخاب کنید</option>
													<?php 
														$sql = "SELECT * FROM a1_departments ORDER BY department_id";
														$result = mysqli_query($dbConn, $sql) or die ('مشکل در ارتباط با ادمین در تماس شوید.' .mysqli_errno($dbConn));										
														while ($row = mysqli_fetch_array($result)) {
															echo '<option value="' .$row['department_id'] .'">'.$row['name'].'</option>';
														}
														echo '<option value="0">معاونیتی وجود ندارد</option>'
													?>
											</select><br>
											<select id="deputy" name="deputy" class="form-control" disabled="disabled" required>
													<option value="">ریاست را انتخاب کنید</option>
											</select><br>
											<select id="sub" name="subject" class="form-control" disabled="disabled" required>
													<option value="">بست را انتخاب کنید</option>
											</select> 
										</div>
										</div><br/>
										<div class="form-group">
												<a  class="btn btn-primary" style="color:white" href="users.php">انصراف</a>
												<button type="submit" class="btn" style="background-color:#4DB6AC;color:white">اضافه کردن</button>
										</div><br>
									</form>
									<div class="text-error text-center" style="color:red;font-size:medium">
									<?php echo isset($errorMsg)?$errorMsg: ''; ?>
									</div>
								</div>
							</div>
					</div>
					<div class="clearfix"></div>
					<div class="text-center" style="color:red"><h5><?php echo $message?></h5></div>	
						
				</div>
			</div>
		</div>
		<!-- /page content -->
	</div>  <?php require("footer.php");?>	
    </div>

<!-- jQuery -->
<script src="../vendors/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Custom Theme Scripts -->
<script src="../build/js/custom.min.js"></script>
<script>     
        $(document).ready(function(){
			 //Change in department dropdown list will trigger this function and
			  //generate dropdown options for deputy dropdown
			  $(document).on('change','#department', function() {
				var department_id = $(this).val();
				if(department_id != "") {
				  $.ajax({
					url:"get_data.php",
					type:'POST',
					data:{department_id:department_id},
					success:function(response) {
					  //var resp = $.trim(response);
					  if(response != '') {
						  console.log(response);
						$("#deputy").removeAttr('disabled','disabled').html(response);
						$("#subject").attr('disabled','disabled').html("<option value=''>یک بست را انتخاب کنید</option>");
					  } else {
						$("#deputy").attr('disabled','disabled').html("<option value=''>یک معاونیت را انتخاب کنید</option>");
						$("#subject").attr('disabled','disabled').html("<option value=''>یک بست را انتخاب کنید</option>");
					  }
					}
				  });
				} else {
				  $("#deputy").attr('disabled','disabled').html("<option value=''>یک معاونیت را انتخاب کنید</option>");
				  $("#subject").attr('disabled','disabled').html("<option value=''>یک بست را انتخاب کنید</option>");
				}
			  });
			  //Change in deputy dropdown list will trigger this function and
			  //generate dropdown options for state dropdown
			  $(document).on('change','#deputy', function() {
				var deputy_id = $(this).val();
				var department_id = $('#department').val();
				if(deputy_id != "") {
				  $.ajax({
					url:"get_data.php",
					type:'POST',
					data:{
						deputy_id:deputy_id,
						department_id:department_id
					},
					success:function(response) {
					  //var resp = $.trim(response);
					  if(response != '') {
						$("#sub").removeAttr('disabled','disabled').html(response);
					  }
					  else $("#subject").attr('disabled','disabled').html("<option value=''>یک بست را انتخاب کنید</option>");
					}
				  });
				} else {
				 $("#subject").attr('disabled','disabled').html("<option value=''>یک بست را انتخاب کنید</option>");
				}
			  });
			 
    });
</script>
</body>
</html>
