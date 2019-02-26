<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');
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
	<style>
	.dropdown{
		width:210px; 
		display:inline-block;
	}
	</style>
</head>
<!-- /header content -->
<body class="nav-md">
<div class="container body">
    <div class="main_container">
        <?php require("header.php");?>
		<!-- page content -->
		<div class="right_col" role="main" style="height:72%">
		<a href="register.php" class="btn" style="background-color:#4DB6AC;color:white;width:200px;margin:20px 20px 20px">اضافه کردن کاربر</a>
			<a href="print.php" class="btn" style="background-color:#4DB6AC;color:white;width:200px;margin:20px 20px 20px">پرینت لیست کاربران</a>
			<div class="row"> 
				<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:medium">
					<div class="x_panel">
						<div class="x_title">
							<h2>لیست امتحان دهندگان
								<small>لیست از اشخاص که برای بست های موجود امتحان می دهند.</small>
							</h2>                  
							<div class="clearfix"></div>
						</div>
                    <div class="x_content">
                        <br>
						<form role="form" class="form-horizontal no-print hidden-print" id="register-form" method="get" action=<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?> accept-charset="utf-8">
								<select id="department" name="department" class="form-control dropdown"  required>
									<option value="">معاونیت را انتخاب کنید</option>
									<?php 
											$sql = "SELECT * FROM a1_departments ORDER BY department_id";
											$result = mysqli_query($dbConn, $sql) or die ('مشکل در ارتباط با ادمین در تماس شوید.' .mysqli_errno($dbConn));										
											while ($row = mysqli_fetch_array($result)) {
													echo '<option value="' .$row['department_id'] .'">'.$row['name'].'</option>';
												}
											echo '<option value="0">معاونیتی وجود ندارد</option>';
									?>
								</select> 
								<select id="deputy" name="deputy" class="form-control dropdown" disabled="disabled" required>
									<option value="">ریاست را انتخاب کنید</option>
								</select>  
								<button type="submit" class="btn " style="background-color:#4DB6AC;color:white;width:120px;">فیلتر</button>
						</form><br>
						<div  class="col-md-6 col-xs-12" >
                        <ul class="list-group">
							<?php 
								$deputy = '';
								$department = '';
										if (isset($_GET['deputy']) || isset($_GET['department']) ) {
											$deputy = $_GET['deputy'];
											$department = $_GET['department'];
											if( $_GET['deputy'] == 0 && $_GET['department'] == 0){
												$sql = "SELECT * FROM a1_subjects WHERE department_id = 0 && deputy_id = 0 ORDER BY subject_id";
											}
											else if($_GET['deputy'] == 0 && $_GET['department'] != 0){
												$sql = "SELECT * FROM a1_subjects WHERE department_id=$department ORDER BY subject_id";
											}
											else if($_GET['deputy'] != 0 && $_GET['department'] != 0){
												$sql = "SELECT * FROM a1_subjects WHERE department_id=$department && deputy_id=$deputy ORDER BY subject_id";
											}
											else{
												$sql = "SELECT * FROM a1_subjects WHERE deputy_id=$deputy ORDER BY subject_id";
											}
											$result = mysqli_query($dbConn, $sql) or die ('مشکل در ارتباط لطفا با مدیریت اداره به تماس شوید' .mysqli_errno($dbConn));
												if(mysqli_num_rows($result) > 0 ){
													while ($row = mysqli_fetch_array($result)) {
														echo '<li class="list-group-item"><a style="display:block" id="'.$row['subject'].'" href="filterUsers.php?id='.$row['subject_id'].'"'.'>'.$row['subject'] .'</a></li>';				
													}
												}
												else
												{
													// records now found 
													echo 'بست موجود نمی باشد.';
												}
											mysqli_close($dbConn);
										}
										else{
											echo 'برای مشاهده بست ها ابتدا معاونیت و ریاست آن را انتخاب نمایید.';	
										}  	
							?>
						</ul>
						<div>
                    </div>
                </div>
            </div>
			</div>
			<br/>
		</div>
		<!-- /page content -->	
    </div>
</div><?php require("footer.php");?>
<!-- jQuery -->
<script src="../vendors/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Custom Theme Scripts -->
<script src="../build/js/custom.min.js"></script>
<script>
	$(document).ready(function() {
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
});
</script>
</body>
</html>
