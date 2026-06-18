<?php

include "../config.php";

$path = "images/upload/1_". time() ."_". $_FILES["image"]["name"];
move_uploaded_file($_FILES["image"]["tmp_name"], "../".$path);

$connect->query(sprintf("INSERT INTO `products`(`title`, `price`, `path`) VALUES('%s', '%s', '%s')", $_POST["title"], $_POST["price"],  $_POST["category"], $path));

return header("Location:../admin?message=Товар добавлен");


?>