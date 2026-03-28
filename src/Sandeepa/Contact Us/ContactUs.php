<!DOCTYPE html>
<Html>

	<Head>
		<link rel="stylesheet" href="css/Styles.css">
		<script>

			function greet() {
				// Get form elements
				let name = document.getElementById('name').value;
				let phone = document.getElementById('phone').value;
				let email = document.getElementById('email').value;
				let message = document.getElementById('message').value;

				// Check if all inputs are filled
				if (name !== "" && phone !== "" && email !== "" && message !== "") {
					alert("Thank You for your message!");
				}
			}

			function map(){
				alert("You are about to visit google map!");
			}

		</script>
		<Title>Petpulse SL - Contact Us</Title>
	</Head>

	<Body>

	<header>
		<ul class="menu">
			<div class="logo"><img src="./images/Logo.png" style="width: 60px;" alt="Petpulse SL Logo"></div>

			<div class="menuitems"><li class="menu"><a href="../../Amaya/home.html">Home</a></li>
				<li class="menu"><a href="../../Azmil/aboutus.php">About Us</a></li>
				<li class="menu"><a href="../../Manusha/vetService.html">Veterinary</a></li>
				<li class="menu"><a href="../../Azmil/petservice.php">Pet Care</a></li>
				<li class="menu"><a href="../../Sandeepa/Contact Us/ContactUs.php">Contact Us</a></li>
			</div>

			<div class="btn">
			<a href="../../chathurya/login.php"><input type="button" style="float: left;" value="Sign In" onclick=""></a>	
			<a href="../../chathurya/form.php"><input type="button" style="float: right;" value="Sign Up" onclick=""></a>
			</div>
		</ul>
	</header>

	<main>
	<div class="mainpage" style="height:auto; width:100%;">
		<div class="bg">

			<div class="contact">

				<div class="location">
					<h2>Location</h2><hr><br>
					<p>The Pet Pulse
						<br>Colombo 7, Sri Lanka
						<br>4.9 ★★★★★
					</p>
					<a href="https://maps.google.com/" onclick="map()" ><img src="./images/map.png" width="100%"></a>
				</div>
			
				<div class="contact-details">
					<H2>Contact Us</H2><hr><br><br>
					<P>Got questions or need help? 
						Our team is here for you! 
						Contact us via phone or email and we'll get back to you quickly.
						<Br>Your pets' care is our priority!</P>
						<br>

						<div class="num">
							<p><img src="./images/Phone.png" width="12px"><strong> Call us:</strong> +94 12-987 3451 / +94 12-987 3467</p>
							<p><img src="./images/fax.png" width="12px"><strong> Fax us:</strong> +94 12-987 3451</p>
							<p><img src="./images/Mail.png" width="12px"><strong> Email us:</strong> info@petpulse.com</p>
							<p><img src="./images/Location.png" width="12px"><strong> Address:</strong> "The Pet Pulse", Colombo 7, Sri Lanka</p>
						</div>
					<div class="social">
					<br>
					<p><strong>Let's stay in touch!</strong></p>
						<a href="https://www.facebook.com/"><img src="./images/FB.png" alt="Facebook" width="20px"></a>
						<a href="https://www.instagram.com/"><img src="./images/Instagram.png" alt="Instagram" width="20px"></a>
						<a href="https://www.whatsapp.com/"><img src="./images/Whatsapp.png" alt="Whatsapp" width="22px"></a>
					</div>
				</div>

				<div class="contact-form">
					<h2>Send Us a Message</h2><hr><br>
					<form method="post" action="insert.php">

						<div class="formcontent">
							<div class="name">
								<label for="name">Name</label>
								<input type="text" id="name" name="cname" required>
							</div>
							
							<div class="phone">
								<label for="phone">Phone</label>
								<input type="text" id="phone" name="phone">
							</div>
						</div>
						
						<label for="email">Email</label>
						<input type="email" id="email" name="email" placeholder="mail@example.com" required>
						
						<label for="message">Message</label>
						<textarea id="message" name="message" placeholder="Type your message" required></textarea>
						
						<button type="submit" onclick="greet()"><b>Submit</b></button>

					</form>
				</div>
			</div>

		</div>	
	</div>

	

	</main>

	<footer id="footer">
		<table id="footer-table">
			<tr>
				<td id="footer-logo">
					<img src="./images/Logo.png" alt="Pet Care Logo" style="width: 150px;"><br>
					<h4>All-in-One Pet Care Solution for Every Need</h4><br>
					<div id="social-icons">
						<a href="https://www.facebook.com/"><img src="./images/FB.png" alt="Facebook" width="30px"></a>
						<a href="https://www.instagram.com/"><img src="./images/Instagram.png" alt="Instagram" width="30px"></a>
						<a href="https://www.whatsapp.com/"><img src="./images/Whatsapp.png" alt="Whatsapp" width="34px"></a>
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
					<p>Address<br>Colombo 7, Sri Lanka</p><br>
					<p>Phone<br>012-907 3451<br>012-907 3465</p>
				</td>
	
				<td id="footer-menu">
					<h3>Main Menu</h3>
					<a href="../../Azmil/aboutus.php">About Us</a><br>
					<a href="../../Manusha/vetService.html">Veterinary</a><br>
					<a href="../../Azmil/petservice.php">Pet Care</a><br>
					<a href="../../Sandeepa/Contact Us/ContactUs.php">Contact Us</a>
				</td>
			</tr>
		</table>
	</footer>	

	</Body>

</Html>