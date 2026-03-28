<html>

<head>

  <title>petpulse.sl</title>
  <link rel="stylesheet" href="profile.css">
  <script src="https://kit.fontawesome.com/6182826d1d.js" crossorigin="anonymous"></script>
</head>

<body class="bodyform">

  <script>
    function openForm() {
      document.getElementById("popping").style.display = "block";
    }

    function disapper() {
      document.getElementById("r_button").style.display = "none";
    }
  </script>

  <button id="r_button" onclick="openForm(),disapper()">Register</button>

  <div id="popping">
    <form action="insert.php" method="post" id="form">

      <div class="input-container" id="formh1" style="align-items: center;">
        <img src="./images/Logo.png" style="width: 60px; display:block; " alt="Petpulse SL Logo">
        <h2 id="formh1" style="font-size: x-large;">Register Form</h2>


      </div>

      <div class="input-container" id="formh1">
        <i class="fa fa-user icon"></i>
        <input class="input-field" type="text" placeholder="Username" name="Username" required>
      </div>

      <div class="input-container">
        <i class="fa fa-user icon"></i>
        <input class="input-field" type="text" placeholder="NIC" name="NIC" required>
      </div>

      <div class="input-container">
        <i class="fa fa-envelope icon"></i>
        <input class="input-field" type="text" placeholder="Email" name="Email" required>
      </div>

      <div class="input-container">
        <i class="fa fa-key icon"></i>
        <input class="input-field" type="password" placeholder="Password" name="Password" required>
      </div>

      <div class="input-container">
        <i class="fa fa-key icon"></i>
        <input class="input-field" type="password" placeholder="Confirm Password" name="ConfirmPassword" required>
      </div>

      <div class="input-container">
        <i class="fa fa-user icon"></i>
        <input class="input-field" type="text" placeholder="address" name="address" required>
      </div>





      <button type="submit" class="btn" name="register">Register</button>
    </form>



  </div>



</body>


</html>