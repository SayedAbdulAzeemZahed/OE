<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');

$subject = $department = $deputy = $gender = $errorMsg = '';
$name = $pass = $emailID = $cpass = $oldPass = $message = '';
$nameErr = $emailErr = $passErr = $cpassErr = $oldPassErr = '';
$error = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") { 
	$validObj = new validator();
	$id = $_SESSION['user_id'];
     //validate name
    $name = $validObj -> sanitize((isset($_POST["name"])) ? $_POST["name"] : " ");
    if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
        $nameErr = "تنها حروف اچازه است";
        $error = 1;
    }
    
    //validate email ID
    $emailID = $validObj ->sanitize((isset($_POST["email"])) ? $_POST["email"] : "");
    if (!filter_var($emailID,FILTER_VALIDATE_EMAIL)) {
        $emailErr = "ایمیل آدرس اشتباه است";
        $error = 1;
    }
	$sql="SELECT hashpass FROM a1_users WHERE ID = $id";
	$result = mysqli_query($dbConn, $sql);
	$row=mysqli_fetch_assoc($result);
	$oldPass=$_POST['old_pass'];
	if($oldPass != $row['hashpass']){
		$oldPassErr="رمز عبور شما اشتباه است";
		$error = 1;
	}
	if(isset($_POST['pass']) && $_POST['pass'] != ''){
		//validate password
		$pass = $validObj ->sanitize((isset($_POST["pass"])) ? $_POST["pass"] : "");
		if (strlen($pass) < 7) {
			$passErr = "رمز عبور نباید از شش حرف کمتر باشد";
			$error = 1;
		}
    
		//validate confirm password
		$cpass = $validObj ->sanitize((isset($_POST["cpass"])) ? $_POST["cpass"] : "");
		if (strcmp($pass,$cpass) !== 0) {
			$cpassErr = "رمز عبور و تایید رمز عبور مشابه به هم نیستند";
			$error = 1;
		}
	}
    if ($error == 0) {
		if ($_POST['pass']!= "")
		{
			$query = "UPDATE a1_users SET name = '$name', emailID = '$emailID', hashpass = '$pass' WHERE ID = '$id' ";
		}else{
			$query = "UPDATE a1_users SET name = '$name', emailID = '$emailID' WHERE ID = '$id'";
		}
		$result = mysqli_query($dbConn, $query);
        if($result) {
            $message="پروفایل موفقانه تغییر یافت";
        } else if(mysqli_errno($dbConn) == 1062) {
           $message = "تغییر موفقانه صورت نگرفت" .$emailID . " قبلا به سیستم راجستر شده است  ";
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
                        <h2>تغییر پروفایل
                            <small>مدیر می تواند به کمک این بخش پروفایل خود را تغییر دهد.</small>
                        </h2>          
            </div>
			<div class="row"> 
				<div class="col-md-12 col-sm-12 col-xs-12">
					<br/>
					<div class="x_panel">
						<div class="col-md-6 col-sm-12 col-xs-12 col-sm-offset-3">
							<div class="panel panel-default" >
								<div class="panel-heading">
									<h2 class="panel-title text-center">تغییر پروفایل</h2>
								</div>
								<div class="panel-body">
									<form role="form" class="form-horizontal" id="updateProfileForm" accept-charset="utf-8" method="post" action=<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>>
										<div class="col-sm-12">
											<label for="name">نام و تخلص</label>
											<input type="text" id="name" name="name" class="form-control" autofocus="autofocus" placeholder="نام وتخلص خود را وارد کنید" required="required"/>
											<span class="text-error" style="color:red"><small><?php echo $nameErr ?></small></span><br />
										</div>
										<div class="col-sm-12">
										<label for="email">ایمیل آدرس</label>
											<input type="text" id="email" name="email" class="form-control" placeholder="ایمیل آدرس خود را وارد نمایید" required="required" />
											<span class="text-error" style="color:red"><small><?php echo $emailErr ?></small></span><br />
										</div>
										<div class="col-sm-12">
										<label for="old_pass">رمز عبور قدیمی</label>
											<input type="password" name="old_pass" class="form-control" placeholder="رمز عبور قدیمی خود را وارد نمایید" required="required" />
											<span class="text-error" style="color:red"><small><?php echo $oldPassErr ?></small></span><br />
										</div>
										<div class="col-sm-12">
										<label for="pass">رمز عبور جدید</label>
											<input type="password" name="pass" class="form-control" placeholder="رمز عبور جدید خود را وارد نمایید"/>
											<span class="text-error" style="color:red"><small><?php echo $passErr ?></small></span><br />
										</div>
										<div class="col-sm-12">
											<label for="cpass">تایید رمز عبور جدید</label>
											<input type="password" name="cpass" class="form-control" placeholder="رمز عبور جدید خود را تایید نمایید" />
											<span class="text-error" style="color:red"><small><?php echo $cpassErr ?></small></span><br />
										</div>
										<div class="form-group">
											<button type="submit" class="btn pull-left" style="background-color:#4DB6AC;color:white">تغییر</button>
											<a  class="btn btn-primary pull-left" style="color:white" href="index.php">انصراف</a>
										</div>
									</form>
									<div class="text-error text-center" style="color:red;font-size:medium">
									<?php echo isset($errorMsg)?$errorMsg: ''; ?>
									</div>
								</div>
							</div>
					</div>
					<div class="clearfix"></div>
					<div class="text-error text-center" style="color:red"><h5><?php echo $message?></h5></div>	
						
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
			var user_id = <?php echo $_SESSION['user_id'];?>;
			GetUserDetails(user_id);
		});
		function GetUserDetails(id) {
			// Add User ID to the hidden field for furture usage
			$("#hidden_user_id").val(id);
			$.post("readDetails.php", {
					id: id,
					table: 'a1_users',
					column:'ID'
				},
				function (data, status) {
					// PARSE json data
					var user = JSON.parse(data);
					console.log(user);
					$("#name").val(user.name);
					$("#email").val(user.emailID);
				}
			);
		}
</script>
</body>
</html>
