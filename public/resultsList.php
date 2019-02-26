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
if(isset($_POST['mark'])){
   $id = $_POST['id'];
   $subject = $_POST['subject_id'];
   $exam = $_POST['exam_id1'];
   $mark = $_POST['mark'];
   $query = "UPDATE a1_users_result SET scoreDes = '$mark' WHERE id = '$id'";
	if (!$result = mysqli_query($dbConn, $query))
	{
		exit(mysqli_error($dbConn));
	}
	else{
		header("Location: resultsList.php?exam_id=$exam&id=$subject");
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
		<!-- Modal - Mark Interview Questions -->
		<div class="modal fade" id="set_descriptive_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
						<h4 class="modal-title" id="myModalLabel">تعیین نمره برای بخش تقریری</h4>
					</div>
					<div class="modal-body">	
						<form class="form-horizontal" role="form" id="setDescriptiveQuestions" method="post" accept-charset="utf-8" action=<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>>
							<div class="row">
								<div class="form-group col-md-6">
									<label for="mark">نمره</label>
									<input type="number" id="mark" name="mark" placeholder="مقدار نمره برای کاربر را وارد کنید" class="form-control" autofocus="autofocus" required="required"/>
								</div>
							</div>
							<input type="hidden" id="id" name="id">
							<input type="hidden" id="subject_id" name="subject_id"><br>
							<input type="hidden" id="exam_id1" name="exam_id1"><br>
							<div class="ln_solid"></div>
							<div class="form-group">
								<button type="submit" class="btn pull-left" name="updateSubjectBtn" id="updateSubjectBtn" style="background-color:#4DB6AC;color:white">&nbsp ثبت &nbsp;</button>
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
			<div class="row"> 
				<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:medium">
					<div class="x_panel">
						<div class="x_title">
							<h2>نتیجه امتحانات
								<small>لیستی از نتیجه های اشخاصی که امتحان داده اند.</small>
							</h2>                  
							<div class="clearfix"></div>
						</div>
						<div class="x_content">  
							<form role="form" class="form-horizontal no-print hidden-print" id="filter-form" method="get" action=<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?> accept-charset="utf-8">
								<input type="text" id="search" placeholder="نام امتحان را وارد کنید" class="search" required/>
								<input type="hidden" id="exam_id" name="exam_id"/>
								<input type="hidden" value="<?php echo $_GET['id'] ?>" id="subject_id" name="id"/>
								<button type="submit" class="btn " style="background-color:#4DB6AC;color:white;width:120px;">فیلتر</button>
								<a  class="btn btn-primary " style="color:white;width:120px" href="results.php">بازگشت</a>
								<span id="display" ></span>
							</form>
							<?php
							if(isset($_GET['id']) && isset($_GET['exam_id']) && $_GET['exam_id'] != 0){
								$subject_id = $_GET['id'];
								$exam_id = $_GET['exam_id'];
								$number = 1;
								$data ='<br><div class="table-responsive">
													<table id="empTable" class="display dataTable table table-striped jambo_table table-bordered">
														<thead>
															<tr class="headings">
																<th class="column-title">نام و تخلص</th>
																<th class="column-title">ایمیل آدرس</th>                                 
																<th class="column-title">تاریخ امتحان</th>                                                                                                     										                                                                     
																<th class="column-title">نمره بخش تحریری</th>                                                                                                     										                                                                     
																<th class="column-title">نمره بخش تقریری</th>                                                                                                     										                                                                     
																<th class="column-title">نمره کلی</th>                                                                                                     										                                                                     
																<th class="column-title">مشاهده</th>                                                                                                     										                                                                     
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
<script type="text/javascript" src="scripts.js"></script>
<script src="DataTables/js/jquery.dataTables.min.js"></script>
</body>
<script>
		function SetDesQuestions(id,subject_id,exam_id) {
			$("#id").val(id);
			$("#subject_id").val(subject_id);
			$("#exam_id1").val(exam_id);
			console.log(exam_id);
			// Open modal popup
			$("#set_descriptive_modal").modal("show");
		}
		$(document).ready(function(){
		   $('#empTable').DataTable({
			  'processing': true,
			  'serverSide': true,
			  'serverMethod': 'post',
			  'ajax': {
				  'url':'ajaxfile1.php',
				   'data' :  {subject_id : <?php echo $submit_id?> , exam_id : <?php echo $exam_id?>}
			  },
			  'columns': [
				 { data: 'name' },
				 { data: 'emailID' },
				 { data: 'inserted_timestamp' },
				 { data: 'score' },
				 { data: 'scoreDes' },
				 { data: 'total' },
				 { data: 'view' },
			  ]
		   });
		});
</script>
</html>
