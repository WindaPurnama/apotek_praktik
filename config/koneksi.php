<?php
$connection = mysqli_connect("localhost", "root", "", "db_apotek");
if (!$connection) {
    die("Connection falied: " . my_sqli_connect_error());
}