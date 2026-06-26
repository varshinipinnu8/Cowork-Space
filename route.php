<?php
	session_start();
	require 'dbconfig/config.php';
?>
<!DOCTYPE html>
<html>
<title>Track</title>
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
	<a href="AB1.php">AB1</a>
	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	<a href="AB2.php">AB2</a>
	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	<a href="CB.php">CB</a>
	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	<a href="route.php">Direction AB1</a>
	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	<a href="routeab2.php">Direction AB2</a>
	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	<a href="alogout.php">Logout</a>
	<hr style="height:1px;border-width:0;color:gray;background-color:gray">
	</div>
	<div id="main">
	<button class="openbtn" onclick="openNav()">☰ </button>
	<center><font style="font-family:Trebuchet MS;font-size:30px;font-weight:bold;">Directions</font><br><br>
<div id="main-wrapper">
	<form action="route.php" method="post">
	<center>
	<font style="font-family:Trebuchet MS;font-size:20px;font-weight:bold;">Enter your Room number in AB1:</font><br><br>
	<input name="adn" id="adn" type="text" class="inputbookvalues" placeholder="Room number" required/><br><br>
	<input  onclick="displayRoomNumber(event)" name="check" type="submit" class="hello" value="Check"/><br><br>
	</center></form>
	</div>
	<form class="final" action="route.php" method="post">
	<p align="right">

	</p>
	</form>
	<div id="main-wrapper">
	<h2 id="roomDisplay">Room Number: </h2> <!-- Placeholder for room number display -->
     </div>
	
	
	<?php
		if(isset($_POST['logout2']))
		{
			session_destroy();
			header('location:index.php');
		}
		
		
	?>
<script>
document.addEventListener("DOMContentLoaded", function() {
function getDirections(roomNumber) {
    const roomStr = roomNumber.toString().toUpperCase(); // Convert room number to uppercase string
    let directions = `To reach Room ${roomStr}:\n1. Enter through the main entrance.\n`;

    // Check if the room is on the ground floor (rooms G10-G15)
    if (roomStr.startsWith('G')) {
        const roomPos = parseInt(roomStr.slice(1), 10);
        if (roomPos >= 10 && roomPos <= 15) {
            directions += "2. Head straight on the ground floor.\n";
            directions += `3. Look for Room ${roomStr} between G10 and G15.`;
        } else {
            return "Room number  101 is out of bounds. Please enter a valid room number.";
        }
    } else {
        // Parse floor and room position for rooms on other floors (e.g., 105, 222)
        const floor = parseInt(roomStr.charAt(0), 10); // First digit as floor number
        const roomPos = parseInt(roomStr.slice(0), 10); // Remaining digits as room number

        // Check if parsed floor is valid (between 1 and 4)
        if (isNaN(floor) || floor < 1 || floor > 4) {
            return "Room number 102  2is out of bounds. Please enter a valid room number.";
        }

        // Add directions to the appropriate floor
        directions += `2. Take the stairs or elevator on the left to reach the ${ordinalFloor(floor)} floor.\n`;

        // Determine room location based on the floor and room position
        if (floor === 1) {
            if (roomPos >= 101 && roomPos <= 108) {
                directions += "3. Turn left.\n";
                directions += `4. Start from Room 101 and proceed forward until you reach Room ${roomStr}.`;
            } else if (roomPos >= 115 && roomPos <= 123) {
                directions += "3. Turn right.\n";
                directions += `4. Start from Room 125 and move backward until you reach Room ${roomStr}.`;
            } else {
                return "Room number 103 is out of bounds. Please enter a valid room number.";
            }
        } else if (floor === 2) {
            if (roomPos >= 201 && roomPos <= 206) {
                directions += "3. Turn left.\n";
                directions += `4. Start from Room 201 and proceed forward until you reach Room ${roomStr}.`;
            } else if (roomPos >= 215 && roomPos <= 225) {
                directions += "3. Turn right.\n";
                directions += `4. Start from Room 225 and move backward until you reach Room ${roomStr}.`;
            } else {
                return "Room number 104 is out of bounds. Please enter a valid room number.";
            }
        } else if (floor === 3) {
            if (roomPos >= 314 && roomPos <= 324) {
                directions += "3. Head straight.\n";
                directions += `4. Look for Room ${roomStr} within the 314-324 range.`;
            } else {
                return "Room number 105 is out of bounds. Please enter a valid room number.";
            }
        } else if (floor === 4) {
            if (roomPos >= 401 && roomPos <= 406) {
                directions += "3. Turn left.\n";
                directions += `4. Start from Room 401 and proceed forward until you reach Room ${roomStr}.`;
            } else if (roomPos >= 410 && roomPos <= 412) {
                directions += "3. Turn right.\n";
                directions += `4. Start from Room 412 and move backward until you reach Room ${roomStr}.`;
            } else {
                return "Room number 106 is out of bounds. Please enter a valid room number.";
            }
        }
    }

    return directions;
}
function getDirections2(roomNumber) {
    const roomStr = roomNumber.toString().toUpperCase(); // Convert room number to uppercase string
    let directions = `To reach Room ${roomStr}:\n1. Enter through the main entrance.\n`;

    // Check if the room is on the ground floor (rooms G10-G15)
    if (roomStr.startsWith('G')) {
        const roomPos = parseInt(roomStr.slice(1), 10);
        if (roomPos >= 10 && roomPos <= 15) {
            directions += "2. Head straight on the ground floor.\n";
            directions += `3. Look for Room ${roomStr} between G10 and G15.`;
        } else {
            return "Room number 107 is out of bounds. Please enter a valid room number.";
        }
    } else {
        // Parse floor and room position for rooms on other floors (e.g., 105, 222)
        const floor = parseInt(roomStr.charAt(0), 10); // First digit as floor number
        const roomPos = parseInt(roomStr.slice(0), 10); // Remaining digits as room number

        // Check if parsed floor is valid (between 1 and 4)
        if (isNaN(floor) || floor < 1 || floor > 4) {
            return "Room number 108 is out of bounds. Please enter a valid room number.";
        }

        // Add directions to the appropriate floor
        directions += `2. Take the stairs or elevator on the left to reach the ${ordinalFloor(floor)} floor.\n`;

        // Determine room location based on the floor and room position
        if (floor === 1) {
            if (roomPos >= 102 && roomPos <= 110) {
                directions += "3. Turn left.\n";
                directions += `4. Start from Room 101 and proceed forward until you reach Room ${roomStr}.`;
            } else if (roomPos >= 115 && roomPos <= 118) {
                directions += "3. Turn right.\n";
                directions += `4. Start from Room 125 and move backward until you reach Room ${roomStr}.`;
            } else {
                return "Room number 109 is out of bounds. Please enter a valid room number.";
            }
        } else if (floor === 2) {
            if (roomPos >= 201 && roomPos <= 215) {
                directions += "3. Turn left.\n";
                directions += `4. Start from Room 201 and proceed forward until you reach Room ${roomStr}.`;
            } else if (roomPos >= 218 && roomPos <= 222) {
                directions += "3. Turn right.\n";
                directions += `4. Start from Room 225 and move backward until you reach Room ${roomStr}.`;
            } else {
                return "Room number 110 is out of bounds. Please enter a valid room number.";
            }
        } else if (floor === 3) {
            if (roomPos >= 301 && roomPos <= 306) {
                directions += "3. Turn left.\n";
                directions += `4. Start from Room 201 and proceed forward until you reach Room ${roomStr}.`;
            } else if (roomPos >= 308 && roomPos <= 320) {
                directions += "3. Turn right.\n";
                directions += `4. Start from Room 225 and move backward until you reach Room ${roomStr}.`;
			}
               else {
                return "Room number 111 is out of bounds. Please enter a valid room number.";
            }
        } else if (floor === 4) {
            if (roomPos >= 406 && roomPos <= 412) {
                directions += "3. Turn left.\n";
                directions += `4. Start from Room 401 and proceed forward until you reach Room ${roomStr}.`;
            } else if (roomPos >= 412 && roomPos <= 425) {
                directions += "3. Turn right.\n";
                directions += `4. Start from Room 412 and move backward until you reach Room ${roomStr}.`;
            } else {
                return "Room number 112 is out of bounds. Please enter a valid room number.";
            }
        }
    }

    return directions;
}


// Helper function to get ordinal form of floor number
function ordinalFloor(floor) {
    switch (floor) {
        case 1: return "first";
        case 2: return "second";
        case 3: return "third";
        case 4: return "fourth";
        default: return "";
    }
}

// Example usage
console.log(getDirections("G12"));  // Ground Floor Room G12
console.log(getDirections(105));    // First Floor Room 105
console.log(getDirections(222));    // Second Floor Room 222
console.log(getDirections(314));    // Third Floor Room 314
console.log(getDirections(410));    // Fourth Floor Room 410

       

        // Function to set the HTML content with the returned room number
        
		function displayRoomNumber(event) {
			event.preventDefault();
        const roomNumber = document.getElementById("adn").value; // Get the input value
    const directions = getDirections(roomNumber); // Call the directions function
    document.getElementById("roomDisplay").innerText = directions; // Display in the HTML element
}

const checkButton = document.querySelector('input[name="check"]');
    checkButton.onclick = displayRoomNumber; 

});

    </script>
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