<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');
$submit_id = $_GET['id'];
	if(isset($_POST['update_question'])){
        $question = $_POST['update_question'];
		$subject = $_POST['subject'];
        $category = $_POST['category'];
        $question_id = $_POST['qid'];
        $corrOpt = $_POST['optradio1'];
        $option1 = $_POST['option1'];
        $option2 = $_POST['option2'];
        $option3 = $_POST['option3'];
        $option4 = $_POST['option4'];
		for($i=1;$i<5;$i++) {
                if ($corrOpt === 'optrd'.$i) {
                    switch ($i) {
                        case 1 :
                            $corrAns = $option1;
                            break;
                        case 2 :
                            $corrAns = $option2;
                            break;
                        case 3 :
                            $corrAns = $option3;
                            break;
                        case 4 :
                            $corrAns = $option4;
                            break;
                    }
                }
        }
        $query = "UPDATE a1_question_bank SET question = '$question', opt1 = '$option1', opt2 = '$option2', opt3 = '$option3', opt4 = '$option4', correct_answer = '$corrAns', subject_id = $subject, category_id = $category  WHERE question_id = '$question_id'";
		$result = mysqli_query($dbConn, $query);
		echo $subject;
		if (!$result)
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
	<style>
	.dropdown{
		width:180px; 
		display:inline-block;
	}
	</style>
</head>
<!-- /header content -->
<body class="nav-md">
<div class="container body">
    <div class="main_container">
        <?php require("header.php");?>
		<!-- Modal - Update User details -->
		<div class="modal fade" id="update_sub_modal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
						<h4 class="modal-title" id="myModalLabel">تغییر</h4>
					</div>
					<div class="modal-body">
						<form class="form-horizontal" role="form" id="updateQSubForm"  accept-charset="utf-8" >
								<select id="category" name="category" class="form-control dropdown"  required>
										<option value="">کتگوری را انتخاب کنید</option>
										<?php 
											$sql = "SELECT * FROM a1_categories ORDER BY category_id";
											$result = mysqli_query($dbConn, $sql) or die ('مشکل در ارتباط با ادمین در تماس شوید.' .mysqli_errno($dbConn));										
											while ($row = mysqli_fetch_array($result)) {
												echo '<option value="' .$row['category_id'] .'">'.$row['name'].'</option>';
											}
											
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
											echo '<option value="0">معاونیت وجود ندارد</option>';
											
										?>
								</select> 
								<select id="deputy" name="deputy" class="form-control dropdown" disabled="disabled" required>
									<option value="">ریاست را انتخاب کنید</option>
								</select>
								<select id="sub" name="subject" class="form-control dropdown" disabled="disabled" required>
									<option value="">بست را انتخاب کنید</option>
								</select>
								<br/><br/>
								<textarea rows="5" cols="100" class="form-control" maxlength="1000" name="update_question" id="update_question" placeholder="سوال را وارد نمایید" required="required" autofocus="autofocus" ></textarea><br /><br />
								<input type="hidden" id="qid" name="qid">
								<input type="hidden" id="subject" name="subject">
								<div class="input-group">
									<span class="input-group-addon">
										<input type="radio" name="optradio1" id="optradio1" value="optrd1" required />
									</span>
									<input type="text" name="option1" id="option1" class="form-control" required="required" placeholder="گزینه اول را وارد نمایید اگر این گزینه جواب درست است آن را انتخاب نمایید." />
								</div><br />
								<div class="input-group">
									<span class="input-group-addon">
										<input type="radio" name="optradio1" id="optradio1" value="optrd2" />
									</span>
									<input type="text" name="option2" id="option2" class="form-control" required="required" placeholder="گزینه دوم را وارد نمایید اگر این گزینه جواب درست است آن را انتخاب نمایید."/>
								</div><br />
								<div class="input-group">
									<span class="input-group-addon">
										<input type="radio" name="optradio1" id="optradio1" value="optrd3"/>
									</span>
									<input type="text" name="option3" id="option3" class="form-control" required="required" placeholder="گزینه سوم را وارد نمایید اگر این گزینه جواب درست است آن را انتخاب نمایید."/>
								</div><br />
								<div class="input-group">
									<span class="input-group-addon">
										<input type="radio" name="optradio1" id="optradio1" value="optrd4"/>
									</span>
									<input type="text" name="option4" id="option4" class="form-control" required="required" placeholder="گزینه ی چهارم را وارد نمایید اگر این گزینه درست است آن را انتخاب نمایید."/>
								</div>
								
								<div class="ln_solid"></div>
								<div class="form-group">
									<button type="submit" class="btn pull-left" name="updateQSubBtn" id="updateQSubBtn" style="background-color:#4DB6AC;color:white">&nbsp تغییر &nbsp;</button>
									<button type="button" class="btn btn-secondary pull-left" data-dismiss="modal">انصراف</button>
								</div>
								<br>
						</form>
					</div>
                    <div id="modalMsg" class="text-error"></div>
				</div>
			</div>
		</div>
		<!-- page content -->
		<div class="right_col" role="main">
			<div class="row">
				<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:medium">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>لیست سوالات
                            <small>سوالات مرتبط با بست انتخاب شده</small>
							<a  class="btn btn-primary " style="color:white;width:120px" href="index.php">بازگشت</a>
                        </h2>                  
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">  
						<?php
						 if (isset($_GET['pageno'])) {
							$pageno = $_GET['pageno'];
						} else {
						$pageno = 1;
						}
						$no_of_records_per_page = 10;
						$offset = ($pageno-1) * $no_of_records_per_page;
						$number = $offset+1;
                        $data ='<div class="table-responsive">
                            <table class="table table-striped jambo_table table-bordered">
                                <thead>
                                <tr class="headings">
                                    <th class="column-title">شماره</th>
                                    <th class="column-title">سوال</th>
                                    <th class="column-title">پاسخ درست</th>                                                                                                     
                                    <th class="column-title">تغییر</th>                                                                     
                                    <th class="column-title">حذف</th>                                                                     
                                </tr>
                                </thead>';
							$total_pages_sql = "SELECT count(*) FROM a1_question_bank WHERE subject_id = '".$submit_id."'";
							$result = mysqli_query($dbConn,$total_pages_sql);
							$total_rows = mysqli_fetch_array($result)[0];
							$total_pages = ceil($total_rows / $no_of_records_per_page);
							if (!$result = mysqli_query($dbConn,$total_pages_sql)) {
								exit(mysqli_error($dbConn));
							}
							$sql = "SELECT * FROM a1_question_bank WHERE subject_id = '".$submit_id."' ORDER BY question_id LIMIT $offset, $no_of_records_per_page";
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
											<td>'.$row['question'].'</td>
											<td>'.$row['correct_answer'].'</td>
											<td>
											<button onclick="GetUserDetails('.$row['question_id'].')" class="btn btn-success"><span class="glyphicon glyphicon-edit"></span></button>
											</td>
											<td>
											<button onclick="DeleteRecord('.$row['question_id'].')" class="btn btn-danger"><span class="glyphicon glyphicon-trash"></span></button>
											</td>
										</tr> ';
									$number++;
								}
							}
							else
							{
								// records now found 
								$data .= '<tr><td colspan="6">سوال برای این بست موجود نمی باشد.</td></tr>';
							}
							$data .= '</tbody></table>';
							echo $data;
							?>	
                        </div>
						<ul class="pagination">
						<li><a href="?pageno=1&id=<?php echo $submit_id?>">صفحه اول</a></li>
						<li class="<?php if($pageno <= 1){ echo 'disabled'; } ?>">
							<a href="<?php if($pageno <= 1){ echo '#'; } else { echo "?pageno=".($pageno - 1)."&id=". $submit_id ; } ?>">صفحه قبل</a>
						</li>
						<li class="<?php if($pageno >= $total_pages){ echo 'disabled'; } ?>">
						<a href="<?php if($pageno >= $total_pages){ echo '#'; } else { echo "?pageno=".($pageno + 1)."&id=". $submit_id; } ?>">صفحه بعد</a>
						</li>
						<li><a href="?pageno=<?php echo $total_pages; ?>&id=<?php echo $submit_id?>">صفحه آخر</a></li>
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
            $('#updateQSubForm').on('submit', function(event){
                event.preventDefault();
                $.ajax({
                    url: '<?php echo basename($_SERVER["PHP_SELF"]);?>',
                    type: 'POST',
                    data: $('form#updateQSubForm').serialize(), 
                    success: function(msg) {
                        $('#update_sub_modal').modal('hide');
						location = self.location.href
                    },
                    error: function(jqXHR, textStatus, errorThrown) {
                          console.log(textStatus, errorThrown);
							alert(" error ");
                    }
                });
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
		function DeleteRecord(id) {
			var conf = confirm("آیا مطمن هستید که می خواهید این ریکارد از اطلاعات را حذف کنید؟");
			if (conf == true) {
					$.post("deleteRecord.php", {
							id: id,
							table: 'a1_question_bank',
							column:'question_id'
						},
						function (data, status) {
							location = self.location.href
						}
					);
			}
		}
		function GetUserDetails(id) {
			// Add User ID to the hidden field for furture usage
			$("#hidden_question_id").val(id);
			$.post("readDetails.php", {
					id: id,
					table: 'a1_question_bank',
					column:'question_id'
			},
			function (data, status) {
					// PARSE json data
					var user = JSON.parse(data);
					// Assing existing values to the modal popup fields
					$("#update_question").val(user.question);
					$("#option1").val(user.opt1);
					$("#option2").val(user.opt2);
					$("#option3").val(user.opt3);
					$("#option4").val(user.opt4);
					$("#qid").val(user.question_id);
					$("#subject").val(user.subject_id);
			}
			);
			// Open modal popup
			$("#update_sub_modal").modal("show");
		}
</script>
</body>
</html>
