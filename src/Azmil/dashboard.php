<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script>
        function logOut() {
            window.location.href = "../Amaya/home.html"; // Redirect to home page
        }

        function editPetCareInfo() {
            alert("Edit functionality to be implemented.");
        }

        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: [
                    {
                        title: 'Event 1',
                        start: '2024-10-10'
                    },
                    {
                        title: 'Event 2',
                        start: '2024-10-15',
                        end: '2024-10-17'
                    }
                ]
            });
            calendar.render();
        });
    </script>
    <style>
        /* Page Styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Header Styles */
        ul.menu {
            list-style-type: none;
            margin: auto;
            padding: 0;
            background-color: #0D47A1;
            display: flex;
            justify-content: center; 
            align-items: center; 
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.2);
        }

        .menuitems {
            display: flex;
            flex-direction: row;
        }

        .menu .logo {
            margin-right: auto; 
        }

        .account {
            margin-left: auto; 
            display: flex;
            margin-right: 10px;
            background-color: #fefffed7; 
            color: rgb(0, 0, 0);
            border-radius: 15px;
            padding: 5px 10px;
            cursor: default;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .account p {
            margin-left: 5px;
            font-weight: 500;
            text-align: center;
            font-size: 12px;
            font-weight: bold;
        }

        .account #btn {
            display: flex;
            margin-left: 10px;
            background-color: #2C3E50; 
            color: white;
            border-radius: 5px;
            padding: 8px 10px;
            cursor: pointer;
            font-size: 12px;
            font-weight: normal;
            box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.2);
        }

        li.menu {
            padding: 8px 15px;
        }

        li.menu a {
            text-decoration: none;
            color: white;
            font-weight: bold;
            padding: 10px 15px;
            display: block;
        }

        /* Main Styles */
        .container {
            display: flex;
            padding: 20px;
            justify-content: space-between; /* Space between sidebar and main area */
            flex-grow: 1;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background-color: #f4f4f4;
            padding: 20px;
            box-shadow: 2px 0 5px rgba(0,0,0,0.1);
        }

        .sidebar h3 {
            margin-bottom: 15px;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar li {
            margin: 10px 0;
        }

        .sidebar a {
            text-decoration: none;
            color: #0D47A1;
        }

        .edit-button {
            background-color: #1976D2;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 5px 10px;
            cursor: pointer;
            font-size: 12px;
            font-weight: bold;
        }

        .edit-button:hover {
            background-color: #2196F3;
        }

        /* Special Offer Styles */
        .special-offer {
            background-color: #e3f2fd;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            width: 100%; /* Full width */
            max-width: 600px; /* Maximum width */
        }

        .special-offer h2 {
            color: #0D47A1;
            margin-bottom: 15px;
            text-align: center; /* Centered heading */
        }

        .special-offer form {
            display: flex;
            flex-direction: column;
        }

        .special-offer label {
            margin-bottom: 5px;
            font-weight: bold;
        }

        .special-offer textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-bottom: 15px;
            resize: vertical;
        }

        .special-offer input[type="submit"] {
            background-color: #1976D2;
            color: white;
            border: none;
            border-radius: 5px;
            padding: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .special-offer input[type="submit"]:hover {
            background-color: #2196F3;
        }

        /* Calendar Styles */
        #calendar {
            max-width: 900px;
            margin: 40px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        /* Appointment Styles */
        .appointments {
            margin-top: 20px;
            max-width: 600px;
            width: 100%; /* Full width */
        }

        .appointments h3 {
            color: #0D47A1;
            margin-bottom: 15px;
            text-align: center; /* Centered heading */
        }

        .appointments table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .appointments th, .appointments td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .appointments th {
            background-color: #f2f2f2;
        }

        /* Footer Styles */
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
            cursor: default;
        }

        footer img {
            border-radius: 8px;
            margin: 4px; 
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
            line-height: 1.8;
        }

        footer a:hover {
            text-decoration: underline;
            color: #90caf9;
        }
    </style>
</head>
<body>
   <center><header>
        <ul class="menu">
            <div class="logo">
                <img src="images/logo.png" alt="Petpulse SL Logo" style="width: 60px;">
            </div>
            <div class="menuitems">
                <li><a href="../Amaya/home.php">Home</a></li>
                <li><a href="aboutus.php">About Us</a></li>
                <li><a href="../Manusha/vetService.html">Veterinary</a></li>
                <li><a href="petservice.php">Pet Care</a></li>
                <li><a href="../Sandeepa/Contact Us/ContactUs.php">Contact Us</a></li>
            </div>
            <div class="account">
                <a href="petcare_DB.php"><img src="./images/avatar.png" width="30px" alt="User Avatar"></a>
                <p>WELCOME<br>PetCare Taker</p>
                <input type="button" id="btn" value="Log out" onclick="logOut()">
            </div>
        </ul>
    </header>

    <div class="container">
        <aside class="sidebar">
            <h3>Pet Care Taker Information</h3>
            <ul>
                <li><strong>Name:</strong> [Name]</li>
                <li><strong>Date of Birth:</strong> [DOB]</li>
                <li><strong>Age:</strong> [Age]</li>
                <li><strong>Gender:</strong> [Gender]</li>
            </ul>
            <button class="edit-button" onclick="editPetCareInfo()">Edit</button>
        </aside>

        <main>
        <div class="special-offer">
                <h2>Special Offer</h2>
                <form action="send.php"  method="POST" id="offer-form">
                    <label for="offer-message">Offer Message:</label>
                    <input type="text" name="num">
                    <textarea  type="text" name="offer"></textarea><
                    <input type="submit" value="submit">
                </form>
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
            <th>edit</th>
            <th>delete</th>
            </tr>";

    while($row = $result->fetch_assoc())
    {
        echo "<tr class='tableRow'>";
        echo "<td>".$row["num"]."</td>"."<td>".$row["message"]."</td>";
        echo "<td id = 'tdstyle'><a href='editdetails.php? num=$row[num] &message=$row[offer]  'onclick=\"return confirm('Edit this Offer record?');\"'>Edit</a></td>";
        echo "<td id = 'tdstyle'><a href='deletedetails.php? num=$row[num] 'onclick=\"return confirm('Confirm Delete?');\"'>Delete</a></td>";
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

            <div id="calendar"></div>

            <div class="appointments">
                <h3>Previous Appointments</h3>
                <table>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service</th>
                    </tr>
                    <tr>
                        <td>2024-10-01</td>
                        <td>10:00 AM</td>
                        <td>Vet Check-up</td>
                    </tr>
                    <tr>
                        <td>2024-09-15</td>
                        <td>11:30 AM</td>
                        <td>Grooming</td>
                    </tr>
                </table>

                <h3>Pending Appointments</h3>
                <table>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Service</th>
                    </tr>
                    <tr>
                        <td>2024-10-10</td>
                        <td>02:00 PM</td>
                        <td>Dental Cleaning</td>
                    </tr>
                </table>
            </div>
        </main>
    </div>
    </center> 
    <footer id="footer">
        <table id="footer-table">
            <tr>
                <td id="footer-logo">
                    <img src="images/logo.png" alt="Pet Care Logo" style="width: 150px;"><br>
                    <h4>All-in-One Pet Care Solution for Every Need</h4><br>
                    <div id="social-icons">
                    <a href = "https://www.facebook.com/"><img src="images/facebook.jpeg" alt="Facebook" width="30px"></a>
                        <a href = "https://www.instagram.com/"><img src="images/insta.jpeg" alt="Instagram" width="30px"></a>
                        <a href = "https://www.whatsapp.com/"><img src="images/WhatsApp.jpeg" alt="Whatsapp" width="34px"></a>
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
                <td id="footer-info">
                    <h3>Contact Us</h3>
                    <p>Email: info@petpulse.com</p>
                    <p>Phone: +123 456 789</p>
                </td>
            </tr>
        </table>
    </footer>
</body>
</html>
