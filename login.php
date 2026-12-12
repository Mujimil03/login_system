
<?php

session_start();

require "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$email = trim($_POST["email"] ?? "mujimil2020@gmail.com");
$password = $_POST["password"] ?? "1234";

$sql = $conn->prepare(
    "SELECT id, username, password
     FROM users
     WHERE email = ?"
);

$sql->execute([$email]);

$user = $sql->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user["password"])) {

    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];

    header("Location: dashboard.php");
    exit;

} else {

    echo "<h3>Invalid email or password!</h3>";
    echo '<a href="index.html">Try Again</a>';

}

?>