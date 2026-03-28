<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link rel="stylesheet" href="loginthat.css">

    <script>
        function login(event) {
            event.preventDefault(); // Prevent form from submitting to the server

            var nic = document.getElementById("username").value;
            var password = document.getElementById("password").value;

            // Dashboard-based role differentiation
            if (nic === "200056801788" && password === "petpulse") {
                window.location.href = "../Amaya/adminDashboard.html"; // Redirect to admin dashboard
            } else if (nic === "200135200181" && password === "petpulse") {
                window.location.href = "../Sandeepa/Supplier DashBoard/SupplierDB.php"; // Redirect to supplier dashboard
            } else if (nic === "200019701935" && password === "petpulse") {
                window.location.href = "../manusha/Veterinarian.html"; // Redirect to veterinarian dashboard
            } else if (nic === "200233802801" && password === "petpulse") {
                window.location.href = "../azmil/dashboard.php"; // Redirect to pet caretaker dashboard
            } else {
                alert("Invalid NIC or Password. Please try again.");
            }
        }
    </script>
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
            <form onsubmit="login(event)">
                <label for="NIC">NIC</label>
                <input type="text" id="username" name="NIC" placeholder="NIC" required>

                <label for="Password">Password</label>
                <input type="password" id="password" name="Password" placeholder="Password" required>

                <input type="submit" value="Login" name="submit">
            </form>
        </div>
    </div>

</body>

</html>
