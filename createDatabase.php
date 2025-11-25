<?php
include 'config.php';

$sql = 'create database shop_db';

if($conn->query($sql) === true){
        echo 'scucess';
}
?>