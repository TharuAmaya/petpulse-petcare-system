<Html>

	<Head>
		<link rel="stylesheet" type="text/css" href="./css/Styles.css">
		<style>
			main{
				background-image: url("./images/Bg.jpg");
				height: 100px;
				height: 120%;
				width: 100%;
				background-position: center;
				background-size: cover;
			}
			.invenTable{
				display:flex ;
				flex-direction: column;
				background-color:white;
    			padding: 1.5rem;
				box-shadow: 0 0 10px rgba(0,0,0,0.9);
				margin-bottom: 20px;
				margin-top: 20px;
				border-radius: 10px;
			}

			.invenTable h2{
				font-size: 2rem;
				margin-bottom: 0.1rem;
				font-family: Arial, sans-serif;
			}

			.invenTable a{
				width:250px;
			}

			.dashboard .add{
				background-color: #fbf306;
				width: 250px;
				color: rgb(0, 0, 0); /* White text */
				border: none; /* No border */
				padding: 10px 20px; /* Padding for the button */
				text-align: center; /* Center the text */
				text-decoration: none; /* Remove underline */
				display: inline-block; /* Inline-block display */
				font-size: 16px; /* Font size */
				border-radius: 12px; /* Rounded corners*/
				cursor: pointer; /* Pointer cursor on hover */
			}

			.dashboard .add:hover {
				background-color: #000000;
				color: #ffffff;
			}

			.userprofile #greet{
				font-size: 20px;
			}

			.date{
				font-size: 20px;
				margin-bottom: 10px;
				margin-top: 5px;
			}
			
		</style>

		<script> 

			function greeting()
			{
				var time = new Date().getHours();

				if (time<10)
					{
						document.querySelector(".userprofile p").textContent = "Good morning, Suresh!";
					}
					else if (time>=10 && time<16)
					{
						document.querySelector(".userprofile p").textContent = "Good afternoon, Suresh!";
					}
					else
					{
						document.querySelector(".userprofile p").textContent = "Good Day, Suresh!";
					}
			}

			document.addEventListener("DOMContentLoaded",greeting);

		</script>

		<Title>Petpulse SL - Supplier DashBoard</Title>
	</Head>

	<Body >
		<header>
			<ul class="menu">
				<div class="logo"><img src="./images/Logo.png" style="width: 60px;" alt="Petpulse SL Logo"></div>
	
				<div class="menuitems"><li class="menu"><a href="../../Amaya/userHome.html">Home</a></li>
					<li class="menu"><a href="../../Azmil/aboutus.php">About Us</a></li>
					<li class="menu"><a href="../../Manusha/vetService.html">Veterinary</a></li>
					<li class="menu"><a href="../../Azmil/petservice.php">Pet Care</a></li>
					<li class="menu"><a href="../../Sandeepa/Contact Us/ContactUs.php">Contact Us</a></li>
				</div>
	
				<div class="account">
					<a href="SupplierDB.php"><img src="./images/suppAvatar.jpg" width="30px" height="30px"></a>
					<p>WELCOME<br>Supplier</p>
					<a href="../../Amaya/home.html"><input type="button" id="btn" value="Log out" onclick=""></a>
				</div>
			</ul>
		</header>

		<main >
			<div class="mainpage" style="width: 100%; height: auto;">
				
				<div class="dashboard" style="width: 80%; height: auto; float: left;">
					
					<div class="invenTable" style="width: 100%; height: auto;">
					<h1>Supplier DashBoard</h1><br><hr><br>
					<h2><center>Inventory Table</center></h2>
					<br><a href='inventoryadd.php'><button class='add' id='add' type='submit' onclick="alert('You are about to add new products to the inventory!')">Add new product</button></a><br>

					<?php

						require "config.php";

						$sql="SELECT * FROM inventory";

						$result = $con->query($sql);

						if($result->num_rows>0)
						{
							echo "<table border = '0' style='border-color: darkblue; border-style: solid; width:100%;margin-top:20px;margin-bottom:20px; font-size:20px;'>";
							echo"   <tr class='thcol' style='background-color: rgb(93, 236, 93);'>
									<th>Product ID</th>
									<th>Product Name</th>
									<th>Unit Price</th>
									<th>Stock Available</th>
									<th>Status</th>
									<th>Update</th>
									<th>Delete</th>
								    </tr>";

							while($row = $result->fetch_assoc())
							{
								echo "<tr class='tableRow'>";
								echo "<td>".$row["ProductID"]."</td>"."<td>".$row["ProductName"]."</td>"."<td>".$row["UnitPrice"]."</td>"."<td>".$row["StockAvailable"]."</td>"."<td>".$row["Status"]."</td>";
								echo "<td><a href='inventoryUpdate.php? updateid=$row[ProductID] pname=$row[ProductName] uPrice=$row[UnitPrice] stockAv=$row[StockAvailable] status=$row[Status]'><button class='btn' id='sub' type='submit')>Edit</button></a></td>";
								echo "<td><a href='delete.php? deleteid=$row[ProductID]'><button class='btn' id='del' type='submit' onclick=\"return confirm('Are you sure you want to delete this product details?');\">Delete</button></a></td>";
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
					</div>
					
				</div>

				<div class="userprofile" style="width: 20%; height: auto; float: right;">
					<p id="greet">Welcome Suresh!</p>
					<p class="date"><script>
						const today = new Date();
						const formattedDate = today.toLocaleDateString();
						document.write(formattedDate);
					</script></p><br>
					<img src="./images/suppAvatar.jpg" width="100px">
					<p id="para1">Suresh Gunarathna</p>
					<p id="para2">Supplier</p>
					<hr>
					<p id="para3">User Details</p>
					<table>
						<tr>
							<th id="label">Name</th>
							<td>Suresh Gunarathna</td>
						</tr>

						<tr>
							<th id="label">Position</th>
							<td>Main Supplier</td>
						</tr>

						<tr>
							<th id="label">Experience</th>
							<td>7 years</td>
						</tr>

						<tr>
							<th id="label">Skills</th>
							<td>Negotiation Skills<br>
							 Communication skills<br>
							 Inventory Management<br>
							 Time Management<br>
							 Relationship Management</td>
						</tr>

						<tr>
							<th id="label">Location</th>
							<td>Kaduwela, Sri Lanka</td>
						</tr>

						<tr>
							<th id="label">Bio</th>
							<td>Suresh brings extensive experience in product 
								sourcing and vendor relations. 
								As Main supplier, he ensures that our inventory 
								is stocked with high-quality and safe products, 
								focusing on sustainability.
							</td>
						</tr>
					</table>

					<br>
					<br>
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