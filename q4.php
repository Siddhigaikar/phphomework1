<!DOCTYPE html>
<html>
<body>

<form method="GET">
    Username: <input type="text" name="username"><br><br>
    Password: <input type="text" name="password"><br><br>

    Agree to Terms:
    <input type="checkbox" name="agree" value="yes"><br><br>

    <button type="submit">Submit</button>
</form>

<?php
if($_SERVER["REQUEST_METHOD"] === "GET"){
    $username = $_GET["username"];
    $status = isset($_GET["agree"]) ? "agreed" : "not agreed";

    echo "Welcome, $username. You have $status to the terms and conditions.";
}
?>

</body>
</html>