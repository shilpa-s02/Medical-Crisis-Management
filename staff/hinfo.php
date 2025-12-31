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
$hid=$shr[1];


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
            <h1 class="display-3 text-white mb-3 animated slideInDown">Update_Informations</h1>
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
                            <div class="col-lg-12 contact-agileits-w3layouts">
                                
                                
                                
                                    <form method="post">
                                        <div id="optr">
                                        <table class="table table-bordered "style="margin-left: 50px">
                                            <tr>
                                                <th colspan="5"style="color: steelblue;font-size: 20px">
                                                    OPERATION_THEATURE STATUS 
                                                </th>
                                                
                                            </tr>
                                            <tr>
                                                <th style="color: steelblue;font-size: 20px">
                                                    Department
                                                </th>
                                                <th style="color: steelblue;font-size: 20px">
                                                    Theature Name
                                                </th>
                                                <th style="color: steelblue;font-size: 20px">
                                                    Busy
                                                </th>
                                                
                                                <th style="color: steelblue;font-size: 20px">
                                                   Available 
                                                </th>
                                                
                                            </tr>
                                            <?php
                                            
                                            
                                            $otb=  mysqli_query($dbcon,"select * from optr");
                                                if(mysqli_num_rows($otb)>0)
                                                {
                                                   
                                                     while ($otr=  mysqli_fetch_row($otb))
                                                         {
                                                         
                                            ?>
                                            <tr>
                                                <th>
                                                    <input type="text"name="oa"class="form-control" value="<?php echo $otr['2'] ?>"readonly="">
                                                </th>
                                                <th>
                                                    <input type="text"name="ob"id="ob<?php echo $i ?>"class="form-control" value="<?php echo $otr['3'] ?>"readonly="">
                                                </th>
                                                <th>
                                                    <select name="osl" onchange="changedata('<?php echo $otr[0] ?>',this.value)"class="form-control" >
                                                        <option value="">Select</option>
                                                        <option value="Yes">Yes</option>
                                                        <option value="No">No</option>
                                                        
                                                    </select>
                                                </th>
                                                <th>
                                                    <?php
                                                    
                                                    if($otr[4]=="Yes")
                                                    {
                                                        ?>
                                                       <label style="color: red"> busy</label>
                                                  <?php
                                                        }
                                                    if($otr[4]=="No")
                                                    {
                                                        ?>
                                                        <label style="color: green"> available</label>
                                                        <?php
                                                    }
                                                    
                                                    ?>
                                                </th>
                                                
                                                    
                                            </tr>
                                            <?php
                                                         }
                                                }
                                            
                                            ?>
                                            
                                        </table>
                                        </div>
                                        <script>
                                            function changedata(p,j)
                                            {
//                                                var sl=document.getElementById("ta"+i).value;
//                                                var ntd=document.getElementById("tb"+i).value;
                                                $("#optr").load("optrupdate.php?id="+p+"&j="+j);
                                                //alert();
                                                //alert(td+","+ntd+","+bal);
                                            }
                                        </script>
                                        <div id="iculist">
                                        <table class="table table-bordered" style="margin-left: 50px">
                                            <tr>
                                                <th colspan="5"style="color: steelblue;font-size: 20px">
                                                    ICU STATUS
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: steelblue;font-size: 20px">
                                                    ICU Name
                                                </th>
                                                <th style="color: steelblue;font-size: 20px">
                                                    No of Beds
                                                    
                                                </th>
                                                <th style="color: steelblue;font-size: 20px">
                                                    Busy
                                                    
                                                </th>
                                                <th style="color: steelblue;font-size: 20px">
                                                    Next Available
                                                    
                                                </th>
                                                
                                            </tr>
                                            <?php
                                            
                                            
//                                                
                                            
                                            
                                            
                                            
                                            $ic=  mysqli_query($dbcon,"select * from add_icu where hosid='$shid'");
                                            if(mysqli_num_rows($ic)>0)
                                            {
                                                $i=0;
                                            while($icr=mysqli_fetch_row($ic))
                                            {
                                            
                                            $i++;
                                            ?>
                                            <tr>
                                                <th>
                                                    <input type="text"name="t1"value="<?php echo $icr[3] ?>"class="form-control"readonly="">
                                                </th>
                                                <th>
                                                    <input type="text"name="t2" id="ta<?php echo $i ?>" value="<?php echo $icr[4] ?>" class="form-control"readonly="">
                                                    
                                                </th>
                                                <th>
                                                    <input type="text"name="t3" id="tb<?php echo $i ?>" value="<?php echo $icr[6] ?>" onblur="chngdata('<?php echo $icr[0] ?>','<?php echo $i ?>')" class="form-control">
                                                </th>
                                                <th>
                                                    <input type="text"name="t4"value="<?php echo $icr[7] ?>" class="form-control">
                                                </th>
                                                
                                            </tr>
                                            <?php
                                            }
                                            }
                                            
                                            ?>
                                        </table>
                                        </div>
                                        <script>
                                            function chngdata(x,i)
                                            {
                                                var td=document.getElementById("ta"+i).value;
                                                var ntd=document.getElementById("tb"+i).value;
                                                $("#iculist").load("icuupdate.php?id="+x+"&td="+td+"&ntd="+ntd);
                                                //alert();
                                                //alert(td+","+ntd+","+bal);
                                            }
                                        </script>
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