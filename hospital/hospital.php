<?php
include("../connect.php");
session_start();
$hid=$_SESSION['hos'];
if(isset($_POST['about']))
{
    $abt=$_POST['abt'];
    $pho=$_FILES['pho']['name'];
    $ph=strrpos($pho,".");
    $pht=substr($pho,$ph);
    $rslt="$hid$pht";
    $inn=mysqli_query($dbcon,"insert into about_us values('','$hid','$abt','$rslt')");
    move_uploaded_file($_FILES['pho']['tmp_name'],  getcwd()."//../pic//$rslt");
    if($inn>0)
    {
        header("location:hospital.php?suc=1");
    }
 else {
        header("location:hospital.php?suc=2");
    }
}
$hg=  mysqli_query($dbcon,"select * from hosreg where uid='$hid'");
if(mysqli_num_rows($hg)>0)
{
    $hr=mysqli_fetch_row($hg);
}

?>
<?php
if($_SESSION['hos'])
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


    <!-- Header Start -->
    
    <!-- Header End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                    <div class="d-flex flex-column">
                        <img class="img-fluid rounded w-75 align-self-end" src="../temp/img/about-1.jpg" alt="">
                        <img class="img-fluid rounded w-50 bg-white pt-3 pe-3" src="../temp/img/about-2.jpg" alt="" style="margin-top: -25%;">
                    </div>
                </div>
                <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    <p class="d-inline-block border rounded-pill py-1 px-4">Welcome</p>
                    <h1 class="mb-4"><?php echo $hr[1] ?></h1>
                   
						
						
                                    <form method="post"enctype="multipart/form-data">
                                        <?php
                                        $ab=  mysqli_query($dbcon,"select * from about_us where hid='$hid'");
                                        if(mysqli_num_rows($ab)>0)
                                        {
                                        $ar=  mysqli_fetch_row($ab);
                                        ?>
                                        <h6 class="subheading-w3ls text-uppercase text-bl mb-4">About Us</h6>
                                                
                                        
                                        <p style="text-align: justify;font-size: 15px;text-indent: 10px"><?php echo $ar[2];?></p>
                                        <?php
                                        }
                                        else {
                                        
                                        
                                        
                                        ?>
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>
                                                ABOUT US
                                            </th>
                                            <th>
                                                <textarea name="abt" class="form-control"></textarea>
                                            </th>
                                        </tr>
                                        <tr>
                                            <th>
                                                UPLOAD PHOTO
                                            </th>
                                            <th>
                                                <input type="file" name="pho"class="form-control">
                                            </th>
                                        </tr>
                                        <tr>
                                            <th colspan="2">
                                                <input type="submit"name="about"value="PROCEED" class="btn btn-sm btn-primary">
                                            </th>
                                        </tr>
                                    </table>
                                        
                                        <?php
                                        }
                                        ?>
                                        <?php
                                        
                                        if(isset($_GET['suc']))
                                        {
                                            if($_GET['suc']=="1")
                                            {
                                                echo "Data saved successfully";
                                            }
                                            if($_GET['suc']=="2")
                                            {
                                                echo "Error found!try again";
                                            }
                                        }
                                        
                                        
                                        ?>
                                    </form>
					
			  
                                        		
                </div>
            </div>
        </div>
    </div>
   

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
                        </br>
                        Distributed By <a class="border-bottom" href="../temp/https://themewagon.com" target="_blank">ThemeWagon</a>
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