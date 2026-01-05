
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
            function validateForm() {
                let mobile = document.getElementById('mobile').value;
                
             
                // Mobile validation: 10 digits only
                let mobilePattern = /^[0-9]{10}$/;
                
                if (!emailPattern.test(email)) {
                    alert("Please enter a valid email address");
                    return false;
                }
                if (!mobilePattern.test(mobile)) {
                    alert("Please enter a valid 10-digit mobile number");
                    return false;
                }
                return true;
            }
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
            <h2>Register Employee</h2>
            <form method="post" onsubmit="return validateForm()">
                <input type="text" id="Username" name="Username" placeholder="Username" required><br>
                <input type="password" id="password" name="password" placeholder="Password" required><br>
               <input type="email" id="emailid" name="emailid" placeholder="Email ID" required><br>
                <input type="text" id="mobile" name="mobile" placeholder="Mobile Number (10 digits)" required><br>
                <input type="submit" name="submit" value="Submit"><br><br>
                <a href="login.php">Login page</a>
            </form>
            <?php
                if(isset($_POST['submit']))
                {  
                    $username=$_POST['Username'];
                    $password=$_POST['password'];
                     $email=$_POST['emailid'];
                    $mobile=$_POST['mobile'];

                    // PHP email and mobile validation
                    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        echo "<p class='message' style='color:red;'>Invalid email format</p>";
                    } elseif (!preg_match('/^[0-9]{10}$/', $mobile)) {
                        echo "<p class='message' style='color:red;'>Invalid mobile number (must be 10 digits)</p>";
                    } else {
                        $insert="INSERT INTO employee (name,password,EmailId,mobile_number)
                                VALUES ('$username','$password','$email','$mobile')";
                        if(mysqli_query($con,$insert))
                        {
                            echo "<p class='message' style='color:green;'>New record inserted</p>";
                            echo "<script>alert('Data submitted!'); window.location.href='login.php';</script>";
                        }
                        else
                        {
                            echo "<p class='message' style='color:red;'>Error inserting record</p>";
                        }
                    }
                }
            ?>
        </div>
    </body>
</html>
