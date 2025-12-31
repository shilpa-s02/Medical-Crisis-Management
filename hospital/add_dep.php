<?php
include("../connect.php");
session_start();
$admn=$_SESSION['hos'];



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
<?php


$hid=$_SESSION['hos'];

$sel=  mysqli_query($dbcon,"select * from hosreg where uid='$hid'");
                                    if(mysqli_num_rows($sel)>0)
                                    {
                                        $fc=  mysqli_fetch_row($sel);
                                    }
if(isset($_POST['dsub']))
{
    $dnm=$_POST['dnm'];
    $ddr=$_POST['ddr'];
    
    
    $dsr=  mysqli_query($dbcon,"insert into add_dep values('','$hid','$dnm','$ddr')");
    if($dsr>0)
    {
        header("location:add_dep.php?su=1");
    }
    else
    {
        header("location:add_dep.php?su=2");
    }
    
    
}



if(isset($_GET['del']))
{
    $delt=$_GET['del'];
    $de=  mysqli_query($dbcon,"delete from add_dep where hosid='$hid' and dept='$delt'");
    if($de>0)
    {
        header("location:add_dep.php?ds=1");
    }
 else {
        header("location:add_dep.php?ds=2");    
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">Add Department</h1>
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
                                                <th>
                                                    <label style="color: gray"> NAME</label>
                                                </th>
                                                <th>
                                                    <input type="text"name="dnm"class="form-control">
                                                </th>
                                                
                                            </tr>
                                            
                                            
                                            <tr>
                                                <th>
                                                    <label style="color: gray"> DESCRIPTION</label>
                                                </th>
                                                <th>
                                                    <textarea name="ddr" class="form-control"></textarea>
                                                </th>
                                            </tr>
                                             
                                            
                                            
                                            <tr>
                                                <th colspan="2">
                                                    <input type="submit"name="dsub"value="ADD" class="btn btn-sm btn-primary">
                                                </th>
                                                
                                            </tr>
                                             </table>
                                            <?php
                                            
                                            if(isset($_GET['su']))
                                            {
                                                if($_GET['su']=="1")
                                                {
                                                    echo "Data saved successfully";
                                                }
                                                if($_GET['su']=="2")
                                                {
                                                    echo "Error found!try again";
                                                }
                                            }
                                        ?>
                                                
                                       
                                    </form>
                                     <form method="post">
                                         <?php
                                         if(isset($_POST['updt']))
                                         {
//                                             $dt=$_POST['dt'];
                                             if(isset($_GET['ed']))
                                             {
                                                 $edtt=$_GET['ed'];
                                             }
                                             $des=$_POST['des'];
                                             
                                             $upd=  mysqli_query($dbcon,"update add_dep set des='$des' where hosid='$hid'and dept='$edtt'");
                                             if($upd>0)
                                             {
//                                                 header("location:add_dep.php?us=1");
                                                 echo "updated successfully";
                                                 
                                             }
                                             else
                                             {
//                                               header("location:add_dep.php?us=2");  
                                             }
                                         }
                                         
                                         
                                         
                                         
                                         ?>
                                    <?php
                                    if(isset($_GET['ed']))
                                    {
                                        $edt=$_GET['ed'];
                                        $eed=  mysqli_query($dbcon,"select * from add_dep where hosid='$hid' and dept='$edt'");
                                        if(mysqli_num_rows($eed)>0)
                                        {
                                            $erd=  mysqli_fetch_row($eed);
                                        }
                                        ?>
                                         
                                         &nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;&nbsp; &nbsp;
                                         <a href="add_dep.php" style="text-align: right">BACK</a>
                                         <br><br>
                                         <table class="table table-bordered">
                                             <tr>
                                                 <th>
                                                     <label style="color: gray">  DEPARTMENT</label>
                                                 </th>
                                                 <th>
                                                     <label style="color: gray"> DESCRIPTION</label>
                                                 </th>
                                             </tr>
                                             <tr>
                                                 <th>
                                                     <input type="text" name="dt" value="<?php echo $erd[2] ?>"readonly="">
                                                 </th>
                                                 <th>
                                                     <textarea name="des" value="">  <?php echo $erd[3] ?></textarea>                                               </th>
                                             </tr>
                                             <tr>
                                                 <th colspan="2">
                                                     <input type="submit" name="updt" value="UPDATE" class="btn btn-primary w-100 py-3">
                                                 </th>
                                             </tr>
                                         </table>
                                         <?php
                                         if(isset($_GET['us']))
                                         {
                                             if($_GET['su']=="1")
                                             {
                                                 echo "Data updated successfully ";
                                             }
                                             if($_GET['su']=="2")
                                             {
                                                 echo "Error found!Try again";
                                             }
                                         }
                                         
                                         ?>
                                         
                                    <?php
                                    }
                                    
                                    
                                    
                                         
                                         else
                                            {
                                             ?>
                                         <br>
                                    <h4>Available Departments</h4>
                                    <br>
                                   
                                    <table class="table table-bordered">
                                        <tr>
                                            <th>
                                                <label style="color: gray"> NAME</label>
                                            </th>
                                            <th>Edit</th>
                                            <th>Delete</th>
                                        </tr>
                                        <?php
                                        $ad=  mysqli_query($dbcon,"select * from add_dep where hosid='$hid' order by id desc");
                                        if(mysqli_num_rows($ad)>0)
                                        {
                                            while ($adr=mysqli_fetch_row($ad))
                                            {
                                        ?>
                                        <tr>
                                            <th style="color: grey" >
                                                <?php echo $adr[2]?>
                                            </th>
                                            <th>
                                                <a href="add_dep.php?ed=<?php echo $adr[2] ?>" ><span class="fa fa-edit"></span></a>
                                            </th>
                                            <th>
                                                <a href="add_dep.php?del=<?php echo $adr[2] ?>" style="color: red"><span class="fa fa-trash"></span></a>
                                            </th>
                                        </tr>
                                        <?php
                                            }
                                        }
                                        ?>
                                        
                                        
                                        
                                    </table>
                                        <?php
                                        }
                                        if(isset($_GET['ds']))
                                        {
                                            if($_GET['ds']=="1")
                                            {
                                                echo "Data deleted successfully";
                                            }
                                            if($_GET['ds']=="2")
                                            {
                                                echo "Error found!Try again";
                                            }
                                        }
                                        ?>
                                    </form>
				
                            </div>
                            <div class="col-lg-5 regstr-r-w3-agileits mt-lg-0 mt-5">
                                
                                <img style="width: 100%; height: 580px" src="../gif/hospital-departments-infographics-layout-vector-19146911.jpg">  
                                
                                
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