<?php
require 'config.php';
if (isset($_POST['username'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);

        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['username'] = $row['firstname'] . " " . $row['lastname'];
        $_SESSION['user_type'] = $row['user_type'];

        if ($_SESSION['user_type'] == 'admin') {
            header("Location: admin.php");
            exit();
        }

        if ($_SESSION['user_type'] == 'member') {
            header("Location: index.php?user_id=$user_id");
            exit();
        }
    } else {
        echo "<script>alert('รหัสผ่านไม่ถูกต้อง')</script>";
    }
} else {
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

                    <div class="input-box">
                        <header>Welcome <span>Back!</span></header>
                        <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
                            <div class="input-field">
                                <input type="text" class="input" name="username" id="username" required autocomplete="off">
                                <label for="username">Username</label>
                            </div>
                            <div class="input-field">
                                <input type="password" class="input" name="password" id="password" required>
                                <label for="password">Password</label>
                            </div>
                            <div class="input-field">
                                <input type="submit" class="submit" value="Sign in">
                            </div>
                        </form>
                        <div class="signin">
                            <span>Not a Member yet? <a href="register.php">Create account here</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>