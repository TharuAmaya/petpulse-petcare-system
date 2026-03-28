<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Veterinarian Dashboard</title>
    <link rel="stylesheet" href="appointmentStyle.css">
</head>
<body>

    <?php
    require 'connect.php';

    ?>

    <div class="container">
        <h2>Manage Appointments</h2>
        
        <!-- Add Appointment Form -->
        <form method="post" action="insertAppointment.php" class="add-form">
        <form method="post" action="updateAppointment.php" class="add-form">
            
            <input type="text" name="client_name" placeholder="Client Name" required>
            <input type="text" name="pet_name" placeholder="Pet Name" required>
            <input type="date" name="appointment_date" required>
            <input type="text" name="service" placeholder="Service" required>
            <input type="text" name="contact_number" placeholder="Contact Number" required>
            <input type="submit" value="Add Appointment">
        </form>

        <a href="readAppointment.php" class="button">Show Appointments</a>



        
    </div>
</body>
</html>
