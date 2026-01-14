<?php 

	session_start();


?>
<?php include("connection.php")?>
<?php 

  $sqlget="SELECT COUNT(aid) FROM attendance";
  $sqldata=mysqli_query($conn,$sqlget) or die('error getting');
           
?>
<?php 
    include("query.php");
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset='utf-8'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge'>
    <title>sheet</title>
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <link rel='stylesheet' type='text/css' media='screen' href='main.css'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="cssfile/sidebar.css">
    <link rel="stylesheet" href="cssfile/dash.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@200;300;400;500;600&family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    <script src='main.js'></script>
    <title>Admin Panel of HR</title>
  <!--cdn icon library -->
  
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

table
{
    width:99%;
    border-collapse: separate !important;
    margin:auto;
    /*/table-layout:fixed;/*/
    text-align:center;
    margin-top:50px;
    background-color: rgb(255, 255, 255);
    border-radius: 10px 10px 0px 0px;

}
table th
{
    border-bottom:2px solid rgb(187, 187, 187);
    padding:10px 0px 10px 0px;
    font-family: "balsamiq_sansitalic" !important;
}
table tr td
{
    border-right: 2px solid rgb(187, 187, 187);
    height: 58px;
    padding: 22px 0px 0px 0px;
    font-family: "monospace;" !important;
    border-bottom: 2px solid rgb(187, 187, 187);
    font-size: 20px;
}
table tr td a
{
    /*background-color: rgb(255, 196, 0);*/
    color: white;
    border-radius: 5px;
    padding: 6px;
    text-decoration: none;
    margin: 10px;
    font-weight: 700;
}

table tr td button:hover
{

	/*
    background: rgb(255, 255, 255);
    text-decoration:underline;
    color:tomato;
    padding: 4px;
    border:2px solid tomato;
    transition:background-color 0.2s;*/

    padding: 5px 5px 5px 5px;
	border: 2px solid yellow;
    border-radius: 7px;
    background-color: red;
    color: white;
    cursor: pointer;
}
button 
{
    padding: 5px 5px 5px 5x;
}
.btnPolicy{

	padding: 5px 5px 5px 5px;
	border: 2px solid yellow;
    border-radius: 7px;
    background-color: red;
    color: white;
    margin-left: 20px;
}

.btnPolicy:hover{

	background:red;
    padding: 7px 7px 7px 7px;
    cursor: pointer;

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
            <li><a href="attendanceSheet.php">Attendance Sheet</a></li>
            <li><a href="dashboard.php">Dashboard</a></li>
            <li><a href="adminLogout.php">logout</a></li>
        </ul>
</div>



<div class="sidebar2">
<br>

      <h1 class="adminTopic">Dashboard</h1>

      <main class="main-container">
            <!-- <div class="main-title">
                <p class="font-weight-bold">DASHBOARD</p>
            </div> -->
            <div class="main-cards">

                <div class="card">
                    <div class="card-inner">
                        <p class="text-primary">Active Employees</p>
                        <span class="material-symbols-outlined text-orange">accessibility</span>
                    </div>
                    <span class="text-primary font-weight-bold">
                    <?php
                            // Fetch the row
                            $row = mysqli_fetch_assoc($sqldata);
                            echo $row['COUNT(aid)'];

                    ?>
                    </span>
                    
                </div>

                <div class="card">
                    <div class="card-inner">
                        <p class="text-primary">Total Employees</p>
                        <span class="material-symbols-outlined text-green">people</span>
                    </div>
                    <span class="text-primary font-weight-bold">
                    <?php
                            // Fetch the row
                             $row = mysqli_fetch_assoc($sqldata2);
                             echo $row['COUNT(id)'];

                    ?>
                    </span>
                </div>

                <div class="card">
                    <div class="card-inner">
                        <p class="text-primary">Admin Count</p>
                        <span class="material-symbols-outlined text-red">people</span>
                    </div>
                    <span class="text-primary font-weight-bold">
                    <?php
                            // Fetch the row
                            $row = mysqli_fetch_assoc($sqldata3);
                            echo $row['COUNT(id)'];

                    ?>
                    </span>
                </div>

                <!-- <div class="card">
                    <div class="card-inner">
                        <p class="text-primary">PRODUCTS</p>
                        <span class="material-symbols-outlined">inventory_2</span>
                    </div>
                    <span class="text-primary font-weight-bold">
                    <?php
                            // Fetch the row
                            // $row = mysqli_fetch_assoc($sqldata4);
                            // echo $row['COUNT(p_id)'];

                    ?>
                    </span>
                </div> -->
            </div>
            <div class="charts">

                <div class="charts-card">
                    <p class="chart-title">Active Employees</p>
                    <div id="bar-chart"></div>
                </div>

                <div class="charts-card">
                    <p class="chart-title">Active & Inactive</p>
                    <div id="area-chart"></div>
                </div>
                

            </div>
        </main>
    </div>


      <script src="https://cdnjs.cloudflare.com/ajax/libs/apexcharts/3.45.1/apexcharts.min.js" integrity="sha512-mDe5mwqn4f61Fafj3rll7+89g6qu7/1fURxsWbbEkTmOuMebO9jf1C3Esw95oDfBLUycDza2uxAiPa4gdw/hfg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src='js/main2.js'></script>
</body>
</html>