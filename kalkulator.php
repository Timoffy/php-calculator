<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Сalculator</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h1>Calculator</h1>
    <form method="post">
        <input type="number" placeholder="First number" name="fnum"><br><br>
        <select name="select">
            <option value="add" name="add">+</option>
            <option value="sub" name="sub">-</option>
            <option value="mul" name="mul">*</option>
            <option value="div" name="div">/</option>
        </select><br><br>
        <input type="number" placeholder="Second number" name="snum"><br><br>
        <input type="submit" value="Send">
    </form>
    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $fnum = (float)$_POST["fnum"];
        $snum = (float)$_POST["snum"];
        $select = $_POST["select"];
        if ($select == "add") {
            $result = $fnum + $snum;
            echo "<h2>Result: " . $result . "</h2>";
        } else if ($select == "sub") {
            $result = $fnum - $snum;
            echo "<h2>Result: " . $result . "</h2>";
        } else if ($select == "mul") {
            $result = $fnum * $snum;
            echo "<h2>Result: " . $result . "</h2>";
        } else if ($select == "div") {
            if ($snum == 0) {
                echo "Error! Division by zero.";
            } else {
                $result = $fnum / $snum;
                echo "<h2>Result: " . $result . "</h2>";
            }
        }
    } else{
        echo "Please enter numbers and select an operation.";
    }
    ?>
</body>

</html>

<!-- My second php prject, now we have php,html calculator, thanks for testing my code )-->