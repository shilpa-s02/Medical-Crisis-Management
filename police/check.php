
<?php
include '../connect.php';
ob_start();
session_start();
$tp=$_SESSION['tp'];

?>
<?php

if($tp=$_SESSION['tp'])
{
    
}
 else
     {
    header("location:../index.php");    
}
?>
 <?php
                                             
                          


$log=mysqli_query($dbcon,"select * from p_reg where uid='$tp' and st='0'");
if(mysqli_num_rows($log)>0)
{
   
    
    header("location:tp1.php");
    
}
 else {
   header("location:help.php"); 
}

    


                                    ?>