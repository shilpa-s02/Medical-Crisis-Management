<?php
include("../connect.php");
session_start();
$tp=$_SESSION['tp'];
$sel=  mysqli_query($dbcon,"select * from p_reg where uid='$tp'");
$r=  mysqli_fetch_row($sel);
if(isset($_POST['add']))
{
    
    $la=$_POST['lt'];
    $lo=$_POST['lon'];
   
    
   $logn=mysqli_query($dbcon,"update p_reg set la='$la',lo='$lo',st='1' where uid='$tp'" );
    if($logn>0)
    {
        header("location:tp2.php");
    }
 else {
         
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
    
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzXv05Tg7stti5DyuH1_FmXPWKFS9EkHE&callback=myMap"></script>

        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzXv05Tg7stti5DyuH1_FmXPWKFS9EkHE&callback=myMap"></script>
  <script type="text/javascript">
       
        function initMap() {
        var uluru = {lat: <?php echo $r['2']?>, lng: <?php echo $r['3']?>};
        var map = new google.maps.Map(document.getElementById('map1'), {
          zoom: 12,
          center: uluru
          
        });
        var marker = new google.maps.Marker({
          position: uluru,
          map: map
        });
        
      }
    
   
  </script>
  <script type="text/javascript">
        window.onload = function () {
            var mapOptions = {
                center: new google.maps.LatLng( <?php echo $r['2']?>,  <?php echo $r['3']?>),
                zoom: 15,
                mapTypeId: google.maps.MapTypeId.ROADMAP
                
            };
            
            var infoWindow = new google.maps.InfoWindow();
            var latlngbounds = new google.maps.LatLngBounds();
            var map = new google.maps.Map(document.getElementById("map"), mapOptions);
            google.maps.event.addListener(map, 'click', function (e) {
                //alert("Latitude: " + e.latLng.lat() + "\r\nLongitude: " + e.latLng.lng());
                document.getElementById("la").value=e.latLng.lat();
                document.getElementById("lo").value=e.latLng.lng();
            });
           
        }
    </script>
  <script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzXv05Tg7stti5DyuH1_FmXPWKFS9EkHE&callback=initMap">
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzXv05Tg7stti5DyuH1_FmXPWKFS9EkHE&callback=myMap"></script>
  <script type="text/javascript">
       
   
   function dynamic_loc(a,b,i)
        {
            var mapOptions = {
                center: new google.maps.LatLng(a, b),
                zoom: 15,
                mapTypeId: google.maps.MapTypeId.ROADMAP
            };
            var infoWindow = new google.maps.InfoWindow();
            var latlngbounds = new google.maps.LatLngBounds();
            var map = new google.maps.Map(document.getElementById("dvMap"+i), mapOptions);
            google.maps.event.addListener(map, 'click', function (e) {
                //alert("Latitude: " + e.latLng.lat() + "\r\nLongitude: " + e.latLng.lng());
                //document.getElementById("la").value=e.latLng.lat();
                //document.getElementById("lo").value=e.latLng.lng();
            });
            var marker = new google.maps.Marker({
          position: mapOptions,
          map: map
        });
        }
  
  </script>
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
            <h1 class="display-3 text-white mb-3 animated slideInDown">Emergency</h1>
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

$la=$r[2];
$lo=$r[3];
$date=date('Y-m-d');

    $sel1=mysqli_query($dbcon,"SELECT distinct acc_id id,lattitude,longitude,dt,image,tm, SQRT( POW(69.1 * (lattitude - $la), 2) + POW(69.1 * ($lo - longitude) * COS(lattitude / 57.3), 2)) AS distance FROM image  where status='3' and dt='$date' HAVING distance < 60 ORDER BY id desc");
    $i=0;
    if(mysqli_num_rows($sel1)>0)
    {
   

    while($r1=mysqli_fetch_row($sel1))
    {
         
        
        
        
       
       
        ?>
                                        
                                        <div class="col-lg-6 col-md-6">
					<div class="card border-0 med-blog">
						<div class="card-header p-0">
                                                    <img class="card-img-bottom" style="width: 100%;height: 220px" src="../pic/<?php echo $r1[4] ?>" alt="image">
						</div>
						<div class="card-body border border-top-0">
							<div class="mb-3">
                                                            <h5 class="blog-title card-title m-0">
                                                                
                                                                
                                                               
                                                  
                                                    <span class="label label-success"><?php echo $r1[3] ?> || <?php echo $r1[5] ?></span>
                                               
                                                  <a class="btn" href="map.php?mid=<?php echo $r1[0] ?>"><i class="fa fa-map-marker text-primary me-3"> Location</i></a>
                                                                
                                                            </h5>
								
							</div>
                                                    
							</div>
					</div>
				</div>
                                       
                                        
                                      
<?php
$i++;
    }
    
    
    ?>
                            <hr/><hr/>
                            -----------------------------------------------------------------------------------------------------------------------------------------------------------------------
                            <?php
    }
    
 else {
       
    }
    


?>
                                    
                                    
                                    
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