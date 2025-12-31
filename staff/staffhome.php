<?php
include("../connect.php");
session_start();
$sid=$_SESSION['stf'];
$ssel=  mysqli_query($dbcon,"select * from staff_reg where uid='$sid'");
if(mysqli_num_rows($ssel)>0)
{
    $sr=mysqli_fetch_row($ssel);
    $shid=$sr[1];
}
else{
    header("location:login.php");
}
$hn=mysqli_query($dbcon,"select * from hosreg where uid='$shid'");
if(mysqli_num_rows($hn)>0)
{
    $shr=mysqli_fetch_row($hn);
    $id=$shr[8];
}
if(isset($_GET['t']))
{
$emer=$_GET['t'];
$ein=mysqli_query($dbcon,"update image set status='1' where id='$emer'");
//
if($ein>0)
{
    header("location:staffhome.php");
}
 else {
     header("location:staffhome.php");
}
}

if(isset($_GET['p']))
{
$emerg=$_GET['p'];
$eins=mysqli_query($dbcon,"update image set status='2' where id='$emerg'");

if($eins>0)
{
    header("location:staffhome.php");
}
 else {
    header("location:staffhome.php");
}
}
?>
<?php
if($_SESSION['stf'])
{
    
}
 else
     {
    header("location:../index.php");    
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">EMERGENCY</h1>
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
            
            <div class="row">
                           
				<?php
                                   
                                            $msl=  mysqli_query($dbcon,"select * from image where hid='$id' and dt='".date('Y-m-d')."' order by id desc");
                                            if(mysqli_num_rows($msl)>0)
                                            {
                                                while ($mr=mysqli_fetch_row($msl))
                                                {
                                            ?>
                                           
				<div class="col-lg-6 col-md-6">
					<div class="card border-0 med-blog">
						<div class="card-header p-0">
                                                    <img class="card-img-bottom" style="width: 100%;height: 220px" src="../pic/<?php echo $mr[3] ?>" alt="image">
						</div>
						<div class="card-body border border-top-0">
							<div class="mb-3">
                                                            <h5 class="blog-title card-title m-0">
                                                                
                                                                
                                                               
                                                   <?php
                                                   if($mr[6]=="1")
                                                   {
                                                       
                                                   ?> 
                                                    <a href="" style="text-decoration: none; text-align: center;border-radius: 50px;display:  block;width: 80px;background-color: steelblue;border-color: black;color: white">Approved</a>
                                               <?php
                                                   }
                                                   
                                                   else if($mr[6]=="2")
                                                   {
                                                   ?>
                                                    <a href="" style="text-decoration: none; text-align: center;border-radius: 50px;display:  block;width: 80px;background-color: red;border-color: black;color: white">Rejected</a>
                                               <?php
                                                   }
                                                   else if($mr[6]=="3")
                                                   {
                                                   ?>
                                                    <span class="label label-success"><a target="_BLANK" href="hcommunication.php?aid=<?php echo $mr[1] ?>">Patients Selected Your Hospital</a></span>
                                               <?php
                                                   }
                                                   else if($mr[6]=="4")
                                                   {
                                                   ?>
                                                    <span>They are Moved to Other Hospital</span>
                                               <?php
                                                   }
                                                   else if($mr[6]=="5")
                                                   {
                                                   ?>
                                                    <span>Admitted</span>
                                               <?php
                                                   }
                                                   
                                                   else
                                                    {
                                                   ?>
                                                    
                                                    <a href="staffhome.php?t=<?php echo $mr[0]?>" style="text-decoration: none; text-align: center;border-radius: 50px;display:  block;width: 80px;background-color: green;border-color: black;color: white">Approve</a>
                                               
                                                    
                                                    <br>
                                                    <a href="staffhome.php?p=<?php echo $mr[0]?>" style="text-decoration: none; text-align: center;border-radius: 50px;display:  block;width: 80px;background-color: red;border-color: black;color: white">Reject</a>
                                               <?php
                                                    }
                                                    ?>
                                                 
                                                                
                                                    <span style="float: right"> <?php echo $mr[7] ?> || <?php echo $mr[8] ?></span>   
                                                            </h5>
								
							</div>
                                                    
							</div>
					</div>
				</div>
                                
				<?php
                                        }
                                    }
                                    ?>
                        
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