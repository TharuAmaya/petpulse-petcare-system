<Html>

	<Head>
		<style>
        
        main h1{
            font-style: bold;
            margin-top: 20px;
            margin-bottom: auto;
            margin-left: 10px;
        }

        table{
            z-index: 2;
            left : 50%;
            top:50%;
            width : 60%;
            border-collapse: collapse ;
            border-spacing: 0;
            border-radius:12px 12px rgba(32 ,32 , 32,.3 );
            height : 100px;
            background: #fafafa;
            background: center;
            box-shadow: 0 0 15px rgba(0,0,0,0.9);
        }

        th,td{
            padding: 5px 15px;

        }

        th{

            background : #3c4046;
            color :  #fafafa;
            text-transform: uppercase;
            font-family:'Roboto',sans-serif;

            
        }

        td{
            font-family: 'Open Sans', sans-serif;
        }

        tr:nth-child(odd) {
            background-color: hsl(0,0%,93%);
        }

        .btn{
            background-color: #f00f0f; 
            width: 100%;
            color: rgb(0, 0, 0); /* White text */
            border: none; /* No border */
            padding: 10px 20px; /* Padding for the button */
            text-align: center; /* Center the text */
            text-decoration: none; /* Remove underline */
            display: inline-block;/* Inline-block display */
            font-size: 16px; /* Font size */
            border-radius: 12px; /* Rounded corners*/
            cursor: pointer; 
        }

        .btn:hover {
            background-color: #000000;
            color: #ffffff;
        }
        </style>
		<script></script>
		<Title>Petpulse SL - Message Management</Title>
	</Head>

	<Body>

		<main>
				<div class="messages" style="height: auto; float: middle;">
					<h1><center>Customer Messeges</center></h1><br><hr>
                    
					<?php

                            require 'config.php';

                            $sql = "SELECT MsgID,Name,Phone,Email,Message FROM cusmessages";

                            $result = $con->query($sql);

                            if($result->num_rows > 0)
                            {
                                echo "<table border = '0' style='border-color: darkblue; border-style: solid; width:100%;margin-top:20px;margin-bottom:20px; font-size:20px;'>";
                                echo "<tr style='background-color: rgb(93, 236, 93);'>
                                        <th>Msg ID</th>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Message</th>
                                        <th></th>
                                        </tr>";

                                while($row = $result->fetch_assoc())
                                {
                                    echo "<tr>";
                                    echo "<td>".$row["MsgID"]."<td>".$row["Name"]."</td>"."<td>".$row["Phone"]."</td>"."<td>".$row["Email"]."</td>"."<td>".$row["Message"]."</td>";
                                    echo "<td><a href='delete.php? deleteid=$row[MsgID]'><button class='btn' id='del' type='submit'>Delete</button></a></td>";
                                    echo "</tr>";
                                }

                                echo "</table>";
                            }
                            else{
                                echo "No Results";
                            }

                            $con->close();

                        ?>
					
				</div>
		
	</Body>

</Html>