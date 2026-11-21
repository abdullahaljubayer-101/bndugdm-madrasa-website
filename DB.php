<?php
require_once __DIR__ . "/env.php";

$server = env("DB_HOST", "localhost");
$username = env("DB_USERNAME");
$password  = env("DB_PASSWORD");
$database = env("DB_DATABASE");

$connection = mysqli_connect($server, $username, $password, $database);

echo "<script>
console.log('Connected successfully!');
</script>";