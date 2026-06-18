<?php
    session_start();
    include "config.php";

    if(!isset($_SESSION['user_id'])){
        return header("Location:../login.php");
    }
    if(isset($_GET['category'])){
        $all_prodcut = $_GET['category'];
        $sql = "SELECT * FROM `products` WHERE `category` = '$all_prodcut'";
        if(!$result = $connect->query($sql)){
            return die ("Ошибка получения данных: ". $connect->error);
        }
    }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./assets/styles.css">

    <title>COMFY.</title>
</head>

<body>

    <!-- Шапка -->
    <header>
        <!-- Блок для логотипа -->
        <div class="header__logo">
            <h2>COMFY.</h2>
        </div>
        <!-- /Блок для логотипа -->

        <!-- Меню для мобильной версии -->
        <input type="button" class="header__mobile" value="=" />
        <!-- /Меню для мобильной версии -->

        <!-- Блок для меню навигации -->
        <ul class="header__menu">
            <li>
                <a class="link" href="index.php">Главная</a>
            </li>
            <li>
                <a class="link" href="">Описание</a>
            </li>
            <li>
                <a class="link" href="product_list.php">Категории</a>
            </li>
            <li>
                <a class="link" href="basket.php">Карзина</a>
            </li>
        </ul>
        <!-- /Блок для меню навигации -->

        <!-- Блок для авторизации -->
        <div class="header__auth">
            <a href="basket.html" class="button">Корзина</a>
            <a class="link" href="profile.php"><?php echo $_SESSION['email']; ?></a>
        </div>
        <!-- /Блок для авторизации -->
    </header>
    <!-- /Шапка -->

    <!-- Заголовок секции -->
    <section class="title__section_one">
        <h2>Категории товаров</h2>
    </section>
    <!-- /Заголовок секции -->


    <!-- Фильтры товаров -->
    <div class="categories filters">
        <button class="button">По цене</button>
        <button class="button">По популярности</button>
    </div>
    <!-- Фильтры товаров -->

    <!-- Блок секция для карточек товаров -->
    <div class="cards">
        <?php if($sql == true){?>
        <?php 	while($row = $result->fetch_assoc()){ ?>
            <div class="card">
                <img src="./<?php echo $row['path'] ?>" alt="card">
                <a href="./one_product.php?product_id=<?php echo $row['product_id'] ?>"><?php echo $row['title'] ?></a>
                <div class="card__description">
                    <span><?php echo $row['price'] ?></span>
                    <a href="basket.php?product_id=<?php echo $row['product_id'] ?>" class="button">В корзину</a>
                </div>
            </div>
        <?php } ?>
        <?php }?>
    </div>
    <!-- /Блок секция для карточек товаров -->

    <!-- Подвал сайта -->
    <footer>
        <!-- Блок для меню навигации -->
        <ul class="footer__left">
            <li>
                <a class="link" href="">Facebook</a>
            </li>
            <li>
                <a class="link" href="">Instagram</a>
            </li>
            <li>
                <a class="link" href="">Pinterest</a>
            </li>
            <li>
                <a class="link" href="">Telegram</a>
            </li>
        </ul>
        <!-- /Блок для меню навигации -->

        <div class="footer__right">
            <a href="tel:" class="link">+1(111)111-11-11</a>
        </div>
    </footer>
    <!-- / Подвал сайта -->

</body>

</html>