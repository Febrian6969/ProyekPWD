<?php
include "../auth/auth_check.php";
include "../config/database.php";
if($_SESSION['role']!='admin') die("Forbidden");

if($_POST){
 $stmt=$conn->prepare("INSERT INTO categories(category_name) VALUES(?)");
 $stmt->bind_param("s",$_POST['category']);
 $stmt->execute();
}
