<?php
include("../connect.php");
session_start();
$sid=$_SESSION['stf'];
$ssel=  mysqli_query($dbcon,"select * from staff_reg where uid='$sid'");

if(mysqli_num_rows($ssel)>0)
{
    $sr=mysqli_fetch_row($ssel);
}
$shid=$sr[1];
$hn=mysqli_query($dbcon,"select * from hosreg where uid='$shid'");
if(mysqli_num_rows($hn)>0)
{
    $shr=mysqli_fetch_row($hn);
}

if(isset($_GET['cid']))
{
$cid=$_GET['cid'];
}
else
{
    header("location:staffhome.php");
}
                                                   
if(isset($_POST['psub']))
{
   $pnm=$_POST['pnm'];
    $prd=$_POST['prd'];
     $pdt=$_POST['pdt'];
      $psl=$_POST['psl'];
       $pfnm=$_POST['pfnm'];
        $padr=$_POST['padr'];
         $pcn=$_POST['pcn'];
          $pem=$shid;
          $pdoc=$_POST['pdoc'];
          $pcid=$_POST['pcid'];
          
          $pins=  mysqli_query($dbcon,"insert into ptreg values('','$pnm','$prd','$pdt','$psl','$pfnm','$padr','$pcn','$pem','$pdoc','$pcid')");
   if($pins>0)
   {
       $up=mysqli_query($dbcon,"update image set status=5 where acc_id='".$_GET['aid']."' and hid='$shid'");
       header("location:patientreg.php?psuc=1");
   }
 else {
    header("location:patientreg.php?psuc=2");   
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">EMERGENCY REGISTRATION</h1>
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
        
       
            <div class="row"id="client">
                
                
                <div class="row pt-md-0">
                            <div class="col-lg-7 contact-agileits-w3layouts">
                            <form method="post">
                                        
                                        <table class="table table-bordered">
                                            <tr>
                                                <th style="color: gray;text-align: left">
                                                    NAME
                                                </th>
                                                <th style="color: gray">
                                                    <input type="text"name="pnm"class="form-control">
                                                </th>
                                            </tr>
                                            
                                            <tr>
                                                <th style="color: gray;">
                                                    GENDER
                                                </th>
                                                <th>
                                                    <input type="radio"name="prd" value="male"/>Male
                                                    <input type="radio"name="prd" value="female"/>Female
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    DOB
                                                </th>
                                                <th>
                                                    <input type="date"name="pdt"class="form-control">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                   MARITAL STATUS
                                                </th>
                                                <th>
                                                    <select name="psl"class="form-control">
                                                        <option value="single">single</option>
                                                        <option value="single">married</option>
                                                        <option value="single">divorced</option>
                                                    </select>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    FATHER'S NAME
                                                </th>
                                                <th>
                                                    <input type="text"name="pfnm"class="form-control">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    ADDRESS
                                                </th>
                                                <th>
                                                    <textarea name="padr" class="form-control"></textarea>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    CONTACT NO
                                                </th>
                                                <th>
                                                    <input type="text"name="pcn"class="form-control">
                                                </th>
                                            </tr>
                                            
                                            
                                            <tr>
                                                <th style="color: gray">
                                                    REGISTER UNDER DOCTOR
                                                </th>
                                                <th>
                                                    <select name="pdoc" class="form-control">
                                                        <option value="----Choose one----">
                                                            
                                                        </option>
                                                        <?php
                                                        $sdoc=  mysqli_query($dbcon,"select * from add_doc where hid='$shid'");
                                                        if(mysqli_num_rows($sdoc)>0)
                                                        {
                                                            while ($rdoc=  mysqli_fetch_row($sdoc))
                                                            {
                                                                
                                                            
                                                        ?>
                                                        <option value="<?php echo $rdoc[1] ?>"><?php echo $rdoc[3] ?></option>
                                                        
                                                        <?php
                                                            }
                                                        }
                                                        ?>
                                                       </select>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    COMMUNICATION ID
                                                </th>
                                                <th>                                                    
                                                    <input type="text"name="pcid"class="form-control" value="<?php echo $cid ?>">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th colspan="2">
                                                    <input type="submit"name="psub"value="PROCEED"class="btn btn-sm btn-primary">
                                                    
                                                </th>
                                            </tr>
                                        </table>
                                        <?php
                                        if(isset($_GET['psuc']))
                                        {
                                            if($_GET['psuc']=="1")
                                            {
                                                echo "Data saved successfully";
                                            }
                                            if($_GET['psuc']=="2")
                                            {
                                                echo "Error found! try again!";
                                            }
                                        }
                                        
                                        
                                        ?>
                                    </form>
                            
                            
                            </div>
                            <div class="col-lg-5 regstr-r-w3-agileits mt-lg-0 mt-5">
                            
                                <img style="width: 100%; height: 700px" src="../gif/medicine-form-pen-medical.jpg">  
                                
                            
                            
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