</main>
  <footer class="footer">
  <div class="container">
    <div class="footer__top">
      <a class="logo footer__logo" href="/">
        <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/logo-fast-online-light.svg" alt="FASTonline">
      </a>
        <div class="footer__copyright only-mobile">
          &#169; Fast.online 2023
        </div>
      <nav class="nav footer__nav" aria-label="Навигация в подвале">
        <ul class="nav__list footer__nav-list">
          <li>
            <a class="nav__link" href="#about">
              <span>О проекте</span>
            </a>
          </li>
          <li>
            <a class="nav__link" href="#contacts">
              <span>Контакты</span>
            </a>
          </li>
          <li>
            <a class="nav__link" href="#">
              <span>Блог</span>
            </a>
          </li>
          <li>
            <a class="nav__link" href="#howitwork">
              <span>Как купить</span>
            </a>
          </li>
          <li>
            <a class="nav__link" href="#faq">
              <span>Вопрос-ответ</span>
            </a>
          </li>
          <li>
            <a class="nav__link" href="#reviews">
              <span>Отзывы</span>
            </a>
          </li>
          <li>
            <a class="nav__link" href="#">
              <span>Карта сайта</span>
            </a>
          </li>
        </ul>
      </nav>
      <a class="button button--fill footer__top-button" href="#" target="_blank" rel="noopener noreferrer">Войти в личный кабинет</a>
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

<script defer src="<?=SITE_TEMPLATE_PATH?>/script.js"></script>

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