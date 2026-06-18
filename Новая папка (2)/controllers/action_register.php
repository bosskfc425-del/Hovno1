<?php
include "../config.php";

$sql = sprintf("INSERT INTO `users` VALUES(NULL, '%s', '%s', '%s')",
    $_POST["name"],  $_POST["email"],  $_POST["password"], "client"
);
if(!$connect->query($sql))
    return die("Ошибка добавления данных: ". $connect->error);

return header("Location:../index.php?message=Вы зарегистрировались");


?>