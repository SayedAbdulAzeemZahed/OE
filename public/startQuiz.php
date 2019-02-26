<?php
require_once('auth.php');
require_once('config.php');
$user_id = $_SESSION['user_id'];
$query= "select islogin from a1_users where id ='".$user_id."'";
$resultq = mysqli_query($dbConn, $query);
$rowq = mysqli_fetch_assoc($resultq);
if($rowq['islogin'] == 1){
header("location: logout.php");
exit();
}
$date=date_create('now')->format('dmY');
$qID=$date.''.$user_id;
$_SESSION['insert'] = 1;
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <!-- Meta, title, CSS, favicons, etc. -->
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
    <!-- iCheck -->
    <link href="../vendors/iCheck/skins/flat/green.css" rel="stylesheet">   
    <!-- Select2 -->
    <link href="../vendors/select2/dist/css/select2.min.css" rel="stylesheet">
    <!-- Custom Theme Style -->
    <link href="../build/css/custom.min.css" rel="stylesheet">
    <style>
    body, html{
      height: 100%;
      background: #222222;
      
  }
  input[type=radio]{
    width:1.2em;
    height:1em;
}
.sidenav {
  height: 100%;
  width: 15%;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: #26A69A;
  overflow-x: hidden;
  padding-top: 20px;
}
.sidenav a {
  padding: 6px 8px 6px 16px;
  text-decoration: none;
  font-size: 17px;
  color: white;
  display: block;
}
.main {
  margin-left: 160px; /* Same as the width of the sidenav */
  font-size: 28px; /* Increased text to enable scrolling */
  padding: 0px 10px;
}
@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 15px;}
}
.form-group {
    margin-bottom: -10px;
}
nav ul li{
  list-style:none;
  float:left;
 
}
.pagination a {
  color: black;
  float: left;
  padding: 8px 16px;
  text-decoration: none;
  transition: background-color .3s;
  cursor: pointer;
}
.pagination a:click {
    background-color: rgb(13, 71, 161);
}

.pagination a.active {
  background-color: rgb(13, 71, 161);
  color: white;
  cursor: pointer;
}

.pagination a:hover:not(.active) {background-color: #26A69A;}
</style>
</head>
<!-- /header content -->
<body class="nav-md">
    <script type="text/javascript">
        var timer = document.getElementById("timer");
        var redirect = "resultUser.php";
        var qID = <?php echo $qID ?>;
        localStorage.setItem("qID", qID);
        if(localStorage.getItem("counter")){
            if(localStorage.getItem("counter") == 0){
                localStorage.clear();
                window.location.href = redirect+"?quizID="+qID;
            }else{
                 var value = localStorage.getItem("counter");
            }
        }else{
             var value = 7200; 
        }

var counter = function (){
    var timer = document.getElementById("timer");
    var t =timer;
    if(value == 0){
      localStorage.clear();
      window.location.href = redirect+"?quizID="+qID;
  }else{
    value = parseInt(value)-1;
    localStorage.setItem("counter", value);
    var hour = Math.floor(value/(60*60));
    var min = Math.floor((value/60)-(hour*60));
    var sec = Math.floor(value - (hour*60*60) - (min*60));
    if (min < 10) min = '0' + min;
    if (sec < 10) sec = '0' +sec;
    timer.innerHTML = sec+" : "+min+" : "+hour; 
}
};
var interval = setInterval(function (){counter();}, 1000);
</script>
<div class="container body">
    <div class="main_container">
        <div class="col-md-12 col-sm-12 col-xs-12" style="font-size:1.2em">
            <div class="sidenav">
                <h4 style="color:white;font-style:bold;text-align:center;">
                    زمان باقی مانده - <span id="timer">
                        <script type="text/javascript">
                        </script>
                    </span>
                </h4>
                <hr>
                <h3 style="text-align:center;color:#1A237E">بازبینی سوالات</h3>
                <div id="goto1">
                </div>
                <div id="goto2">
                </div>
                <div id="goto3">
                </div>
                <div id="goto4">
                </div>
                <div id="goto5">
                </div>
            </div>
            <div class="x_panel">
                <div class="x_content">     
                    <h3 class="pull-right" style="color:#4DB6AC;font-size:large;margin-right:20px">
                        از بین چهار گزینه جواب خود را انتخاب کنید.<span>
                        </span>
                    </h3>                    
                    <br><br><br>
                    <div id="part1" style="width:85%">
                    </div>
                    <div id="part2" style="width:85%">
                    </div>
                    <div id="part3" style="width:85%">
                    </div>
                    <div id="part4" style="width:85%">
                    </div>
                    <div id="part5" style="width:85%">
                    </div>
                    <div class="ln_solid"></div>
                    <div class="form-group" id="next1">
                        <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                            <a onclick="nextStep(1)" class="btn btn-success" style="width:210px;">ادامه سوالات</a>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                            <a onclick="back1()" class="btn btn-warning" style="width:210px;display: none;" id="back1">بازگشت به سوالات قبل</a>
                            <a onclick="nextStep(2)" class="btn btn-success" style="width:210px;display: none;" id="next2">ادامه سوالات</a>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                            <a onclick="back2()" class="btn btn-warning" style="width:210px;display: none;" id="back2">بازگشت به سوالات قبل</a>
                            <a onclick="nextStep(3)" class="btn btn-success" style="width:210px;display: none;" id="next3">ادامه سوالات</a>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3">
                            <a onclick="back3()" class="btn btn-warning" style="width:210px;display: none;" id="back3">بازگشت به سوالات قبل</a>
                            <a onclick="nextStep(4)" class="btn btn-success" style="width:210px;display: none;" id="next4">ادامه سوالات</a>
                        </div>
                    </div>
                    <div class="form-group" >
                        <div class="col-md-9 col-sm-9 col-xs-12 col-md-offset-3" >
                            <a onclick="back4()" class="btn btn-warning" style="width:210px;display: none;" id="back4">بازگشت به سوالات قبل</a>
                            <a onclick="show_confirm()" class="btn btn-success" style="width:210px;display: none;" id="submit">ختم امتحان</a>
                            <h1 id="qcount"></h1>
                        </div>
                    </div>
                </div>

                <!-- ////////////////////////////////////////////////////////////////‌ Alert to count solved questions in each page -->
                <div class="modal fade" tabindex="-1" role="dialog" aria-labelledby="mySmallModalLabel" aria-hidden="true" id="mi-modal">
                  <div class="modal-dialog ">
                    <div class="modal-content">
                      <div class="modal-header">
                        
                          <h3 class="modal-title" style="color:red" > قابل توجه !</h3>
                      </div>
                      <div class="modal-body">
                          شما در این صفحه به تعداد <span id="notSolved"></span> سوال حل نشده دارید
                      </div>
                      <div class="modal-footer"> 
                        <button type="button" class="btn btn-default" id="modal-btn-no">بازدید</button>
                        <button type="button" class="btn btn-success" id="modal-btn-si">ادامه سوالات</button>    
                    </div>
                </div>
            </div>
        </div>

        <!-- ////////////////////////////////////////////////////////////////////// -->

        <div class="modal fade" id="confirmModal" role="dialog" id="confirmModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header" style="color:red">
                        شما در کل به تعداد  <span id="TotalNotsoved"> </span>  سوال حل نشده دارید
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                    </div>
                    <div class="modal-body">
                      <p>آیا مطمن هستید که می خواهید امتحان را ختم کنید؟</p>
                  </div>
                  <div class="modal-footer">
                      <button type="button" class="btn btn-default" aria-hidden="true" data-dismiss="modal">نخیر</button>
                      <button type="button" class="btn btn-success" onclick="ok_hit()">بله</button>
                      
                  </div>
              </div>
          </div>
      </div>
      <div class="pagination">
      <nav>
      <ul id="fast_access">
        <li><a onclick="nextQuestions4()" id="fast_access5" style="display: none;">5</a></li>
        <li><a onclick="nextQuestions3()" id="fast_access4" style="display: none;">4</a></li>
        <li><a onclick="nextQuestions2()" id="fast_access3" style="display: none;">3</a></li>
        <li><a onclick="nextQuestions()" id="fast_access2" style="display: none;">2</a></li>
        <li><a onclick="getQuestions()" id="fast_access1" style="display: none;">1</a></li>
        <li><a class="" style="background-color:rgb(13, 71, 161);color:white ;margin-left:10px !important;"> دسترسی سریع به صفحات: </a></li>
      </ul>
      </nav>
        </div>
  </div>
</div>
</div> 
                             
</div>
<!-- jQuery -->
<script src="../vendors/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap -->
<script src="../vendors/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="../vendors/iCheck/icheck.min.js"></script>
<script src="../vendors/select2/dist/js/select2.full.min.js"></script>
<!-- Custom Theme Scripts -->
<script src="../build/js/custom.min.js"></script>
<script type="text/javascript">
    var questionName=[];
    history.pushState(null, null, document.URL);
    window.addEventListener('popstate', function () {
        history.pushState(null, null, document.URL);
    });
    function disableF5(e) { if ((e.which || e.keyCode) == 116 || (e.which || e.keyCode) == 82) e.preventDefault(); };
    $(document).ready(function(){
        $('ul li a').click(function(){
    $('li a').removeClass("active");
    $(this).addClass("active");
});
        if(localStorage.getItem("part4")){
            nextQuestions4();
        }
        else if(localStorage.getItem("part3")){
            nextQuestions3();
        }
        else if(localStorage.getItem("part2")){
            nextQuestions2();
        }
        else if(localStorage.getItem("part1")){
            nextQuestions() ;
        }else{
            getQuestions();
            
        }
        $(document).on("keydown", disableF5);
        $(document).on('click','input[type="radio"]',function(){
            var user_answer = $(this).val();
            var name = this.name;
            localStorage.setItem(name, $(this).val());
            var id = $('#id'+name).val();
            console.log(name);
            var element = document.getElementById('a'+name);
            element.style.background = '#0D47A1';
            var question_id = $('#question_id'+name).val();
            var user_id = $('#user_id').val();
            var correct_answer = $('#correct_answer'+name).val();
            if(user_answer != ''){
                $.ajax({
                    url: 'saveChoice.php',
                    type: 'POST',
                    data: 
                    {
                        id : id,
                        question_id : question_id,
                        user_id : user_id,
                        user_answer : user_answer,
                        correct_answer : correct_answer,
                        quiz_id :  localStorage.getItem("qID")
                    },
                    success:function(data){
                        if(data != '')
                        {
                            $('#id'+name).val(data)
                        }
                    }
                });
            }
            
        });
    });    
    function getQuestions(){
		$('html,body').scrollTop(0);
        $("#part1").show();
        $("#part2").hide();
        $("#part3").hide();
        $("#part4").hide();
        $("#part5").hide();
        $("#next1").show();
        $("#next2").hide();
        $("#next3").hide();
        $("#next4").hide();
        $("#submit").hide();
        $("#back1").hide();
        $("#back2").hide();
        $("#back3").hide();
        $("#back4").hide();
        $("#goto1").show();
        $("#goto2").hide();
        $("#goto3").hide();
        $("#goto4").hide();
        $("#goto5").hide();
        if(localStorage.getItem("part1-load2")){
            $("#part1").html(JSON.parse(localStorage.getItem("part1-load2"))); 
            $("#goto1").html(JSON.parse(localStorage.getItem("goto1-load2"))); 
            $("#fast_access").show();
            $("#fast_access1").show();
            if(localStorage.getItem("questionsName#part1")){
                var questionName = JSON.parse(localStorage.getItem("questionsName#part1"));
                var countNotAttempt=0;
                for(var i=0;i<questionName.length; i++){
                    if(localStorage.getItem(questionName[i])){
                        var radios = document.getElementsByName(questionName[i]);
                        var val = localStorage.getItem(questionName[i]);
                        for(var j=0;j<radios.length;j++){
                            if(radios[j].value == val){
                               radios[j].checked = true;
                               countNotAttempt++;
                           }
                       }
                       var element = document.getElementById('a'+questionName[i]);
                       element.style.background = '#0D47A1';
                   }
               }
               
           }               
       }
       else{
        $.post("get_question.php", {
            category_id : 1,
            limit : 20,
            part:1,
            number:1
        },
        function (data, status) {
            var quiz = JSON.parse(data);
            $("#part1").html(quiz.questions);
            $("#goto1").html(quiz.atags);
            $("#fast_access").show();
            $("#fast_access1").show();
            localStorage.setItem("part1-load2",JSON.stringify(quiz.questions));
            localStorage.setItem("goto1-load2",JSON.stringify(quiz.atags));
            localStorage.setItem("questionID#part1",quiz.question_ids);
            localStorage.setItem("questionsName#part1",JSON.stringify(quiz.questionsName)); 
        }
        );  
    }
}
function nextQuestions(){
	$('html,body').scrollTop(0);
    $("#part1").hide();
    $("#part2").show();
    $("#part3").hide();
    $("#part4").hide();
    $("#part5").hide();
    $("#next1").hide();
    $("#next2").show();
    $("#next3").hide();
    $("#next4").hide();
    $("#submit").hide();
    $("#back1").show();
    $("#back2").hide();
    $("#back3").hide();
    $("#back4").hide();
    $("#goto1").hide();
    $("#goto2").show();
    $("#goto3").hide();
    $("#goto4").hide();
    $("#goto5").hide();
    localStorage.setItem("part1", "part1 already loaded!");
    if(localStorage.getItem("part2-load2")){
        $("#part2").html(JSON.parse(localStorage.getItem("part2-load2"))); 
        $("#goto2").html(JSON.parse(localStorage.getItem("goto2-load2"))); 
        $("#fast_access").show();
        $("#fast_access1").show();
        $("#fast_access2").show();
        if(localStorage.getItem("questionsName#part2")){
            var questionName = JSON.parse(localStorage.getItem("questionsName#part2"));
            for(var i=0;i<questionName.length; i++){
                if(localStorage.getItem(questionName[i])){
                    var radios = document.getElementsByName(questionName[i]);
                    var val = localStorage.getItem(questionName[i]);
                    for(var j=0;j<radios.length;j++){
                        if(radios[j].value == val){
                           radios[j].checked = true;
                       }
                   }   
                   var element = document.getElementById('a'+questionName[i]);
                   element.style.background = '#0D47A1';
               }
           }
       }   
   }
   else{
    $.post("get_question.php", {
        category_id : 1,
        limit : 20,
        part:2,
        number:21,
        questionIds:localStorage.getItem("questionID#part1")
    },
    function (data, status) {
        var quiz = JSON.parse(data);
        $("#part2").html(quiz.questions);
        $("#goto2").html(quiz.atags);
        $("#fast_access").show();
        $("#fast_access1").show();
        $("#fast_access2").show();
        localStorage.setItem("part2-load2",JSON.stringify(quiz.questions));
        localStorage.setItem("goto2-load2",JSON.stringify(quiz.atags));
        localStorage.setItem("questionID#part2",quiz.question_ids);
        localStorage.setItem("questionsName#part2",JSON.stringify(quiz.questionsName));
    }
    );  
}
}
function nextQuestions2(){
	$('html,body').scrollTop(0);
    $("#part1").hide();
    $("#part2").hide();
    $("#part3").show();
    $("#part4").hide();
    $("#part5").hide();
    $("#goto1").hide();
    $("#goto2").hide();
    $("#goto3").show();
    $("#goto4").hide();
    $("#goto5").hide();
    $("#next1").hide();
    $("#next2").hide();
    $("#next3").show();
    $("#next4").hide();
    $("#submit").hide();
    $("#back1").hide();
    $("#back2").show();
    $("#back3").hide();
    $("#back4").hide();
    localStorage.setItem("part2", "part2 already loaded!");
    if(localStorage.getItem("part3-load2")){
        $("#part3").html(JSON.parse(localStorage.getItem("part3-load2"))); 
        $("#goto3").html(JSON.parse(localStorage.getItem("goto3-load2"))); 
        $("#fast_access").show();
        $("#fast_access1").show();
        $("#fast_access2").show();
        $("#fast_access3").show();
        if(localStorage.getItem("questionsName#part3")){
            var questionName = JSON.parse(localStorage.getItem("questionsName#part3"));
            for(var i=0;i<questionName.length; i++){
                if(localStorage.getItem(questionName[i])){
                    var radios = document.getElementsByName(questionName[i]);
                    var val = localStorage.getItem(questionName[i]);
                    for(var j=0;j<radios.length;j++){
                        if(radios[j].value == val){
                           radios[j].checked = true;
                       }
                   }
                   var element = document.getElementById('a'+questionName[i]);
                   element.style.background = '#0D47A1';                               
               }
           }
       }   
   }
   else{
    $.post("get_question.php", {
        category_id : 1,
        limit : 20,
        part:3,
        number:41,
        questionIds:localStorage.getItem("questionID#part2")+','+localStorage.getItem("questionID#part1")
    },
    function (data, status) {
        var quiz = JSON.parse(data);
        $("#part3").html(quiz.questions);
        $("#goto3").html(quiz.atags);
        $("#fast_access").show();
        $("#fast_access1").show();
        $("#fast_access2").show();
        $("#fast_access3").show();
        localStorage.setItem("part3-load2",JSON.stringify(quiz.questions));
        localStorage.setItem("goto3-load2",JSON.stringify(quiz.atags));
        localStorage.setItem("questionID#part3",quiz.question_ids);
        localStorage.setItem("questionsName#part3",JSON.stringify(quiz.questionsName));
    }
    );  
}
}
function nextQuestions3(){
	$('html,body').scrollTop(0);
    $("#part1").hide();
    $("#part2").hide();
    $("#part3").hide();
    $("#part4").show();
    $("#part5").hide();
    $("#goto1").hide();
    $("#goto2").hide();
    $("#goto3").hide();
    $("#goto4").show();
    $("#goto5").hide();
    $("#next1").hide();
    $("#next2").hide();
    $("#next3").hide();
    $("#next4").show();
    $("#submit").hide();
    $("#back1").hide();
    $("#back2").hide();
    $("#back3").show();
    $("#back4").hide();
    localStorage.setItem("part3", "part3 already loaded!");
    if(localStorage.getItem("part4-load2")){
        $("#part4").html(JSON.parse(localStorage.getItem("part4-load2"))); 
        $("#goto4").html(JSON.parse(localStorage.getItem("goto4-load2")));
        $("#fast_access").show();
        $("#fast_access1").show();
        $("#fast_access2").show();
        $("#fast_access3").show(); 
        $("#fast_access4").show(); 
        if(localStorage.getItem("questionsName#part4")){
            var questionName = JSON.parse(localStorage.getItem("questionsName#part4"));
            for(var i=0;i<questionName.length; i++){
                if(localStorage.getItem(questionName[i])){
                    var radios = document.getElementsByName(questionName[i]);
                    var val = localStorage.getItem(questionName[i]);
                    for(var j=0;j<radios.length;j++){
                        if(radios[j].value == val){
                           radios[j].checked = true;
                       }
                   }
                   var element = document.getElementById('a'+questionName[i]);
                   element.style.background = '#0D47A1';       
               }
           }
       }   
   }
   else{
    $.post("get_question.php", {
        category_id : 2,
        limit : 20,
        part:4,
        number:61
    },
    function (data, status) {
        console.log(data);
        var quiz = JSON.parse(data);
        $("#part4").html(quiz.questions);
        $("#goto4").html(quiz.atags);
        $("#fast_access").show();
        $("#fast_access1").show();
        $("#fast_access2").show();
        $("#fast_access3").show(); 
        $("#fast_access4").show(); 
        localStorage.setItem("part4-load2",JSON.stringify(quiz.questions));
        localStorage.setItem("goto4-load2",JSON.stringify(quiz.atags));
        localStorage.setItem("questionID#part4",quiz.question_ids);
        localStorage.setItem("questionsName#part4",JSON.stringify(quiz.questionsName));
    }
    );  
}
}
function nextQuestions4(){
	$('html,body').scrollTop(0);
    $("#part1").hide();
    $("#part2").hide();
    $("#part3").hide();
    $("#part4").hide();
    $("#part5").show();
    $("#goto1").hide();
    $("#goto2").hide();
    $("#goto3").hide();
    $("#goto4").hide();
    $("#goto5").show();
    $("#next1").hide();
    $("#next2").hide();
    $("#next3").hide();
    $("#next4").hide();
    $("#submit").show();
    $("#back1").hide();
    $("#back2").hide();
    $("#back3").hide();
    $("#back4").show();
    localStorage.setItem("part4", "part4 already loaded!");
    if(localStorage.getItem("part5-load2")){
        $("#part5").html(JSON.parse(localStorage.getItem("part5-load2"))); 
        $("#goto5").html(JSON.parse(localStorage.getItem("goto5-load2"))); 
        $("#fast_access").show();
        $("#fast_access1").show();
        $("#fast_access2").show();
        $("#fast_access3").show(); 
        $("#fast_access5").show(); 
        if(localStorage.getItem("questionsName#part5")){
            var questionName = JSON.parse(localStorage.getItem("questionsName#part5"));
            for(var i=0;i<questionName.length; i++){
                if(localStorage.getItem(questionName[i])){
                    var radios = document.getElementsByName(questionName[i]);
                    var val = localStorage.getItem(questionName[i]);
                    for(var j=0;j<radios.length;j++){
                        if(radios[j].value == val){
                           radios[j].checked = true;
                       }
                   }
                   var element = document.getElementById('a'+questionName[i]);
                   element.style.background = '#0D47A1';
               }
           }
       }   
   }
   else{
    $.post("get_question.php", {
        category_id : 2,
        limit : 20,
        part:5,
        number:81,
        questionIds:localStorage.getItem("questionID#part4")
    },
    function (data, status) {
        var quiz = JSON.parse(data);
        $("#part5").html(quiz.questions);
        $("#goto5").html(quiz.atags);
        $("#fast_access").show();
        $("#fast_access1").show();
        $("#fast_access2").show();
        $("#fast_access3").show(); 
        $("#fast_access5").show(); 
        localStorage.setItem("part5-load2",JSON.stringify(quiz.questions));
        localStorage.setItem("goto5-load2",JSON.stringify(quiz.atags));
        localStorage.setItem("questionID#part5",quiz.question_ids);
        localStorage.setItem("questionsName#part5",JSON.stringify(quiz.questionsName));
    }
    );  
}
}
function back1(){
    localStorage.removeItem('part1');
    $("#part2").hide();
    $("#next2").hide();
    $("#part1").show();
    $("#next1").show();
    getQuestions(); 
}
function back2(){
    localStorage.removeItem('part1');
    localStorage.removeItem('part2');
    $("#part3").hide();
    $("#next3").hide();
    $("#part2").show();
    $("#next2").show();
    nextQuestions();
}
function back3(){
    localStorage.removeItem('part1');
    localStorage.removeItem('part2');
    localStorage.removeItem('part3');
    $("#part4").hide();
    $("#next4").hide();
    $("#part3").show();
    $("#next3").show();
    nextQuestions2();
}
function back4(){
    localStorage.removeItem('part1');
    localStorage.removeItem('part2');
    localStorage.removeItem('part3');
    localStorage.removeItem('part4');
    $("#part5").hide();
    $("#submit").hide();
    $("#part4").show();
    $("#next4").show();
    nextQuestions3();
}
var modalConfirm = function(callback){
  $("#modal-btn-si").on("click", function(){
    callback(true);
    $("#mi-modal").modal('hide');
});
  
  $("#modal-btn-no").on("click", function(){
    callback(false);
    $("#mi-modal").modal('hide');
});
};

modalConfirm(function(confirm){
  if(confirm){

    $("#result").html("CONFIRMADO");
}else{
    
    $("#result").html("NO CONFIRMADO");
}
}); 


function nextStep(step)
{
    
    if(step==1)
    {
        var countNotAttempt=0;
        if(localStorage.getItem("questionsName#part1")){
            var questionName = JSON.parse(localStorage.getItem("questionsName#part1"));
            
            for(var i=0;i<questionName.length; i++){
                if(localStorage.getItem(questionName[i])){
                    
                    countNotAttempt++;
                }
            }
            
        }
        countNotAttempt=questionName.length-countNotAttempt;
        $('#notSolved').html(countNotAttempt);
        $("#mi-modal").modal('show');
        modalConfirm(function(confirm,){
           if(confirm){
                       nextQuestions();
                   }else{ 
                   }
               }); 
    }
    else if(step==2)
    {
                // count Not-Solved_Q From step one 
                if(localStorage.getItem("questionsName#part2")){
                    var questionName = JSON.parse(localStorage.getItem("questionsName#part2"));
                    var countNotAttempt=0;
                    for(var i=0;i<questionName.length; i++){
                        if(localStorage.getItem(questionName[i])){
                            
                            countNotAttempt++;
                        }
                    } 
                }           
                countNotAttempt=questionName.length-countNotAttempt;    
                $('#notSolved').html(countNotAttempt);
                $("#mi-modal").modal('show');

                modalConfirm(function(confirm,){
                   if(confirm){
                       nextQuestions2();
                   }else{
                   }
               }); 
            }
            else if(step==3)
            {
                if(localStorage.getItem("questionsName#part3")){
                    var questionName = JSON.parse(localStorage.getItem("questionsName#part3"));
                    var countNotAttempt=0;
                    for(var i=0;i<questionName.length; i++){
                        if(localStorage.getItem(questionName[i])){
                            
                            countNotAttempt++;
                        }
                    }
                }           
                countNotAttempt=questionName.length-countNotAttempt;    
                $('#notSolved').html(countNotAttempt);
                $("#mi-modal").modal('show');

                modalConfirm(function(confirm,){
                   if(confirm){
                       nextQuestions3();
                   }else{
                   }
               }); 
                
            }
            else if(step==4)
            {
                if(localStorage.getItem("questionsName#part4")){
                    var questionName = JSON.parse(localStorage.getItem("questionsName#part4"));
                    var countNotAttempt=0;
                    for(var i=0;i<questionName.length; i++){
                        if(localStorage.getItem(questionName[i])){
                            
                            countNotAttempt++;
                        }
                    }
                }           
                countNotAttempt=questionName.length-countNotAttempt;    
                $('#notSolved').html(countNotAttempt);
                $("#mi-modal").modal('show');

                modalConfirm(function(confirm,){
                   if(confirm){
                       nextQuestions4();
                   }else{
                   }
               }); 
                
            }
        }
        function show_confirm(){
                    $.post("getNotSolvedQuestion.php", {
                        
                    },
                    function (data, status) {
                        $("#TotalNotsoved").html(data);
                        
                    });
            
            $('#confirmModal').modal('show');
        }
        function ok_hit(){
            $('#confirmModal').modal('hide');
            localStorage.setItem("counter", 0);
            var qcount=0;
            
            console.log(document.getElementById("timer").innerHTML);
            $.post("countquestion.php", {           
                    },
                    function (data, status) {
                        
                       window.location.href = "resultUser.php"+"?quizID="+qID+"&qcount="+data +"&t="+t +"&time="+document.getElementById("timer").innerHTML;                
                    });
            localStorage.clear();  
        }    
    </script>
</body>
</html>