<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');
$examName = "";
if(isset($_POST['examName'])){
    $validObj = new validator();
    $examName = $validObj ->sanitize($_POST["examName"]);
    $examName = strtoupper($examName);
	$parts = explode('/', $_POST['datepicker']);
	$date  = "$parts[2]-$parts[0]-$parts[1]";
	$representative= $_POST['representative'];
	$examiner = $_POST['examiner'];
	$categories=implode(',', $_POST['categories']);
    $sql = "INSERT INTO a1_exam (name, exam_date, representative, examiner, categories) VALUES('" .$examName ."','" .$date ."','" .$representative ."','" .$examiner ."','" .$categories ."')";
    $result = mysqli_query($dbConn, $sql);
	//$exam_id = mysql_insert_id();
    if($result) {
        echo ' امتحان جدید ' . $examName.' موفقانه اضافه شد.';
    } else if (mysqli_errno($dbConn)){
        echo $examName. ' امتحان قبلا اضافه شده است';
    } else {
        echo 'در زمان اضافه کردن امتحان جدید با مشکل روبرو شدید لطفا با مدیریت به تماس شوید';
    }
    exit();
}
if(isset($_POST['update_exam_name'])){
   $exam_id = $_POST['id'];
   $exam_name = $_POST['update_exam_name'];
   $update_representative = $_POST['update_representative'];
   $update_examiner = $_POST['update_examiner'];
   $parts = explode('/', $_POST['update_datepicker']);
   $update_datepicker = "$parts[2]-$parts[0]-$parts[1]";
   $update_categories = implode(',', $_POST['update_categories']);
   $query = "UPDATE a1_exam SET name = '$exam_name', exam_date='$update_datepicker', representative='$update_representative', examiner='$update_examiner',categories='$update_categories' WHERE exam_id = $exam_id ";
	if (!$result = mysqli_query($dbConn, $query))
	{
		exit(mysqli_error($dbConn));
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
	<link rel="stylesheet" href="css/jquery-ui.css">
</head>
<!-- /header content -->
<body class="nav-md">
<div class="container body">
    <div class="main_container">
        <?php require("header.php");?>	
		<!-- Modal - Update Exam details -->
		<div class="modal fade" id="update_exam_modal" role="dialog" aria-labelledby="subjectModal" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close pull-right" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <div class="model-title pull-left">تغییر</div>
                    </div>
                    <div class="modal-body">
                        <form class="form-horizontal" role="form" id="updateExamForm" accept-charset="utf-8" method="post" action=<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>>
							<div class="form-group">
								<label for="update_datepicker">تاریخ امتحان </label>
								<input type="text" id="datepicker" name="update_datepicker" placeholder="تاریخ را انتخاب کنید" required="required" class="form-control" style="width:190px">
							</div><br><br>					
								<label for="update_exam_name">موضوع</label>
                                <input id="update_exam_name" type="text" class="form-control" name="update_exam_name" placeholder="موضوع" required="required"/>
								<br>
								<label for="update_representative">نماینده</label>
                                <input id="update_representative" type="text" class="form-control" name="update_representative" placeholder="نام نماینده را اضافه کنید" required="required"/>
								<br>
								<label for="update_examiner">ممتحن</label>
                                <input id="update_examiner" type="text" class="form-control" name="update_examiner" placeholder="نام ممتحن را وارد کنید" required="required"/>
								<br /> 
								<label for="examiner">کتگوری های مربوط به امتحان را انتخاب کنید</label><br>
								<?php
									$cqueryUpdate= "select c.category_id, c.name from a1_categories as c ORDER BY  c.category_id";
									$resultQueryUpdate = mysqli_query($dbConn, $cqueryUpdate);
									if (mysqli_num_rows($resultQueryUpdate) > 0 ) {
										while ($row = mysqli_fetch_array($resultQueryUpdate)){
											echo '<div class="form-group" style="color:black;margin-right:30px;">
												<input type="checkbox" value="'.$row['name'].'" name="update_categories[]"> '."  ".$row['name'].'<br><br>
											</div>';
										}
									}
									else
									{
											echo 'کتگوری موجود نیست';
									}
								?>
								<input type="hidden" id="id" name="id">
								<div class="ln_solid"></div>
								<button type="submit" class="btn" name="newSubBtn" id="newSubBtn" style="background-color:#4DB6AC;color:white;float:left">&nbsp تغییر &nbsp;</button>
								<button type="button" style="float:left" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
								<div id="modalMsg1" class="text-error"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
		<!-- page content -->
		<div class="right_col" role="main">
			<a href="#examModal" data-toggle="modal"  class="btn" style="background-color:#4DB6AC;color:white;width:200px;margin:20px 20px 20px">اضافه کردن امتحان</a>
			<div class="row"> 
				<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:medium">
					<div class="x_panel">
						<div class="x_title">
							<h2>لیست امتحانات 
								<small>لیست تمام امتحانات اخذ شده و نشده </small>
							</h2>                  
							<div class="clearfix"></div>
						</div>
						<div class="x_content"> 
							<?php
							$number =1;
							$data ='<div class="table-responsive">
								<table class="table table-striped jambo_table table-bordered">
									<thead>
									<tr class="headings">
										<th class="column-title">شماره</th>
										<th class="column-title">موضوع</th>                                
										<th class="column-title">تاریخ امتحان</th>                                
										<th class="column-title">نام نماینده</th>                                
										<th class="column-title">نام ممتحن</th>                                                                                                     
										<th class="column-title">کتگوری های شامل امتحان</th>                                                                                                     
										<th class="column-title">تغییر</th>                                                                     
										<th class="column-title">حذف</th>                                                                     
									</tr>
									</thead>';
								$sql = "SELECT e.name, e.exam_id, e.exam_date, e.representative, e.examiner, e.categories FROM a1_exam as e ORDER BY exam_id";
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
												<td>'.$row['name'].'</td>
												<td>'.$row['exam_date'].'</td>
												<td>'.$row['representative'].'</td>
												<td>'.$row['examiner'].'</td>
												<td>'.$row['categories'].'</td>
												<td>
												<button onclick="GetUserDetails('.$row['exam_id'].')" class="btn btn-success"><span class="glyphicon glyphicon-edit"></span></button>
												</td>
												<td>
												<button onclick="DeleteRecord('.$row['exam_id'].')" class="btn btn-danger"><span class="glyphicon glyphicon-trash"></span></button>
												</td>
											</tr> ';
										$number++;
									}
								}
								else
								{
									// records now found 
									$data .= '<tr><td colspan="8">امتحان موجود نمی باشد.</td></tr>';
								}
								$data .= '</tbody></table>';
								echo $data;
								?>	
							</div>
                    </div>
                </div>
                </div>
            </div>
        </div>
		<div class="modal fade" id="examModal" role="dialog" aria-labelledby="subjectModal" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close pull-right" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <div class="model-title pull-left">اضافه کردن امتحان</div>
                    </div>
                    <div class="modal-body">
                        <form class="form-horizontal" role="form" id="newSubForm" accept-charset="utf-8">
							<div class="form-group">
								<label for="datepicker">تاریخ امتحان </label>
								<input type="text" id="datepicker1" name="datepicker" placeholder="تاریخ را انتخاب کنید" required="required" class="form-control" style="width:190px">
							</div><br><br>				
								<label for="examName">موضوع</label>
                                <input id="examName" type="text" class="form-control" name="examName" placeholder="موضوع" required="required"/>
								<br>
								<label for="representative">نماینده</label>
                                <input id="representative" type="text" class="form-control" name="representative" placeholder="نام نماینده را اضافه کنید" required="required"/>
								<br>
								<label for="examiner">ممتحن</label>
                                <input id="examiner" type="text" class="form-control" name="examiner" placeholder="نام ممتحن را وارد کنید" required="required"/>
								<br /> 
								<label for="examiner">کتگوری های مربوط به امتحان را انتخاب کنید</label><br>
								<?php
									$cquery= "select c.category_id, c.name from a1_categories as c ORDER BY  c.category_id";
									$resultQuery = mysqli_query($dbConn, $cquery);
									if (mysqli_num_rows($resultQuery) > 0 ) {
										while ($row = mysqli_fetch_array($resultQuery)){
											echo '<div class="form-group" style="color:black;margin-right:30px;">
												<input type="checkbox" value="'.$row['name'].'" name="categories[]"> '."  ".$row['name'].'<br><br>
											</div>';
										}
									}
									else
									{
											echo 'کتگوری موجود نیست';
									}
									mysqli_close($dbConn);
								?>
							<div class="ln_solid"></div>
							<button type="submit" class="btn" name="newSubBtn" id="newSubBtn" style="background-color:#4DB6AC;color:white;float:left">&nbsp اضافه &nbsp;</button>
							<button type="button" style="float:left" class="btn btn-secondary" data-dismiss="modal">انصراف</button>
                            <div id="modalMsg" class="text-error"></div>
                        </form>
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
 <script src="js/jquery-ui.js"></script>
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
						window.location.href = 'examsManagment.php';
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                        console.log(textStatus, errorThrown);
                        alert(" error ");
                    }
                });
            });

            //to reset the error message and close the tooltip upon reopen of modal
            $('#examModal').on('show.bs.modal',function() {
                $('[rel=tooltip]').tooltip('hide');
                $('#modalMsg').html("");
            });
		});
	function DeleteRecord(id) {
			var conf = confirm("آیا مطمن هستید که می خواهید این ریکارد از اطلاعات را حذف کنید؟");
			if (conf == true) {
					$.post("deleteRecord.php", {
							id: id,
							table: 'a1_exam',
							column:'exam_id'
						},
						function (data, status) {
							window.location.href = 'examsManagment.php';
						}
					);
			}
	}function GetUserDetails(id) {
			// Add Exam ID to the hidden field for furture usage
			$("#hidden_exam_id").val(id);
			$.post("readDetails.php", {
					id: id,
					table: 'a1_exam',
					column:'exam_id'
				},
				function (data, status) {
					// PARSE json data
					var exam = JSON.parse(data);
					// Assing existing values to the modal popup fields
					$("#update_exam_name").val(exam.name);
					$("#update_representative").val(exam.representative);
					$("#update_examiner").val(exam.examiner);
					$("#id").val(exam.exam_id);
				}
			);
			// Open modal popup
			$("#update_exam_modal").modal("show");
		}
		 $( function() {
			$( "#datepicker" ).datepicker();
		  } );
		   $( function() {
			$( "#datepicker1" ).datepicker();
		  } );
</script>
</body>
</html>