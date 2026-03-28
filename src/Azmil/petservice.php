<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/petservice.css">
    <title>Pet Service Packages</title>
</head>
<body>
    <header>
        <ul class="menu">
            <li class="menu"><img src="images/logo.png" style="width: 45px; height: auto;" alt="Petpulse SL Logo"></li>
            <li class="menu"><a href="../Amaya/home.html">Home</a></li>
            <li class="menu"><a href="aboutus.php">About Us</a></li>
            <li class="menu"><a href="../Manusha/vetService.html">Veterinary</a></li>
            <li class="menu"><a href="petservice.php">Pet Care</a></li>
            <li class="menu"><a href="../Sandeepa/Contact Us/ContactUs.php">Contact Us</a></li>
            <li class="menu" style="float: right;"><input type="button" value="Sign In" onclick="window.location.href='../chathurya/login.php';"></li>
            <li class="menu" style="float: right;"><input type="button" value="Sign Up" onclick="window.location.href='../chathurya/form.php';"></li>
        </ul>
           
        </ul>
    </header> 

    <div class="banner">
        <img src="images/us.jpg" alt="Pet Image">
        <h1 class="page-name">Pet Service</h1>
    </div>

    <?php

require "dbc.php";

$sql="SELECT num,message FROM data3";

$result=$con->query($sql);

if($result->num_rows>0)
{
    echo "<table border = '0' style='border-color: darkblue; border-style: solid; width:100%;margin-top:20px;margin-bottom:20px; font-size:20px;background-color:pink;'>";
    echo"   <tr class='thcol' style='background-color: rgb(93, 236, 93);'>
            <th>Offer NO</th>
            <th>Spicial Offer</th>
            </tr>";

    while($row = $result->fetch_assoc())
    {
        echo "<tr class='tableRow'>";
        echo "<td>".$row["num"]."</td>"."<td>".$row["message"]."</td>";
        echo "</tr>";
    }
    echo "</table>";
}
else
{
    echo "No Rsults";
}

$con->close();

?>

    <div class="packages-container">
        <div class="container">
            <div class="box" onclick="openBookingForm('Basic')">
                <h2>01</h2>
                <h3 class="basic">Basic</h3>
                <h4 class="head">Services</h4>
                <ul>
                    <li>Daily feeding</li>
                    <li>30-minute walk</li>
                    <li>Playtime</li>
                </ul>
                <p class="price"><h1>7500/=</h1></p>
            </div>
            <div class="box" onclick="openBookingForm('Standard')">
                <h2>02</h2>
                <h3 class="Standard">Standard</h3>
                <h4 class="head">Services</h4>
                <ul>
                    <li>All Basic Care services</li>
                    <li>Medication administration</li>
                    <li>Regular updates</li>
                </ul>
                <p class="price"><h1>12000/=</h1></p>
            </div>
            <div class="box" onclick="openBookingForm('Premium')">
                <h2>03</h2>
                <h3 class="Premium">Premium</h3>
                <h4 class="head">Services</h4>
                <ul>
                    <li>All Standard Care services</li>
                    <li>Grooming</li>
                    <li>Vet transportation</li>
                </ul>
                <p class="price"><h1>18000/=</h1></p>
            </div>
            <div class="box" onclick="openBookingForm('Special')">
                <h2>04</h2>
                <h3 class="special">Special</h3>
                <h4 class="head">Services</h4>
                <ul>
                    <li>All Premium Care services</li>
                    <li>Overnight stay</li>
                    <li>Additional evening walk</li>
                </ul>
                <p class="price"><h1>25000/=</h1></p>
            </div>
        </div>
    </div>

    <!-- Booking Overlay -->
    <div class="booking-overlay" id="booking-overlay" style="display:none;">
        <div class="booking-form">
            <h2>Book Your Package</h2>
            <form id="form" onsubmit="submitBooking(event)">
                <label for="name">Your Name:</label>
                <input type="text" id="name" required>

                <label for="package">Selected Package:</label>
                <select id="package" required>
                    <option value="">-- Select a Package --</option>
                    <option value="Basic">Basic</option>
                    <option value="Standard">Standard</option>
                    <option value="Premium">Premium</option>
                    <option value="Special">Special</option>
                </select>

                <input type="submit" value="Book Now">
            </form>
            <button onclick="closeBookingForm()">Close</button>
        </div>
    </div>

    <footer id="footer">
        <table id="footer-table">
            <tr>
                <td id="footer-logo">
                    <img src="images/logo.png" alt="Pet Care Logo" style="width: 150px;"><br>
                    <h4>All-in-One Pet Care Solution for Every Need</h4><br>
                    <div id="social-icons">
                    <a href = "https://www.facebook.com/"><img src="images/facebook.jpeg" alt="Facebook">
                        <a href = "https://www.instagram.com/"><img src="images/insta.jpeg" alt="Instagram">
                        <a href = "https://www.whatsapp.com/"> <img src="images/WhatsApp.jpeg" alt="">
                    </div>
                </td>
                <td id="footer-services">
                    <h3>Services</h3>
                    <p>Veterinary</p>
                    <p>Pet Care</p>
                    <p>Pet Products</p>
                </td>
                <td id="footer-contact">
                    <h3>Contact Us</h3>
                    <p>Address<br>Colombo 7, Sri Lanka</p>
                    <p>Phone<br>012-907 3451<br>012-907 3465</p>
                </td>
                <td id="footer-menu">
                    <h3>Main Menu</h3>
                    <a href="aboutus.php">About Us</a><br>
                    <a href="../Manusha/vetService.html">Veterinary</a><br>
                    <a href="petservice.php">Pet Care</a><br>
                    <a href="../Sandeepa/Contact Us/ContactUs.php">Contact Us</a>
                </td>
            </tr>
        </table>
    </footer>

    <script src="js/service.js"></script>
    <style>
        /* General styles */
        
/* Styles for the menu */
ul.menu {
    list-style-type: none;
    margin: 0;
    padding: 0;
    background-color: #0D47A1;
    display: flex;
    justify-content: center; 
    align-items: center; 
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
}

/* Keep the logo on the left */
.menu > li:first-child {
    margin-right: auto; /* Push other items to the right */
}

/* Menu items styling */
li.menu {
    padding: 8px 15px;
}

/* Link styles for menu items */
li.menu a {
    text-decoration: none;
    color: white;
    font-weight: bold;
    padding: 10px 15px;
    display: block;
}

/* Styles for Sign Up and Sign In */
li.menu input[type="button"] {
    background-color: #1976D2; 
    color: white;
    border: none;
    padding: 8px 10px;
    cursor: pointer;
    font-weight: bold;
}

/* Adjusting the margin only for Sign Up and Sign In buttons */
li.menu:last-child {
    margin-left: 5px; 
}

/* Styles for Sign Up button */
li.menu:nth-last-child(2) {
    margin-left: 100px; 
}

li.menu a:hover {
    background-color: #2196F3; 
}

li.menu input[type="button"]:hover {
    background-color: #64B5F6; 
}


.banner {
    position: relative;
    width: 100%; /* Full width */
    overflow: hidden; /* Hide overflow if needed */
}

.banner img {
    width: 100%; /* Make the image responsive */
    height: auto; /* Maintain aspect ratio */
    max-height: 200px; /* Set a maximum height */
    object-fit: cover; /* Cover the area without stretching */
}

.page-name {
    position: absolute;
    top: 40%; /* Adjust position to be a bit lower */
    left: 10%;
    transform: translate(-50%, -50%); /* Center the text */
    color: white; /* Adjust text color for contrast */
    font-size: 2.5em; /* Adjust font size */
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7); /* Add shadow for better readability */
}

.page-name {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: white;
    font-size: 3em;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
}

.packages-container {
    padding: 20px;
}

.container {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
}

.box {
    border: 1px solid #ccc;
    border-radius: 8px;
    padding: 15px;
    width: 250px;
    text-align: center;
    transition: transform 0.2s;
    cursor: pointer;
    margin: 10px;
}

.box:hover {
    transform: scale(1.05);
}

.head {
    font-weight: bold;
}

.price h1 {
    color: green;
}

/* Booking Overlay styles */
.booking-overlay {
    display: none; /* Hidden by default */
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
    justify-content: center;
    align-items: center;
    z-index: 10; /* Ensure it's above other content */
}

.booking-form {
    background-color: #f0f0f0;
    padding: 20px;
    border-radius: 8px;
    z-index: 10; /* Ensure it's above the overlay */
}

.booking-form h2 {
    margin-bottom: 15px;
}

.booking-form label {
    display: block;
    margin-bottom: 5px;
}

.booking-form input[type="text"],
.booking-form select {
    width: 100%;
    padding: 10px;
    margin-bottom: 10px;
    border-radius: 4px;
    border: 1px solid #ccc;
}

.booking-form input[type="submit"] {
    background-color: #1976D2;
    color: white;
    border: none;
    padding: 10px;
    cursor: pointer;
    border-radius: 4px;
}

.booking-form input[type="submit"]:hover {
    background-color: #2196F3;
}

/* Footer styles */
#footer {
    background-color: #1A237E;
    padding: 20px 0;
    color: #fff; 
    margin-top: 20px;
}

footer table {
    width: 100%;
    border-collapse: collapse;
}

footer td {
    padding: 15px;
    vertical-align: top;
    border: 1px solid #333; 
    background-color: #2C3E50; 
}
footer a {
    text-decoration: none;
    color: #bbdefb; 
}

footer a:hover {
    text-decoration: underline;
    color: #90caf9;
}


#social-icons img {
    width: 30px;
    height: auto;
    margin-right: 10px;
}

/* Responsive design */
@media (max-width: 768px) {
    .container {
        flex-direction: column;
        align-items: center;
    }

    .box {
        width: 90%; /* Full width on smaller screens */
    }

    .page-name {
        font-size: 2em; /* Smaller font size for mobile */
    }
}

   <script>
   // service

function openBookingForm(packageName) {
    document.getElementById('booking-overlay').style.display = 'flex'; // Show the overlay
    document.getElementById('package').value = packageName; // Set the selected package
};

function closeBookingForm() {
    document.getElementById('booking-overlay').style.display = 'none'; // Hide the overlay
};

function submitBooking(event) {
    event.preventDefault(); // Prevent the form from submitting
    const name = document.getElementById('name').value;
    const packageName = document.getElementById('package').value;
    
    // For demonstration, we'll log the booking info
    console.log(`Booking made by: ${name}, Package: ${packageName}`);
    
    // Optionally, show an alert or message to the user
    alert(`Thank you, ${name}! Your ${packageName} package has been booked.`);
    
    closeBookingForm(); // Close the booking form
};
   </script>

    </style>
</body>
</html>
