<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');
$exam_id=$submit_id='';
if(isset($_GET['id'])){
	$submit_id = $_GET['id'];
}
$subject = $deputy = $department = $gender = $exam = $errorMsg = '';
$name  = $emailID  = $message = '';
$nameErr = $emailErr = '';
$error = 0;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $validObj = new validator();
	if (isset($_POST['subject'])) {
		$department = $_POST['department'];
        $deputy = $_POST['deputy'];
        $subject = $_POST['subject'];
        $gender = $_POST['gender'];
        $exam = $_POST['exam'];
        if ($subject === '0') {
            $errorMsg = "یک بست را انتخاب نمایید.";
            $error = 1;
        } 
    }
    
    //validate name
    $name = $validObj -> sanitize((isset($_POST["update_full_name"])) ? $_POST["update_full_name"] : " ");
    
    //validate email ID
    $emailID = $validObj ->sanitize((isset($_POST["update_email_address"])) ? $_POST["update_email_address"] : "");
    if (!filter_var($emailID,FILTER_VALIDATE_EMAIL)) {
        $emailErr = "ایمیل آدرس اشتباه است";
        $error = 1;
    } 
    if ($error == 0) {
		   // get values
		$id = $_POST['id'];
		if ($_POST['update_full_name']!== "")
		{
			$query = "UPDATE a1_users SET name = '$name', emailID = '$emailID', subject_id = '$subject', deputy_id = $deputy, department_id = $department, gender = '$gender', exam_id = $exam WHERE ID = '$id'";
			if($result = mysqli_query($dbConn, $query)) {
				echo "تغییر موفقانه صورت گرفت";
			} else if (mysqli_errno($dbConn) == 1062){
				echo "تغییر موفقانه صورت نگرفت" .$emailID . " قبلا به سیستم راجستر شده است  ";
			} else {
				echo 'در زمان تغییر کاربر با مشکل روبرو شدید با مدیر به تماس شوید.';
			}
			exit();
			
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
	<link href='DataTables/css/jquery.dataTables.min.css' rel='stylesheet' type='text/css'>
	<style>
		.dropdown{
			width:180px; 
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
	</style>
</head>
<!-- /header content -->
<body class="nav-md">
<div class="container body">
    <div class="main_container">
        <?php require("header.php");?>
		<!-- Modal - Update User details -->
		<div class="modal fade" id="update_user_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
						<h4 class="modal-title" id="myModalLabel">تغییر</h4>
					</div>
					<div class="modal-body">
						<form class="form-horizontal" role="form" id="updateUserForm" accept-charset="utf-8">
							<div class="form-group">
								<label for="update_full_name">نام و تخلص</label>
								<input type="text" id="update_full_name" name="update_full_name" placeholder="نام و تخلص" class="form-control" autofocus="autofocus" required="required"/>
								<small><?php echo $nameErr ?></small><br /> 
							</div><br>
							<input type="hidden" id="id" name="id">
                            <div class="form-group">
								<label for="update_email_address">ایمیل ادرس</label>
								<input type="text" id="update_email_address" name="update_email_address" placeholder="ایمیل آدرس" class="form-control" required="required"/>
								<small><?php echo $emailErr ?></small><br />
							</div><br>
							<div class="form-group">
								<select id="gender" name="gender" class="form-control dropdown" required>
												<option value="">جنسیت را انتخاب کنید</option>
												<option value="F">زن</option>
												<option value="M">مرد</option>
								</select><br><br>
								<select id="exam" name="exam" class="form-control dropdown"  required>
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
								</select><br><br>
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
							</div><br><br>
							<div class="ln_solid"></div>
							<div class="form-group">
								<button type="submit" class="btn pull-left" name="updateUserBtn" id="updateUserBtn" style="background-color:#4DB6AC;color:white">&nbsp تغییر &nbsp;</button>
								<button type="button" class="btn btn-secondary pull-left" data-dismiss="modal">انصراف</button>
							</div><br>
							<div id="modalMsg" class="text-error"></div>
						</form>
					</div>
				</div>
			</div>
		</div>
		<!-- page content -->
		<div class="right_col" role="main">
			<div class="row"> 
				<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:medium">
					<div class="x_panel">
						<div class="x_title">
							<h2>لیست امتحان دهندگان
								<small>لیست از اشخاص که برای بست انتخاب شده امتحان می دهند.</small>
							</h2>                  
							<div class="clearfix"></div>
						</div>
						<div class="x_content">     
							<form role="form" class="form-horizontal no-print hidden-print" id="filter-form" method="get" action=<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?> accept-charset="utf-8">
								<input type="text" id="search" placeholder="نام امتحان را وارد کنید" class="search" required />
								<input type="hidden" id="exam_id" name="exam_id"/>
								<input type="hidden" value="<?php echo $_GET['id'] ?>" id="subject_id" name="id"/>
								<button type="submit" class="btn " style="background-color:#4DB6AC;color:white;width:120px;">فیلتر</button>
								<a  class="btn btn-primary " style="color:white;width:120px" href="users.php">بازگشت</a>
								<span id="display" ></span>
							</form>
							<?php
							if(isset($_GET['id']) && isset($_GET['exam_id']) && $_GET['exam_id'] != 0){
								$exam_id = $_GET['exam_id'];
								$number = 1;
								$data ='<br><div class="table-responsive">
								<table id="empTable" class="display dataTable table table-striped jambo_table table-bordered">
									<thead>
									<tr class="headings">
										<th class="column-title">نام و تخلص</th>
										<th class="column-title">ایمیل آدرس</th>                                                                 
										<th class="column-title">تاریخ ثبت</th>
										<th class="column-title">تغییر</th>                                                                     
										<th class="column-title">حذف</th> 
									</tr>
									</thead></table>';
								echo $data;
							}
							?>	
							</div>
                    </div>
                </div>
                </div>
            </div>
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
<script src="DataTables/js/jquery.dataTables.min.js"></script>
<script>
		function DeleteRecord(id) {
			var conf = confirm("آیا مطمن هستید که می خواهید این ریکارد از اطلاعات را حذف کنید؟");
			if (conf == true) {
					$.post("deleteRecord.php", {
							id: id,
							table: 'a1_users',
							column:'ID'
						},
						function (data, status) {
							location = self.location.href
						}
					);
			}
		}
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
					// Assing existing values to the modal popup fields
					$("#update_full_name").val(user.name);
					$("#update_email_address").val(user.emailID);
					$("#id").val(user.ID);
					$("#subject").val(user.subject_id);
				}
			);
			// Open modal popup
			$("#update_user_modal").modal("show");
		}
		$(document).ready(function() {
			  $('#empTable').DataTable({
				  'processing': true,
				  'serverSide': true,
				  'serverMethod': 'post',
				  'ajax': {
					  'url':'ajaxfile.php',
					  'data' :  {subject_id : <?php echo $submit_id?> , exam_id : <?php echo $exam_id?>}
				  },
				  'columns': [
					 { data: 'name' },
					 { data: 'emailID' },
					 { data: 'inserted_timestamp' },
					 { data: 'edit' },
					 { data: 'delete' },
				  ]
			   });
			  $('[rel=tooltip]').tooltip({delay:10});
            //AJAX request using jQuery to check and insert new subject into database - starts
            $('#updateUserForm').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    url: '<?php echo basename($_SERVER["PHP_SELF"]);?>',
                    type: 'POST',
                    data: $('form#updateUserForm').serialize(), 
                    success: function(msg) {
                        $('#modalMsg').html(msg);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                          console.log(textStatus, errorThrown);
                        alert(" error ");
                    }
                });
            });

            //to reset the error message and close the tooltip upon reopen of modal
            $('#subModal').on('show.bs.modal',function() {
                $('[rel=tooltip]').tooltip('hide');
                $('#modalMsg').html("");
            });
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
