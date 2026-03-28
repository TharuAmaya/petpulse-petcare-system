<!DOCTYPE html>
<html>

<head>

    <title>Login</title>
    <link rel="stylesheet" href="loginthat.css">
</head>

<body>
    
    <div class="container">
        <!-- Left Section for Image/Text -->
        <div class="image-box">
            <img src="images/logo.png" alt="PetPulse SL" style="width: 100%;">
            <div class="overlay-text">
                <h2>PetPulse SL</h2>
            </div>
        </div>

        <!-- Right Section for Login Form -->
        <div class="form-box">
            <header>
                <h1>Log In</h1>
                <h6>Enter your NIC and password to login.</h6>
            </header>
            <form action="logininsert.php" method="POST">
                <label for="NIC">NIC</label>
                <input type="text" id="username" name="NIC" placeholder="NIC" required>

                <label for="Password">Password</label>
                <input type="password" id="password" name="Password" placeholder="Password" required>


                <input type="submit" value="Login" name="submit">

                <p class="signup">Don't have an account? <a href="form.php">Sign Up</a></p><br>
                <a id="staffmember" href="stafflogin.php">Are you a staff member?</a>
            </form>
        </div>
    </div>
</body>


</html>