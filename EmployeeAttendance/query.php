<?php 

  $sqlget1="SELECT COUNT(aid) FROM attendance";
  $sqldata1=mysqli_query($conn,$sqlget1) or die('error getting');

  $sqlget2="SELECT COUNT(id) FROM employee";
  $sqldata2=mysqli_query($conn,$sqlget2) or die('error getting');

  $sqlget3="SELECT COUNT(id) FROM admin";
  $sqldata3=mysqli_query($conn,$sqlget3) or die('error getting');

//   $sqlget4="SELECT COUNT(p_id) FROM PRODUCTS";
//   $sqldata4=mysqli_query($conn,$sqlget4) or die('error getting');
           
?>