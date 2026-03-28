<?php
require 'connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    
    $sql = "SELECT * FROM client WHERE ID = $id";
    $result = $con->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "No appointment found with ID $id";
        exit;
    }
} else {
    echo "ID not specified.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Appointment</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #FFFAFA;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 800px;
            height:400px;
            margin: 30px auto;
            padding: 20px;
            background-color:#C0C0C0	;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            border-radius: 5px;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        form {
            display: flex;
            flex-direction: column;
        }
        input[type="text"],
        input[type="date"],
        input[type="submit"] {
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        input[type="submit"] {
            background-color: #28a745;
            color: #fff;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Update Appointment</h2>
        <form action="updateAppointment.php" method="post">
            <input type="hidden" name="id" value="<?php echo $row['ID']; ?>">
            <input type="text" name="client_name" value="<?php echo $row['clientName']; ?>" required placeholder="Client Name">
            <input type="text" name="pet_name" value="<?php echo $row['petName']; ?>" required placeholder="Pet Name">
            <input type="date" name="appointment_date" value="<?php echo $row['date']; ?>" required>
            <input type="text" name="service" value="<?php echo $row['service']; ?>" required placeholder="Service">
            <input type="text" name="contact_number" value="<?php echo $row['contact']; ?>" required placeholder="Contact Number">
            <input type="submit" value="Update Appointment">
        </form>
    </div>

    
</body>
</html>
