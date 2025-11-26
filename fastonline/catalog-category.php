<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

// Получаем параметры категории из URL
$categoryCode = $_GET['CODE'] ?? '';
$categoryId = $_GET['ID'] ?? '';

// Устанавливаем заголовок страницы
$APPLICATION->SetTitle("Каталог. Категория товаров");
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
<link rel="apple-touch-icon" sizes="180x180" href="<?=SITE_TEMPLATE_PATH?>/assets/favicon/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="<?=SITE_TEMPLATE_PATH?>/assets/favicon/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="194x194" href="<?=SITE_TEMPLATE_PATH?>/assets/favicon/favicon-194x194.png">
<link rel="icon" type="image/png" sizes="192x192" href="<?=SITE_TEMPLATE_PATH?>/assets/favicon/android-chrome-192x192.png">
<link rel="icon" type="image/png" sizes="16x16" href="<?=SITE_TEMPLATE_PATH?>/assets/favicon/favicon-16x16.png">
<link rel="manifest" href="<?=SITE_TEMPLATE_PATH?>/assets/favicon/site.webmanifest">
<link rel="mask-icon" href="<?=SITE_TEMPLATE_PATH?>/assets/favicon/safari-pinned-tab.svg" color="#5bbad5">
<meta name="msapplication-TileColor" content="#ffffff">
<meta name="msapplication-TileImage" content="/mstile-144x144.png">
<meta name="theme-color" content="#ffffff">
<title><?php $APPLICATION->ShowTitle(); ?></title>
<?php $APPLICATION->ShowHead(); ?>
<link href="<?=SITE_TEMPLATE_PATH?>/styles.css" rel="stylesheet">
<style>
/* Стили для двухстрочной шапки */
.header__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px 0;
    flex-wrap: wrap;
    gap: 30px;
}

.header__top-inner {
    display: flex;
    align-items: center;
    gap: 30px;
    flex: 1;
    justify-content: flex-start;
}

.header__top-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

.header__bottom {
    background: #f8f9fa;
    border-top: 1px solid #eee;
}

.nav__list {
    display: flex;
    align-items: center;
    gap: 30px;
    margin: 0;
    padding: 15px 0;
    list-style: none;
    flex-wrap: wrap;
}

.nav__link {
    text-decoration: none;
    color: #333;
    font-weight: 500;
    padding: 8px 0;
    transition: color 0.3s;
    white-space: nowrap;
}

.nav__link:hover {
    color: #8A53FF;
}

.nav__link--accent {
    color: #8A53FF;
    font-weight: 600;
}

/* Контакты в шапке */
.header__callback {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    margin: 0;
}

.header__callback-text {
    font-weight: 600;
    color: #333;
    text-decoration: none;
    font-size: 16px;
}

.header__callback-text-underline {
    color: #8A53FF;
    text-decoration: none;
    font-size: 14px;
    border-bottom: 1px dashed #8A53FF;
}

.header__callback-text-underline:hover {
    border-bottom-style: solid;
}

/* Мобильное меню */
.menu-mobile {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    background: white;
    z-index: 1000;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    padding: 20px 0;
}

.menu-mobile.active {
    display: block;
}

/* Адаптивность */
@media (max-width: 1023px) {
    .header__bottom {
        display: none;
    }
    
    .header__menu-btn {
        display: block;
    }
    
    .header__callback,
    .header__search.mob-hidden {
        display: none;
    }
    
    .header__top-inner {
        justify-content: space-between;
    }
}

@media (min-width: 1024px) {
    .header__menu-btn {
        display: none;
    }
}

/* Остальные стили */
.visually-hidden {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    border-width: 0;
}

.header__toolbar {
    display: flex;
    align-items: center;
    gap: 15px;
}

.header__toolbar-link {
    display: flex;
    align-items: center;
    text-decoration: none;
    color: #333;
}

.cart__count {
    background: #8A53FF;
    color: white;
    border-radius: 50%;
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    margin-left: -8px;
    margin-top: -8px;
}

/* Поиск */
.search {
    display: flex;
    align-items: center;
    gap: 10px;
}

.search input {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    min-width: 250px;
}

/* Кнопка Войти */
.header__account-link {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    padding: 8px 16px;
    border: 1px solid #8A53FF;
    border-radius: 4px;
    color: #8A53FF;
    transition: all 0.3s;
    white-space: nowrap;
}

.header__account-link:hover {
    background: #8A53FF;
    color: white;
}
</style>
</head>
<body class="body">
<a href="#main-content" class="skip-link">Перейти к основному содержимому</a>
<div class="main-container">
  <header class="header">
    <div class="container">
      <!-- ВЕРХНЯЯ СТРОКА ШАПКИ -->
      <div class="header__block header__top">
        <!-- Логотип -->
        <a class="logo header__logo" href="/" aria-label="FASTonline - главная страница">
          <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-fast-online.svg" alt="FASTonline">
        </a>
        
        <div class="header__top-inner">
          <!-- Поиск -->
          <form class="search header__search mob-hidden" action="#" role="search" aria-label="Поиск по сайту">
            <label for="search-desktop">
              <span class="visually-hidden">Поиск по сайту</span>
              <input type="search" id="search-desktop" name="search" placeholder="Поиск по сайту..." aria-label="Поле поиска">
            </label>
            <button class="search__button" type="submit" aria-label="Выполнить поиск">
              <svg class="search__button-icon" aria-hidden="true">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-search"></use>
              </svg>
            </button>
          </form>
          
          <!-- Телефон и Заказать звонок -->
          <address class="header__callback">
            <a class="header__callback-text" href="tel:+78000000000" aria-label="Позвонить по телефону">8 800 000 0000</a>
            <a class="header__callback-text-underline" data-fancybox href="#modalCallback" aria-label="Заказать обратный звонок">Заказать звонок</a>
          </address>
        </div>
        
        <div class="header__top-right">
          <!-- Иконки (сердечко, корзина) -->
          <div class="header__toolbar">
            <a class="header__toolbar-link" href="#" aria-label="Избранное">
              <svg class="header__toolbar-icon" aria-hidden="true">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-fav"></use>
              </svg>
            </a>
            
            <a class="header__toolbar-link cart" href="#" aria-label="Корзина">
              <span class="cart__count">42</span>
              <svg class="header__toolbar-icon" aria-hidden="true">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-cart"></use>
              </svg>
            </a>
          </div>
          
          <!-- Кнопка Войти -->
          <div class="header__account">
            <a class="header__account-link" href="#" aria-label="Войти в личный кабинет">
              <span>Войти</span>
              <svg class="header__account-icon" aria-hidden="true">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-enter"></use>
              </svg>
            </a>
          </div>
          
          <!-- Кнопка меню для мобильных -->
          <button class="header__menu-btn" type="button" data-toggle-menu aria-label="Открыть меню" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
          </button>
        </div>
      </div>

      <!-- НИЖНЯЯ СТРОКА ШАПКИ - НАВИГАЦИОННОЕ МЕНЮ -->
      <nav class="header__block header__bottom" aria-label="Основная навигация">
        <ul class="nav__list">
          <li><a class="nav__link nav__link--accent" href="catalog.php">Каталог</a></li>
          <li><a class="nav__link" href="services.php">Услуги</a></li>
          <li><a class="nav__link" href="#novelties">Новинки</a></li>
          <li><a class="nav__link" href="#actions">Акции</a></li>
          <li><a class="nav__link" href="#bitrix">Битрикс</a></li>
          <li><a class="nav__link" href="otzyvy.php">Отзывы</a></li>
          <li><a class="nav__link" href="kak-kupit.php">Как купить</a></li>
          <li><a class="nav__link" href="#portfolio">Портфолио</a></li>
          <li><a class="nav__link" href="faq.php">Вопрос-ответ</a></li>
          <li><a class="nav__link" href="">О проекте</a></li>
          <li><a class="nav__link" href="contacts.php">Контакты</a></li>
        </ul>
      </nav>

      <!-- МОБИЛЬНОЕ МЕНЮ (скрыто на десктопе) -->
      <nav class="menu-mobile" id="main-navigation" aria-label="Мобильная навигация">
        <ul class="nav__list" style="flex-direction: column; align-items: flex-start; gap: 10px;">
          <li><a class="nav__link nav__link--accent menu-mobile__link" href="catalog.php">Каталог</a></li>
          <li><a class="nav__link menu-mobile__link" href="services.php">Услуги</a></li>
          <li><a class="nav__link menu-mobile__link" href="#novelties">Новинки</a></li>
          <li><a class="nav__link menu-mobile__link" href="#actions">Акции</a></li>
          <li><a class="nav__link menu-mobile__link" href="#bitrix">Битрикс</a></li>
          <li><a class="nav__link menu-mobile__link" href="otzyvy.php">Отзывы</a></li>
          <li><a class="nav__link menu-mobile__link" href="kak-kupit.php">Как купить</a></li>
          <li><a class="nav__link menu-mobile__link" href="#portfolio">Портфолио</a></li>
          <li><a class="nav__link menu-mobile__link" href="faq.php">Вопрос-ответ</a></li>
          <li><a class="nav__link menu-mobile__link" href="">О проекте</a></li>
          <li><a class="nav__link menu-mobile__link" href="contacts.php">Контакты</a></li>
        </ul>
        
        <!-- Контакты в мобильном меню -->
        <div class="header__callback" style="display: block; padding: 20px; border-top: 1px solid #eee;">
          <a class="header__callback-text" href="tel:+78000000000">8 800 000 0000</a>
          <a class="header__callback-text-underline" data-fancybox href="#modalCallback">Заказать звонок</a>
        </div>
      </nav>
    </div>
  </header>

  <main class="main" id="main-content">
    <!-- ХЛЕБНЫЕ КРОШКИ -->
    <section class="section mt-30 mb-30 mtm-15 mbm-20">
        <div class="container">
            <?$APPLICATION->IncludeComponent("bitrix:breadcrumb", "breadcrumbs", array());?>
        </div>
    </section>

    <!-- КОНТЕНТ СТРАНИЦЫ КАТЕГОРИИ КАТАЛОГА -->
    <section class="section">
      <div class="section__header mb-50 mbm-20">
        <div class="container">
          <h1 class="title"><?$APPLICATION->ShowTitle()?></h1>
        </div>
      </div>
      <div class="section--color pt-55 pb-120 mb-120">
        <div class="container">
          <div class="columns">
            <div class="columns__col--3">
              <!-- ФИЛЬТР -->
              <aside class="filter filter-catalog filter--mobile-view" data-filter>
                <div class="filter--mobile">
                  <div class="filter--mobile__title">Фильтр</div>
                  <button class="filter--mobile__btn-close" type="button" data-close="filter">
                    <svg>
                      <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-close"></use>
                    </svg>
                  </button>
                </div>
                
                <!-- Блок категорий -->
                <div class="filter__block">
                  <div class="filter__block-title">Категории</div>
                  <div class="filter__block-item">
                    <label>
                      <input type="checkbox" name="">
                      <span>Готовые интернет-магазины</span>
                    </label>
                    <span class="filter__count">(10)</span>
                  </div>
                  <div class="filter__block-item">
                    <label>
                      <input type="checkbox" name="">
                      <span>Досуг, развлечения, хобби</span>
                    </label>
                    <span class="filter__count">(10)</span>
                  </div>
                  <div class="filter__block-item">
                    <label>
                      <input type="checkbox" name="">
                      <span>Оборудование для бизнеса</span>
                    </label>
                    <span class="filter__count">(10)</span>
                  </div>
                  <div class="filter__block-item">
                    <label>
                      <input type="checkbox" name="">
                      <span>Одежда, обувь и аксессуары</span>
                    </label>
                    <span class="filter__count">(10)</span>
                  </div>
                </div>
                
                <!-- Блок тем -->
                <div class="filter__block">
                  <div class="filter__block-title">Темы</div>
                  <div class="collapse filter__collapse" data-collapse data-collapse-multiple data-duration="1000">
                    <div class="collapse__wrapper filter__block-item">
                      <div class="collapse__item" data-collapse-item>
                        <div class="collapse__trigger filter__collapse-trigger active" data-collapse-trigger>
                          <span>Готовые интернет-магазины</span>
                          <svg class="collapse__icon active" data-collapse-icon>
                            <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-pagination"></use>
                          </svg>
                        </div>
                        <div class="collapse__content collapse-show" data-collapse-content>
                          <div class="collapse__inner filter__collapse-inner">
                            <div class="filter__block-item">
                              <label>
                                <input type="checkbox" name="">
                                <span>Готовые интернет-магазины</span>
                              </label>
                              <span class="filter__count">(10)</span>
                            </div>
                            <div class="filter__block-item">
                              <label>
                                <input type="checkbox" name="">
                                <span>Досуг, развлечения, хобби</span>
                              </label>
                              <span class="filter__count">(10)</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Блок цветов -->
                <div class="filter__block" data-show-wrap>
                  <div class="filter__block-title">Цвета</div>
                  <div class="filter__block--colors" data-show-block>
                    <div class="filter__block-item">
                      <label>
                        <input type="checkbox" name="">
                        <span>белый</span>
                      </label>
                      <span class="filter__count">(10)</span>
                    </div>
                    <div class="filter__block-item">
                      <label>
                        <input type="checkbox" name="">
                        <span style="--color: #8A53FF">фиолетовый</span>
                      </label>
                      <span class="filter__count">(10)</span>
                    </div>
                    <div class="filter__block-item">
                      <label>
                        <input type="checkbox" name="">
                        <span style="--color: #FF0000">красный</span>
                      </label>
                      <span class="filter__count">(10)</span>
                    </div>
                  </div>
                  <button class="link link--underline mt-20" type="button" data-show-trigger="Посмотреть все цвета">
                    Посмотреть все цвета
                  </button>
                </div>
                
                <button class="button button--outline centered" type="button" data-form-reset>Сбросить всё</button>
              </aside>
            </div>
            
            <div class="columns__col--9 columns__col-laptop-min--12">
              <div class="columns">
                <div class="columns__col--12">
                  <!-- Панель инструментов фильтра -->
                  <div class="filter-toolbar">
                    <button class="filter-toolbar__btn" type="button" data-open="filter">
                      <span class="filter-toolbar__btn-text">Фильтр</span>
                      <svg class="filter-toolbar__btn-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-filter"></use>
                      </svg>
                    </button>
                    <button class="filter-toolbar__btn" type="button" data-open="sorting">
                      <span class="filter-toolbar__btn-text">Сортировка</span>
                      <svg class="filter-toolbar__btn-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-sorting"></use>
                      </svg>
                    </button>
                  </div>
                  
                  <!-- Сортировка -->
                  <div class="sorting filter--mobile-view" data-sorting>
                    <div class="filter--mobile">
                      <div class="filter--mobile__title">Сортировка</div>
                      <button class="filter--mobile__btn-close" type="button" data-close="sorting">
                        <svg>
                          <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-close"></use>
                        </svg>
                      </button>
                    </div>
                    <div class="sorting__item">
                      <label>
                        <input type="radio" name="range">
                        <div>
                          <span>По популярности</span>
                          <svg>
                            <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-pagination"></use>
                          </svg>
                        </div>
                      </label>
                    </div>
                    <div class="sorting__item">
                      <label>
                        <input type="radio" name="range">
                        <div>
                          <span>По цене</span>
                          <svg>
                            <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-pagination"></use>
                          </svg>
                        </div>
                      </label>
                    </div>
                  </div>
                </div>
                
                <!-- ТОВАРЫ -->
                <div class="columns__col--4 columns__col-laptop--6 columns__col-mob--12">
                  <div class="card-prod card-prod--min">
                    <div class="card-prod__top card-prod__top--min">
                      <button class="card-prod__button-fav card-prod__button-fav--min" type="button" data-fav>
                        <svg>
                          <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-fav"></use>
                        </svg>
                      </button>
                      <picture class="card-prod__picture">
                        <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/card-img-1.jpg" alt="Сайт">
                      </picture>
                    </div>
                    <div class="card-prod__bottom card-prod__bottom--min">
                      <div class="card-prod__bottom-inner">
                        <div class="card-prod__bottom-block mb-10">
                          <div class="card-prod__specific--min">
                            <div class="rating">
                              <div class="rating__stars" data-rating="4">
                                <svg class="rating__stars-icon rating__stars-icon--min">
                                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                                </svg>
                                <svg class="rating__stars-icon rating__stars-icon--min">
                                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                                </svg>
                                <svg class="rating__stars-icon rating__stars-icon--min">
                                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                                </svg>
                                <svg class="rating__stars-icon rating__stars-icon--min">
                                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                                </svg>
                                <svg class="rating__stars-icon rating__stars-icon--min">
                                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                                </svg>
                              </div>
                              <div class="rating__count">(10)</div>
                            </div>
                            <p class="card-prod__specific-text--min">Диджитал маркетинг</p>
                          </div>
                          <picture class="card-prod__info-logo card-prod__info-logo--min">
                            <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-wp.png" alt="logo-wp">
                          </picture>
                        </div>
                        <div class="card__text-bold card-prod__title card-prod__title--min">Сайт для маркетинговых исследований</div>
                        <div class="card-prod__info card-prod__bottom-block mb-30">
                          <div class="card-prod__price--min">10 000 &#8381;</div>
                        </div>
                        <div class="card-prod__bottom-block card-prod__buttons-wrap">
                          <a class="button button--light card-prod__button--min" href="catalog-detail.php">Подробнее</a>
                          <a class="button button--fill card-prod__button--min card-prod__button--demo" href="#">
                            <span>Демо</span>
                            <svg>
                              <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-four-arrows"></use>
                            </svg>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Повторите блок товара несколько раз -->
                <div class="columns__col--4 columns__col-laptop--6 columns__col-mob--12">
                  <div class="card-prod card-prod--min">
                    <!-- Тот же код товара -->
                    <div class="card-prod__top card-prod__top--min">
                      <button class="card-prod__button-fav card-prod__button-fav--min" type="button" data-fav>
                        <svg>
                          <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-fav"></use>
                        </svg>
                      </button>
                      <picture class="card-prod__picture">
                        <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/card-img-1.jpg" alt="Сайт">
                      </picture>
                    </div>
                    <div class="card-prod__bottom card-prod__bottom--min">
                      <div class="card-prod__bottom-inner">
                        <div class="card-prod__bottom-block mb-10">
                          <div class="card-prod__specific--min">
                            <div class="rating">
                              <div class="rating__stars" data-rating="4">
                                <svg class="rating__stars-icon rating__stars-icon--min">
                                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                                </svg>
                                <svg class="rating__stars-icon rating__stars-icon--min">
                                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                                </svg>
                                <svg class="rating__stars-icon rating__stars-icon--min">
                                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                                </svg>
                                <svg class="rating__stars-icon rating__stars-icon--min">
                                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                                </svg>
                                <svg class="rating__stars-icon rating__stars-icon--min">
                                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                                </svg>
                              </div>
                              <div class="rating__count">(10)</div>
                            </div>
                            <p class="card-prod__specific-text--min">Диджитал маркетинг</p>
                          </div>
                          <picture class="card-prod__info-logo card-prod__info-logo--min">
                            <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-wp.png" alt="logo-wp">
                          </picture>
                        </div>
                        <div class="card__text-bold card-prod__title card-prod__title--min">Сайт для маркетинговых исследований</div>
                        <div class="card-prod__info card-prod__bottom-block mb-30">
                          <div class="card-prod__price--min">10 000 &#8381;</div>
                        </div>
                        <div class="card-prod__bottom-block card-prod__buttons-wrap">
                          <a class="button button--light card-prod__button--min" href="catalog-detail.php">Подробнее</a>
                          <a class="button button--fill card-prod__button--min card-prod__button--demo" href="#">
                            <span>Демо</span>
                            <svg>
                              <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-four-arrows"></use>
                            </svg>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                
                <!-- Кнопка "Показать еще" -->
                <div class="columns__col--12 mt-30">
                  <button class="button button--fill centered" type="button">Показать еще +10</button>
                </div>
                
                <!-- Пагинация -->
                <div class="columns__col--12 mt-60 mob-hidden">
                  <nav class="pagination centered">
                    <a class="pagination__item pagination__btn pagination__btn-prev" href="#">
                      <svg>
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-pagination"></use>
                      </svg>
                    </a>
                    <a class="pagination__item" href="#">1</a>
                    <a class="pagination__item" href="#">2</a>
                    <a class="pagination__item active" href="#">3</a>
                    <a class="pagination__item" href="#">4</a>
                    <a class="pagination__item" href="#">5</a>
                    <span class="pagination__item">...</span>
                    <a class="pagination__item" href="#">156</a>
                    <a class="pagination__item pagination__btn pagination__btn-next" href="#">
                      <svg>
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-pagination"></use>
                      </svg>
                    </a>
                  </nav>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- ФУТЕР -->
  <footer class="footer">
    <div class="container">
      <div class="footer__top">
        <a class="logo footer__logo" href="/">
          <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-fast-online-light.svg" alt="FASTonline">
        </a>
        <div class="footer__copyright only-mobile">
          &#169; Fast.online 2023
        </div>
        <nav class="nav footer__nav">
          <ul class="nav__list footer__nav-list">
            <li><a class="nav__link" href="/about/"><span>О проекте</span></a></li>
            <li><a class="nav__link" href="/contacts/"><span>Контакты</span></a></li>
            <li><a class="nav__link" href="/blog/"><span>Блог</span></a></li>
            <li><a class="nav__link" href="/kak-kupit/"><span>Как купить</span></a></li>
            <li><a class="nav__link" href="/faq/"><span>Вопрос-ответ</span></a></li>
            <li><a class="nav__link" href="/otzyvy/"><span>Отзывы</span></a></li>
            <li><a class="nav__link" href="/sitemap/"><span>Карта сайта</span></a></li>
          </ul>
        </nav>
        <a class="button button--fill footer__top-button" href="#" target="_blank">Войти в личный кабинет</a>
      </div>
      <div class="footer__bottom">
        <div class="footer__bottom-block">
          <div class="footer__copyright mob-hidden">
            &#169; Fast.online 2023
          </div>
          <div class="footer__pay-block">
            <a class="footer__pay-block-link" href="#">
              <svg>
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-mir"></use>
              </svg>
            </a>
            <a class="footer__pay-block-link" href="#">
              <svg>
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-visa"></use>
              </svg>
            </a>
            <a class="footer__pay-block-link" href="#">
              <svg>
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-mastercard"></use>
              </svg>
            </a>
          </div>
        </div>
        <div class="footer__bottom-block">
          <div class="footer__contacts">
            <div class="footer__contacts-item">
              <a class="footer__contacts-text-bold" href="tel:+78000000000">8 800 000 0000</a>
              <a class="footer__contacts-text footer__contacts-text--accent" data-fancybox href="#modalCallback">Заказать звонок</a>
            </div>
            <a class="footer__contacts-item" href="mailto:info@fast-online.ru">
              <p class="footer__contacts-text-bold">info@fast-online.ru</p>
              <p class="footer__contacts-text">по общим вопросам</p>
            </a>
          </div>
        </div>
      </div>
      <div class="footer__info">
        <a class="footer__info-link" href="#">Пользовательское соглашение</a>
        <a class="footer__info-link" href="#">Политика конфиденциальности</a>
        <a class="footer__info-link" href="#">Договор оферты</a>
      </div>
    </div>
  </footer>

  <!-- Кнопка "Наверх" -->
  <button class="back-to-top" type="button" data-top aria-label="Вернуться наверх страницы">
    <svg class="back-to-top__icon" aria-hidden="true">
      <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow-extra-min"></use>
    </svg>
    <span class="back-to-top__text">Наверх</span>
  </button>
  
  <!-- Модальные окна -->
  <div hidden>
    <div class="modal" id="modalCallback" role="dialog" aria-modal="true" aria-labelledby="modalCallback-title" aria-describedby="modalCallback-description">
      <div class="modal__backdrop" aria-hidden="true"></div>
      <button class="modal__close" type="button" data-fancybox-close aria-label="Закрыть модальное окно">
        <svg class="modal__close-icon" aria-hidden="true">
          <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-close"></use>
        </svg>
      </button>
      <div class="modal__inner">
        <h2 class="modal__title" id="modalCallback-title">Заказать обратный звонок</h2>
        <p id="modalCallback-description" class="visually-hidden">Заполните форму для заказа обратного звонка</p>
        <form class="form" action="#" data-form aria-label="Форма заказа обратного звонка">
          <fieldset class="form__block">
            <legend class="visually-hidden">Контактная информация</legend>
            <label for="callback-name">
              <span>Имя Отчество</span>
              <input type="text" id="callback-name" name="name" placeholder="Имя Отчество" required aria-required="true">
            </label>
            <label for="callback-email">
              <span>Email</span>
              <input type="email" id="callback-email" name="email" placeholder="Email" required aria-required="true">
            </label>
            <label for="callback-phone">
              <span>Телефон</span>
              <input type="tel" id="callback-phone" name="phone" placeholder="Телефон" data-tel required aria-required="true">
            </label>
            <label for="callback-comment">
              <span>Комментарий</span>
              <textarea id="callback-comment" name="comment" placeholder="Комментарий..."></textarea>
            </label>
          </fieldset>
          <fieldset class="form__block form__bottom">
            <legend class="visually-hidden">Согласие и отправка</legend>
            <div class="form__agreement">
              <label for="callback-agreement">
                <input type="checkbox" id="callback-agreement" name="agreement" data-form-agreement required aria-required="true">
                <span id="callback-agreement-text">Соглашаюсь на обработку моих персональных данных</span>
              </label>
            </div>
            <button class="button button--fill button--full-wide" type="submit" disabled data-form-submit aria-label="Отправить форму заказа обратного звонка">
              Отправить
            </button>
          </fieldset>
        </form>
      </div>
    </div>
  </div>
</div>

<script defer src="<?=SITE_TEMPLATE_PATH?>/js/bundle.js"></script>

<script>
// Мобильное меню
document.addEventListener('DOMContentLoaded', function() {
    const menuBtn = document.querySelector('[data-toggle-menu]');
    const mobileMenu = document.getElementById('main-navigation');
    
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', function() {
            const isExpanded = this.getAttribute('aria-expanded') === 'true';
            this.setAttribute('aria-expanded', !isExpanded);
            mobileMenu.classList.toggle('active');
        });
        
        // Закрытие меню при клике на ссылку
        const menuLinks = document.querySelectorAll('.menu-mobile__link');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
                menuBtn.setAttribute('aria-expanded', 'false');
            });
        });
        
        // Закрытие меню при клике вне его области
        document.addEventListener('click', function(event) {
            if (!event.target.closest('#main-navigation') && !event.target.closest('[data-toggle-menu]')) {
                mobileMenu.classList.remove('active');
                menuBtn.setAttribute('aria-expanded', 'false');
            }
        });
    }
});

// Кнопка "Наверх"
const backToTopButton = document.querySelector('[data-top]');
if (backToTopButton) {
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopButton.style.display = 'block';
        } else {
            backToTopButton.style.display = 'none';
        }
    });
    
    backToTopButton.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

// Инициализация модальных окон
if (typeof Fancybox !== 'undefined') {
    Fancybox.bind("[data-fancybox]", {});
}
</script>

</body>
</html>

<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>