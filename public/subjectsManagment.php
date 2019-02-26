<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');
$newSub = "";
$department = $deputy ='';
if(isset($_POST['newSub'])){
    $validObj = new validator();
    $newSub = $validObj ->sanitize($_POST["newSub"]);
    $newSub = strtoupper($newSub);
    $userid = $_SESSION['user_id'];
	if($_POST['deput'] != 0 && $_POST['department1'] == 0){
	$deput=$_POST['deput'];
    $sql = "INSERT INTO a1_subjects (subject,deputy_id) VALUES('" .$newSub ."','" .$deput ."')";
	}
	else if($_POST['department1'] != 0 && $_POST['deput'] == 0 ){
			$department=$_POST['department1'];
			$sql = "INSERT INTO a1_subjects (subject,department_id) VALUES('" .$newSub ."','" .$department ."')";
	}
	else{
			$department=$_POST['department1'];
			$deputy=$_POST['deput'];
			$sql = "INSERT INTO a1_subjects (subject,department_id,deputy_id) VALUES('" .$newSub ."','" .$department ."','" .$deputy ."')";
	}
	$result = mysqli_query($dbConn, $sql);
			if($result) {
				echo 'بست جدید ' . $newSub.' موفقانه اضافه شد.';
			} else if (mysqli_errno($dbConn)){
				echo $newSub. ' بست قبلا اضافه شده است!';
			} else {
				echo 'در زمان اضافه کردن بست جدید با مشکل روبه رو شدید با مدیریت به تماس شوید.';
			}
			mysqli_close($dbConn);
			exit();
	
}
if(isset($_POST['update_subject_name'])){
   $subject_id = $_POST['id'];
   $subject_update = $_POST['update_subject_name'];
   $department_update = $_POST['department_update'];
   $deputy_update = $_POST['deputy_update'];
   $query = "UPDATE a1_subjects SET subject = '$subject_update', deputy_id = $deputy_update, department_id=$department_update WHERE subject_id = '$subject_id'";
	if($result = mysqli_query($dbConn, $query)) {
		echo "تغییر موفقانه صورت گرفت";
	} else if (mysqli_errno($dbConn) == 1062){
		echo "تغییر موفقانه صورت نگرفت" .$subject_update . " قبلا به سیستم راجستر شده است  ";
	} else {
		echo 'در زمان تغییر بست با مشکل روبرو شدید لطفا با مدیر به تماس شوید.';
	}
	exit();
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
	</style>
</head>
<!-- /header content -->
<body class="nav-md">
<div class="container body">
    <div class="main_container">
        <?php require("header.php");?>
			<div class="modal fade" id="subModal" role="dialog" aria-labelledby="subjectModal" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close pull-right" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <div class="model-title pull-left">اضافه کردن بست</div>
                    </div>
                    <div class="modal-body">
                        <form class="form-horizontal" role="form" id="newSubForm" accept-charset="utf-8">
								<label for="subject">نام بست</label>
                                <input id="newSub" type="text" class="form-control" name="newSub" placeholder="نام بست را وارد کنید" required="required"/>
								<br>
									<select id="department1" name="department1" class="form-control dropdown"  required>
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
									<select id="deput" name="deput" class="form-control dropdown" disabled="disabled" required>
										<option value="">ریاست را انتخاب کنید</option>
									</select>
								<br>
								<div class="ln_solid"></div>
                                <button type="submit" class="btn" name="newSubBtn" id="newSubBtn" style="background-color:#4DB6AC;color:white;float:left">&nbsp اضافه &nbsp;</button>
								<button type="button" style="float:left" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
						   <div id="modalMsg" class="text-error"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
		<!-- Modal - Update User details -->
		<div class="modal fade" id="update_suject_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
						<h4 class="modal-title" id="myModalLabel">تغییر</h4>
					</div>
					<div class="modal-body">
						<form class="form-horizontal" role="form" id="updateSubjectForm" accept-charset="utf-8">
							<div class="form-group">
								<label for="update_subject_name">نام بست</label>
								<input type="text" id="update_subject_name" name="update_subject_name" placeholder="نام بست" class="form-control" autofocus="autofocus" required="required"/>
							</div>
							<input type="hidden" id="id" name="id"><br><br>
									<select id="department_update" name="department_update" class="form-control dropdown"  required>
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
									<select id="deputy_update" name="deputy_update" class="form-control dropdown" disabled="disabled" required>
										<option value="">ریاست را انتخاب کنید</option>
									</select>
								<br>
								<div class="ln_solid"></div>
							<div class="form-group">
								<button type="submit" class="btn" name="updateSubjectBtn" id="updateSubjectBtn" style="background-color:#4DB6AC;color:white;float:left">&nbsp تغییر &nbsp;</button>
								<button type="button" style="float:left" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
							</div>
							<div id="modalMsg1" class="text-error"></div>
						</form>
					</div>

				</div>
			</div>
		</div>
		<!-- page content -->
		<div class="right_col" role="main">
			<a href="#subModal" data-toggle="modal"  class="btn" style="background-color:#4DB6AC;color:white;width:200px;margin:20px 20px 20px">اضافه کردن بست</a>
			<div class="row"> 
				<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:medium">
					<div class="x_panel">
						<div class="x_title">
							<h2>لیست بست های موجود
								<small>بست های موجود برای امتحان</small>
							</h2>                  
							<div class="clearfix"></div>
						</div>
						<div class="x_content">  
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
									<button type="submit" class="btn " style="background-color:#4DB6AC;color:white;width:150px;">فیلتر</button>	
							</form>
							<?php
							if (isset($_GET['deputy'])) {
							$deputy = $_GET['deputy'];
							$department = $_GET['department'];
							if (isset($_GET['pageno'])) {
								$pageno = $_GET['pageno'];
							} else {
							$pageno = 1;
							}
							$no_of_records_per_page = 10;
							$offset = ($pageno-1) * $no_of_records_per_page;
							$number = $offset+1;
							$data ='<br><div class="table-responsive">
								<table class="table table-striped jambo_table table-bordered">
									<thead>
									<tr class="headings">
										<th class="column-title">شماره</th>
										<th class="column-title">نام</th>                                 
										<th class="column-title">تاریخ ثبت</th>                                                                                                     
										<th class="column-title">تغییر</th>                                                                     
										<th class="column-title">حذف</th>                                                                     
									</tr>
									</thead>';
								if($department == 0 && $deputy == 0){
									$total_pages_sql = "SELECT count(*) FROM a1_subjects WHERE deputy_id = 0 && department_id = 0";
									$result = mysqli_query($dbConn,$total_pages_sql);
									$total_rows = mysqli_fetch_array($result)[0];
									$total_pages = ceil($total_rows / $no_of_records_per_page);
									if (!$result = mysqli_query($dbConn,$total_pages_sql)) {
										exit(mysqli_error($con));
									}
									$sql = "SELECT s.subject,s.subject_id,s.inserted_timestamp FROM a1_subjects as s where s.deputy_id = 0 && s.department_id = 0 ORDER BY subject_id LIMIT $offset, $no_of_records_per_page";
								}
								else if($department != 0 && $deputy == 0){
									$total_pages_sql = "SELECT count(*) FROM a1_subjects WHERE department_id = $department";
									$result = mysqli_query($dbConn,$total_pages_sql);
									$total_rows = mysqli_fetch_array($result)[0];
									$total_pages = ceil($total_rows / $no_of_records_per_page);
									if (!$result = mysqli_query($dbConn,$total_pages_sql)) {
										exit(mysqli_error($con));
									}
									$sql = "SELECT s.subject,s.subject_id,s.inserted_timestamp FROM a1_subjects as s where s.department_id=$department && deputy_id=0 ORDER BY subject_id LIMIT $offset, $no_of_records_per_page";
								}else if($department == 0 && $deputy != 0){
									$total_pages_sql = "SELECT count(*) FROM a1_subjects WHERE deputy_id = $deputy";
									$result = mysqli_query($dbConn,$total_pages_sql);
									$total_rows = mysqli_fetch_array($result)[0];
									$total_pages = ceil($total_rows / $no_of_records_per_page);
									if (!$result = mysqli_query($dbConn,$total_pages_sql)) {
										exit(mysqli_error($con));
									}
									$sql = "SELECT s.subject,s.subject_id,s.inserted_timestamp FROM a1_subjects as s where s.deputy_id=$deputy ORDER BY subject_id LIMIT $offset, $no_of_records_per_page";
								}
								else if($department != 0 && $deputy != 0){
									$total_pages_sql = "SELECT count(*) FROM a1_subjects WHERE deputy_id = $deputy && department_id = $department";
									$result = mysqli_query($dbConn,$total_pages_sql);
									$total_rows = mysqli_fetch_array($result)[0];
									$total_pages = ceil($total_rows / $no_of_records_per_page);
									if (!$result = mysqli_query($dbConn,$total_pages_sql)) {
										exit(mysqli_error($con));
									}
									$sql = "SELECT s.subject,s.subject_id,s.inserted_timestamp FROM a1_subjects as s where s.deputy_id=$deputy && s.department_id =$department ORDER BY subject_id LIMIT $offset, $no_of_records_per_page";
								}
								$res_data = mysqli_query($dbConn,$sql);
								// if query results contains rows then featch those rows 
								if(mysqli_num_rows($res_data) > 0)
								{
									while($row = mysqli_fetch_assoc($res_data))
									{	
										$data .= '
										<tbody>
											<tr class="even pointer">
												<td>'.$number.'</td>
												<td>'.$row['subject'].'</td>
												<td>'.$row['inserted_timestamp'].'</td>
												<td>
												<button onclick="GetUserDetails('.$row['subject_id'].')" class="btn btn-success"><span class="glyphicon glyphicon-edit"></span></button>
												</td>
												<td>
												<button onclick="DeleteRecord('.$row['subject_id'].')" class="btn btn-danger"><span class="glyphicon glyphicon-trash"></span></button>
												</td>
											</tr> ';
										$number++;
									}
								}
								else
								{
									// records now found 
									$data .= '<tr><td colspan="6">بستی موجود نمی باشد</td></tr>';
								}
								$data .= '</tbody></table>';
								echo $data;
								mysqli_close($dbConn);
							}else{
								echo '<br>';
								echo 'برای مشاهده بست ها ابتدا معاونیت و ریاست آن را انتخاب نمایید.';	
							}
								?>	
							</div>
						<ul class="pagination">
						<li><a href="?pageno=1&department=<?php echo $department?>&deputy=<?php echo $deputy?>">صفحه اول</a></li>
						<li class="<?php if($pageno <= 1){ echo 'disabled'; } ?>">
							<a href="<?php if($pageno <= 1){ echo '#'; } else { echo "?pageno=".($pageno - 1)."&department=".$department."&deputy=".$deputy ; } ?>">صفحه قبل</a>
						</li>
						<li class="<?php if($pageno >= $total_pages){ echo 'disabled'; } ?>">
						<a href="<?php if($pageno >= $total_pages){ echo '#'; } else { echo "?pageno=".($pageno + 1)."&department=". $department."&deputy=".$deputy; } ?>">صفحه بعد</a>
						</li>
						<li><a href="?pageno=<?php echo $total_pages; ?>&department=<?php echo $department?>&deputy=<?php echo $deputy?>">صفحه آخر</a></li>
						</ul>
                    </div>
                </div>
                </div>
            </div>
        </div>
		<!-- /page content -->
		<?php require("footer.php");?>
    </div>
</div>
<!-- jQuery -->
<script src="../vendors/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Custom Theme Scripts -->
<script src="../build/js/custom.min.js"></script>
<script>     
    $(document).ready(function(){
            $('[rel=tooltip]').tooltip({delay:10});
            //AJAX request using jQuery to check and insert new subject into database - starts
            $('#newSubForm').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    url: '<?php echo basename($_SERVER["PHP_SELF"]);?>',
                    type: 'POST',
                    data: $('form#newSubForm').serialize(), 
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
			
			 $('[rel=tooltip]').tooltip({delay:10});
            //AJAX request using jQuery to check and insert new subject into database - starts
            $('#updateSubjectForm').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    url: '<?php echo basename($_SERVER["PHP_SELF"]);?>',
                    type: 'POST',
                    data: $('form#updateSubjectForm').serialize(), 
                    success: function(msg) {
                        $('#modalMsg1').html(msg);
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                          console.log(textStatus, errorThrown);
                        alert(" error ");
                    }
                });
            });
            //to reset the error message and close the tooltip upon reopen of modal
            $('#update_suject_modal').on('show.bs.modal',function() {
                $('[rel=tooltip]').tooltip('hide');
                $('#modalMsg1').html("");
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
			  }
			}
		  });
		} else {
		  $("#deputy").attr('disabled','disabled').html("<option value=''>یک معاونیت را انتخاب کنید</option>");
		}
	  });
	  
	   //Change in department dropdown list will trigger this function and
		//generate dropdown options for deputy dropdown
	  $(document).on('change','#department1', function() {
		var department_id1 = $(this).val();
		if(department_id1 != "") {
		  $.ajax({
			url:"get_data.php",
			type:'POST',
			data:{department_id:department_id1},
			success:function(response) {
			  //var resp = $.trim(response);
			  if(response != '') {
				  console.log(response);
				$("#deput").removeAttr('disabled','disabled').html(response);
				$("#subject1").attr('disabled','disabled').html("<option value=''>یک بست را انتخاب کنید</option>");
			  } else {
				$("#deput").attr('disabled','disabled').html("<option value=''>یک معاونیت را انتخاب کنید</option>");
			  }
			}
		  });
		} else {
		  $("#deputy").attr('disabled','disabled').html("<option value=''>یک معاونیت را انتخاب کنید</option>");
		}
	  });
	  $(document).on('change','#department_update', function() {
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
				$("#deputy_update").removeAttr('disabled','disabled').html(response);
			  } else {
				$("#deputy_update").attr('disabled','disabled').html("<option value=''>یک معاونیت را انتخاب کنید</option>");
			  }
			}
		  });
		} else {
		  $("#deputy").attr('disabled','disabled').html("<option value=''>یک معاونیت را انتخاب کنید</option>");
		  $("#subject").attr('disabled','disabled').html("<option value=''>یک بست را انتخاب کنید</option>");
		}
	  });
	});
	function DeleteRecord(id) {
			var conf = confirm("آیا مطمن هستید که می خواهید این ریکارد از اطلاعات را حذف کنید؟");
			if (conf == true) {
					$.post("deleteRecord.php", {
							id: id,
							table: 'a1_subjects',
							column:'subject_id'
						},
						function (data, status) {
							window.location.href = 'subjectsManagment.php';
						}
					);
			}
	}function GetUserDetails(id) {
			// Add User ID to the hidden field for furture usage
			$("#hidden_user_id").val(id);
			$.post("readDetails.php", {
					id: id,
					table: 'a1_subjects',
					column:'subject_id'
				},
				function (data, status) {
					// PARSE json data
					var user = JSON.parse(data);
					// Assing existing values to the modal popup fields
					$("#update_subject_name").val(user.subject);
					$("#id").val(user.subject_id);
				}
			);
			// Open modal popup
			$("#update_suject_modal").modal("show");
		}
</script>
</body>
</html>