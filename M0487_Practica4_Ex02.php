<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Practica4</title>
    <style>
    input{
        margin: 5px;
    }
    select{
        margin: 5px;
    }
    legend{
        font-weight: bold;
        font-size:20px;
    }
    fieldset{
        margin: 10px;
        width: 300px;
    }
    p{
        margin: 5px;
        font-size:20px;
        font-weight: bold;
    }
    </style>
</head>
<body>
    <!-- HTML -->
    <h2>Practica 4</h2>
    <h3>Ejercicio 02</h3>
    <!-- FORM -->
    <form method="post" action="">
        <fieldset>
            <legend>Supermarket Manager</legend>
            <input type="text" name="name" placeholder="Worker Name">
            <p>Select Product</p>
            <select name="product" required>
                <option value="milk">Milk</option>
                <option value="soda">Soda</option>
                <option value="vodka">Vodka</option>
            </select>
            <p>Product Quantity</p>
            <input type="number" name="quantity" placeholder="Quantity" required>
            <br>
            <input type="submit" name="add" value="Add Stock">
            <input type="submit" name="remove" value="Remove Stock">
            <input type="reset" name="reset" value="Reset">
            <p>Inventory</p>

        </fieldset>
    </form>
    <!-- PHP -->
    <?php
    session_start();
    $worker_name = $_POST["name"] ?? "Unknown Worker";
    $quantity = $_POST["quantity"] ?? 0;

    $milk = $_SESSION['milk'] ?? 0;
    $soda = $_SESSION['soda'] ?? 0;
    $vodka = $_SESSION['vodka'] ?? 0;
    
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_POST["add"])){
            $product = $_POST["product"] ?? "milk";
            if($quantity == null){
                $quantity = 0;
            }
            $_SESSION[$product] += $quantity; 
            if($worker_name == null){
                $worker_name = "Unknown Worker";
            }
        }
        
    }
    echo"<o>Worker = $worker_name</o><br>";
    echo"<o>Milk = $milk</o><br>";
    echo"<o>Soda = $soda</o><br>";
    echo"<o>Vodka = $vodka</o><br>";
    ?>
</body>
</html>