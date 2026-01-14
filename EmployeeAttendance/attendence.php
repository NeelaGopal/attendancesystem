<?php 

  session_start();
 

?>
<?php include("connection.php")?>

<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>Page Title</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='main.css'>
    <link rel="stylesheet" href="cssfile/login.css">
    <link rel="stylesheet" a href="css\font-awesome.min.css">
    <script src='main.js'></script>

    <style type="text/css">


       body{
                margin: 0;
                padding: 0;
                width: 100%;
                height: 100%;
                background-image: url(image/atten.jpg);
                background-repeat: no-repeat;
                background-attachment: fixed;
                background-size: cover;

            }
            .sign_up{

                font-size: 20px;

            }
            .sign_up:hover{

                background-color: #fff;
                
            }

    </style>

</head>
<body>

<?php 


if(isset($_POST['submit-atten'])){

   $date=$_POST['date'];
   $intime=$_POST['intime'];
   $outtime=$_POST['outtime'];
   $eid=$_POST['eid'];
  
     if($conn->connect_error)
        {
          die('Connection Failed :'.$conn->connect_error);
        }
        else
        {
            //$userPay_id = random_num(20);
            $stmt="INSERT INTO attendance(date,intime,outtime,employee_id) VALUES('$date','$intime','$outtime','$eid')";
            //table3 is the table name//

            mysqli_query($conn,$stmt);
            
            echo ("<script LANGUAGE='JavaScript'>
  window.alert('Succesfully submited Thank you see you tomorrow!!!');
  window.location.href='profile.php';
  </script>");
             


            
            $stmt->close();
            $conn->close();
            }
              
        
    }     


 ?>




    
    <div class="login-box">
    <img src="image/avatar.png" class="avatar">

        <h1>Mark Attendence</h1>

            <form method="post">
            <p>date</p>
            <input type="date" name="date" placeholder="date">
            <p>In Time</p>
            <input type="time" name="intime" placeholder="In Time">
            <p>Out Time</p>
            <input type="time" name="outtime" placeholder="Out Time">
            <p>Employee Id</p>
            <input type="text" name="eid" placeholder="Employee Id">
            <input type="submit" name="submit-atten" value="submit">
            </form>

        </div>
    
</body>
</html>