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
    header("location:index.php");    
}
?>
<?php
if(isset($_GET['upd']))
{
                                $upid=$_GET['upd'];
                               
    $upd1=mysqli_query($dbcon,"update amb set st='1'where uid='$upid'");
    
   
    if($upd1>0)
    {
        $upd2=mysqli_query($dbcon,"update user_login set status='1'where uid='$upid'");
    
   
    if($upd2>0)
    {
       header("location:amb_enq.php");
}
}                         
                            
}

?>
<?php
if(isset($_GET['del']))
{
                                $upid=$_GET['del'];
                               
    $upd1=mysqli_query($dbcon,"update amb set st='2'where uid='$upid'");
    
   
    if($upd1>0)
    {
        $upd2=mysqli_query($dbcon,"update user_login set status='2'where uid='$uid'");
    
   
    if($upd2>0)
    {
       header("location:amb_enq.php");
}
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">Ambulance Enquiry</h1>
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
                
                
                
                
                                
                                
				  <div class="">
                                      <?php
                                      if(isset($_GET['view']))
                                      {
                                          $v=$_GET['view'];
                                          ?>
                                      <form method="post">
                                          <a href="amb_enq.php"><span class="glyphicon glyphicon-backward"></span></a>
                                           
                                      <?php
                                      $sl=mysqli_query($dbcon,"select * from amb where id='$v'");
                                      if($sl>0)
                                      {
                                          while($rr=mysqli_fetch_row($sl))
                                          {
                                            ?>
                                          <div class="thumbnail" style="text-align: center">
                                            
                                              <img src="../img1//<?php echo $rr[7] ?>" style="width: 100px;height: 100px" class="img img-responsive">
                                             <?php echo "<b>Name:   $rr[1]</b><br>"?>
                                               <?php echo "<b>Address:   $rr[2]</b><br>"?>
                                                  
                                                   <?php echo "<b>Email:   $rr[3]</b><br>"?>
                                                   <?php echo "<b>Phone no:   $rr[4]</b><br>"?>
                                              
                                          
                                          </div>       
                                        
                                                           
                                      <?php
                                      
                                          }
                                      }
                                      }    
                                    else 
                                        {
                                      ?>
                                                    <br>
				  	
                                        <br>
                                         <?php
                                                $sl=mysqli_query($dbcon,"select * from amb where st='0'");
                                              if(mysqli_num_rows($sl)>0)
                                                {
                                                    ?>
                                       
                                            <table class="table table-bordered table-condensed table-hover table-striped">
                                                <tr>
                                                    <th>
                                                        #
                                                    </th>
                                                    <th style="color: grey;font-family:  inherit">
                                                        NAME
                                                    </th>
                                                     <th style="color: grey;font-family:  inherit">
                                                        DRIVER
                                                    </th>
                                                    <th style="color: grey;font-family:  inherit">
                                                        ADDRESS
                                                    </th>
                                                   
                                                    <th style="color: grey;font-family:  inherit">
                                                        E-MAIL
                                                    </th>
                                                     <th style="color: grey;font-family:  inherit">
                                                        CONTACT NO
                                                    </th>
                                                     <th style="color: grey;font-family:  inherit">
                                                        INFO
                                                    </th>
                                                    <th colspan="3" align="center">
                                                    
                                                        More
                                                    </th>
                                                   
                                                </tr>
                                               
                                                <?php
                                                    while ($r=mysqli_fetch_row($sl))
                                                    {
                                                    ?>    
                                               
                                                        <tr>
                                                            <th>
                                                                #
                                                            </th>
                                                             <th>
                                                                <?php echo $r[1] ?>
                                                            </th>
                                                             <th>
                                                               <img src="../img1//<?php echo $r[7] ?>" style="width: 100px;height: 100px" class="img img-responsive">
                                                            </th>
                                                           
                                                            <th>
                                                                <?php echo $r[2] ?>
                                                            </th>
                                                            <th>
                                                                <?php echo $r[3] ?>
                                                            </th>
                                                            <th>
                                                                <?php echo $r[4] ?>
                                                            </th>
                                                             <th>
                                                                 <a href="../img2/<?php echo $r[8] ?>"><span class="fa fa-download"></span></a>
                                                            </th>
                                                            <th>
                                                               
                                                                
                                                                <a href="amb_enq.php?upd=<?php echo $r[5] ?>"><span style="color: green" class="fa fa-check"></span></a>
                                                           
                                                                &nbsp;
                                                                <a href="amb_enq.php?del=<?php echo $r[5] ?>"><span style="color: red" class="fa fa-close"></span></a>
                                                            </th>
                                                        </tr>
                                                <?php
                                                    }
                                                    
                                                    ?>
                                                        </table>
					    </form>
                                                        <?php
                                                }
 else {
     echo"no data found";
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