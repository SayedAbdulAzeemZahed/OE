<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');
$subject = $department = $deputy = $errorMsg = '';
$error = 0 ;
if ($_SERVER["REQUEST_METHOD"] == "GET") {  
    $validObj = new validator();
	if (isset($_GET['subject'])) {
        $subject = $_GET['subject'];
    }
	else{
            $errorMsg = "یک بست را انتخاب نمایید" ;
            $error = 1 ;
    } 
	
	if (isset($_GET['department'])) {
        $department = $_GET['department'];
    }
	else{
            $errorMsg = "یک معاونیت را انتخاب کنید" ;
            $error = 1 ;
    } 
	
    if (isset($_GET['deputy'])) {
        $deputy = $_GET['deputy'];
    }
	else{
            $errorMsg = "یک ریاست را انتخاب کنید" ;
            $error = 1 ;
    }  
	if (isset($_GET['exam_id'])) {
        $exam_id = $_GET['exam_id'];
    }
	else{
            $errorMsg = "یک امتحان را انتخاب کنید" ;
            $error = 1 ;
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
	<style>
	.dropdown{
		width:210px; 
		display:inline-block;
	}
	.search {
            border: 2px solid #2e6da4;
            border-radius: 6px 6px 6px 6px;
            font-size: 16px;
            height: 39px;
            line-height: 30px;
            outline: medium none;
            padding: 8px 12px;
            width: 400px;
    }
	@page {
			size: A4;
			margin-bottom: 3.6cm;
	}
	@media print{
		@page {
			margin : 0;
	}
	}
	</style>
</head>
<!-- /header content -->
<body class="nav-md">
<div class="container body">
    <div class="main_container">
        <?php require("header.php");?>
		<!-- page content -->
		<div class="right_col" role="main">
			<div class="row"> 
				<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:medium">
					<div class="x_panel">
						<div class="x_title">
							<h2>لیست امتحان دهندگان
								<small>برای مشاهده امتحان دهندگان هر بست ابتدا معاونیت , ریاست و بست آن را انتخاب کنید.</small>
							</h2>                  
							<div class="clearfix"></div>
						</div>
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
												<select id="sub" name="subject" class="form-control dropdown" disabled="disabled" required>
													<option value="">بست را انتخاب کنید</option>
												</select> 
												<br><br>
												<input type="text" id="search" placeholder="نام امتحان را وارد کنید" class="search" required/>
												<input type="hidden" id="exam_id" name="exam_id"/>
												<button type="submit" class="btn " style="background-color:#4DB6AC;color:white">فیلتر</button>
												<button class="btn btn-warning" onclick="window.print();"><i class="fa fa-print"></i> چاپ</button>	
												<a  class="btn btn-primary " style="color:white" href="users.php">انصراف</a>
												<span id="display" ></span>
												
							</form>
						<div class="x_content">
							<?php
								if($department != '' && $subject != '' && $deputy !='' && $exam_id != ''){
									$sql = "SELECT u.name,u.ID as id,u.emailID,u.hashpass,s.subject FROM a1_users as u JOIN a1_subjects as s ON u.subject_id = s.subject_id where u.user_role != 'admin' && u.subject_id = $subject && u.deputy_id=$deputy && u.department_id =$department && u.exam_id=$exam_id ORDER BY id";
									$res_data = mysqli_query($dbConn,$sql);
									$data ='<br><div class="table-responsive">
									<table class="table table-striped jambo_table table-bordered">
									';
									// if query results contains rows then featch those rows
									if(mysqli_num_rows($res_data) > 0 )
									{
										while($row = mysqli_fetch_assoc($res_data))
										{	
											$data .= '
											<tr class="headings">
												<th class="column-title">نام و تخلص</th>
												<th class="column-title">ایمیل آدرس</th>                                 
												<th class="column-title">پسورد</th>                                 
												<th class="column-title">بست</th>                                 																																								
											</tr>
											<tr style="height:70px;">
													<td style="padding-top:20px">'.$row['name'].'</td>
													<td style="padding-top:20px">'.$row['emailID'].'</td>
													<td style="padding-top:20px">'.$row['hashpass'].'</td>
													<td style="padding-top:20px">'.$row['subject'].'</td>
											</tr> ';
										}
									}
									else
									{
										// records now found 
										$data .= '<tr><td colspan="7">امتحان دهنده ای موجود نمی باشد.</td></tr>';
									}
									$data .= '</table></div>';
									echo $data;
									mysqli_close($dbConn);
								}
								?>	
						</div>
                </div>
                </div>
            </div>
			<br/>
		</div>
		<?php require("footer.php");?>
		<!-- /page content -->
    </div>
</div>
<!-- jQuery -->
<script src="../vendors/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Custom Theme Scripts -->
<script src="../build/js/custom.min.js"></script>
<script type="text/javascript" src="scripts.js"></script>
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
