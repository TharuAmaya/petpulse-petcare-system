<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Inventory Form</title>
    <style>
       
       body{
            display:flex;
            flex-direction: column;
            justify-content: space-around;
        }

        .addinventory{
            display:flex;
            flex-direction: column;
            background-color: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            width: 40%;
            length: 80%;
            justify-content: space-around;
            text-align: center;
            padding: 0.5rem;
            box-shadow: 0 0 10px rgba(0,0,0,0.9);
            margin-top: 20px;
            margin-left:auto;
            margin-right:auto;
            margin-bottom: 20px;
            border-radius: 10px;

        }

        .addinventory hr{
            border-radius:10px;
        }

        form {
            max-width: 600px;
            margin: auto;
            margin-top: 10px;
            margin-bottom: 15px;
            padding: 20px;
            background-color: #2C3E50;
            color: #ccc;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .form {
            margin-bottom: 15px;
        }
        .form label {
            display: block;
            margin-bottom: 5px;
        }
        .form input {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        .form label {
            display: inline-block;
            vertical-align: middle; 
        }

        .form button {
            padding: 10px 15px;
            border: none;
            background-color: #007bff;
            color: #fff;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }
        .form button:hover {
            background-color: #0056b3;
        }

</style>

    <link rel="stylesheet" href="css/Styles.css">
    <script type="text/javascript" src="js/myScript.js"></script>
</head>
<body style="background-image: url('./images/Bg2.jpeg');">

<div class="addinventory">

<center>
    <img src="images/Logo2.png" class="logo" width="300px" height="300px">
    <h1>Inventory</h1>
    <h3>Add New Products</h3>       
</center>

<hr style="color: #0D47A1; border: 4px solid #0D47A1; margin-top: 10px; margin-bottom: 10px;">

<form action="insert.php" method="post">

    <div class="form">
        <label for="name">Product Name:</label>
        <input type="text" id="name" name="ProductName" placeholder="Enter product name" required>
    </div>

    <div class="form">
        <label for="UnitPrice">Unit Price (in Rs):</label>
        <input type="UnitPrice" id="UnitPrice" name="UnitPrice" placeholder="Enter unit Price" required>
    </div>

    <div class="form">
        <label for="StockAvailable">Stock Available:</label>
        <input type="number" id="StockAvailable" name="StockAvailable" placeholder="Enter stock available" required>
    </div>

    <div class="form">
        <label for="Status">Status:</label>
        <select id="Status" name="Status" required>
            <option value="" disabled selected>Select the status</option>
            <option value="In-Stock">In-Stock</option>
            <option value="Out-of-Stock">Out-of-Stock</option>
        </select>
    </div>

    <div class="form">
        <button type="submit" name="btnAdd">Add Product</button>
        <button type="reset" name="btnReset">Reset</button>
    </div>

</form>

</div>

</body>
</html>
