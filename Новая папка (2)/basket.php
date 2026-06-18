<?php
    session_start();
    if(!isset($_SESSION['user_id'])){
        return header("Location:../login.php");
    }

    include "config.php";
    if(isset($_GET['product_id'])){
        $prodcut = $_GET['product_id'];
        $sql = "SELECT * FROM `products` WHERE `product_id` = '$prodcut'";
        if(!$result = $connect->query($sql)){
            return die ("Ошибка получения данных: ". $connect->error);
        }

            // Проверяем, есть ли уже массив товаров в сессии
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = array(); // Если нет, создаем пустой массив
        }

        while ($row = $result->fetch_assoc()) {
            // Создаем ассоциативный массив с информацией о товаре
            $product = array(
                'name' => $row['title'],
                'path' => $row['path'],
                'price' => $row['price']
            );

            // Проверяем, не существует ли уже такой товар в корзине
            $productExists = false;
            foreach ($_SESSION['cart'] as $cartProduct) {
                if ($cartProduct['name'] === $product['name']) {
                    $productExists = true;
                    break;
                }
            }

            // Если товар не существует в корзине, добавляем его
            if (!$productExists) {
                $_SESSION['cart'][] = $product;
            }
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
            <a class="link" href="profile.php"><?php echo $_SESSION['email'];?></a>
        </div>
        <!-- /Блок для авторизации -->
    </header>
    <!-- /Шапка -->

    <!-- Заголовок секции -->
    <section class="title__section_one">
        <h2>Корзина</h2>
    </section>
    <!-- /Заголовок секции -->

    <!-- Список товаров -->
    <div class="basket__list">
    <?php if(isset($_GET['product_id'])){?>
        <?php foreach ($_SESSION['cart'] as $product): ?>
            <div class="basket__list__product">
                <div class="basket__list__product__left">
                    <img src="./<?php echo $product['path']; ?>" alt="image">
                    <h2><?php echo $product['name']; ?></h2>
                </div>
                <span class="basket__list__product__right">
                    <?php echo $product['price']; ?>.тг
                </span>
            </div>
        <?php endforeach; ?>
    <?php } ?>

    </div>
    <!-- /Список товаров -->

    <!-- Общая сумма -->
    <div class="basket__count">
        <span>

        <?php
        if(isset($_GET['product_id'])){
            $sumTotal = 0; // Общая сумма всех товаров
            foreach ($_SESSION['cart'] as $product):
                $sumTotal += $product['price']; // Увеличиваем общую сумму на цену каждого товара
            endforeach; ?>

            <!-- Выводим общую сумму всех товаров -->
            Общая сумма: <?php echo $sumTotal;
        }
        ?>.тг
        </span>
    </div>
    <!-- /Общая сумма -->

    <!-- Форма -->
    <form action="order.php" method="POST">

        <h2>Отправить заказ</h2>

        <div class="form__row">
            <div class="form__field">
                <label for="">ФИО:</label>
                <input type="text" name="name" placeholder="ФИО" required />
            </div>
            <div class="form__field">
                <label for="">Email:</label>
                <input type="email" name="email" placeholder="Email" required />
            </div>
        </div>

        <div class="form__row">
            <div class="form__field">
                <label for="">Телефон:</label>
                <input type="phone" name="phone" placeholder="Телефон" required />
            </div>
            <div class="form__field">
                <label for="">Аддресс:</label>
                <input type="text" name="address" placeholder="Аддресс" required />
            </div>
        </div>

        <div class="form__field">
            <label for="">Выберите метод оплаты:</label>
            <select name="payment_method" id="">
                        <option value="" selected disabled>Выберите метод оплаты</option>
                        <option value="card">Карточка</option>
                        <option value="paypal">Paypal</option>
                  </select>
        </div>

        <input type="submit" class="button">Подтвердить заказ</input>
    </form>
    <!-- /Форма -->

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