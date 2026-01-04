<?php
include "../config/database.php";
session_start();

$u=$_SESSION['user_id']; $r=$_POST['recipe_id'];

$cek=$conn->query("SELECT * FROM favorites WHERE id_user=$u AND id_recipe=$r");
if($cek->num_rows){
 $conn->query("DELETE FROM favorites WHERE id_user=$u AND id_recipe=$r");
}else{
 $conn->query("INSERT INTO favorites VALUES($u,$r,NOW())");
}
