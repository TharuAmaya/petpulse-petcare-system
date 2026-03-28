<?php
         require 'dbc.php';
         $sql="SELECT num,message FROM data3";

         $result=$con->query($sql);

         
       if ($result->num_rows > 0) { // Use num_rows instead of num_row
    // Output data of each row
                while($row = $result->fetch_assoc()) {
              echo "<li>" . $row["num"] . " - " . $row["message"];
               }
            }
                else 
               {
                     echo "<li>No upcoming appointments.</li>";
            }
         $con->close();
?>