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

if(isset($_POST['bsub']))
{
    $brd=$_POST['brd'];
     
    
    $isr=  mysqli_query($dbcon,"insert into blood values('','$hid','$brd')");
    if($isr>0)
    {
        header("location:faci.php?su=1");
    }
    else
    {
        header("location:faci.php?su=2");
    }
    
    
}

if(isset($_POST['vsub']))
{
    $vtr=$_POST['vtr'];
     
    
    $vsr=  mysqli_query($dbcon,"insert into ventilator values('','$hid','$vtr')");
    if($vsr>0)
    {
        header("location:faci.php?su=1");
    }
    else
    {
        header("location:faci.php?su=2");
    }
    
    
}

if(isset($_POST['osub']))
{
    $osld=$_POST['osld'];
    $onm=$_POST['onm'];
     
    
    $isr=  mysqli_query($dbcon,"insert into optr values('','$hid','$osld','$onm','0','0')");
    
    if($isr>0)
    {
        header("location:faci.php?su=1");
    }
    else
    {
        //header("location:faci.php?su=2");
    }
    
    
}

if(isset($_POST['asub']))
{
    $amb=$_POST['amb'];
     
    
    $asr=  mysqli_query($dbcon,"insert into ambulance values('','$hid','$amb')");
    if($asr>0)
    {
        header("location:faci.php?su=1");
    }
    else
    {
        header("location:faci.php?su=2");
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">ADD FACILITIES</h1>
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
                            <div class="col-lg-6 contact-agileits-w3layouts">
                            
                            
                                    <form method="post">
                                        
                                        <span style="color: steelblue;font-size: 20px">Blood bank facility</span> 
                                        <?php
                                        $sel_bld=mysqli_query($dbcon,"select * from blood where hid='$hid'");
                                        if(mysqli_num_rows($sel_bld)>0)
                                        {
                                            $rbld=mysqli_fetch_row($sel_bld);
                                            ?>
                                        <div class="alert alert-danger">
                                            Blood Bank Availability: <b><?php echo $rbld[2] ?></b>
                                        </div>
                                        <?php
                                        }
                                        else
                                        {
                                        ?>
                                        <table class="table table-bordered">
                                            
                                            <tr>
                                                <th style="color: gray;text-align: center">
                                                     Is Blood Bank Facility Available
                                                </th>
                                                <th>
                                                    <input type="radio"name="brd"value="Yes"/>Yes
                                                    <input type="radio"name="brd"value="No"/>No
                                                </th>
                                                
                                            </tr>
                                            <tr>
                                                <th colspan="2">
                                                    <input type="submit"name="bsub"value="SUBMIT" class="btn btn-sm btn-primary">
                                                </th>
                                                
                                            </tr>
                                             </table>
                                        <?php
                                        }
                                        ?>
                                        <span style="color: steelblue;font-size: 20px">Ventilator facility</span> 
                                        <?php
                                        $sel_v=mysqli_query($dbcon,"select * from ventilator where hid='$hid'");
                                        if(mysqli_num_rows($sel_v)>0)
                                        {
                                            $rv=mysqli_fetch_row($sel_v);
                                            ?>
                                        <div class="alert alert-warning">
                                            Ventilator : <b><?php echo $rv[2] ?></b>
                                        </div>
                                        <?php
                                        }
                                        else
                                        {
                                        ?>
                                        <table class="table table-bordered">
                                            
                                            <tr>
                                                <th style="color: gray;text-align: center">
                                                     Is Ventilator Facility Available
                                                </th>
                                                <th>
                                                    <input type="radio"name="vtr"value="Yes"/>Yes
                                                    <input type="radio"name="vtr"value="No"/>No
                                                </th>
                                                
                                            </tr>
                                            <tr>
                                                <th colspan="2">
                                                    <input type="submit"name="vsub"value="SUBMIT" class="btn btn-sm btn-primary">
                                                </th>
                                                
                                            </tr>
                                             </table>
                                        <?php
                                        }
                                        ?>                                        
                                        <br>
                                        <span style="color: steelblue;font-size: 20px">Ambulance Facility</span> 
                                        <?php
                                        $sel_am=mysqli_query($dbcon,"select * from ambulance where hid='$hid'");
                                        if(mysqli_num_rows($sel_am)>0)
                                        {
                                            $ram=mysqli_fetch_row($sel_am);
                                            ?>
                                        <div class="alert alert-success">
                                            Total No of Ambulance : <?php echo $ram[2] ?>
                                        </div>
                                        <?php
                                        }
                                        else
                                        {
                                        ?>
                                        <table class="table table-bordered">
                                            <tr>
                                                <th style="color: gray;text-align: center">
                                                    Total Number of Ambulances
                                                </th>
                                                <th>
                                                    <input type="text"name="amb"class="form-control">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th colspan="2">
                                                    <input type="submit"name="asub"value="SUBMIT" class="btn btn-sm btn-primary">
                                                </th>
                                            </tr>
                                        </table>
                                        <?php
                                        }
                                        ?>
                                        <br>
                                        <span style="color: steelblue;font-size: 20px">Operation Theature</span> 
                                        
                                        
                                        <table class="table table-bordered">
                                            
                                            <tr>
                                                <th style="color: gray;text-align: center">
                                                    Department
                                                </th>
                                                <th>
                                                    <select name="osld" class="form-control">
                                                        
                                                        
                                                        <option value="">----Choose one----</option>
                                                        <?php
                                                        $is=  mysqli_query($dbcon,"select * from add_dep where hosid='$hid'");
                                                        if(mysqli_num_rows($is)>0)
                                                        {
                                                            
                                                            while ($id=mysqli_fetch_row($is))
                                                            {
                                                        
                                                        
                                                        ?>
                                                        <option value="<?php echo $id[2] ?> "><?php echo $id[2] ?></option>
                                                   <?php
                                                            }
                                                        }
                                                        ?>                                                    </select>
                                                </th>
                                                
                                            </tr>
                                            <tr>
                                                <th style="color: gray;text-align: center">
                                                    Name
                                                </th>
                                                <th>
                                                    <input type="text"name="onm" class="form-control">
                                                </th>
                                            </tr>
                                            
                                            
                                            <tr>
                                                <th colspan="2">
                                                    <input type="submit"name="osub"value="SUBMIT" class="btn btn-sm btn-primary">
                                                </th>
                                                
                                            </tr>
                                             </table>
                                        <?php
                                        $sel_op=mysqli_query($dbcon,"select * from optr where hid='$hid'");
                                        if(mysqli_num_rows($sel_op)>0)
                                        {
                                            ?>
                                        <table class="table table-bordered table-condensed table-hover">
                                            <tr>
                                                <td>#</td>
                                                <td>OT Name</td>
                                               
                                            </tr>
                                            <?php
                                            $i=0;
                                            while($rot=mysqli_fetch_row($sel_op))
                                            {
                                                $i++;
                                                ?>
                                            <tr>
                                                <td><?php echo $i ?></td>
                                                <td><?php echo $rot[3] ?></td>
                                               
                                            </tr>
                                            <?php
                                            }
                                            ?>
                                        </table>                                        
                                        <?php
                                        }
                                        else
                                        {
                                            echo"No data Avaiable";
                                        }
                                        ?>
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
				
                            </div>
                            <div class="col-lg-6 regstr-r-w3-agileits mt-lg-0 mt-5">
                                
                                <img style="width: 100%; height: 710px" src="../gif/hospital-isometric-interior_1284-8494.jpg">  
                                
                                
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