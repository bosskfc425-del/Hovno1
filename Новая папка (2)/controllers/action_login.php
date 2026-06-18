<?php
	session_start();
	include "../config.php";

	$sql = sprintf("SELECT * FROM `users` WHERE `email`='%s'", $_POST["email"]);
	if(!$result = $connect->query($sql)){
		return die("Ошибка получения данных: ". $connect->query);
    }
	if($user = $result->fetch_assoc()) {
		if($user["password"] == $_POST["password"]) {
            $_SESSION["user_id"] = $user["user_id"];
			$_SESSION["name"] = $user["name"];
			$_SESSION["email"] = $user["email"];

			return header("Location:../profile.php");
		}
	}

	return header("Location:../index.php?message=Ошибка логина или пароля");