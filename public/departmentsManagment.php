<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');
$newSub = "";
if(isset($_POST['newSub'])){
    $validObj = new validator();
    $newSub = $validObj ->sanitize($_POST["newSub"]);
    $newSub = strtoupper($newSub);

    $sql = "INSERT INTO a1_departments (name) VALUES('" .$newSub ."')";
    $result = mysqli_query($dbConn, $sql);
    
    if($result) {
        echo ' معاونیت جدید ' . $newSub.' موفقانه اضافه شد.';
    } else if (mysqli_errno($dbConn)){
        echo $newSub. ' معاونیت قبلا اضافه شده است ';
    } else {
        echo 'در زمان اضافه کردن معاونیت جدید با مشکل روبرو شدید لطفا با مدیر به تماس شوید.';
    }
	mysqli_close($dbConn);
    exit();
}
if(isset($_POST['update_subject_name'])){
   $subject_id = $_POST['id'];
   $subject = $_POST['update_subject_name'];
   $query = "UPDATE a1_departments SET name = '$subject' WHERE department_id = '$subject_id'";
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
</head>
<!-- /header content -->
<body class="nav-md">
<div class="container body">
    <div class="main_container">
        <?php require("header.php");?>
		<!-- Modal - Update User details -->
		<div class="modal fade" id="update_suject_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
						<h4 class="modal-title" id="myModalLabel">تغییر</h4>
					</div>
					<div class="modal-body">
						<form class="form-horizontal" role="form" id="updateUserForm" method="post" accept-charset="utf-8" action=<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>>
							<div class="form-group">
								<label for="update_subject_name">نام معاونیت</label>
								<input type="text" id="update_subject_name" name="update_subject_name" placeholder="نام معاونیت" class="form-control" autofocus="autofocus" required="required"/>
							</div>
							<input type="hidden" id="id" name="id">
							<br><br>
							<div class="ln_solid"></div>
							<div class="form-group">
								<button type="submit" class="btn pull-left" name="updateSubjectBtn" id="updateSubjectBtn" style="background-color:#4DB6AC;color:white">&nbsp تغییر &nbsp;</button>
								<button type="button" class="btn btn-secondary pull-left" data-dismiss="modal">انصراف</button>
							</div>
							
						</form>
					</div>
                    <div id="modalMsg1" class="text-error"></div>
				</div>
			</div>
		</div>
		<!-- page content -->
		<div class="right_col" role="main">
			<a href="#subModal" data-toggle="modal"  class="btn" style="background-color:#4DB6AC;color:white;width:200px;margin:20px 20px 20px">اضافه کردن معاونیت</a>
			<div class="row"> 
				<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:medium">
					<div class="x_panel">
						<div class="x_title">
							<h2>لیست معاونیت های موجود
								<small>معاونیت های موجود در اداره مرکزی احصائیه و معلومات</small>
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
										<th class="column-title">نام</th>                                
										<th class="column-title">تاریخ ثبت</th>                                                                                                     
										<th class="column-title">تغییر</th>                                                                     
										<th class="column-title">حذف</th>                                                                     
									</tr>
									</thead>';
								$sql = "SELECT d.name,d.department_id,d.inserted_timestamp FROM a1_departments as d ORDER BY department_id";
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
												<td>'.$row['inserted_timestamp'].'</td>
												<td>
												<button onclick="GetUserDetails('.$row['department_id'].')" class="btn btn-success"><span class="glyphicon glyphicon-edit"></span></button>
												</td>
												<td>
												<button onclick="DeleteRecord('.$row['department_id'].')" class="btn btn-danger"><span class="glyphicon glyphicon-trash"></span></button>
												</td>
											</tr> ';
										$number++;
									}
								}
								else
								{
									// records now found 
									$data .= '<tr><td colspan="6">دیپارتمنت موجود نمی باشد.</td></tr>';
								}
								$data .= '</tbody></table>';
								echo $data;
								mysqli_close($dbConn);
								?>	
							</div>
                    </div>
                </div>
                </div>
            </div>
        </div>
		<div class="modal fade" id="subModal" role="dialog" aria-labelledby="subjectModal" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close pull-right" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <div class="model-title pull-left">اضافه کردن معاونیت</div>
                    </div>
                    <div class="modal-body">
                        <form class="form-horizontal" role="form" id="newSubForm" accept-charset="utf-8">
                            <div class="input-group">
                                <input id="newSub" type="text" class="form-control" name="newSub" placeholder="نام معاونیت را اضافه کنید" required="required"/>
                                <span class="input-group-btn"><button type="submit" class="btn" name="newSubBtn" id="newSubBtn" style="background-color:#4DB6AC;color:white">&nbsp اضافه &nbsp;</button></span>
                            </div><br />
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
						window.location.href = 'departmentsManagment.php';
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
		});
	function DeleteRecord(id) {
			var conf = confirm("آیا مطمن هستید که می خواهید این ریکارد از اطلاعات را حذف کنید؟");
			if (conf == true) {
					$.post("deleteRecord.php", {
							id: id,
							table: 'a1_departments',
							column:'department_id'
						},
						function (data, status) {
							window.location.href = 'departmentsManagment.php';
						}
					);
			}
	}function GetUserDetails(id) {
			// Add User ID to the hidden field for furture usage
			$("#hidden_user_id").val(id);
			$.post("readDetails.php", {
					id: id,
					table: 'a1_departments',
					column:'department_id'
				},
				function (data, status) {
					// PARSE json data
					var user = JSON.parse(data);
					// Assing existing values to the modal popup fields
					$("#update_subject_name").val(user.name);
					$("#id").val(user.department_id);
				}
			);
			// Open modal popup
			$("#update_suject_modal").modal("show");
		}
</script>
</body>
</html>