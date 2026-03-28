<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messages</title>
</head>

<body>

    <table border="1">
        <thead>
            <tr>
                <th scope="col">Name</th>
                <th scope="col">Phone</th>
                <th scope="col">Email</th>
                <th scope="col">Message</th>
            </tr>
        </thead>

        <tbody>
            
            <?php

                require 'config.php';

                $sql = "SELECT * FROM messages";
                $result = mysqli_query($con,$sql);

                if($result) {
                    
                    while($row = mysqli_fetch_assoc($result)){
                        $name = $row["name"];
                        $phone = $row["phone"];
                        $email = $row["email"];
                        $message = $row["message"];

                        echo "<tr>
                        <th scope='row'>"
                    }
                }
    
</body>
</html>