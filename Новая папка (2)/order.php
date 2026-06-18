<?php
session_start();
if(!isset($_SESSION['user_id'])){
    return header("Location:../login.php");
}

include "config.php";

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$address = $_POST['address'];
$payment_method = $_POST['payment_method'];

if($_SERVER["REQUEST_METHOD"] == "POST" AND isset($_POST['confirm__order'])) {
    // Получаем данные из формы


    // Вставляем данные заказа в базу данных
    $sql = sprintf("INSERT INTO `orders` (`order_id`, `name`, `email`, `phone`, `address`, `payment_method`, `status`) VALUES (NULL, '%s', '%s', '%s', '%s', '%s', '%s')", $name, $email, $phone, $address, $payment_method, 'Подтвержден');

    if(!$connect->query($sql)) {
        return die("Ошибка добавления данных: ". $connect->error);
    }

    // Очищаем корзину после подтверждения заказа
    unset($_SESSION['cart']);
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

    <!-- Главная информация о заказе -->
    <div class="order__main">
        <div class="order__main__header">
            <div class="order__main__left">
                <h2>Номер заказа: 334910264</h2>
            </div>
        </div>
        <div class="order__main__header">
            <div class="order__main__left">
                <span>Дата заказа: <i>16 Марта, 2024</i></span>
                <span>Дата доставки: <i>30 Марта, 2024</i></span>
            </div>
        </div>
    </div>
    <!-- /Главная информация о заказе -->

    <!-- Второстепенная информация о заказе -->
    <div class="order__main order__main__second">
        <div class="order__main__header">
            <div class="order__main__left">
                <h3>Оплата</h3>
                <p>Visa **56</p>
            </div>
            <div class="order__main__right">
                <h3>Доставка</h3>
                <p><?php echo $name; ?></p>
                <p><?php echo $email; ?></p>
                <p><?php echo $address; ?></p>
                <p><?php echo $phone; ?></p>
            </div>
        </div>
    </div>
    <!-- /Второстепенная информация о заказе -->


    <!-- Товары в заказе -->
    <div class="order__main order__products">
        <?php if(isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {?>
            <?php foreach($_SESSION['cart'] as $product) { ?>
                <div class="order__product">
                    <div class="order__product__left">
                        <img src="./<?php echo $product['path']?>" alt="image">
                        <div class="">
                            <h3><?php echo $product['name']; ?></h3>

                        </div>
                    </div>
                    <div class="order__product__right">
                        <h4><?php echo $product['price']; ?></h4>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>

    </div>
    <!-- /Товары в заказе -->

    <!-- Отправка заказа -->
    <div class="categories categories__right">

    <form action="order.php" method="POST">

        <input type="hidden" name="name" value="<?php echo $name; ?>">
        <input type="hidden" name="email" value="<?php echo $email; ?>">
        <input type="hidden" name="phone" value="<?php echo $phone; ?>">
        <input type="hidden" name="address" value="<?php echo $address; ?>">
        <input type="hidden" name="payment_method" value="<?php echo $payment_method; ?>">
        <input type="submit" href="order.php?order" class="button confirm__order" name="confirm__order" value="Пожтвердить заказ">

    </form>



    </div>
    <!-- /Отправка заказа -->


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