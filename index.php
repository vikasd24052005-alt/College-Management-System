<?php
session_start();
$conn = new mysqli("localhost", "root", "","db");
if ($conn->connect_error) {
	die("Connection failed");
}
$username = isset($_SESSION['username']) ? $_SESSION['username'] : null;
?>
<html>
<head>
	<title>Teacher Dashboard - Ganga Degree College</title>
	<style>
		* { margin: 0; padding: 0; box-sizing: border-box; }
		body {
			font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
			background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') no-repeat center center fixed;
			background-size: cover;
			min-height: 100vh;
			color: #333;
		}
		.header {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			padding: 20px 0;
			text-align: center;
			box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
			margin-bottom: 30px;
		}
		.header h1 {
			color: white;
			font-size: 2.5em;
			font-weight: 300;
			text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
		}
		.navbar {
			background: rgba(255, 255, 255, 0.95);
			padding: 15px 0;
			box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
			margin-bottom: 30px;
		}
		.nav-container {
			max-width: 1200px;
			margin: 0 auto;
			display: flex;
			justify-content: center;
			align-items: center;
			gap: 20px;
			flex-wrap: wrap;
		}
		.nav-btn {
			background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
			color: white;
			border: none;
			padding: 12px 25px;
			border-radius: 25px;
			cursor: pointer;
			font-size: 16px;
			font-weight: 500;
			transition: all 0.3s ease;
			box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
		}
		.nav-btn:hover {
			transform: translateY(-2px);
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
		}
		.logout-btn {
			background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%);
			color: white;
			text-decoration: none;
			padding: 12px 25px;
			border-radius: 25px;
			font-weight: 500;
			transition: all 0.3s ease;
			box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
		}
		.logout-btn:hover {
			transform: translateY(-2px);
			box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
			color: white;
		}
		.container {
			max-width: 900px;
			margin: 0 auto;
			padding: 0 20px;
		}
		.content-section {
			background: rgba(255, 255, 255, 0.95);
			border-radius: 15px;
			padding: 30px;
			margin-bottom: 30px;
			box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
			backdrop-filter: blur(10px);
		}
		.section-title {
			color: #333;
			font-size: 2em;
			margin-bottom: 25px;
			text-align: center;
			font-weight: 300;
		}
		.form-group { margin-bottom: 20px; }
		.form-group label { display: block; margin-bottom: 5px; font-weight: 500; color: #555; }
		.form-group input[type="text"] {
			width: 100%;
			padding: 12px 15px;
			border: 2px solid #e1e1e1;
			border-radius: 8px;
			font-size: 16px;
			transition: border-color 0.3s ease;
		}
		.form-group input[type="text"]:focus {
			outline: none;
			border-color: #667eea;
			box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
		}
		.btn-submit {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			color: white;
			border: none;
			padding: 12px 30px;
			border-radius: 25px;
			cursor: pointer;
			font-size: 16px;
			font-weight: 500;
			transition: all 0.3s ease;
			box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
			margin-top: 10px;
		}
		.btn-submit:hover {
			transform: translateY(-2px);
			box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
		}
		@media (max-width: 768px) {
			.header h1 { font-size: 2em; }
			.nav-container { flex-direction: column; gap: 10px; }
			.nav-btn, .logout-btn { width: 100%; max-width: 200px; }
			.content-section { padding: 20px; margin: 0 10px 20px 10px; }
			.section-title { font-size: 1.5em; }
		}
		@media (max-width: 480px) {
			.header h1 { font-size: 1.8em; }
			.content-section { padding: 15px; margin: 0 5px 15px 5px; }
		}
	</style>
</head>
<body>
	<div class="header">
		<h1>Ganga Degree College - Teacher Dashboard</h1>
	</div>
	<div class="navbar">
		<div class="nav-container">
			<form action="" method="post" style="display: inline;">
				<input type="submit" name="profile" value="Profile" class="nav-btn">
				<input type="submit" name="mark" value="Mark" class="nav-btn">
				<input type="submit" name="search" value="Search" class="nav-btn">
			</form>
			<a href="../" class="logout-btn">Logout</a>
		</div>
	</div>
	<div class="container">
		<div class="content-section">
			<?php
			// ...existing code...
			if(isset($_POST['profile'])) {
				$result = mysqli_query($conn, "SELECT * FROM teacher WHERE username = '$username'");
				while ($row = mysqli_fetch_array($result)) {
					echo "<h3 class='section-title'>PROFILE</h3>";
					echo "<div style='text-align:center;margin:auto;'>";
					echo "ID Number : ".$row['idno']."<br>";
					echo "Username  : ".$row['username']."<br>";
					echo "First Name : ".$row['firstname']."<br>";
					echo "Last Name : ".$row['lastname']."<br>";
					echo "Department : ".$row['dept']."<br>";
					echo "Join Date : ".$row['joindate']."<br>";
					echo "Qualification : ".$row['quali'];
					echo "</div>";
				}
			}
			else if(isset($_POST['mark'])) {
				echo "<h3 class='section-title'>1st Internal</h3>";
				echo "<form action='' method='post' class='form-group'>";
				echo "Student id: <input type='text' name='idno' value=''> <br><br>";
				echo "Subject Id: <input type='text' name='mida' value=''>&nbsp;";
				echo "Mark: <input type='text' name='marka' value=''>&nbsp;";
				echo "<input type='submit' value='Submit' class='btn-submit'>";
				echo  "</form><br>";
				echo "<h3 class='section-title'>2nd Internal</h3>";
				echo "<form action='' method='post' class='form-group'>";
				echo "Student id: <input type='text' name='idno' value=''> <br><br>";
				echo "Subject Id: <input type='text' name='midb' value=''>&nbsp;";
				echo "Mark: <input type='text' name='markb' value=''>&nbsp;";
				echo "<input type='submit' value='Submit' class='btn-submit'>";
				echo  "</form><br>";
				echo "<h3 class='section-title'>Attendance</h3>";
				echo "<form action='' method='post' class='form-group'>";
				echo "Student Id: <input type='text' name='idno' value=''> &nbsp;";
				echo "Attendance: <input type='text' name='atten' value=''>&nbsp;";
				echo "<input type='submit' value='Submit' class='btn-submit'>";
				echo  "</form>";
			}
			else if(isset($_POST['search'])) {
				// Search form
				echo "<h3 class='section-title'>Search Student</h3>";
				echo "<form action='' method='post' class='form-group' style='margin-bottom: 30px;'>";
				echo "<label for='search_term'>Enter Student ID or Name:</label>";
				echo "<input type='text' name='search_term' id='search_term' required> ";
				echo "<input type='submit' name='do_search' value='Search' class='btn-submit'>";
				echo "</form>";
			}
			else if(isset($_POST['do_search'])) {
				$search_term = mysqli_real_escape_string($conn, $_POST['search_term']);
				$query = "SELECT * FROM student WHERE idno LIKE '%$search_term%' OR firstname LIKE '%$search_term%' OR lastname LIKE '%$search_term%'";
				$result = mysqli_query($conn, $query);
				if(mysqli_num_rows($result) > 0) {
					echo "<h3 class='section-title'>Search Results</h3>";
					while ($row = mysqli_fetch_array($result)) {
						echo "<div style='margin-bottom: 15px; padding: 10px; border-bottom: 1px solid #eee;'>";
						echo "ID Number : ".$row['idno']."<br>";
						echo "Name : ".$row['firstname']." ".$row['lastname']."<br>";
						echo "Department : ".$row['dept']."<br>";
						echo "Semester : ".$row['sem']."<br>";
						echo "Address : ".$row['addr']."<br>";
						echo "</div>";
					}
				} else {
					echo "<div class='error-message'>No student found matching your search.</div>";
				}
			}
			else {
				echo "<h3 class='section-title'>Welcome, Teacher!</h3>";
				echo "<p>Use the navigation above to view your profile, mark students, or search for students.</p>";
			}
			mysqli_close($conn);
			?>
		</div>
	</div>
	</body>
	</html>