<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Appointments</title>
    <link rel="stylesheet" href="readStyle.css">

    
</head>
<body>
    <div class="container">
        <h2>All Appointments</h2>
        
        <?php
       
        require 'connect.php';

        
        $sql = "SELECT ID, clientName, petName, date, service, contact FROM client";
        $result = $con->query($sql);

        if ($result->num_rows > 0) {
            echo "<table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client Name</th>
                            <th>Pet Name</th>
                            <th>Appointment Date</th>
                            <th>Service</th>
                            <th>Contact Number</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>";
            
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["ID"] . "</td>
                        <td>" . $row["clientName"] . "</td>
                        <td>" . $row["petName"] . "</td>
                        <td>" . $row["date"] . "</td>
                        <td>" . $row["service"] . "</td>
                        <td>" . $row["contact"] . "</td>
                        <td class='action-links'>
                            <a href='editAppointment.php?id=" . $row['ID'] . "' class='edit'>Edit</a>
                            <a href='deleteAppointment.php?deleteid=" . $row["ID"] . "' class='delete' onclick=\"return confirm('Are you sure you want to delete this appointment?');\">Delete</a>
                        </td>
                      </tr>";
            }
            echo "</tbody>
                  </table>";
        } else {
            echo "<p>No appointments found.</p>";
        }

      

        
        $con->close();
        ?>
        
        <!-- Link to return to the Dashboard -->
        <a href="veterinarian.html" class="button">Back to Dashboard</a>
    </div>
</body>
</html>
