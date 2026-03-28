<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>petpulse-SL</title>
    <link rel="stylesheet" href="styles/about us.css">
</head>
<body>
    <header>
        <ul class="menu">
            <li class="menu"><img src="images/logo.png" style="width: 45px; height: auto;" alt="Petpulse SL Logo"></li>
            <li class="menu"><a href="../Amaya/home.html">Home</a></li>
            <li class="menu"><a href="aboutus.php">About Us</a></li>
            <li class="menu"><a href="../Manusha/vetService.html">Veterinary</a></li>
            <li class="menu"><a href="petservice.php">Pet Care</a></li>
            <li class="menu"><a href=" ../Sandeepa/Contact Us/ContactUs.php">Contact Us</a></li>
            <li class="menu" style="float: right;"><input type="button" value="Sign In" onclick="window.location.href='../chathurya/login.php';"></li>
            <li class="menu" style="float: right;"><input type="button" value="Sign Up" onclick="window.location.href='../chathurya/form.php';"></li>
        </ul>
            
        </ul>
    </header> 
    
    <div class="banner">
        <img src="images/us.jpg" alt="Pet Image">
        <h1 class="page-name">About Us</h1>
    </div>
    
    <main>
        <div class="sections-container">
            <section class="vision-section">
                <div class="content">
                    <div class="image">
                        <img src="images/dog2.jpg" alt="A happy dog">
                    </div>
                    <div class="text">
                        <h2 class="vmp">Our Vision</h2>
                        <p class="vmp">“To be the top choice for compassionate pet care, ensuring every pet feels loved and valued.”</p>
                    </div>
                </div>
            </section>

            <section class="mission-section">
                <div class="content">
                    <div class="text">
                        <h2 class="vmp">Our Mission</h2>
                        <p class="vmp">“To provide exceptional pet care services that prioritize the health and happiness of pets while fostering trust with their owners.”</p>
                    </div>
                    <div class="image">
                        <img src="images/dogpic.jpg" alt="A dog enjoying its time">
                    </div>
                </div>
            </section>
        </div>
        <center><blockquote class="quote-box">
            <h1 class="qh">petpulse-SL</h1>
            <p class="para1"><br>
                "At PetPulse, we understand that pets are not just animals;
                They are valued members of our family.
                Our comprehensive pet care system is designed to 
                provide exceptional care and support for your furry friends.
                From daily feeding and exercise to grooming and medical assistance, 
                our dedicated team ensures that every pet receives personalized attention tailored to their unique needs. <br><br>
                We prioritize the health and happiness of your pets by offering a range of services that promote well-being and peace of mind for
                pet owners. With our reliable and compassionate services, you can rest assured that your beloved pets are in safe hands, 
                receiving the love and care they deserve."
            </p>
        </blockquote></center>
        </main>
    <footer id="footer">
        <table id="footer-table">
            <tr>
                <td id="footer-logo">
                    <img src="images/logo.png" alt="Pet Care Logo" style="width: 150px;"><br>
                    <h4>All-in-One Pet Care Solution for Every Need</h4><br>
                    <div id="social-icons">
                    <a href = "https://www.facebook.com/"><img src="images/facebook.jpeg" alt="Facebook">
                    <a href = "https://www.instagram.com/"><img src="images/insta.jpeg" alt="Instagram">
                    <a href = "https://www.whatsapp.com/"><img src="images/WhatsApp.jpeg" alt="">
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
                    <a href="about.php">About Us</a><br>
                    <a href="../Manusha/vetService.html">Veterinary</a><br>
                    <a href="petservice.php">Pet Care</a><br>
                    <a href="../Sandeepa/Contact Us/ContactUs.php">Contact Us</a>
                </td>
            </tr>
        </table>
    </footer>
        <style>
 body
{
    background-image: url("../images/background.png");
    background-size: cover; 
    background-position: center; 
    background-repeat: no-repeat; 
    color: #fff;
}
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



body{
    background-image: url(../images/bg.jpg);
    background-repeat:no-repeat;
    background-size:cover;
    background-position:center;
    margin:0px;
}

/*two box in same line*/
.sections-container
{
    display: flex; 
    margin: 20px; 
}
.qh
{
    color: #8a3ab9;
}
section 
{
    flex: 1; 
    max-width: 45%; 
    margin: 10px; 
    padding: 20px; 
}

.vision-section {
    background-color: #99c8f7; 
}

.mission-section {
    background-color: #f8e4ca; 
}

.content 
{
    display: flex;
}

.image {
    margin: 20px;
}

.image img {
    width: 100%;
    max-width: 300px; 
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.3);
}

.text {
    margin: 20px;
}
/*space between heading*/
.text h2 {
    margin-bottom: 10px; 
}

.vmp
{
    color: #333;
}
.quote-box {
    border-left: 5px solid #8a3ab9; /* Left border color */
    padding: 20px; 
    margin: 20px 0; 
    background-color: #f3efef;
    font-style: italic; 
    height: 400px;
    width: 500px;
    font-size: large;
}

.para1 {
    color: #333; 
    font-size: 1.2em; 
    font-size: large;
}



/*Footer Styles*/
footer {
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

footer img {
    width: 30px; 
    height: auto;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15); 
    margin: 10px; 
}

footer h3 {
    color: #bbdefb; 
    font-size: 22px;
    margin-bottom: 10px;
}

footer h4 {
    color: #90caf9; 
    font-size: 18px;
    margin-bottom: 10px;
}

footer p {
    color: #cfd8dc; 
    font-size: 14px;
    line-height: 1.6;
}

footer a {
    text-decoration: none;
    color: #bbdefb; 
}

footer a:hover {
    text-decoration: underline;
    color: #90caf9;
}








        </style>
</body>
</html>





