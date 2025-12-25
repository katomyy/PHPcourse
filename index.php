<form action="index.php" method="post">
    <label>Username:</label><br>
    <input type="text" name="username"><br>
    <label>Password:</label><br>
    <input type="password" name="password"><br>
    <input type="submit" value="Login">
</form>


<?php
if ($_SERVER["REQUEST_METHOD"]=="POST"){
    $username = $_POST['username'];
    $password = $_POST['password'];
    echo "Username: {$username}<br>";
}

$number = -2.84;
echo abs($number); //2.84
echo round($number); //-3
echo pow(3, 3); //27
echo sqrt(36); //6
echo rand(1, 100);

$x = 10;
$y = 2;
$z = $x + $y;
echo $z;
$counter = 0;
$counter++;
echo $counter; 

$name= "Eva";
$age=19;
$price=4.99;
$is_online=false;
echo "Hello {$name}<br>";
echo "You are {$age} years old<br>";
?>

<!DOCTYPE html>
<html>
    <body>
        <button>Order a pizza</button>

    </body>
</html>