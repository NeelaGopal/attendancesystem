<?php 

	session_start();

?>
<?php include("connection.php")?>
<!--
<!DOCTYPE html>
<html>
<head>
	<title>admin Panel suraksha</title>
</head>
<body>

   <?php// echo "welcome:".  $_SESSION['id']; ?>
   <a href="adminLogout.php"><button class="btnHome">logout</button></a>

</body>
</html>

-->


<!DOCTYPE html>
<html>
<head>
  <title>Employee Adding</title>
  <!--cdn icon library -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="cssfile/sidebar.css">
<link rel="stylesheet" href="cssfile/signUp.css">
	<style type="text/css">

			body{

		  background-image: url("image/20.jpg");
		  background-position: center;
		  background-size: cover;
		  height: 700px;
		  background-repeat: no-repeat;
      background-attachment: fixed;

		}
		.adminTopic{
			text-align: center;
			color: #fff;
			

		}
    .form_wrap .submit_btn:hover{

      color:#fff;
      font-weight: 600;

    }
    .idclass{

      width: 100%;
      border-radius: 3px;
      border: 1px solid #9597a6;
      padding: 10px;
      outline: none;
      color: black;

    }




	</style>
</head>
<body>
  <input type="checkbox" id="check">

  <label for="check">
<i class="fa fa-bars" id="btn"></i>
<i class="fa fa-times" id="cancle"></i>


  </label>
  <div class="sidebar">
<header><img src="image/Re.png">
<p><?php echo $_SESSION['username']; ?></p>
</header>
<ul>
    <li><a href="adminDash.php">Manage Employee</a></li>
    <li><a href="dashboard.php">Dashboard</a></li>
    <li><a href="adminLogout.php">logout</a></li>
  
</ul>
</div>



<div class="sidebar2">

<?php 


      

       if(isset($_POST['updateEmployee'])){

       $id=$_POST['id'];
      // $name=$_POST['name'];
       $address=$_POST['address'];
       $jobType=$_POST['jobType'];
       $age=$_POST['age'];
       $email=$_POST['email'];
       $tel=$_POST['tel'];
      // $nic=$_POST['nic'];

       $query="UPDATE `employee` SET address='$address',jobType='$jobType',age='$age',email='$email',tel='$tel' where id=$id";


       $query_run=mysqli_query($conn,$query);

      
  

         if($query_run){

           
            echo ("<script LANGUAGE='JavaScript'>
            window.alert('Succesfully Route Updated!!!');
            window.location.href='adminDash.php';
            </script>");


          }

          else{

               echo '<script type="text/javascript">alert("employee not updated!!!")</script>';
           }

           

     }

?>




          <div class="wrapper">
  <div class="registration_form">
    <div class="title">
      Update Employee
    </div>

    <form action="#" method="POST">
      <div class="form_wrap">

        <div class="input_wrap">
          <label for="title">Id</label>
          <input type="number" name="id" class="idclass" value="<?php echo $_GET['id'];?>">
        </div>
        
        <div class="input_wrap">
          <label for="title">Address</label>
          <input type="text" id="title" name="address" placeholder="Address" required>
        </div>

        <div class="input_wrap">
          <label for="title">JobType of Employee</label>
          <input type="text" id="title" name="jobType" placeholder="Job Type"  required>
        </div>

        <div class="input_wrap">
          <label for="title">Age</label>
          <input type="number" id="title" name="age" placeholder="Age" class="idclass" required>
        </div>

        <div class="input_wrap">
          <label for="title">E-mail</label>
          <input type="email" id="title" name="email" placeholder="E-mail" class="idclass" required>
        </div>

        <div class="input_wrap">
          <label for="title">Tel</label>
          <input type="text" id="title" name="tel" placeholder="tel" class="idclass" required>
        </div>

        
        <div class="input_wrap">
          <input type="submit" value="update" class="submit_btn" name="updateEmployee">

        </div>



      </div>
    </form>
  </div>
</div>




</div>

</body>
</html>