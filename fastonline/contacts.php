<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Контакты");
?>

<link href="<?=SITE_TEMPLATE_PATH?>/styles.css" rel="stylesheet">

<section class="section mt-30 mb-30 mtm-15 mbm-20">
    <div class="container">
        <?$APPLICATION->IncludeComponent("bitrix:breadcrumb", "breadcrumbs", array());?>
    </div>
</section>

<section class="section mb-70">
    <div class="section__header section__header--centered mb-120 mbm-20">
        <div class="container">
            <h1 class="title center mb-25">Наши <span class="title title--accent">контакты</span></h1>
            <p class="title__subtitle title__subtitle--medium center">
                Мы стремимся предложить вам максимально<br/> удобные и безопасные способы оплаты.
            </p>
        </div>
    </div>
</section>

<section class="section mb-100">
    <div class="container">
        <article class="article-advantages pt-160 ptm-20 pb-160 pbm-215 mb-40 mbm-140">
            <div class="columns">
                <div class="columns__col--1 tab-hidden"></div>
                <div class="columns__col--5 columns__col-tab--12">
                    <div class="article-advantages__detail">
                        <h2 class="article-advantages__title title title--small">Контактная информация</h2>
                        <ul class="article-advantages__list">
                            <li class="article-advantages__item">
                                <strong>Телефон:</strong> 8 800 000 0000
                            </li>
                            <li class="article-advantages__item">
                                <strong>Email:</strong> info@fast-online.ru
                            </li>
                            <li class="article-advantages__item">
                                <strong>Адрес:</strong> г. Москва, ул. Примерная, д. 123
                            </li>
                            <li class="article-advantages__item">
                                <strong>Режим работы:</strong> Пн-Пт: 9:00 - 18:00
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="columns__col--6 columns__col-tab--12">
                    <img class="article-advantages__img" src="<?=SITE_TEMPLATE_PATH?>/assets/images/contacts-map.png" alt=""
                         style="right: 0">
                </div>
            </div>
        </article>
    </div>
</section>

<section class="section mb-150">
    <div class="container">
        <div class="columns">
            <div class="columns__col--9 columns__col-laptop-min--12">
                <h3 class="title title--extra-small mb-25">Реквизиты компании</h3>
                <p class="title__subtitle mb-50">
                    ООО "Фаст Онлайн"<br/>
                    ИНН: 1234567890<br/>
                    ОГРН: 1234567890123<br/>
                    Банк: ПАО "Сбербанк"<br/>
                    БИК: 044525225<br/>
                    р/с: 40702810123456789012<br/>
                    к/с: 30101810400000000225
                </p>
                <h3 class="title title--extra-small mb-25">Техническая поддержка</h3>
                <p class="title__subtitle">
                    По вопросам технической поддержки приобретенных продуктов обращайтесь по email: 
                    <a href="mailto:support@fast-online.ru">support@fast-online.ru</a><br/>
                    Время работы технической поддержки: Пн-Пт с 10:00 до 19:00
                </p>
            </div>
        </div>
    </div>
</section>

<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");
?>