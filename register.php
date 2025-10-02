<?php require 'config.php'; ?>

<?php 
    if (isset($_POST['submit'])){
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        
        $sql_check = "SELECT * FROM user WHERE username = '$username' LIMIT 1";
        $result_check = mysqli_query($conn, $sql_check);
        if (mysqli_num_rows($result_check) > 0) {
            echo "<script>alert('Username already exists');</script>";
        } else {
            $passwordenc = md5($password);

            $query = "INSERT INTO user (username, email, password, user_type)
                        VALUES ('$username', '$email', '$passwordenc', 'member')";
            $result = mysqli_query($conn, $query);

            if ($result){
                $_SESSION['success'] = "Insert user Success";
                header("Location: index.php");
            } else {
                $_SESSION['error'] = "Something went wrong";
                header("Location: index.php");
            }
        }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_login.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Login</title>
</head>
<body>
  <div class="wrapper">
    <div class="container main">
        <div class="row">
            <div class="col-md-6 side-image">
                <img src="images/white.png" alt="">
            </div>

            <div class="col-md-6 right">
                <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                    <div class="input-box">
                        <header>Join with <span>US!</span></header>
                       <div class="input-field">
                            <input type="text" class="input" name="username" id="username" required autocomplete="off">
                            <label for="username">Username</label> 
                        </div> 
                        <div class="input-field">
                            <input type="text" class="input" name="email" id="email" required>
                            <label for="email">Email</label>
                        </div> 
                       <div class="input-field">
                            <input type="password" class="input" name="password" id="password" required>
                            <label for="password">Password</label>
                        </div> 
                       <div class="input-field">
                            <input type="submit" class="submit" name="submit" value="Sign Up">
                       </div> 
                       <div class="signin">
                        <span>Already have an account? <a href="login.php">Log in here</a></span>
                       </div>
                    </div>  
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
