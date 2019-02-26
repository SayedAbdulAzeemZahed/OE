<?php
require_once('auth.php');
require_once('adminRule.php');
require_once('expireSession.php');
require_once('utf.php');
require_once ('config.php');
require_once ('validator.php');
	$quiz_id = $_GET['quiz_id'];
	$sql = "SELECT user_id FROM a1_user_answers WHERE quiz_id=$quiz_id";
	$result = mysqli_query($dbConn, $sql);
	$row= $result->fetch_assoc();
	$user_id = $row['user_id'];
	$sql1 = "SELECT u.name,u.exam_id,s.subject,s.subject_id FROM a1_users as u,a1_subjects as s WHERE u.subject_id=s.subject_id AND u.id = $user_id ";
	$result1 = mysqli_query($dbConn, $sql1);
	$row1=mysqli_fetch_row($result1);
	$sql2 = "SELECT inserted_timestamp,score,scoreDes FROM `a1_users_result` WHERE `quiz_id` = $quiz_id ";
	$result2 = mysqli_query($dbConn, $sql2);
//$score = mysqli_fetch_object($result)->score;
	$row2= $result2->fetch_assoc();
	$sql3 = "SELECT e.representative,e.	examiner FROM a1_exam as e WHERE e.exam_id=$row1[1]";
	$result3 = mysqli_query($dbConn, $sql3);
	$row3=mysqli_fetch_row($result3);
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
	@page {
		margin-bottom: 3cm;
	}
	@media print {
		table, tbody{ 
			display: block; 
		}
		
	}
	tr{
			page-break-after  : auto | always;
			page-break-before : auto | always;
			page-break-inside : auto ;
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
		<a class="btn hidden-print" onclick="window.print();" style="background-color:#4DB6AC;color:white;width:200px;margin:20px 20px 20px">پرینت</a>
				<div class="col-md-12 col-sm-12 col-xs-12" style="font-size:medium">
                <div class="x_panel">
                    <div class="x_title">
                        <h2>لیست از سوالات و جوابات
                            <small>این بخش برای مشاهده جوابات کاربر می باشد</small>
                        </h2>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                                        <table class="table table-striped">
                                            <thead>
                                            <tr>
                                                <th>نام و تخلص</th>
                                                <th>بست</th>
                                                <th>ممتحن</th>
                                                <th>نام نماینده</th>
                                                <th>تاریخ امتحان</th>
                                                <th>مجموع نمره</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            <tr>
                                                <td><?php echo $row1[0]; ?></td>
                                                <td><?php echo $row1[2]; ?></td>
                                                <td><?php echo $row3[1]; ?></td>
                                                <td><?php echo $row3[0]; ?></td>
                                                <td><?php $timestamp = strtotime($row2['inserted_timestamp']);$date = date('Y-m-d', $timestamp); echo $date;?></td>
                                                <td><?php echo ((int)$row2['score'] + (int)$row2['scoreDes']) ?></td>
                                            </tr>
                                            </tbody>
                                        </table>
							<h4 style="color:#4DB6AC">سوالات چهارجوابه</h4>
							<?php
								$data = '<table class="table table-striped">
                                            <thead>
                                            <tr>
                                                <th>نمبر</th>
                                                <th>سوال</th>
                                                <th>جواب کاربر</th>
                                                <th>جواب درست</th>
                                            </tr>
                                            </thead><tbody>';
							$sql = "SELECT q.question,u.user_answer,u.correct_answer,u.user_id FROM a1_user_answers as u,a1_question_bank as q WHERE u.quiz_id=$quiz_id AND u.question_id=q.question_id";
							$result = mysqli_query($dbConn, $sql);
							if(mysqli_num_rows($result) > 0)
							{
								$number=1;
									while($row = mysqli_fetch_assoc($result))
									{	
										$data .= '
                                            <tr>	
                                                <td>'. $number.'</td>
                                                <td>'.$row['question'].'</td>
                                                <td>'.$row['user_answer'].'</td>
                                                <td>'.$row['correct_answer'].'</td>
                                            </tr>';
									$number++;
									}
							}else
								{
									// records now found 
									$data .= '<tr><td colspan="4">نتیجه ای موجود نمی باشد.</td></tr>';
								}
								$data .= '</tbody></table>';
								echo $data;	
								mysqli_close($dbConn);
								?>	
                    </div>
					<a class="btn hidden-print pull-left" href="resultsList.php?exam_id=<?php echo $_GET['exam_id']?>&id=<?php echo $row1[3]?>" style="background-color:#4DB6AC;color:white;width:200px;">بازگشت</a>
                </div>
		<!-- /page content -->	
		</div>
    </div>
</div><?php require("footer.php");?>
<!-- jQuery -->
<script src="../vendors/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- Custom Theme Scripts -->
<script src="../build/js/custom.min.js"></script>
</body>
</html>
