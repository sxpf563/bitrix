<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

// Получаем ID или символьный код услуги из URL
$serviceId = $_GET['ID'] ?? '';
$serviceCode = $_GET['CODE'] ?? '';

// Устанавливаем заголовок страницы
$APPLICATION->SetTitle("Детальная страница услуги");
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
</head>
<body class="body">
<a href="#main-content" class="skip-link">Перейти к основному содержимому</a>
<div class="main-container">
  <!-- ХЕДЕР ПОВТОРЯЕТСЯ ИЗ ОСНОВНОЙ СТРАНИЦЫ -->
  <header class="header">
    <div class="container">
      <div class="header__block header__top">
        <a class="logo header__logo" href="/" aria-label="FASTonline - главная страница">
          <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-fast-online.svg" alt="FASTonline">
        </a>
        
        <div class="header__top-inner">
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
          
          <address class="header__callback">
            <a class="header__callback-text" href="tel:+78000000000" aria-label="Позвонить по телефону">8 800 000 0000</a>
            <a class="header__callback-text-underline" data-fancybox href="#modalCallback" aria-label="Заказать обратный звонок">Заказать звонок</a>
          </address>
        </div>
        
        <div class="header__top-right">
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
          
          <div class="header__account">
            <a class="header__account-link" href="#" aria-label="Войти в личный кабинет">
              <span>Войти</span>
              <svg class="header__account-icon" aria-hidden="true">
                <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-enter"></use>
              </svg>
            </a>
          </div>
          
          <button class="header__menu-btn" type="button" data-toggle-menu aria-label="Открыть меню" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
          </button>
        </div>
      </div>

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
        
        <div class="header__callback" style="display: block; padding: 20px; border-top: 1px solid #eee;">
          <a class="header__callback-text" href="tel:+78000000000">8 800 000 0000</a>
          <a class="header__callback-text-underline" data-fancybox href="#modalCallback">Заказать звонок</a>
        </div>
      </nav>
    </div>
  </header>

  <main class="main" id="main-content">
    <section class="section mt-30 mb-30 mtm-15 mbm-20">
        <div class="container">
            <?$APPLICATION->IncludeComponent("bitrix:breadcrumb", "breadcrumbs", array());?>
        </div>
    </section>

    <section class="section mb-60 mbm-30">
        <div class="container">
            <div class="section__header mb-60 mbm-20">
                <h1 class="title">Разработка баннера</h1>
            </div>
            
            <div class="srv-block-detail">
                <div class="columns">
                    <div class="columns__col--8 columns__col-laptop-min--12">
                        <picture class="srv-block-detail__picture" data-fancybox data-src="<?=SITE_TEMPLATE_PATH?>/assets/images/img-news-2.jpg">
                            <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/img-news-2.jpg" alt="Разработка баннера">
                        </picture>
                        
                        <div class="srv-block-detail__block-text">
                            <div class="srv-block-detail__block-hide" data-show-wrap>
                                <div class="srv-block-detail__block-hide-content" data-show-block>
                                    <p>Имеется спорная точка зрения, гласящая примерно следующее: сделанные на базе интернет-аналитики
                                      выводы неоднозначны и будут ограничены исключительно образом мышления. Учитывая ключевые сценарии
                                      поведения, сложившаяся структура организации способствует подготовке и реализации позиций,
                                      занимаемых участниками в отношении поставленных задач! Принимая во внимание показатели успешности,
                                      сплочённость команды профессионалов создаёт предпосылки для инновационных методов управления
                                      процессами.</p>
                                </div>
                                <button class="link srv-block-detail__block-hide-btn" type="button" data-show-trigger="Развернуть">
                                    Развернуть
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="columns__col--4 columns__col-laptop-min--12">
                        <h3 class="title title--extra-small mb-20">Выберите услугу</h3>
                        
                        <div class="srv-block-detail__sidebar">
                            <!-- Вариант услуги 1 -->
                            <div class="card-srv-detail">
                                <div class="card-srv-detail__header">Дизайн малых баннеров (3 шт.)</div>
                                <div class="card-srv-detail__content">
                                    <div class="card-srv-detail__content-item">
                                        <p class="card-srv-detail__content-text">Количество правок на финальный вариант</p>
                                        <p class="card-srv-detail__content-text-min">не более 3</p>
                                    </div>
                                    <div class="card-srv-detail__content-item">
                                        <p class="card-srv-detail__content-text">Размер баннера</p>
                                        <p class="card-srv-detail__content-text-min">до 300 &#8727; 300 px</p>
                                    </div>
                                </div>
                                <div class="card-srv-detail__bottom">
                                    <div class="card-srv-detail__price">3000 ₽</div>
                                    <button class="button button--fill-second button--hover-transl card-srv-detail__button"
                                            type="button" data-add-to-cart>
                                        <span>Заказать</span>
                                        <svg>
                                            <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-cart"></use>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Вариант услуги 2 -->
                            <div class="card-srv-detail">
                                <div class="card-srv-detail__header">Дизайн средних баннеров (2 шт.)</div>
                                <div class="card-srv-detail__content">
                                    <div class="card-srv-detail__content-item">
                                        <p class="card-srv-detail__content-text">Количество правок на финальный вариант</p>
                                        <p class="card-srv-detail__content-text-min">не более 3</p>
                                    </div>
                                </div>
                                <div class="card-srv-detail__bottom">
                                    <div class="card-srv-detail__price">2000 ₽</div>
                                    <button class="button button--fill-second button--hover-transl card-srv-detail__button"
                                            type="button" data-add-to-cart>
                                        <span>Заказать</span>
                                        <svg>
                                            <use xlink:href="<?=SITE_TEMPLATE_PATH?>/assets/sprite.svg#icon-cart"></use>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--color pt-110 pb-100 ptm-30 pbm-30">
        <div class="container">
            <div class="section__header section__header-justify mb-60 mbm-20">
                <h2 class="title">Другие услуги</h2>
                <a class="button button--fill tab-hidden" href="/services.php">Смотреть все услуги</a>
            </div>
            
            <div class="columns">
                <!-- Услуга 1 -->
                <div class="columns__col--4 columns__col-laptop-min--6 columns__col-mob--12">
                    <div class="card card-srv">
                        <div class="card-srv__top">
                            <div class="card__text-bold">Разработка дизайна макета на главной</div>
                            <div class="editor card-srv__text">
                                <p>Задача организации, в особенности же сложившаяся структура организации способствует подготовки </p>
                            </div>
                        </div>
                        <div class="card-srv__bottom">
                            <div class="card__text-bold">15000 ₽</div>
                            <a class="button button--light card-srv__button" href="/service-detail.php">Оставить заявку</a>
                        </div>
                    </div>
                </div>
                
                <!-- Услуга 2 -->
                <div class="columns__col--4 columns__col-laptop-min--6 columns__col-mob--12">
                    <div class="card card-srv">
                        <div class="card-srv__top">
                            <div class="card__text-bold">SEO-оптимизация сайта</div>
                            <div class="editor card-srv__text">
                                <p>Продвижение сайта в поисковых системах, увеличение органического трафика</p>
                            </div>
                        </div>
                        <div class="card-srv__bottom">
                            <div class="card__text-bold">20000 ₽</div>
                            <a class="button button--light card-srv__button" href="/service-detail.php">Оставить заявку</a>
                        </div>
                    </div>
                </div>
                
                <!-- Услуга 3 -->
                <div class="columns__col--4 columns__col-laptop-min--6 columns__col-mob--12">
                    <div class="card card-srv">
                        <div class="card-srv__top">
                            <div class="card__text-bold">Интеграция с CRM</div>
                            <div class="editor card-srv__text">
                                <p>Настройка интеграции сайта с системами CRM и другими сервисами</p>
                            </div>
                        </div>
                        <div class="card-srv__bottom">
                            <div class="card__text-bold">25000 ₽</div>
                            <a class="button button--light card-srv__button" href="/service-detail.php">Оставить заявку</a>
                        </div>
                    </div>
                </div>
                
                <div class="columns__col--12 tab-visible">
                    <a class="button button--fill tab-hidden" href="/services.php">Смотреть все услуги</a>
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
