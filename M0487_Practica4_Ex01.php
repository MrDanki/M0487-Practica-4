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
    }
    fieldset{
        margin: 10px;
        width: 250px;
    }
    h4{
        font-weight: normal;
    }
    </style>
</head>
<body>
    <!-- HTML -->
    <h2>Practica 4</h2>
    <h3>Ejercicio 01</h3>
    <!-- FORM -->
    <form method="post" action="">
        <fieldset>
            <legend>Modify Array Saved in Sesion</legend>
            <select name="position">
                <option value="0">Position 1</option>
                <option value="1">Position 2</option>
                <option value="2">Position 3</option>
            </select>
            <br>
            <input type="text" name="new_value" placeholder="New Value">
            <br>
            <input type="submit" name="modify" value="Modify">
            <input type="submit" name="average" value="Average">
            <input type="reset" name="reset" value="Reset">
        </fieldset>
    </form>
    <!-- PHP -->
    <?php
    session_start();
    $_SESSION['array'] = $_SESSION['array'] ?? [10, 20, 30];
    if ($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_POST["modify"])){
            $position = intval($_POST["position"]);
            $new_value = intval($_POST["new_value"]);
            $_SESSION['array'][$position] = $new_value;
        }
        if(isset($_POST["average"])){
            $average = array_sum($_SESSION['array']) / count($_SESSION['array']);
            echo "<h4>Average Value: ". $average . "</h4>";
        }
    }
    echo "<h4>Array Values: ". implode(", ", $_SESSION['array']) . "</h4>";

    ?>
</body>
</html>