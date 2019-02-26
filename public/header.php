<?php
$userid = $_SESSION['user_id'];
$sql = "SELECT * FROM a1_users WHERE ID = " .(int) $userid;
$result = mysqli_query($dbConn, $sql);

$row = mysqli_fetch_assoc($result);

$a = $b = $c = $d = $e = $f = $g = $h = " ";

switch (basename($_SERVER['SCRIPT_NAME'])) {
    case 'index.php' :
        $a = " class='active' ";
        break;
    case "users.php":
        $b = " class='active' ";
        break;
    case 'subjectsManagment.php':
        $e = " class='active' ";
        break;
	case 'departmentsManagment.php':
        $d = " class='active' ";
        break;
	case 'deputiesManagment.php':
        $c = " class='active' ";
        break;
	case 'categoriesManagment.php':
        $g = " class='active' ";
        break;
	case 'examsManagment.php':
        $h = " class='active' ";
        break;
    case "results.php":
        $f = " class='active' ";
        break;
} 
?>
		<div class="col-md-3 left_col hidden-print" style="font-size:medium">
            <div class="left_col scroll-view">
                <div class="navbar nav_title" style="border: 0;color:white;padding-right:10px">
                    <br/><h4>منوی اصلی</h4>
                </div>
                <div class="clearfix"></div>
                <br/>
                <!-- sidebar menu -->
                <div id="sidebar-menu" class="main_menu_side hidden-print main_menu">
                    <div class="menu_section">
                        <ul class="nav side-menu">
                            <li <?php echo $a;?>><a href="index.php"><i class="fa fa-question"></i> مدیریت سوالات</a></li>
                            <li <?php echo $b;?>><a href="users.php"><i class="fa fa-group"></i> مدیریت کاربران </a></li>                                                    
                            <li <?php echo $d;?>><a href="departmentsManagment.php"><i class="fa fa-institution"></i> مدیریت معاونیت ها </a></li>                                                           
                            <li <?php echo $c;?>><a href="deputiesManagment.php"><i class="fa fa-edit"></i> مدیریت ریاست ها </a></li>                                                           
                            <li <?php echo $e;?>><a href="subjectsManagment.php"><i class="fa fa-edit"></i> مدیریت بست ها </a></li>                                                           
                            <li <?php echo $g;?>><a href="categoriesManagment.php"><i class="fa fa-folder-open-o"></i> مدیریت کتگوری ها </a></li>                                                           
                            <li <?php echo $h;?>><a href="examsManagment.php"><i class="fa fa-calendar"></i> مدیریت امتحانات</a></li>                                                           
                            <li <?php echo $f;?>><a href="results.php"><i class="fa fa-file-excel-o"></i> نتیجه امتحانات </a></li>                                                         
                        </ul>
                    </div>
                </div>
                <!-- /sidebar menu -->
                <!-- /menu footer buttons -->
                <div class="sidebar-footer hidden-small">
                    <a data-toggle="tooltip" data-placement="top" title="تمام صفحه" onclick="toggleFullScreen();">
                        <span class="glyphicon glyphicon-fullscreen" aria-hidden="true"></span>
                    </a>
                    <a data-toggle="tooltip" data-placement="top" title="خروج" href="logout.php">
                        <span class="glyphicon glyphicon-off" aria-hidden="true"></span>
                    </a>
                </div>
                <!-- /menu footer buttons -->
            </div>
        </div>
        <!-- top navigation -->
        <div class="top_nav hidden-print">
            <div class="nav_menu">
                <nav>
                    <div class="nav toggle">
                        <a id="menu_toggle"><i class="fa fa-bars"></i></a>
                    </div>
                    <ul class="nav navbar-nav navbar-right">
                        <li class="">
                            <a href="javascript:;" class="user-profile dropdown-toggle" data-toggle="dropdown"
                               aria-expanded="false"><?php echo $row['name'];?>  <span class=" fa fa-angle-down"></span>
                            </a>
                            <ul class="dropdown-menu dropdown-usermenu pull-right">
                                <li><a href="profile.php"><i class="glyphicon glyphicon-user pull-left"></i> پروفایل</a></li>
                                <li><a href="logout.php"><i class="fa fa-sign-out pull-right"></i> خروج</a></li>
                            </ul>
                        </li> 
						<h4 style="padding-top:0.5em;margin-left:6em;color:#4DB6AC">سیستم مدیریتی امتحانات ادارۀ ملی احصائیه و معلومات</h4>
                    </ul>
                </nav>
			</div>
		</div>      
		<!-- /top navigation -->
        <!-- /header content -->