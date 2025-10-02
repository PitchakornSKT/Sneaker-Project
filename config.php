<?php
session_start();
$conn = mysqli_connect('localhost', 'root', '', 'sneakerstore');
if (!$conn) {
    die("Connection Failed" . mysqli_connect_errno());
}
