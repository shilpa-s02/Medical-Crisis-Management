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
if(isset($_POST['doc']))
{
     $dsl=$_POST['dsl'];
    $name=$_POST['name'];
    $gnd=$_POST['gnd'];
    $dte=$_POST['dte'];
    $addrs=$_POST['addrs'];
    $pin=$_POST['pin'];
    $cn=$_POST['cn'];
    $eml=$_POST['eml'];
    $pc=$_POST['pc'];
    $dg=$_POST['dg'];
    $inst=$_POST['inst'];
    $yrs=$_POST['yrs'];
    $pg=$_POST['pg'];
    $insti=$_POST['insti'];
    $user="nil";
    $psw="nil";
    $pho=$_FILES['pho']['name'];
    
    $dpos=strrpos($pho,".");
    $dsub=substr($pho,$dpos);
    $dex="$name$dsub";
    
    $isr=  mysqli_query($dbcon,"insert into add_doc values('','$hid','$dsl','$name','$gnd','$dte','$addrs','$pin','$cn','$eml','$pc','$dg','$inst','$yrs','$pg','$insti','$user','$psw','$dex','0')");
    move_uploaded_file($_FILES['pho']['tmp_name'], getcwd()."//../pic//$dex");
    if($isr>0)
    {
        header("location:adddoc.php?su=1");
    }
    else
    {
        header("location:adddoc.php?su=2");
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">ADD DOCTORS</h1>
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
                                    <form method="post" enctype="multipart/form-data">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th style="color: gray">
                                                    DEPARTMENT
                                                </th>
                                                <th>
                                                    <span><select name="dsl" class="form-control">
                                                                        <option value="">----Choose one----</option>
                                                                        <?php
                                                        $is=  mysqli_query($dbcon,"select * from add_dep where hosid='$hid'");
                                                        if(mysqli_num_rows($is)>0)
                                                        {
                                                            
                                                            while ($id=mysqli_fetch_row($is))
                                                            {
                                                        
                                                        
                                                        ?>
                                                                        <option value="<?php echo $id[2] ?> "><?php echo $id[2] ?> </option>
                                                                        
                                                                        <?php
                                                            }
                                                        }
                                                        ?>
                                                            </select></span>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    FULL NAME
                                                </th>
                                                <th>
                                                    <input type="text"name="name"class="form-control">
                                                </th>
                                                
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    GENDER
                                                </th>
                                                <th>
                                                    <input type="radio"name="gnd"value="male"/>male
                                                    <input type="radio"name="gnd"value="female"/>female
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    DOB
                                                </th>
                                                <th>
                                                    <input type="date"name="dte" class="form-control"></textarea>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    ADDRESS
                                                </th>
                                                <th>
                                                    <textarea name="addrs" class="form-control"></textarea>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    PIN
                                                </th>
                                                <th>
                                                    <input type="text"name="pin" class="form-control"></textarea>
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    CONTACT NO
                                                </th>
                                                <th>
                                                    <input type="text"name="cn"class="form-control">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    E-MAIL
                                                </th>
                                                <th>
                                                    <input type="text"name="eml"class="form-control">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    No. of years in practice
                                                </th>
                                                <th>
                                                    <input type="text"name="pc"class="form-control">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    Name of degree
                                                </th>
                                                <th>
                                                    <input type="text"name="dg"class="form-control">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    Name of institution
                                                </th>
                                                <th>
                                                    <input type="text"name="inst"class="form-control">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    Year
                                                </th>
                                                <th>
                                                    <input type="text"name="yrs"class="form-control">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    Additional Post graduate qualification
                                                </th>
                                                <th>
                                                    <input type="text"name="pg"class="form-control">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th style="color: gray">
                                                    Institution
                                                </th>
                                                <th>
                                                    <input type="text"name="insti"class="form-control">
                                                </th>
                                            </tr>                                            
                                            <tr>
                                                <th style="color: gray">
                                                    Upload Photo
                                                </th>
                                                <th>
                                                    <input type="file"name="pho"class="form-control">
                                                </th>
                                            </tr>
                                            <tr>
                                                <th colspan="2">
                                                    <input type="submit"name="doc"value="ADD" class="btn btn-primary w-100 py-3">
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
				</div>
                            <div class="col-lg-5 regstr-r-w3-agileits mt-lg-0 mt-5">
                                
                                <img style="width: 100%; height: 1150px" src="../gif/doctor-character-background_1270-84.jpg">  
                                
                                
                            </div>
                            <div class="col-lg-12 regstr-r-w3-agileits mt-lg-0 mt-5">
                                
                                  <h3>Available Doctor Details</h3>		
			  <?php
                          $sel_stf=mysqli_query($dbcon,"select * from add_doc where hid='$hid'");
                          if(mysqli_num_rows($sel_stf)>0)
                          {
                              ?>
                                  <table class="table table-bordered table-condensed table-striped">
                                      <tr>
                                          <td>#</td>
                                          <td>Name</td>
                                          <td>Address</td>
                                          <td>Contact</td>
                                      </tr>
                                      <?php
                                      $i=0;
                                      while($rstf=mysqli_fetch_row($sel_stf))
                                      {
                                          $i++;
                                          ?>
                                      <tr>
                                          <td><?php echo $i ?></td>
                                          <td><?php echo $rstf[3] ?></td>
                                          <td><?php echo $rstf[6] ?></td>
                                          <td><?php echo $rstf[8] ?></td>
                                      </tr>
                                      <?php
                                      }
                                      ?>
                                  </table>
                                  <?php
                          }
                          else
                          {
                              echo "No  Data Found";
                          }
                          ?>
			  	 
                                
                                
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