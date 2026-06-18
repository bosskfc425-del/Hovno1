<?php
	session_start();
	include "config.php";

	$sql = "SELECT * FROM `products`";
	if(!$result = $connect->query($sql)){
		return die ("Ошибка получения данных: ". $connect->error);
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
            <?php  if(isset($_SESSION['user_id'])) {?>
            <a class="button" href="logout.php">Выйти</a>
            <?php }?>
            <?php  if(!isset($_SESSION['user_id'])) {?>
            <a class="button" href="login.php">Войти</a>
            <?php }?>
        </div>
        <!-- /Блок для авторизации -->
    </header>
    <!-- /Шапка -->

    <!-- Блок с краткой информацией-->
    <div class="intro">
        <img src="./assets/images/банер.jpg" alt="image">
        <div class="intro__info">
            <h1>Краткая информация</h1>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Nam harum maxime impedit fugiat quam repellat animi expedita, itaque dignissimos culpa, quia minima voluptate quibusdam earum laborum voluptas dicta omnis placeat!</p>
        </div>
    </div>
    <!-- /Блок с краткой информацией -->

    <!-- Заголовок секции -->
    <section class="title__section_one">
        <h2>Категории товаров</h2>
    </section>
    <!-- /Заголовок секции -->

    <!-- Блок секция для карточек товаров -->
    <div class="cards">
    <?php
        $categoryPrinted = array(); // Создаем массив для хранения уже выведенных категорий

        while($row = $result->fetch_assoc()) {
            // Проверяем, была ли уже выведена текущая категория
            if (!in_array($row['category'], $categoryPrinted)) {
                // Выводим категорию
                ?>
                <div class="card">
                    <img src="./<?php echo $row['path']; ?>" alt="card">
                    <a href="./one_product.php?id_product=<?php echo $row['product_id']; ?>" class="link_product"><?php echo $row['category']; ?></a>
                    <div class="card__description">
                        <span><?php echo $row['price']; ?>.тг</span>
                        <a class="button" href="product_list.php?category=<?php echo $row['category']; ?>">В корзину</a>
                    </div>
                </div>
                <?php
                // Добавляем текущую категорию в массив выведенных категорий
                $categoryPrinted[] = $row['category'];
            }
        }
    ?>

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