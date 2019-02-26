<?php
session_start();
require_once 'validator.php';
$pass = $emailID = $message = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $validObj = new validator();
    $emailID = $validObj ->sanitize($_POST['email']);
    $pass = $validObj ->sanitize($_POST['pass']);
    require ("config.php");
    $sql = "SELECT id FROM a1_users WHERE emailID = '" .$emailID ."' and hashpass='" . $pass."' ";
    $result = mysqli_query($dbConn, $sql);
    $row = mysqli_fetch_assoc($result);
    if(mysqli_num_rows($result) > 0) {
        $sql1 = "SELECT user_role FROM a1_users WHERE id = '" .$row['id']."'";
        $result1 = mysqli_query($dbConn, $sql1);
        $row1 = mysqli_fetch_assoc($result1);
        $sessionID = mysqli_real_escape_string($dbConn, session_id());
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['user_role'] = $row1['user_role'];
			if($row1['user_role']=="user")
			{	
                $queryIsLogin = "SELECT islogin FROM a1_users WHERE id = '" .$row['id']."'";
                $resIsLogin = mysqli_query($dbConn, $queryIsLogin);
                $rowIsLogin = mysqli_fetch_assoc($resIsLogin);
                if($rowIsLogin['islogin'] == 0){
                    header("Location: guide.php");
                }	
                else if($rowIsLogin['islogin'] == 1){
                    $queryQuizId = "SELECT quiz_id FROM a1_users_result WHERE user_id = '" .$row['id']."'";
                    $resQuizId = mysqli_query($dbConn, $queryQuizId);
                    $rowQuizId = mysqli_fetch_assoc($resQuizId);
                    $_SESSION['insert'] =2;
                    header("Location: resultUser.php?quizID=".$rowQuizId['quiz_id']."");
                }	
				
			}
			if($row1['user_role']=="admin"){
				$_SESSION['start'] = time(); // Taking now logged in time.
				// Ending a session in 100 minutes from the starting time.
				$_SESSION['expire'] = $_SESSION['start'] + (200 * 60);
				$result = mysqli_query($dbConn, $sql);
				header("Location: index.php");
			}
    } else {
        $message = "نام کاربری و یا رمز عبور شما اشتباه است !";
    }
} else if (isset ($_GET['logout'])) {
    if ($_GET['logout'] === "true") {
        unset($_SESSION['user_id']);
        $message = "با موفقیت خارج شدید !";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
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
    <link href="../build/css/custom.css" rel="stylesheet">
  </head>

  <body class="login">
    <div>
      <div class="login_wrapper">
          <section class="login_content">
			<img src="../build/images/logo.png" class="img-fluid" alt="Responsive image" style="width:330px;margin-left:90px"><br/><br/>
            <form id="login-form" method="post" action=<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>>
              <h1>فرم ورود</h1>
              <div>
                <input type="email" class="form-control" placeholder="نام کاربری" required="" autofocus="autofocus" name="email"/>
              </div>
              <div>
                <input type="password" class="form-control" placeholder="رمز ورود" name="pass" required="" />
              </div>
              <div>
				<button type="submit" class="btn btn-block my-4" style="background-color:#4DB6AC;color:white">ورود</button>
              </div>
              <div class="clearfix"></div>
            </form><br/>
			<h4 style="color:red"><?php echo $message; ?></h4>
          </section>
      </div>
    </div>
  </body>
</html>
