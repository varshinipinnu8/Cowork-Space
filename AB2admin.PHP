<?php
	session_start();
	require 'dbconfig/config.php';
?>
<!DOCTYPE html>
<html>
<title>AB2 Admin</title>
<style>
body {
font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
}
#customers {
  font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

#customers td, #customers th {
  border: 1px solid #ddd;
  padding: 8px;
}

#customers tr:nth-child(even){background-color: #f2f2f2;}
#customers tr:nth-child(odd){background-color: white;}

#customers tr:hover {background-color: #ddd;}

#customers th {
  padding-top: 12px;
  padding-bottom: 12px;
  text-align: left;
  background-color: green;
  color: white;
}
.check {
 
   background-image:linear-gradient(to right, #9980FA ,#D980FA);
}
.check:hover
{
	background-image:linear-gradient(to right, #00a8ff ,#ecf0f1);
	color:black;
}

</style>
<head>
<link rel="stylesheet" type="text/css" href="css/v6.css">
<link rel="stylesheet" type="text/css" href="css/v9.css">
</head>
<body style="background-image:url('imgs/check.JPG');">
<div class="sidebar" id="sidenavbar">
	  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>
	<center>
			<img src="imgs/homepage.JPG" class="IWMS"/><br><br>
			<font color="#e67e22" size="6">Welcome
		<?php echo $_SESSION['loginid'] ?>
		</font><br>
	</center>
	<hr style="height:2px;border-width:0;background-color:red">

	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	<a href="homepage2.php">Home</a>
	
	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	<a href="AB1admin.php">AB1</a>
	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	<a href="AB2admin.php">AB2</a>
	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	<a href="CBadmin.php">CB</a>

	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	<a href="alogout.php">Logout</a>
	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	</div>
	<div id="main">
	<button class="openbtn" onclick="openNav()">☰ </button>
	
	<div id="main-wrapper">
	<form action="AB2admin.php" method="post">
	<center>
	<font style="font-family:Trebuchet MS;font-size:20px;font-weight:bold;">Enter Room Number:</font><br><br>
	<input name="Rn" type="text" class="inputbookvalues" placeholder="Room number " required/><br><br>
	<font style="font-family:Trebuchet MS;font-size:20px;font-weight:bold;">8AM-10AM:</font><br><br>
	<input name="t1" type="text" class="inputbookvalues" placeholder="" value="0" required/><br><br>
	<font style="font-family:Trebuchet MS;font-size:20px;font-weight:bold;">10AM-12AM:</font><br><br>
	<input name="t2" type="text" class="inputbookvalues" placeholder="" value="0" required/><br><br>
	<font style="font-family:Trebuchet MS;font-size:20px;font-weight:bold;">12PM-2PM:</font><br><br>
	<input name="t3" type="text" class="inputbookvalues" placeholder="" value="0" required/><br><br>
	<font style="font-family:Trebuchet MS;font-size:20px;font-weight:bold;">2PM-4PM:</font><br><br>
	<input name="t4" type="text" class="inputbookvalues" placeholder="" value="0" required/><br><br>
	<font style="font-family:Trebuchet MS;font-size:20px;font-weight:bold;">4PM-6PM:</font><br><br>
	<input name="t5" type="text" class="inputbookvalues" placeholder="" value="0" required/><br><br>

	<input name="update" type="submit" class="hello" value="update"/><br><br>
	</center></form>
	</div>
	
<center><font style="font-family:Trebuchet MS;font-size:30px;font-weight:bold;">Your Booking Status</font><br><br>


<div id="main-wrapper">
	<form action="AB2admin.php" method="post">
	<center>
	<font style="font-family:Trebuchet MS;font-size:20px;font-weight:bold;">Enter your Room number:</font><br><br>
	<input name="adn" type="text" class="inputbookvalues" placeholder="Room number " required/><br><br>
	<input name="check" type="submit" class="hello" value="Check"/><br><br>
	</center></form>
	</div>
	

	<?php
		if(isset($_POST['logout2']))
		{
			session_destroy();
			header('location:index.php');
		}
		if (isset($_POST['update'])) {
    $Rn = $_POST['Rn'];
    $t1 = $_POST['t1'];
    $t2 = $_POST['t2'];
    $t3 = $_POST['t3'];
    $t4 = $_POST['t4'];
    $t5 = $_POST['t5'];
    $k = 0;

    // Function to run query and check success
    function runQuery($con, $query) {
        return mysqli_query($con, $query);
    }

    // Update time1 if it's not "0"
    if ($t1 != "0") {
        $query = "UPDATE blocks2 AS b SET b.time1 = '$t1' WHERE b.Rnumber = '$Rn'";
        if (runQuery($con, $query)) {
            $k = 1;
        } else {
            $error_message = mysqli_error($con);
            echo '<script type="text/javascript"> alert("Error updating time1: ' . addslashes($error_message) . '") </script>';
        }
    }

    // Update time2 if it's not "0"
    if ($t2 != "0") {
        $query = "UPDATE blocks2 AS b SET b.time2 = '$t2' WHERE b.Rnumber = '$Rn'";
        if (runQuery($con, $query)) {
            $k = 1;
        } else {
            $error_message = mysqli_error($con);
            echo '<script type="text/javascript"> alert("Error updating time2: ' . addslashes($error_message) . '") </script>';
        }
    }

    // Update time3 if it's not "0"
    if ($t3 != "0") {
        $query = "UPDATE blocks2 AS b SET b.time3 = '$t3' WHERE b.Rnumber = '$Rn'";
        if (runQuery($con, $query)) {
            $k = 1;
        } else {
            $error_message = mysqli_error($con);
            echo '<script type="text/javascript"> alert("Error updating time3: ' . addslashes($error_message) . '") </script>';
        }
    }

    // Update time4 if it's not "0"
    if ($t4 != "0") {
        $query = "UPDATE blocks2 AS b SET b.time4 = '$t4' WHERE b.Rnumber = '$Rn'";
        if (runQuery($con, $query)) {
            $k = 1;
        } else {
            $error_message = mysqli_error($con);
            echo '<script type="text/javascript"> alert("Error updating time4: ' . addslashes($error_message) . '") </script>';
        }
    }

    // Update time5 if it's not "0"
    if ($t5 != "0") {
        $query = "UPDATE blocks2 AS b SET b.time5 = '$t5' WHERE b.Rnumber = '$Rn'";
        if (runQuery($con, $query)) {
            $k = 1;
        } else {
            $error_message = mysqli_error($con);
            echo '<script type="text/javascript"> alert("Error updating time5: ' . addslashes($error_message) . '") </script>';
        }
    }

    if ($k == 1) {
        echo '<script type="text/javascript"> alert("Update successful") </script>';
    }
}

		?>
	
	
<table id="customers">
<tr style="color:black;background:#0984e3">
<th>FLOOR</th><th>ROOM TYPE</th><th>Room Number</th><th>8AM-10AM</th><th>10AM-12AM</th><th>12PM-2PM</th><th>2PM-4PM</th><th>4PM-6PM</th>
<?php
		if(isset($_POST['check']))
		{
			$adn=$_POST['adn'];
    $query="SELECT b.floor,b.Rtype,b.Rnumber,b.time1,b.time2,b.time3,b.time4,b.time5 FROM blocks2 as b where Rnumber=$adn";
	$query_run=mysqli_query($con,$query);
	if(mysqli_num_rows($query_run)>0)
	{
		while($row=mysqli_fetch_array($query_run))
		{
?>
			<tr style="color:black;background-color:#dfe6e9">
			<td><?php echo $row['floor']?><td><?php echo $row['Rtype']?></td><td><?php echo $row['Rnumber']?></td><td><?php echo $row['time1']?></td><td><?php echo $row['time2']?></td><td><?php echo $row['time3']?></td><td><?php echo $row['time4']?></td><td><?php echo $row['time5']?></td>
			</tr>
<?php
		}
	}
	else
	{
		echo '<script type="text/javascript"> alert("No Bookings Done!") </script>';
	}
		}
?>
</table>
<table id="customers">
<tr style="color:black;background:#0984e3">
<th>FLOOR</th><th>ROOM TYPE</th><th>Room Number</th><th>8AM-10AM</th><th>10AM-12AM</th><th>12PM-2PM</th><th>2PM-4PM</th><th>4PM-6PM</th>
</tr>
<?php
	$query="SELECT b.floor,b.Rtype,b.Rnumber,b.time1,b.time2,b.time3,b.time4,b.time5 FROM blocks2 as b ";
	$query_run=mysqli_query($con,$query);
	if(mysqli_num_rows($query_run)>0)
	{
		while($row=mysqli_fetch_array($query_run))
		{
?>
			<tr style="color:black;background-color:#dfe6e9">
			<td><?php echo $row['floor']?><td><?php echo $row['Rtype']?></td><td><?php echo $row['Rnumber']?></td><td><?php echo $row['time1']?></td><td><?php echo $row['time2']?></td><td><?php echo $row['time3']?></td><td><?php echo $row['time4']?></td><td><?php echo $row['time5']?></td>
			</tr>
<?php
		}
	}
	else
	{
		echo '<script type="text/javascript"> alert("detail not found!") </script>';
	}
?>
</table>
<br><a href="homepage2.php"><input type="button" id="back_btn" value="Return to Home Page"/></a>
	
	
	
	</center>
</center>
</div>

<script>
function openNav() {
  document.getElementById("sidenavbar").style.width = "250px";
  document.getElementById("main").style.marginLeft = "250px";
}

function closeNav() {
  document.getElementById("sidenavbar").style.width = "0";
  document.getElementById("main").style.marginLeft= "0";
}
</script>
<a href="user2.php" target="_blank"><button class="bottom">Live Chat with Admin</button></a>
</body>
</html>