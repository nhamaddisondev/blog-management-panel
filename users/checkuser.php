<?php
//Check user credentials and start session
session_start();
require_once __DIR__ . '/../includes/connection.php';
//Database connection
// $conn = new mysqli('localhost','root','','cms');

// //Check Database Connection
// if($conn->connect_error){
//     die("Connection failed: " . $conn->connect_error);
// }

$user = $_POST['usernametxt'] ?? '';
$pass = $_POST['passwordtxt'] ?? '';

if (trim($user) === '' || trim($pass) === '') {
    echo 0;
    exit;
}

//Use prepared statements to prevent SQL injection
$sql = "SELECT * FROM users WHERE username = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s',$user);
$stmt->execute();
$result = $stmt->get_result();

//Check if user exists
if($result->num_rows > 0){
    $row = $result->fetch_assoc();
    //Verify password
    if(password_verify($pass, $row['password'])){
        //Set session variables
        $_SESSION['userid'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        echo 1; //Login successful
    }
    else{
        echo 0; //Invalid password
    }
}
else{
    echo 0; //User not found
}
$stmt->close();
$conn->close();
?>