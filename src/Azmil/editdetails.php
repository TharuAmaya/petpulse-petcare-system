<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>
<body>
<div class="special-offer">
                <h2>Special Offer</h2>
                <form action="update.php"  method="POST" id="offer-form">
                    <label for="offer-message">Offer Message:</label>
                    <input type="text" name="num">
                    <textarea  type="text" name="offer"></textarea><
                    <input type="submit" value="Update">
                </form>
            </div>
            <style>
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
            </style>
</body>
</html>