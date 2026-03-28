<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Appointment</title>
    <link rel="stylesheet" href="appointmentStyle.css">
</head>
<body>

    <?php
    require 'connect.php';

    ?>

    <div class="container">
        <h2>Create a Appointment</h2>
        
        <!-- Add Appointment Form -->
        <form method="post" action="userInsert.php" class="add-form">
        <form method="post" action="updateAppointment.php" class="add-form">
            
            <input type="text" name="client_name" placeholder="Client Name" required>
            <input type="text" name="pet_name" placeholder="Pet Name" required>
            <input type="date" name="appointment_date" required>
            <select name="service" required>
            <option value="" disabled selected>Select a Service</option>
            <option value="Veterinary Service">Veterinary Services</option>
            <option value="Pet Caretaker Services">Pet Caretaker Services</option>
            <option value="Grooming Services">Grooming Services</option>
            <option value="Training Services">Training Services </option>
            <option value="Specialty Services">Specialty Services </option>
             </select>
            <input type="text" name="contact_number" placeholder="Contact Number" required>
            <input type="submit" value="Add Appointment">
            
        </form>
       

        <a href="../Amaya/home.html" class="button">Home Page</a>
        <a href="../Amaya/paymentForm.php" class="buttonPay">+ Payment</a>

        
    </div>
</body>
</html>
