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
            <a href="basket.php" class="button">Корзина</a>
            <a class="link" href="profile.html">Алекс</a>
        </div>
        <!-- /Блок для авторизации -->
    </header>
    <!-- /Шапка -->

    <!-- Регистрация -->
    <div class="login">
        <img src="./assets/images/банер1.jpg" alt="image">
        <div class="login__right">
            <div class="login__right__item">
                <form action="controllers/action_register.php" method="POST">
                    <h1>Регистрация</h1>
                    <div class="login__right__field">
                        <label for="">Name:</label>
                        <input type="name" name="name"/>
                    </div>
                    <div class="login__right__field">
                        <label for="">Email:</label>
                        <input type="email" name="email"/>
                    </div>
                    <div class="login__right__field">
                        <label for="">Пароль:</label>
                        <input type="password" name="password" />
                    </div>
                    <button type="submit" class="button">Продолжить</button>
                </form>
                <p>У вас уже есть аккаунт? <a href="login.php">Войти</a></p>
            </div>
        </div>
    </div>
    <!-- /Регистрация -->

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