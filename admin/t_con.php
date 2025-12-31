<?php
include("../connect.php");
session_start();
$admn=$_SESSION['adm'];



?>
<?php

if($_SESSION['adm'])
{
    
}
 else
     {
    header("location:../index.php");    
}
?>
<?php

if(isset($_POST['add']))
{
    $nme=$_POST['nm'];
    $addr=$_POST['addr'];
    $stat=$_POST['stat'];
    $dist=$_POST['dist'];
    $uid=$_POST['uid'];
    $pass=$_POST['pass'];
    $con=$_POST['con'];
    
    $in=  mysqli_query($dbcon,"insert into t_control values('','$nme','$stat','$dist','$addr','$con','$uid','$pass','1')");
   $logn=mysqli_query($dbcon,"insert into user_login values('','$uid','$pass','control','1')" );
    if($in>0)
    {
        header("location:t_con.php?succ=1");
    }
 else {
        header("location:t_con.php?succ=2");    
    }
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title><?php echo $title ?></title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="../temp/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700;900&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="../temp/lib/animate/animate.min.css" rel="stylesheet">
    <link href="../temp/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="../temp/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../temp/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="../temp/css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-grow text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
    <?php
    
    include 'menu.php';
    
    ?>
    <!-- Navbar End -->


    <!-- Page Header Start -->
    <div class="container-fluid page-header py-5 mb-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <h1 class="display-3 text-white mb-3 animated slideInDown">ADD_TRAFFIC_CONTROL</h1>
            <nav aria-label="breadcrumb animated slideInDown">
                <ol class="breadcrumb text-uppercase mb-0">
                    <li class="breadcrumb-item"><a class="text-white" href="#"><?php echo $title ?></a></li>
                    
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header End -->


    <!-- Contact Start -->
    <div class="container-xxl py-5">
        <div class="container">
        
        <div class="form-group">
						
						
            <div class="row"id="client">
                
                
                <div class="row pt-md-0">
                    <div class="col-lg-12">
                        <form method="post">
                                       
                                        <table class="table table-bordered ">
                                            <tr>
                                                <th>
                                                    NAME
                                                </th>
                                                <th>
                                                    <input type="text"name="nm" onkeyup="nme(this.value)" class="form-control"required=""><span id="np3"></span>


                                                </th>
                                            </tr>
                                           
                                            <script type="text/javascript">
                               function loaddistrict(x)
                               {
                                   var xmlhttp = new XMLHttpRequest();
                                    xmlhttp.onreadystatechange = function() {
                                        if (xmlhttp.readyState == 4 && xmlhttp.status == 200) {

                                            document.getElementById("dis").innerHTML = xmlhttp.responseText;
                                        }
                                    };
                                    xmlhttp.open("GET", "load_districtindex.php?x=" + x, true);
                                    xmlhttp.send();
                               }
                               
                            </script>
                                            <tr>
                                                <th>
                                                    State
                                                </th>
                                                <th>
                                                   <select name="stat" id="stat" class="form-control" required="required" onchange="loaddistrict(this.value);loadst_hos(this.value)">
                                        <option value="">---Choose One--</option>
                                        <?php
                                        $sel_state=mysqli_query($dbcon,"select * from state");
                                        while($r_state=mysqli_fetch_row($sel_state))
                                        {
                                            ?>
                                        <option value="<?php echo $r_state[0] ?>"><?php echo $r_state[1] ?></option>
                                       <?php
                                        }
                                        ?>
                                    </select>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>
                                                    District
                                                </th>
                                                <th>
                                                   <span id="dis">
                                        <select name="dist" class="form-control" required="required">
                                        <option value="">Choose One</option>
                                        </select>
                                    </span>
                                                </th>
                                            </tr>
                                             <tr>
                                                <th>
                                                    ADDRESS
                                                </th>
                                                <th>
                                                    <textarea name="addr" class="form-control"required=""></textarea>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th>
                                                    Contact
                                                </th>
                                                <th>
                                                    <input type="text" name="con" class="form-control"required=""onkeyup="chkc(this.value)" /><span id="o3"></span>
                                                </th>
                                            </tr>
                                            
                                            <tr>
                                                <th>
                                                    USER_ID
                                                </th>
                                                <th>
                                                    <input type="text" name="uid" class="form-control"required="">
                                                </th>
                                            </tr>
                                            
                                            <tr>
                                                <th>
                                                    PASSWORD
                                                </th>
                                                <th>
                                                    <input type="password" name="pass" class="form-control" id="psw" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" required="">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th colspan="2">
                                                    <input type="submit"name="add"value="ADD"class="btn btn-sm btn-success">
                                                </th>
                                            </tr>
                                        </table>
                                        <?php
                                        if(isset($_GET['succ']))
                                        {
                                            if($_GET['succ']=="1")
                                            {
                                                echo"Hospital registered successfully";
                                            }
                                            if($_GET['succ']=="2")
                                            {
                                                echo"Error found!Try again";
                                            }
                                        }
                                            
                                            ?>
                                </form>
                    </div>
                            
			</div>
            </div>
		</div>
        
        
        </div>
    </div>
    <!-- Contact End -->


    <!-- Footer Start -->
    <div class="container-fluid bg-dark text-light footer mt-5 pt-5 wow fadeIn" data-wow-delay="0.1s">
       
        <div class="container">
            <div class="copyright">
                <div class="row">
                    <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        &copy; <a class="border-bottom" href="#"><?php echo $title ?></a>, All Right Reserved.
                    </div>
                    <div class="col-md-6 text-center text-md-end">
                        <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                        Designed By <a class="border-bottom" href="#">Trinity Technologies</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../temp/lib/wow/wow.min.js"></script>
    <script src="../temp/lib/easing/easing.min.js"></script>
    <script src="../temp/lib/waypoints/waypoints.min.js"></script>
    <script src="../temp/lib/counterup/counterup.min.js"></script>
    <script src="../temp/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="../temp/lib/tempusdominus/js/moment.min.js"></script>
    <script src="../temp/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="../temp/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="../temp/js/main.js"></script>
</body>

</html>