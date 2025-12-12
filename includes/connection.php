<?php
$conn = new mysqli('localhost', 'root', '', 'cms','3307');
if ($conn->connect_error) {
    die('Connection Failed : ' . $conn->connect_error);
}