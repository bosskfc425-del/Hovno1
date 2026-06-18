<?php
session_start();

if(!isset($_SESSION['user_id'])){
      return header("Location:../login.php");
}

include "config.php";

// Проверяем, была ли нажата кнопка "Отменить"
if(isset($_POST['delete'])) {
    // Получаем ID заказа из формы
    $order_id = $_POST['order_id'];

    // Запрос к базе данных для обновления статуса заказа
    $sql_update = "UPDATE `orders` SET `status` = 'Отменен' WHERE `order_id` = $order_id";

    // Проверка выполнения запроса
    if($connect->query($sql_update)) {
        echo "Статус заказа успешно обновлен.";
    } else {
        echo "Ошибка обновления статуса заказа: " . $connect->error;
    }
}

// Получаем открытые заказы
$sql_open = "SELECT * FROM `orders` WHERE `status` = 'Подтвержден'";
if(!$result_open = $connect->query($sql_open)){
    return die ("Ошибка получения открытых заказов: ". $connect->error);
}

// Получаем закрытые заказы
$sql_closed = "SELECT * FROM `orders` WHERE `status` = 'Закрытый'";
if(!$result_closed = $connect->query($sql_closed)){
    return die ("Ошибка получения закрытых заказов: ". $connect->error);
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
            <input type="button" class="header__mobile" value="="  />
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
                  <a class="link" href="profile.html"><?php echo $_SESSION['email']; ?></a>
            </div>
            <!-- /Блок для авторизации -->
      </header>
      <!-- /Шапка -->

      <!-- Главная информация о пользователе -->
      <div class="order__main">
            <div class="order__main__header">
                  <div class="order__main__left">
                        <h1><?php echo $_SESSION['name']; ?></h1>
                  </div>
            </div>
            <div class="order__main__header">
                  <div class="order__main__left profile__left">
                        <span><?php echo $_SESSION['email']; ?></span>
                        <span>+1-111-1111-11-11</span>
                  </div>
            </div>
            <div class="order__main__header">
                  <div class="order__main__left profile__left">
                        <span>London, UK</span>
                        <span>847 Jewess Bridge Apt. 174</span>
                        <span>474-769-3919</span>
                  </div>
            </div>
      </div>
      <!-- /Главная информация о пользователе -->

      <!-- Заголовок секции -->
      <section class="title__section_one">
            <h2>Список заказов пользователя</h2>
      </section>
      <!-- /Заголовок секции -->

      <!-- Заголовок секции -->
      <section class="title__section_one">
            <h4>Открытые заказы</h4>
      </section>
      <!-- /Заголовок секции -->

      <!-- Открытые заказы у пользователя -->
      <div class="order__main order__products">
            <?php while($row_open = $result_open->fetch_assoc()) { ?>
            <form action="" method="post">
                  <div class="order__product">
                        <div class="order__product__left">
                              <div class="">
                                    <h3>Наименование: <?php echo $row_open['name']; ?></h3>
                                    <p>
                                          <span>
                                                Дата заказа: <i>25 Марта, 2024</i>
                                          </span>
                                          <span>
                                                Дата доставки: <i>6 Апреля, 2024</i>
                                          </span>
                                    </p>
                              </div>
                        </div>
                        <div class="order__product__right">
                              <!-- Скрытое поле с ID заказа -->
                              <input type="hidden" name="order_id" value="<?php echo $row_open['order_id']; ?>">
                              <input type="submit" class="button" name="delete" value="Отменить">
                        </div>
                  </div>
            </form>
            <?php } ?>
      </div>
      <!-- /Открытые заказы у пользователя -->

      <!-- Заголовок секции -->
      <section class="title__section_one">
            <h4>Закрытые заказы</h4>
      </section>
      <!-- /Заголовок секции -->

      <!-- Закрытые заказы у пользователя -->
      <div class="order__main order__products">
            <?php while($row_closed = $result_closed->fetch_assoc()) { ?>
            <div class="order__product">
                  <div class="order__product__left">
                        <div class="">
                              <h3>Номер заказа: <?php echo $row_closed['order_id']; ?></h3>
                              <p>
                                    <span>
                                          Дата заказа: <i>7 Марта, 2024</i>
                                    </span>
                                    <span>
                                          Дата доставки: <i>19 Марта, 2024</i>
                                    </span>
                              </p>
                        </div>
                  </div>
                  <div class="order__product__right">
                        <!-- Возможно добавить что-то для закрытых заказов -->
                  </div>
            </div>
            <?php } ?>
      </div>
      <!-- /Закрытые заказы у пользователя -->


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