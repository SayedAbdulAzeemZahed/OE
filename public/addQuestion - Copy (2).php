<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');
//Execute for add a question
if(isset($_POST["addQBtn"])) { 
    $subject = $category = $department  = $question = $option1 = $option2 = $option3 = $option4 = $corrOpt = $corrAns = " "; //Initialize all variables
    $qbErrorMsg = " ";
    $error = 0;
    
    $validObj = new validator();
    if (isset($_POST['subject'])){
         $subject=$_POST['subject'];
        if(isset($_POST['question'])) {
            $question = $validObj ->sanitize($_POST['question']);
        }else{
			$qbErrorMsg .= "سوال را وارد نمایید<br />";
            $error = 1;
		}
        
        if(isset($_POST['optradio1'])) {
            $corrOpt = $validObj ->sanitize($_POST['optradio1']);
        } else {
            $qbErrorMsg .= "گزینه درست را انتخاب نمایید.<br />";
            $error = 1;
        }
        
        if(isset($_POST['option1'])) {
            $option1 = $validObj ->sanitize($_POST['option1']);
        }
        if(isset($_POST['option2'])) {
            $option2 = $validObj ->sanitize($_POST['option2']);
        }
        if(isset($_POST['option3'])) {
            $option3 = $validObj ->sanitize($_POST['option3']);
        }
        if(isset($_POST['option4'])) {
            $option4 = $validObj ->sanitize($_POST['option4']);
        }
        
        if($error == 0) {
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
                    break;
                }
            }
			$category = $_POST['category'];
			$department = $_POST['department'];
            $sql = "INSERT into a1_question_bank (subject_id,category_id,department_id,question,opt1,opt2,opt3,opt4,correct_answer) VALUES(".$subject.",'".$category."','".$department."','".$question."','".$option1."','".$option2."','".$option3."','".$option4."','".$corrAns."')";
            $result = mysqli_query($dbConn, $sql);
            if($result) {
                $qbErrorMsg = "سوال جدید موفقانه به بانک سوالات اضافه شد";
                unset($question, $option1, $option2, $option3, $option4);
            } else {
                $qbErrorMsg = "مشکل در برقراری ارتباط با دیتابس .لطفا با مدیریت به تماس شوید!" .mysqli_errno($dbConn);
            }
			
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
	<link href="editor.css" type="text/css" rel="stylesheet"/>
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
		<!-- page content -->
		<div class="right_col" role="main" style="font-size:medium">
			<div class="x_title">
                        <h2>اضافه کردن سوال
                            <small>شما می توانید به کمک این بخش سوالات چهارجوابه را وارد نمایید. </small>
                        </h2>          
            </div>
			<div class="row"> 
				<div class="col-md-12 col-sm-12 col-xs-12">
				<br/>
                <div class="x_panel">
                    <div class="x_title">
                        <h2>اضافه کردن
                            <small>سوالات چهارجوابه </small>
                        </h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
						<div class="text-error" style="color:red"><h5><?php echo isset($qbErrorMsg)? '<br />' .$qbErrorMsg.'<br /><br />': " "; ?></h5></div>
						<form class="queBankForm" role="form" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" accept-charset="utf-8">
							<div class="col-xs-offset-1 col-xs-10 col-xs-offset-1">
								<select id="category" name="category" class="form-control dropdown" required>
										<option value="">کتگوری را انتخاب کنید</option>
										<?php 
											$sql = "SELECT * FROM a1_categories ORDER BY category_id";
											$result = mysqli_query($dbConn, $sql) or die ('مشکل در ارتباط با ادمین در تماس شوید.' .mysqli_errno($dbConn));										
											while ($row = mysqli_fetch_array($result)) {
												echo "<option value=\"".$row["category_id"]."\"";
												if(isset($_POST['category'])&& $_POST['category'] == $row['category_id'])
														echo 'selected';
												echo ">".$row["name"]."</option>";   
											}
											
										?>
								</select>
								<select id="department" name="department" class="form-control dropdown"  required>
										<option value="">معاونیت را انتخاب کنید</option>
										<?php 
											$sql = "SELECT * FROM a1_departments ORDER BY department_id";
											$result = mysqli_query($dbConn, $sql) or die ('مشکل در ارتباط با ادمین در تماس شوید.' .mysqli_errno($dbConn));										
											while ($row = mysqli_fetch_array($result)) {
												echo "<option value=\"".$row["department_id"]."\"";
												if(isset($_POST['department'])&& $_POST['department'] == $row['department_id'])
														echo 'selected';
												echo ">".$row["name"]."</option>"; 
												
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
								<br/>
								<label for="question">سوالات</label>
								<textarea rows="5" cols="100" class="form-control resizable_textarea" maxlength="1000" name="question" placeholder="سوال را وارد نمایید" required="required" autofocus="autofocus"><?php if(isset($question)) { echo $question;} ?></textarea><br />
								<label for="options">گزینه ها</label>
								<div class="input-group">
									<span class="input-group-addon">
										<input type="radio" name="optradio1" value="optrd1" />
									</span>
									<input type="text" name="option1" class="form-control" required="required" autofocus="autofocus" value="<?php if(isset($option1)) { echo $option1;} ?>" placeholder="گزینه اول را وارد نمایید اگر این گزینه جواب درست است آن را انتخاب نمایید." />
								</div><br />
								<div class="input-group">
									<span class="input-group-addon">
										<input type="radio" name="optradio1" value="optrd2" />
									</span>
									<input type="text" name="option2" class="form-control" required="required" autofocus="autofocus" value="<?php if(isset($option2)) { echo $option2;} ?>" placeholder="گزینه دوم را وارد نمایید اگر این گزینه جواب درست است آن را انتخاب نمایید."/>
								</div><br />
								<div class="input-group">
									<span class="input-group-addon">
										<input type="radio" name="optradio1" value="optrd3"/>
									</span>
									<input type="text" name="option3" class="form-control" required="required" autofocus="autofocus" value="<?php if(isset($option3)) { echo $option3;} ?>" placeholder="گزینه سوم را وارد نمایید اگر این گزینه جواب درست است آن را انتخاب نمایید."/>
								</div><br />
								<div class="input-group">
									<span class="input-group-addon">
										<input type="radio" name="optradio1" value="optrd4"/>
									</span>
									<input type="text" name="option4" class="form-control" required="required" autofocus="autofocus" value="<?php if(isset($option4)) { echo $option4;} ?>" placeholder="گزینه ی چهارم را وارد نمایید اگر این گزینه درست است آن را انتخاب نمایید."/>
								</div><br />
									<div class="ln_solid"></div>
									<div class="form-group">
										<div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
											<a href="index.php" class="btn btn-primary">انصراف</a>
											<button name="addQBtn" type="submit" class="btn" style="background-color:#4DB6AC;color:white">ارسال</button>
										</div>
									</div>
								<br/>
							</div>
						</form>    
					</div>
				</div>
            </div>
			</div>
			<br/>
		</div>
		<!-- /page content -->
		<?php require("footer.php");
		?>
    </div>
</div>     
<!-- jQuery -->
<script src="../vendors/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Custom Theme Scripts -->
<script src="../build/js/custom.min.js"></script>
<script src="editor.js"></script>
<script>     
        $(document).ready(function(){
				//Change in department dropdown list will trigger this function and
				//generate dropdown options for deputy dropdown
			  $(document).on('change','#department', function() {
				var department_id = $(this).val();
				showDeputies(department_id);
			  });
			  //Change in deputy dropdown list will trigger this function and
			  //generate dropdown options for state dropdown
			  $(document).on('change','#deputy', function() {
				var deputy_id = $(this).val();
				var department_id = $('#department').val();
				showSubjects(deputy_id,department_id);
			  });
			});
			function showDeputies(department_id){
				if(department_id != "") {
				  $.ajax({
					url:"get_data.php",
					type:'POST',
					data:{department_id:department_id},
					success:function(response) {
					  //var resp = $.trim(response);
					  if(response != '') {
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
			}
			function showSubjects(deputy_id,department_id){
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
			}
</script>
</body>
</html>
