<html>
    <head>
        <title>Login</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f3f4f6;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .container {
                background: white;
                padding: 30px 40px;
                border-radius: 8px;
                box-shadow: 0 4px 10px rgba(0,0,0,0.1);
                width: 350px;
                text-align: center;
            }
            .container h2 {
                margin-bottom: 20px;
                color: #333;
            }
            input[type="text"],
            input[type="password"],
            input[type="number"],
            input[type="email"] {
                width: 100%;
                padding: 10px;
                margin: 8px 0;
                border: 1px solid #ccc;
                border-radius: 5px;
                font-size: 14px;
            }
            input[type="submit"] {
                background: #4CAF50;
                color: white;
                border: none;
                padding: 10px 15px;
                width: 100%;
                border-radius: 5px;
                font-size: 15px;
                cursor: pointer;
                margin-top: 10px;
            }
            input[type="submit"]:hover {
                background: #45a049;
            }
            .message {
                margin-top: 15px;
                font-size: 14px;
            }
        </style>
        <script>
        </script>
    </head>
    <body>

    
<?php
$servername = "localhost";
$username   = "root";
$password   = "";
$db         = "sunpeak";

$con = mysqli_connect($servername, $username, $password, $db);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

$sql = "CREATE TABLE IF NOT EXISTS employee (
    Empid INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(30) NOT NULL,
    password VARCHAR(30) NOT NULL,
    EmailId VARCHAR(30) NOT NULL,
    mobile_number BIGINT NOT NULL
)";

if (mysqli_query($con, $sql)) {
    echo "";
} else {
    echo "Error creating table: " . mysqli_error($con);
}

?>
        
        <div class="container">
            <h2>Login </h2>
            <form method="post">
                <input type="text" id="Username" name="Username" placeholder="Username" required><br>
                <input type="password" id="pa.ssword" name="password" placeholder="Password" required><br>
                <input type="submit" name="submit" value="Submit"><br><br>
                <a href="signup.php">SignUp page</a>
            </form>
             <?php
session_start();
    if(isset($_POST['submit']))
    {
        $username=$_POST['Username'];
        $password=$_POST['password'];
        $con=mysqli_connect("localhost","root","","sunpeak");
        if(!$con)
		{
			die('couldnt connect'.mysqli_error());
		}
	else
	{
      
    }
      
	$sql="select * from employee  where name ='$username' and password='$password'";
	$result = mysqli_query($con, $sql);

if(mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
         $_SESSION['id'] = $row['Empid'];
         $_SESSION['username'] = $row['name'];

    echo "<script>alert('Success!'); window.location.href='home.php';</script>";
}
elseif($username == 'admin' && $password == 'admin')
{
     echo "<script>alert('Success!'); window.location.href='admin_home.php';</script>";
}
 else {
    echo "Invalid username or password";
}
    }
?>
        </div>
    </body>
</html>
