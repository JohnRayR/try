<?php
require "db_connect.php";
$id = $_GET['id'];

$sql = "delete from library WHERE id = $id";

if ($conn->query($sql) === TRUE) {
    header("location: /");
} else {
    echo "Error" . $sql . "<br>" . $conn->error;
}