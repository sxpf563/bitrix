<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Главная страница");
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

/* Стили для поиска в мобильном меню */
.mobile-search {
    padding: 20px;
    border-bottom: 1px solid #eee;
    background: #f8f9fa;
}

.mobile-search .search {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.mobile-search input {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
}

.mobile-search .button {
    width: 100%;
    padding: 12px;
    background: #8A53FF;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s;
}

.mobile-search .button:hover {
    background: #6a3fcc;
}

/* Стили для результатов поиска */
.search-results-section {
    background: #f8f9fa;
    padding: 40px 0;
}

.search-result-item {
    background: white;
    padding: 20px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    transition: all 0.3s ease;
}

.search-result-item:hover {
    border-color: #8A53FF;
    box-shadow: 0 4px 15px rgba(138, 83, 255, 0.1);
}

.search-result-item__title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 10px;
}

.search-result-item__link {
    color: #8A53FF;
    text-decoration: none;
}

.search-result-item__link:hover {
    color: #6a3fcc;
    text-decoration: underline;
}

.search-result-item__preview {
    color: #666;
    line-height: 1.5;
    margin-bottom: 10px;
}

.search-result-item__path {
    color: #999;
    font-size: 14px;
    font-style: italic;
}

.search-page-nav {
    margin-top: 30px;
    text-align: center;
}

/* Подсветка найденных слов */
.search-highlight {
    background-color: #fff9c4;
    padding: 2px 4px;
    border-radius: 3px;
    font-weight: 500;
}

/* Адаптивность для десктопного поиска */
@media (max-width: 1200px) {
    .header__search input {
        min-width: 200px !important;
    }
}

@media (max-width: 1100px) {
    .header__search input {
        min-width: 180px !important;
    }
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
          <form class="search header__search mob-hidden" action="#search-results" method="GET" role="search" aria-label="Поиск по сайту">
            <label for="search-desktop">
              <span class="visually-hidden">Поиск по сайту</span>
              <input type="search" id="search-desktop" name="q" placeholder="Поиск по сайту..." 
                     aria-label="Поле поиска" value="<?=htmlspecialcharsbx($_GET['q'] ?? '')?>">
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
            <a class="header__toolbar-link" href="/favorites/" aria-label="Избранное">
              <svg class="header__toolbar-icon" aria-hidden="true">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-fav"></use>
              </svg>
            </a>
            
            <a class="header__toolbar-link cart" href="/cart/" aria-label="Корзина">
              <span class="cart__count">42</span>
              <svg class="header__toolbar-icon" aria-hidden="true">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-cart"></use>
              </svg>
            </a>
          </div>
          
          <!-- Кнопка Войти -->
          <div class="header__account">
            <a class="header__account-link" href="/auth/" aria-label="Войти в личный кабинет">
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
        <!-- Поиск в мобильном меню -->
        <div class="mobile-search">
          <form class="search" action="#search-results" method="GET" role="search" aria-label="Поиск по сайту">
            <label for="search-mobile">
              <span class="visually-hidden">Поиск по сайту</span>
              <input type="search" id="search-mobile" name="q" placeholder="Поиск по сайту..." 
                     aria-label="Поле поиска" value="<?=htmlspecialcharsbx($_GET['q'] ?? '')?>">
            </label>
            <button class="button" type="submit">Найти</button>
          </form>
        </div>
        
        <ul class="nav__list" style="flex-direction: column; align-items: flex-start; gap: 10px; padding: 20px;">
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
        <!-- Секция с результатами поиска -->
    <?php if (!empty($_GET['q'])): ?>
    <section id="search-results" class="section search-results-section">
        <div class="container">
            <div class="search-results">
                <h2 class="title mb-30">Результаты поиска для "<?=htmlspecialcharsbx($_GET['q'])?>"</h2>
                
                <?php
                // ПРОСТОЙ СТАТИЧЕСКИЙ ПОИСК - ТОЧНО РАБОТАЕТ!
                $searchQuery = mb_strtolower($_GET['q']);
                $pages = [
                    [
                        'title' => 'Каталог готовых сайтов',
                        'url' => 'catalog.php',
                        'description' => 'Широкий выбор готовых решений для вашего бизнеса'
                    ],
                    [
                        'title' => 'Услуги по разработке',
                        'url' => 'services.php',
                        'description' => 'Профессиональные услуги по созданию и доработке сайтов'
                    ],
                    [
                        'title' => 'Как купить',
                        'url' => 'kak-kupit.php', 
                        'description' => 'Подробная инструкция по покупке наших продуктов и услуг'
                    ],
                    [
                        'title' => 'Отзывы клиентов',
                        'url' => 'otzyvy.php',
                        'description' => 'Реальные отзывы наших довольных клиентов'
                    ],
                    [
                        'title' => 'Вопрос-ответ',
                        'url' => 'faq.php',
                        'description' => 'Ответы на часто задаваемые вопросы'
                    ],
                    [
                        'title' => 'Контакты',
                        'url' => 'contacts.php',
                        'description' => 'Наши контакты и реквизиты'
                    ]
                ];
                
                $foundPages = [];
                foreach ($pages as $page) {
                    if (strpos(mb_strtolower($page['title']), $searchQuery) !== false || 
                        strpos(mb_strtolower($page['description']), $searchQuery) !== false) {
                        $foundPages[] = $page;
                    }
                }
                
                if (!empty($foundPages)) {
                    echo '<div class="search-results-list">';
                    foreach ($foundPages as $page) {
                        echo '
                        <div class="search-result-item">
                            <h3 class="search-result-item__title">
                                <a href="'.$page['url'].'" class="search-result-item__link">'.$page['title'].'</a>
                            </h3>
                            <div class="search-result-item__preview">'.$page['description'].'</div>
                            <div class="search-result-item__path">/'.$page['url'].'</div>
                        </div>';
                    }
                    echo '</div>';
                } else {
                    echo '<div class="search-no-results">
                        <p>По запросу "'.htmlspecialcharsbx($_GET['q']).'" ничего не найдено.</p>
                        <p>Попробуйте изменить запрос или посмотрите наши основные разделы:</p>
                        <ul style="margin-top: 15px; padding-left: 20px;">
                            <li><a href="catalog.php" style="color: #8A53FF;">📁 Каталог</a></li>
                            <li><a href="services.php" style="color: #8A53FF;">🔧 Услуги</a></li>
                            <li><a href="otzyvy.php" style="color: #8A53FF;">⭐ Отзывы</a></li>
                            <li><a href="contacts.php" style="color: #8A53FF;">📞 Контакты</a></li>
                        </ul>
                    </div>';
                }
                ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

  <main class="main" id="main-content">
    <section class="section intro">
      <div class="container">
        <div class="intro__inner">
          <div class="intro__content">
            <h1 class="title title--extra intro__title">
              Сайты - быстро,
              <span class="decor decor--border">качественно</span>
              по-божески
            </h1>
            <div class="intro__text">
              <p>Веб и мобильная разработка. Бэкенд&nbsp;и&nbsp;интеграции любой сложности. Проектирование архитектуры и
                управление
                процессами.</p>
            </div>
          </div>
          <div class="intro__content">
            <!-- Перемещаем бейдж ПЕРЕД изображением -->
            <div class="intro__badge badge badge--light">
              <svg class="badge__icon badge__icon-text badge--light__icon">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-badge-catalog"></use>
              </svg>
              <svg class="badge__icon badge__icon-arrow badge--light__icon">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow"></use>
              </svg>
            </div>
            <picture class="intro__picture">
              <svg class="intro__picture-main">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-cat"></use>
              </svg>
            </picture>
          </div>
        </div>
      </div>
    </section>

    <section class="section triggered mb-90 mbm-30">
      <div class="container">
        <div class="section__header section__header--centered mb-80 mbm-25">
          <h2 class="title mb-20 mbm-15">Как это работает?</h2>
          <p class="title__subtitle">Мы предлагаем вам 2 способа работы с нами, <br class="mob-hidden">выберите один из
            них</p>
        </div>
        <div class="tabs tabs-card mob-hidden" data-tabs-container>
          <div class="columns">
            <div class="columns__col--6 columns__col-mob--12 order-mob--1">
              <div class="tabs__trigger tabs-card__trigger active" data-tabs-trigger data-tabs="tab-1">
                <div class="tabs-card__icon">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-lightning"></use>
                  </svg>
                </div>
                <div class="tabs-card__content">
                  <p class="tabs-card__title">У меня уже <strong>есть сайт</strong></p>
                  <p class="tabs-card__text">Хочу заказать услуги по доработкам своего сайта</p>
                </div>
                <div class="tabs-card__trigger-icon">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow-extra-min"></use>
                  </svg>
                </div>
              </div>
            </div>
            <div class="columns__col--6 columns__col-mob--12 order-mob--3">
              <div class="tabs__trigger tabs-card__trigger" data-tabs-trigger data-tabs="tab-2">
                <div class="tabs-card__icon">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-hash"></use>
                  </svg>
                </div>
                <div class="tabs-card__content">
                  <p class="tabs-card__title">У меня еще <strong>нет сайта</strong></p>
                  <p class="tabs-card__text">Хочу заказать шаблон нового сайта </p>
                </div>
                <div class="tabs-card__trigger-icon">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow-extra-min"></use>
                  </svg>
                </div>
              </div>
            </div>
            <div class="columns__col--12 order-mob--2">
              <ul class="tabs__list tabs-card__list">
                <li class="tabs__item tabs-card__item active" id="tab-1" data-tabs-list>
                  <div class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                    <span class="card-mini__count">1</span>
                    <div class="card-mini__text">Авторизуйтесь или зарегистрируйтесь на сайте
                      <bu>Fast.online</bu>
                    </div>
                  </div>
                  <div class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                    <span class="card-mini__count">2</span>
                    <div class="card-mini__text">Выберете услугу и нажмите - "Оставить заявку". Подробно опишите вашу
                      задачу
                    </div>
                  </div>
                  <div class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                    <span class="card-mini__count">3</span>
                    <div class="card-mini__text">Менеджер свяжется с вами чтобы уточнить все детали</div>
                  </div>
                  <div class="card-mini card-mini--centered tabs-card__item-inner">
                    <span class="card-mini__count">4</span>
                    <div class="card-mini__text">Оплачиваете услугу через <a class="link link--underline" href="#">личный
                      кабинет</a> после того, как исполнитель ее выполнит
                    </div>
                  </div>
                </li>
                <li class="tabs__item tabs-card__item" id="tab-2" data-tabs-list>
                  <div class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                    <span class="card-mini__count">1</span>
                    <div class="card-mini__text">Мы не придумали что тут написать</div>
                  </div>
                  <div class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                    <span class="card-mini__count">2</span>
                    <div class="card-mini__text">Но клиенты нам нужны</div>
                  </div>
                  <div class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                    <span class="card-mini__count">3</span>
                    <div class="card-mini__text">Мы вам понравимся. Честно-честно!</div>
                  </div>
                  <div class="card-mini card-mini--centered tabs-card__item-inner">
                    <span class="card-mini__count">4</span>
                    <div class="card-mini__text">Напишите нам (´｡• ω •｡`)</div>
                  </div>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div class="collapse tabs-card only-mobile" data-collapse data-duration="700">
          <div class="collapse__wrapper">
            <div class="collapse__item" data-collapse-item>
              <div class="collapse__trigger tabs-card__trigger active" data-collapse-trigger>
                <div class="tabs-card__icon">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-lightning"></use>
                  </svg>
                </div>
                <div class="tabs-card__content">
                  <p class="tabs-card__title">У меня уже <strong>есть сайт</strong></p>
                  <p class="tabs-card__text">Хочу заказать услуги по доработкам своего сайта</p>
                </div>
                <div class="tabs-card__trigger-icon active" data-collapse-icon>
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow-extra-min"></use>
                  </svg>
                </div>
              </div>
              <div class="collapse__content collapse-show" data-collapse-content>
                <div class="collapse__inner">
                  <ul class="tabs-card__list">
                    <li class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                      <span class="card-mini__count">1</span>
                      <div class="card-mini__text">Авторизуйтесь или зарегистрируйтесь на сайте
                        <bu>Fast.online</bu>
                      </div>
                    </li>
                    <li class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                      <span class="card-mini__count">2</span>
                      <div class="card-mini__text">Выберете услугу и нажмите - "Оставить заявку". Подробно опишите вашу
                        задачу
                      </div>
                    </li>
                    <li class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                      <span class="card-mini__count">3</span>
                      <div class="card-mini__text">Менеджер свяжется с вами чтобы уточнить все детали</div>
                    </li>
                    <li class="card-mini card-mini--centered tabs-card__item-inner">
                      <span class="card-mini__count">4</span>
                      <div class="card-mini__text">Оплачиваете услугу через <a class="link link--underline" href="#">личный
                        кабинет</a> после того, как исполнитель ее выполнит
                      </div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <div class="collapse__wrapper">
            <div class="collapse__item" data-collapse-item>
              <div class="collapse__trigger tabs-card__trigger" data-collapse-trigger>
                <div class="tabs-card__icon">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-hash"></use>
                  </svg>
                </div>
                <div class="tabs-card__content">
                  <p class="tabs-card__title">У меня еще <strong>нет сайта</strong></p>
                  <p class="tabs-card__text">Хочу заказать шаблон нового сайта </p>
                </div>
                <div class="tabs-card__trigger-icon active" data-collapse-icon>
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow-extra-min"></use>
                  </svg>
                </div>
              </div>
              <div class="collapse__content" data-collapse-content>
                <div class="collapse__inner">
                  <ul class="tabs-card__list">
                    <li class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                      <span class="card-mini__count">1</span>
                      <div class="card-mini__text">Мы не придумали что тут написать</div>
                    </li>
                    <li class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                      <span class="card-mini__count">2</span>
                      <div class="card-mini__text">Но клиенты нам нужны</div>
                    </li>
                    <li class="card-mini card-mini--centered card-mini--arrow tabs-card__item-inner">
                      <span class="card-mini__count">3</span>
                      <div class="card-mini__text">Мы вам понравимся. Честно-честно!</div>
                    </li>
                    <li class="card-mini card-mini--centered tabs-card__item-inner">
                      <span class="card-mini__count">4</span>
                      <div class="card-mini__text">Напишите нам (´｡• ω •｡`)</div>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--color pt-120 pb-120 mb-120 ptm-30 pbm-30 mbm-35">
      <div class="triggered triggered--from-left">
        <div class="container">
          <div class="columns">
            <div class="columns__col--4 columns__row--2 columns__col-laptop--7 columns__col-mob--12">
              <div class="section__header section__header--vert-centered pb-20">
                <h2 class="title mb-20 mbm-15">Услуги</h2>
                <p class="title__subtitle mb-50 mbm-0">Таким образом постоянный количественный рост и сфера нашей
                  активности
                  способствует подготовки и </p>
                <a class="button button--fill button--hover-rotate laptop-hidden" href="#">
                  <span>Все услуги</span>
                  <svg class="button__icon button__icon--arrow">
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow"></use>
                  </svg>
                </a>
              </div>
            </div>
            <div class="columns__col--4 columns__col-laptop--6 columns__col-mob--12">
              <div class="card card-srv">
                <div class="card-srv__top">
                  <div class="card__text-bold">Разработка дизайна макета на главной</div>
                  <div class="editor card-srv__text">
                    <p>Задача организации, в особенности же сложившаяся структура организации способствует подготовки </p>
                  </div>
                </div>
                <div class="card-srv__bottom">
                  <div class="card__text-bold">15000 ₽</div>
                  <a class="button button--light card-srv__button" href="#">Оставить заявку</a>
                </div>
              </div>
            </div>
            <div class="columns__col--4 columns__col-laptop--6 columns__col-mob--12">
              <div class="card card-srv">
                <div class="card-srv__top">
                  <div class="card__text-bold">Разработка дизайна макета на главной</div>
                  <div class="editor card-srv__text">
                    <p>Задача организации, в особенности же сложившаяся структура организации способствует подготовки </p>
                  </div>
                </div>
                <div class="card-srv__bottom">
                  <div class="card__text-bold">15000 ₽</div>
                  <a class="button button--light card-srv__button" href="#">Оставить заявку</a>
                </div>
              </div>
            </div>
            <div class="columns__col--4 columns__col-laptop--6 columns__col-mob--12">
              <div class="card card-srv">
                <div class="card-srv__top">
                  <div class="card__text-bold">Разработка дизайна макета на главной</div>
                  <div class="editor card-srv__text">
                    <p>Задача организации, в особенности же сложившаяся структура организации способствует подготовки </p>
                  </div>
                </div>
                <div class="card-srv__bottom">
                  <div class="card__text-bold">15000 ₽</div>
                  <a class="button button--light card-srv__button" href="#">Оставить заявку</a>
                </div>
              </div>
            </div>
            <div class="columns__col--4 columns__col-laptop--6 columns__col-mob--12">
              <div class="card card-srv">
                <div class="card-srv__top">
                  <div class="card__text-bold">Разработка дизайна макета на главной</div>
                  <div class="editor card-srv__text">
                    <p>Задача организации, в особенности же сложившаяся структура организации способствует подготовки </p>
                  </div>
                </div>
                <div class="card-srv__bottom">
                  <div class="card__text-bold">15000 ₽</div>
                  <a class="button button--light card-srv__button" href="#">Оставить заявку</a>
                </div>
              </div>
            </div>
            <div class="columns__col-laptop--12 laptop-visible">
              <a class="button button--fill button--mob-wide button--hover-rotate centered" href="#">
                <span>Все услуги</span>
                <svg class="button__icon button__icon--arrow">
                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow"></use>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section triggered mb-80 mbm-40">
      <div class="container">
        <div class="columns block-img">
          <div class="columns__col--6 columns__col-tab--12 block-img__content">
            <div class="section__header">
              <h2 class="title mb-20 mbm-15">Забирай <span class="decor decor--outline">1500 бонусов</span> на свой счет
              </h2>
              <div class="title__subtitle mb-30">
                Вы еще не с нами? Скорей забирайте бонусы! <br class="mob-hidden"> Первым 500 зарегистрированным
                пользователям <br class="mob-hidden"> начислим 1500
                бонусов на счет
              </div>
              <a class="button button--fill-second button--hover-transl button--mob-wide" href="#">
                <span>Хочу бонус</span>
                <svg class="button__icon button__icon--arrow">
                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow-min"></use>
                </svg>
              </a>
            </div>
          </div>
          <div class="columns__col--6 columns__col-tab--12">
            <picture class="block-img__picture block-img__picture-laptop">
              <svg class="">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-laptop"></use>
              </svg>
            </picture>
          </div>
        </div>
      </div>
    </section>

    <section class="section triggered triggered--from-right mb-120 mbm-20">
      <div class="container">
        <div class="columns">
          <div class="columns__col--12">
            <div class="section__header section__header--centered mb-45 mbm-30">
              <h2 class="title mb-20">Каталог</h2>
              <div class="title__subtitle">
                Ознакомьтесь с самыми популярными шаблонами веб-<br class="mob-hidden">сайтов недели. Они стоят вашего
                внимания
              </div>
            </div>
          </div>
          <div class="columns__col--6 columns__col-mob--12">
            <div class="card card-prod card-prod--big" tabindex="0">
              <div class="card-prod__top card-prod__top--colored">
                <button class="card-prod__button-fav" type="button" data-fav>
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-fav"></use>
                  </svg>
                </button>
                <picture class="card-prod__picture card-prod__picture--big">
                  <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/card-img-1.jpg" alt="Сайт">
                </picture>
              </div>
              <div class="card-prod__bottom">
                <div class="card-prod__specific card-prod__bottom-block">
                  <p class="card-prod__specific-text">Диджитал маркетинг</p>
                  <div class="rating">
                    <div class="rating__stars" data-rating="4">
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                    </div>
                    <div class="rating__count">(10)</div>
                  </div>
                </div>
                <div class="card__text-bold card-prod__title">Сайт для маркетинговых исследований в сфере онлайн
                  бизнеса
                </div>
                <div class="card-prod__info card-prod__bottom-block">
                  <div class="card-prod__price">10 000 ₽</div>
                  <picture class="card-prod__info-logo">
                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-wp.png" alt="logo-wp">
                  </picture>
                </div>
                <a class="button button--light button--wide card-prod__button-mob">Подробнее</a>
              </div>
              <div class="card-prod__overflow">
                <div class="card-prod__overflow-wrap">
                  <a class="button button--fill-second card-prod__button" href="#">Подробнее</a>
                  <a class="button button--fill card-prod__button" href="#">
                    <span>Демо</span>
                    <svg>
                      <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-four-arrows"></use>
                    </svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="columns__col--6 columns__col-mob--12">
            <div class="card card-prod card-prod--big" tabindex="0">
              <div class="card-prod__top card-prod__top--colored">
                <button class="card-prod__button-fav" type="button" data-fav>
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-fav"></use>
                  </svg>
                </button>
                <picture class="card-prod__picture card-prod__picture--big">
                  <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/card-img-1.jpg" alt="Сайт">
                </picture>
              </div>
              <div class="card-prod__bottom">
                <div class="card-prod__specific card-prod__bottom-block">
                  <p class="card-prod__specific-text">Диджитал маркетинг</p>
                  <div class="rating">
                    <div class="rating__stars" data-rating="4">
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                    </div>
                    <div class="rating__count">(10)</div>
                  </div>
                </div>
                <div class="card__text-bold card-prod__title">Сайт для маркетинговых исследований в сфере онлайн
                  бизнеса
                </div>
                <div class="card-prod__info card-prod__bottom-block">
                  <div class="card-prod__price">10 000 ₽</div>
                  <picture class="card-prod__info-logo">
                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-wp.png" alt="logo-wp">
                  </picture>
                </div>
                <a class="button button--light button--wide card-prod__button-mob">Подробнее</a>
              </div>
              <div class="card-prod__overflow">
                <div class="card-prod__overflow-wrap">
                  <a class="button button--fill-second card-prod__button" href="#">Подробнее</a>
                  <a class="button button--fill card-prod__button" href="#">
                    <span>Демо</span>
                    <svg>
                      <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-four-arrows"></use>
                    </svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="columns__col--6 columns__col-mob--12">
            <div class="card card-prod card-prod--big" tabindex="0">
              <div class="card-prod__top card-prod__top--colored">
                <button class="card-prod__button-fav" type="button" data-fav>
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-fav"></use>
                  </svg>
                </button>
                <picture class="card-prod__picture card-prod__picture--big">
                  <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/card-img-1.jpg" alt="Сайт">
                </picture>
              </div>
              <div class="card-prod__bottom">
                <div class="card-prod__specific card-prod__bottom-block">
                  <p class="card-prod__specific-text">Диджитал маркетинг</p>
                  <div class="rating">
                    <div class="rating__stars" data-rating="4">
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                    </div>
                    <div class="rating__count">(10)</div>
                  </div>
                </div>
                <div class="card__text-bold card-prod__title">Сайт для маркетинговых исследований в сфере онлайн
                  бизнеса
                </div>
                <div class="card-prod__info card-prod__bottom-block">
                  <div class="card-prod__price">10 000 ₽</div>
                  <picture class="card-prod__info-logo">
                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-wp.png" alt="logo-wp">
                  </picture>
                </div>
                <a class="button button--light button--wide card-prod__button-mob">Подробнее</a>
              </div>
              <div class="card-prod__overflow">
                <div class="card-prod__overflow-wrap">
                  <a class="button button--fill-second card-prod__button" href="#">Подробнее</a>
                  <a class="button button--fill card-prod__button" href="#">
                    <span>Демо</span>
                    <svg>
                      <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-four-arrows"></use>
                    </svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="columns__col--6 columns__col-mob--12 mb-55 mbm-0">
            <div class="card card-prod card-prod--big" tabindex="0">
              <div class="card-prod__top card-prod__top--colored">
                <button class="card-prod__button-fav" type="button" data-fav>
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-fav"></use>
                  </svg>
                </button>
                <picture class="card-prod__picture card-prod__picture--big">
                  <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/card-img-1.jpg" alt="Сайт">
                </picture>
              </div>
              <div class="card-prod__bottom">
                <div class="card-prod__specific card-prod__bottom-block">
                  <p class="card-prod__specific-text">Диджитал маркетинг</p>
                  <div class="rating">
                    <div class="rating__stars" data-rating="4">
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                      <svg class="rating__stars-icon">
                        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star"></use>
                      </svg>
                    </div>
                    <div class="rating__count">(10)</div>
                  </div>
                </div>
                <div class="card__text-bold card-prod__title">Сайт для маркетинговых исследований в сфере онлайн
                  бизнеса
                </div>
                <div class="card-prod__info card-prod__bottom-block">
                  <div class="card-prod__price">10 000 ₽</div>
                  <picture class="card-prod__info-logo">
                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-wp.png" alt="logo-wp">
                  </picture>
                </div>
                <a class="button button--light button--wide card-prod__button-mob">Подробнее</a>
              </div>
              <div class="card-prod__overflow">
                <div class="card-prod__overflow-wrap">
                  <a class="button button--fill-second card-prod__button" href="#">Подробнее</a>
                  <a class="button button--fill card-prod__button" href="#">
                    <span>Демо</span>
                    <svg>
                      <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-four-arrows"></use>
                    </svg>
                  </a>
                </div>
              </div>
            </div>
          </div>
          <div class="columns__col--12">
            <a href="#" class="button button--fill button--mob-wide button--hover-rotate centered">
              <span>Смотреть весь каталог</span>
              <svg class="button__icon button__icon--arrow">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow"></use>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </section>

    <section class="section section--color section__has-bg mb-120 pt-170 pb-100 ptm-25 pbm-30 mbm-30">
      <svg class="section__icon-bg">
        <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-vortex"></use>
      </svg>
      <div class="section__content triggered triggered--from-left">
        <div class="container">
          <div class="columns block-img mb-35 mbm-30">
            <div class="columns__col--6 columns__col-tab--12 block-img__content">
              <div class="section__header">
                <h2 class="title mb-20 mbm-15"><span class="uppercase">fast.<strong
                  class="title--accent">online</strong></span> - это маркетплейс готовых решений для вашего бизнеса</h2>
                <div class="title__subtitle mb-30 mbm-0">
                  Тут текст про то на чем мы делаем шаблоны. Wordpress, Bitrix, Joomla, Opencart
                </div>
              </div>
            </div>
            <div class="columns__col--6 tab-hidden">
              <picture class="block-img__picture">
                <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/icon-stack.svg" alt="">
              </picture>
            </div>
          </div>
          <div class="columns gap-mob-55">
            <div class="columns__col--3 columns__col-tab--6 columns__col-mob--12">
              <div class="card card-mini">
                <span class="card-mini__icon" style="--rotate:4.5deg">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-fire"></use>
                  </svg>
                </span>
                <div class="card__text-bold card-mini__title">Четкое ценообразование</div>
                <div class="card-mini__text">Чёткое понимание что и сколько стоит
                  Потому что дальше разработка сайта разбивается на микрозадачи по которым выставляется цена
                </div>
              </div>
            </div>
            <div class="columns__col--3 columns__col-tab--6 columns__col-mob--12">
              <div class="card card-mini">
                <span class="card-mini__icon" style="--rotate:-5.5deg">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-shield"></use>
                  </svg>
                </span>
                <div class="card__text-bold card-mini__title">Надежность</div>
                <div class="card-mini__text">то что по сравнению с фрилансерами они подписывают договор об оказании
                  услуг, им присылаются все договора, акты и тд
                </div>
              </div>
            </div>
            <div class="columns__col--3 columns__col-tab--6 columns__col-mob--12">
              <div class="card card-mini">
                <span class="card-mini__icon" style="--rotate:4.5deg">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-money"></use>
                  </svg>
                </span>
                <div class="card__text-bold card-mini__title">Низкие цены</div>
                <div class="card-mini__text">за счёт того что мы используем готовые решения и нароботки для реализации
                  решений на вашем сайте
                </div>
              </div>
            </div>
            <div class="columns__col--3 columns__col-tab--6 columns__col-mob--12">
              <div class="card card-mini">
                <span class="card-mini__icon" style="--rotate:-5.5deg">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-lightning"></use>
                  </svg>
                </span>
                <div class="card__text-bold card-mini__title">Быстрый вход в веб</div>
                <div class="card-mini__text">Быстрый вход в веб пространство, если у них первый сайт и они только хотят
                  попробовать рекламу себя в интернете
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section triggered triggered--from-right mb-20 mbm-35">
      <div class="container">
        <div class="section__header section__header--centered mb-80 mbm-25">
          <h2 class="title mb-15">Оптимизируйте свой бизнес <br class="mob-hidden">вместе с нами</h2>
          <p class="title__subtitle mb-35">Ознакомьтесь с самыми популярными шаблоны веб-<br class="mob-hidden">сайтов
            недели. Они стоят вашего внимания</p>
          <a class="button button--fill button--wide mb-15" href="#">Смотреть все услуги</a>
          <a class="button button--light button--wide" data-fancybox href="#modalRewiew">Оставить отзыв</a>
        </div>
        <div class="columns align-items-end block-upper">
          <div class="columns__col--3 columns__col-laptop--12 columns__col-tab--6 columns__col-mob--12">
            <a class="card-ofr card-ofr--big" href="#" target="_blank">
              <div class="card-ofr--big__icon-bg card-ofr__icon-bg">
                <svg>
                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-three-round-line"></use>
                </svg>
              </div>
              <div class="card-ofr--big__content card-ofr__content">
                <div class="card-ofr--big__title card-ofr__title">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow"></use>
                  </svg>
                  <span>Смотреть отзывы о нас</span>
                </div>
                <div class="card-ofr--big__text card-ofr__text">Посмотреть все отзывы или оставить свой отзыв можете
                  здесь
                </div>
              </div>
            </a>
          </div>
          <div class="columns__col--3 columns__col-laptop--4 columns__col-tab--6 columns__col-mob--12">
            <a class="card-ofr" style="--rotate: -3.22deg;  --translateX: 0" href="#" target="_blank">
              <div class="card-ofr__icon-bg">
                <svg>
                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star-bubble"></use>
                </svg>
              </div>
              <div class="card-ofr__content">
                <div class="card-ofr__title">350+ <br class="mob-hidden">шаблонов</div>
                <div class="card-ofr__text">Мы постоянно пополняем коллекцию шаблонов для своих клиентов</div>
              </div>
            </a>
          </div>
          <div class="columns__col--2 columns__col-laptop--4 columns__col-tab--6 columns__col-mob--12">
            <a class="card-ofr card-ofr--green" style="--rotate: 2.33deg; --translateX: 10px" href="#" target="_blank">
              <div class="card-ofr--green__icon-bg card-ofr__icon-bg">
                <svg>
                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-multipoint-star"></use>
                </svg>
              </div>
              <div class="card-ofr__content">
                <div class="card-ofr__title">85% довольных клиентов</div>
                <div class="card-ofr__text">Станьте одним из них</div>
              </div>
            </a>
          </div>
          <div class="columns__col--4 columns__col-laptop--4 columns__col-tab--6 columns__col-mob--12">
            <div class="card-ofr card-ofr--extra-big" style="--rotate: 3.88deg; --translateX: 29px">
              <picture class="card-ofr__picture-bg">
                <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/img-2.jpg" alt="">
              </picture>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section triggered triggered--from-left mb-115 mbm-30">
      <div class="container">
        <a class="block-color" href="#" target="_blank">
          <div class="columns">
            <div class="columns__col--6 columns__col-tab--12">
              <div class="block-color__content">
                <h2 class="title title--extra mb-10"><span class="decor decor--outline">Не подходит </span> <br>ни
                  один шаблон?</h2>
                <div class="title__subtitle mb-30">Закажите индивидуальную разработку <br class="mob-hidden"> сайта у
                  наших партнеров!
                </div>
                <svg class="block-color__icon-bg">
                  <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-star-bubble"></use>
                </svg>
              </div>
            </div>
            <div class="columns__col--6 columns__col-tab--12">
              <div class="block-color__badge">
                <div class="badge badge--color">
                  <svg class="badge__icon badge__icon-text badge--color__icon-text">
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-badge-order"></use>
                  </svg>
                  <svg class="badge__icon badge__icon-arrow badge--color__icon-arrow">
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow"></use>
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </a>
      </div>
    </section>

    <section class="section triggered mb-145 mbm-30">
      <div class="container">
        <div class="section__header section__header-justify mb-75 mbm-15">
          <h2 class="title">Лучшие новости из блога</h2>
          <a class="button button--outline button--hover-transl tab-hidden" href="#" target="_blank">
            <span>Смотреть другие посты</span>
            <svg class="button__icon button__icon--arrow">
              <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow-min"></use>
            </svg>
          </a>
        </div>
        <div class="block-news">
          <div class="block-news__inner">
            <a class="card card-news block-news__item" href="#" target="_blank">
              <div class="card-news__top">
                <button class="card-news__top-icon" type="button">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow"></use>
                  </svg>
                </button>
                <picture class="card-news__top-pic">
                  <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/img-news-1.jpg" alt="">
                </picture>
              </div>
              <div class="card-news__bottom">
                <div class="card-news__type">Digital</div>
                <div class="card__text-bold card-news__title">Тестировщик в IT: узнай, подходит ли тебе профессия</div>
              </div>
            </a>
            <a class="card card-news block-news__item block-news__item--extra" href="#" target="_blank">
              <div class="card-news__top block-news__item--extra-top">
                <button class="card-news__top-icon" type="button">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow"></use>
                  </svg>
                </button>
                <picture class="card-news__top-pic">
                  <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/img-news-2.jpg" alt="">
                </picture>
              </div>
              <div class="card-news__bottom block-news__item--extra-bottom">
                <div class="card-news__type">Digital</div>
                <div class="card__text-bold card-news__title">Что делать, если выгораешь на работе</div>
              </div>
            </a>
            <a class="card card-news block-news__item block-news__item--md" href="#" target="_blank">
              <div class="card-news__top">
                <button class="card-news__top-icon" type="button">
                  <svg>
                    <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow"></use>
                  </svg>
                </button>
                <picture class="card-news__top-pic">
                  <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/img-news-3.jpg" alt="">
                </picture>
              </div>
              <div class="card-news__bottom">
                <div class="card-news__type">Digital</div>
                <div class="card__text-bold card-news__title">От стажера до тимлида – полный гайд по карьере
                  тестировщика
                </div>
              </div>
            </a>
          </div>

          <a class="button button--outline button--mob-wide button--hover-transl centered tab-visible" href="#"
             target="_blank">
            <span>Смотреть другие посты</span>
            <svg class="button__icon button__icon--arrow">
              <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow-min"></use>
            </svg>
          </a>
        </div>
      </div>
    </section>

    <section class="section triggered mb-120 mbm-30">
      <div class="container">
        <div class="section__header section__header--centered mb-55 mbm-15">
          <h2 class="title">Эти клиенты уже <br class="mob-hidden"> пользуются <span class="uppercase">fast.<strong
            class="title--accent">online</strong></span></h2>
        </div>
        <div class="slider" data-slider data-slider-slides="4" data-slider-slides-tab="3" data-slider-desktop>
          <div class="swiper">
            <div class="swiper-wrapper slider__mob-grid">
              <div class="swiper-slide">
                <a class="card-client" href="#" target="_blank">
                  <picture class="card-client__pic">
                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-client-1.png" alt="">
                  </picture>
                </a>
              </div>
              <div class="swiper-slide">
                <a class="card-client" href="#" target="_blank">
                  <picture class="card-client__pic">
                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-client-2.png" alt="">
                  </picture>
                </a>
              </div>
              <div class="swiper-slide">
                <a class="card-client" href="#" target="_blank">
                  <picture class="card-client__pic">
                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-client-3.png" alt="">
                  </picture>
                </a>
              </div>
              <div class="swiper-slide">
                <a class="card-client" href="#" target="_blank">
                  <picture class="card-client__pic">
                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-client-4.png" alt="">
                  </picture>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section triggered section--color pt-110 pb-100 ptm-30 pbm-35">
      <div class="container">
        <div class="section__header section__header--centered mb-60 mbm-15">
          <h2 class="title">Вопрос-ответ</h2>
        </div>
        <div class="collapse answer" data-collapse data-duration="700">
          <div class="collapse__wrapper answer__wrapper">
            <div class="collapse__item" data-collapse-item>
              <div class="collapse__trigger answer__trigger active" data-collapse-trigger>
                <p>Могу ли я отменить свою подписку в любое время?</p>
                <span class="answer__button active" data-collapse-icon></span>
              </div>
              <div class="collapse__content collapse-show" data-collapse-content>
                <div class="collapse__inner answer__inner">
                  <p>Конечно. Ваша платная подписка может быть отменена в любое время, перейдя на тарифный план Lite</p>
                </div>
              </div>
            </div>
          </div>
          <div class="collapse__wrapper answer__wrapper">
            <div class="collapse__item" data-collapse-item>
              <div class="collapse__trigger answer__trigger" data-collapse-trigger>
                <p>Могу ли я отменить свою подписку в любое время?</p>
                <span class="answer__button" data-collapse-icon></span>
              </div>
              <div class="collapse__content" data-collapse-content>
                <div class="collapse__inner answer__inner">
                  <p>Конечно. Ваша платная подписка может быть отменена в любое время, перейдя на тарифный план Lite</p>
                </div>
              </div>
            </div>
          </div>
          <div class="collapse__wrapper answer__wrapper">
            <div class="collapse__item" data-collapse-item>
              <div class="collapse__trigger answer__trigger" data-collapse-trigger>
                <p>Могу ли я отменить свою подписку в любое время?</p>
                <span class="answer__button" data-collapse-icon></span>
              </div>
              <div class="collapse__content" data-collapse-content>
                <div class="collapse__inner answer__inner">
                  <p>Конечно. Ваша платная подписка может быть отменена в любое время, перейдя на тарифный план Lite</p>
                </div>
              </div>
            </div>
          </div>
          <div class="collapse__wrapper answer__wrapper">
            <div class="collapse__item" data-collapse-item>
              <div class="collapse__trigger answer__trigger" data-collapse-trigger>
                <p>Могу ли я отменить свою подписку в любое время?</p>
                <span class="answer__button" data-collapse-icon></span>
              </div>
              <div class="collapse__content" data-collapse-content>
                <div class="collapse__inner answer__inner">
                  <p>Конечно. Ваша платная подписка может быть отменена в любое время, перейдя на тарифный план Lite. И
                    ещё немного текста. Вдруг будет очень длинное название. Мы же не знаем что тут будет. Мы
                    бы хотели, но мы не знаем. Страшно, очень страшно что тут может быть. И ещё немного текста. Вдруг
                    будет очень длинное название. Мы же не знаем что тут будет. Мы
                    бы хотели, но мы не знаем. Страшно, очень страшно что тут может быть. И ещё немного текста. Вдруг
                    будет очень длинное название. Мы же не знаем что тут будет. Мы
                    бы хотели, но мы не знаем. Страшно, очень страшно что тут может быть. И ещё немного текста. Вдруг
                    будет очень длинное название. Мы же не знаем что тут будет. Мы
                    бы хотели, но мы не знаем. Страшно, очень страшно что тут может быть. И ещё немного текста. Вдруг
                    будет очень длинное название. Мы же не знаем что тут будет. Мы
                    бы хотели, но мы не знаем. Страшно, очень страшно что тут может быть.</p>
                </div>
              </div>
            </div>
          </div>
          <div class="collapse__wrapper answer__wrapper">
            <div class="collapse__item" data-collapse-item>
              <div class="collapse__trigger answer__trigger" data-collapse-trigger>
                <p>Могу ли я отменить свою подписку в любое время?</p>
                <span class="answer__button" data-collapse-icon></span>
              </div>
              <div class="collapse__content" data-collapse-content>
                <div class="collapse__inner answer__inner">
                  <p>Конечно. Ваша платная подписка может быть отменена в любое время, перейдя на тарифный план Lite</p>
                </div>
              </div>
            </div>
          </div>
          <div class="collapse__wrapper answer__wrapper">
            <div class="collapse__item" data-collapse-item>
              <div class="collapse__trigger answer__trigger" data-collapse-trigger>
                <p>Могу ли я отменить свою подписку в любое время?</p>
                <span class="answer__button" data-collapse-icon></span>
              </div>
              <div class="collapse__content" data-collapse-content>
                <div class="collapse__inner answer__inner">
                  <p>Конечно. Ваша платная подписка может быть отменена в любое время, перейдя на тарифный план Lite</p>
                </div>
              </div>
            </div>
          </div>
          <div class="collapse__wrapper answer__wrapper">
            <div class="collapse__item" data-collapse-item>
              <div class="collapse__trigger answer__trigger" data-collapse-trigger>
                <p>Могу ли я отменить свою подписку в любое время?</p>
                <span class="answer__button" data-collapse-icon></span>
              </div>
              <div class="collapse__content" data-collapse-content>
                <div class="collapse__inner answer__inner">
                  <p>Конечно. Ваша платная подписка может быть отменена в любое время, перейдя на тарифный план Lite</p>
                </div>
              </div>
            </div>
          </div>
          <div class="collapse__wrapper answer__wrapper">
            <div class="collapse__item" data-collapse-item>
              <div class="collapse__trigger answer__trigger" data-collapse-trigger>
                <p>Могу ли я отменить свою подписку в любое время?</p>
                <span class="answer__button" data-collapse-icon></span>
              </div>
              <div class="collapse__content" data-collapse-content>
                <div class="collapse__inner answer__inner">
                  <p>Конечно. Ваша платная подписка может быть отменена в любое время, перейдя на тарифный план Lite</p>
                </div>
              </div>
            </div>
          </div>
          <div class="collapse__wrapper answer__wrapper">
            <div class="collapse__item" data-collapse-item>
              <div class="collapse__trigger answer__trigger" data-collapse-trigger>
                <p>Могу ли я отменить свою подписку в любое время?</p>
                <span class="answer__button" data-collapse-icon></span>
              </div>
              <div class="collapse__content" data-collapse-content>
                <div class="collapse__inner answer__inner">
                  <p>Конечно. Ваша платная подписка может быть отменена в любое время, перейдя на тарифный план Lite</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>


  
  <button class="back-to-top" type="button" data-top aria-label="Вернуться наверх страницы">
    <svg class="back-to-top__icon" aria-hidden="true">
      <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-arrow-extra-min"></use>
    </svg>
    <span class="back-to-top__text">Наверх</span>
  </button>
  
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
              <input type="text" id="callback-name" name="name" placeholder="Имя Отчество" required aria-required="true" aria-describedby="callback-name-error">
              <span id="callback-name-error" class="field-error" role="alert" aria-live="polite"></span>
            </label>
            <label for="callback-email">
              <span>Email</span>
              <input type="email" id="callback-email" name="email" placeholder="Email" required aria-required="true" aria-describedby="callback-email-error">
              <span id="callback-email-error" class="field-error" role="alert" aria-live="polite"></span>
            </label>
            <label for="callback-phone">
              <span>Телефон</span>
              <input type="tel" id="callback-phone" name="phone" placeholder="Телефон" data-tel required aria-required="true" aria-describedby="callback-phone-error">
              <span id="callback-phone-error" class="field-error" role="alert" aria-live="polite"></span>
            </label>
            <label for="callback-comment">
              <span>Комментарий</span>
              <textarea id="callback-comment" name="comment" placeholder="Комментарий..." aria-describedby="callback-comment-hint"></textarea>
              <span id="callback-comment-hint" class="visually-hidden">Необязательное поле для дополнительной информации</span>
            </label>
          </fieldset>
          <fieldset class="form__block form__bottom">
            <legend class="visually-hidden">Согласие и отправка</legend>
            <div class="form__agreement">
              <label for="callback-agreement">
                <input type="checkbox" id="callback-agreement" name="agreement" data-form-agreement required aria-required="true" aria-describedby="callback-agreement-text">
                <span id="callback-agreement-text">Соглашаюсь на обработку моих персональных данных в соответствии с <a href="#">Политикой
                конфиденциальности</a>
                и принимаю условия <a href="#">Пользовательского соглашения</a>
                </span>
              </label>
              </div>
            <button class="button button--fill button--full-wide" type="submit" disabled data-form-submit aria-label="Отправить форму заказа обратного звонка">
              Отправить
            </button>
          </fieldset>
          <div class="modal__msg" data-form-success role="status" aria-live="polite" aria-atomic="true" hidden>
            <div class="modal__msg-content">
              <svg class="modal__msg-icon" aria-hidden="true">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-success"></use>
              </svg>
              <div class="modal__msg-text">
                Сообщение успешно отправлено!
              </div>
            </div>
          </div>
          <div class="modal__msg" data-form-error role="alert" aria-live="assertive" aria-atomic="true" hidden>
            <div class="modal__msg-content">
              <svg class="modal__msg-icon" aria-hidden="true">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-error"></use>
              </svg>
              <div class="modal__msg-text">
                Упс! Что-то пошло не так, пожалуйста, попробуйте ещё раз.
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
    
    <div class="modal" id="modalRewiew" role="dialog" aria-modal="true" aria-labelledby="modalReview-title" aria-describedby="modalReview-description">
      <div class="modal__backdrop" aria-hidden="true"></div>
      <button class="modal__close" type="button" data-fancybox-close aria-label="Закрыть модальное окно">
        <svg class="modal__close-icon" aria-hidden="true">
          <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-close"></use>
        </svg>
      </button>
      <div class="modal__inner">
        <h2 class="modal__title" id="modalReview-title">Оставить отзыв</h2>
        <p id="modalReview-description" class="visually-hidden">Заполните форму для отправки отзыва</p>
        <form class="form" action="#" data-form aria-label="Форма отправки отзыва">
          <fieldset class="form__block">
            <legend class="visually-hidden">Информация для отзыва</legend>
            <label for="review-name">
              <span>Имя Отчество</span>
              <input type="text" id="review-name" name="name" placeholder="Имя Отчество" required aria-required="true" aria-describedby="review-name-error">
              <span id="review-name-error" class="field-error" role="alert" aria-live="polite"></span>
            </label>
            <label for="review-email">
              <span>Email</span>
              <input type="email" id="review-email" name="email" placeholder="Email" required aria-required="true" aria-describedby="review-email-error">
              <span id="review-email-error" class="field-error" role="alert" aria-live="polite"></span>
            </label>
            <label for="review-comment">
              <span>Комментарий</span>
              <textarea id="review-comment" name="comment" placeholder="Комментарий..." required aria-required="true" aria-describedby="review-comment-error"></textarea>
              <span id="review-comment-error" class="field-error" role="alert" aria-live="polite"></span>
            </label>
          </fieldset>
          <fieldset class="form__block form__bottom">
            <legend class="visually-hidden">Согласие и отправка</legend>
            <div class="form__agreement">
              <label for="review-agreement">
                <input type="checkbox" id="review-agreement" name="agreement" data-form-agreement required aria-required="true" aria-describedby="review-agreement-text">
                <span id="review-agreement-text">Соглашаюсь на обработку моих персональных данных в соответствии с <a href="#">Политикой
                конфиденциальности</a>
                и принимаю условия <a href="#">Пользовательского соглашения</a>
                </span>
              </label>
              </div>
            <button class="button button--fill button--full-wide" type="submit" disabled data-form-submit aria-label="Отправить отзыв">
              Отправить
            </button>
          </fieldset>
          <div class="modal__msg" data-form-success role="status" aria-live="polite" aria-atomic="true" hidden>
            <div class="modal__msg-content">
              <svg class="modal__msg-icon" aria-hidden="true">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-success"></use>
              </svg>
              <div class="modal__msg-text">
                Сообщение успешно отправлено!
              </div>
            </div>
          </div>
          <div class="modal__msg" data-form-error role="alert" aria-live="assertive" aria-atomic="true" hidden>
            <div class="modal__msg-content">
              <svg class="modal__msg-icon" aria-hidden="true">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-error"></use>
              </svg>
              <div class="modal__msg-text">
                Упс! Что-то пошло не так, пожалуйста, попробуйте ещё раз.
              </div>
            </div>
          </div>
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

// Плавная прокрутка к якорям
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });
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