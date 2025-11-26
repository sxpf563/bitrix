<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Услуги");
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
          <li><a class="nav__link nav__link--accent" href="#catalog">Каталог</a></li>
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
          <li><a class="nav__link nav__link--accent menu-mobile__link" href="#catalog">Каталог</a></li>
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

    <!-- КОНТЕНТ СТРАНИЦЫ УСЛУГ -->
    <section class="section">
        <div class="section__header mb-50 mbm-20">
            <div class="container">
                <h1 class="title"><?$APPLICATION->ShowTitle()?></h1>
            </div>
        </div>
        
        <script>
        // Простой обработчик кликов
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('card-srv__button')) {
                    e.preventDefault();
                    window.location.href = 'https://bitrix/service-detail.php';
                }
            });
        });
        </script>
        
        <div class="section--color section--full-height pt-80 pb-120 ptm-20 pbm-30">
            <div class="block-sort" data-sort-list>
                <div class="container">
                    <div class="block-sort__dropdown" data-select>
                        <button class="block-sort__dropdown-button" type="button" data-select-btn>
                            <span>Все</span>
                        </button>
                        <svg class="block-sort__dropdown-icon">
                            <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-pagination"></use>
                        </svg>
                        <ul class="block-sort__list services-sort" data-select-list>
                            <li class="block-sort__list-item services-sort__btn active" role="option" data-value="Все" data-sort-btn="all">Все 39</li>
                            <li class="block-sort__list-item services-sort__btn" role="option" data-value="Дизайн" data-sort-btn="design">Дизайн 39</li>
                            <li class="block-sort__list-item services-sort__btn" role="option" data-value="Интеграция" data-sort-btn="integration">Интеграция 39</li>
                            <li class="block-sort__list-item services-sort__btn" role="option" data-value="Верстка" data-sort-btn="typesetting">Верстка 39</li>
                            <li class="block-sort__list-item services-sort__btn" role="option" data-value="Тех поддержка" data-sort-btn="support">Тех поддержка 39</li>
                            <li class="block-sort__list-item services-sort__btn" role="option" data-value="Контент" data-sort-btn="content">Контент 39</li>
                            <li class="block-sort__list-item services-sort__btn" role="option" data-value="SEO" data-sort-btn="seo">SEO 39</li>
                        </ul>
                        <input class="block-sort__dropdown-input" type="text" name="select-category" value="" data-select-input />
                    </div>
                    
                    <div class="block-sort-grid mb-60 mbm-20">
                        <!-- Услуга 1 -->
                        <div class="block-sort-grid__item" data-sort-item="design">
                            <div class="card card-srv">
                                <div class="card-srv__top">
                                    <div class="card__text-bold">Разработка дизайна макета на главной</div>
                                    <div class="editor card-srv__text">
                                        <p>Задача организации, в особенности же сложившаяся структура организации способствует подготовки </p>
                                    </div>
                                </div>
                                <div class="card-srv__bottom">
                                    <div class="card__text-bold">15000 ₽</div>
                                  <a class="button button--light card-srv__button" href="https://bitrix/service-detail.php">Оставить заявку</a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Услуга 2 -->
                        <div class="block-sort-grid__item" data-sort-item="seo">
                            <div class="card card-srv">
                                <div class="card-srv__top">
                                    <div class="card__text-bold">SEO-оптимизация сайта</div>
                                    <div class="editor card-srv__text">
                                        <p>Продвижение сайта в поисковых системах, увеличение органического трафика</p>
                                    </div>
                                </div>
                                <div class="card-srv__bottom">
                                    <div class="card__text-bold">20000 ₽</div>
                               <a class="button button--light card-srv__button" href="https://bitrix/service-detail.php">Оставить заявку</a>
                                </div>
                            </div>
                        </div>

                        <!-- Услуга 3 -->
                        <div class="block-sort-grid__item" data-sort-item="integration">
                            <div class="card card-srv">
                                <div class="card-srv__top">
                                    <div class="card__text-bold">Интеграция с CRM</div>
                                    <div class="editor card-srv__text">
                                        <p>Настройка интеграции сайта с системами CRM и другими сервисами</p>
                                    </div>
                                </div>
                                <div class="card-srv__bottom">
                                    <div class="card__text-bold">25000 ₽</div>
                                <a class="button button--light card-srv__button" href="https://bitrix/service-detail.php">Оставить заявку</a>
                                </div>
                            </div>
                        </div>

                        <!-- Услуга 4 -->
                        <div class="block-sort-grid__item" data-sort-item="typesetting">
                            <div class="card card-srv">
                                <div class="card-srv__top">
                                    <div class="card__text-bold">Адаптивная верстка</div>
                                    <div class="editor card-srv__text">
                                        <p>Создание адаптивного дизайна для всех устройств</p>
                                    </div>
                                </div>
                                <div class="card-srv__bottom">
                                    <div class="card__text-bold">18000 ₽</div>
                                   <a class="button button--light card-srv__button" href="https://bitrix/service-detail.php">Оставить заявку</a>
                                </div>
                            </div>
                        </div>

                        <!-- Услуга 5 -->
                        <div class="block-sort-grid__item" data-sort-item="content">
                            <div class="card card-srv">
                                <div class="card-srv__top">
                                    <div class="card__text-bold">Наполнение контентом</div>
                                    <div class="editor card-srv__text">
                                        <p>Создание и публикация качественного контента для сайта</p>
                                    </div>
                                </div>
                                <div class="card-srv__bottom">
                                    <div class="card__text-bold">12000 ₽</div>
                                 <a class="button button--light card-srv__button" href="https://bitrix/service-detail.php">Оставить заявку</a>
                                </div>
                            </div>
                        </div>

                        <!-- Услуга 6 -->
                        <div class="block-sort-grid__item" data-sort-item="support">
                            <div class="card card-srv">
                                <div class="card-srv__top">
                                    <div class="card__text-bold">Техническая поддержка</div>
                                    <div class="editor card-srv__text">
                                        <p>Постоянная техническая поддержка и обслуживание сайта</p>
                                    </div>
                                </div>
                                <div class="card-srv__bottom">
                                    <div class="card__text-bold">5000 ₽/мес</div>
          <a class="button button--light card-srv__button" href="https://bitrix/service-detail.php">Оставить заявку</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <button class="button button--fill centered mb-60 mbm-0" type="button">Показать еще +10</button>
                    
                    <div class="mob-hidden">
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
    </section>
  </main>

  <!-- ФУТЕР И МОДАЛЬНЫЕ ОКНА -->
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