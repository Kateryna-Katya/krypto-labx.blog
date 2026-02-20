<?php

$fullDomain = strtolower($_SERVER['HTTP_HOST'] ?? '');
$fullDomain = explode(':', $fullDomain)[0];

$parts = explode('.', $fullDomain);
$domainSlug = count($parts) >= 2
        ? $parts[count($parts) - 2]
        : $fullDomain;

$domainTitle = ucwords(str_replace('-', ' ', $domainSlug));

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $domainTitle ?> — Инновации в вашей карьере</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Cpath d='M4 22l8-8 6 6 10-10' fill='none' stroke='%236366F1' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'/%3E%3Ccircle cx='28' cy='10' r='3' fill='%23FF6B35'/%3E%3Ccircle cx='4' cy='22' r='2' fill='%236366F1' opacity='0.5'/%3E%3C/svg%3E">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <canvas id="hero-canvas"></canvas>

    <header class="header" id="header">
        <div class="container header__container">
            <a href="./#hero" class="logo">
                <span class="logo__dot"></span>
                <?= $domainTitle ?>
            </a>
            
            <nav class="nav" id="nav">
                <ul class="nav__list">
                    <li><a href="./#hero" class="nav__link">Главная</a></li>
                    <li><a href="./#strategies" class="nav__link">Стратегии</a></li>
                    <li><a href="./#cases" class="nav__link">Кейсы</a></li>
                    <li><a href="./#method" class="nav__link">Методология</a></li>
                    <li><a href="./#blog" class="nav__link">Блог</a></li>
                </ul>
            </nav>

            <a href="./#contact" class="btn btn--header">
                <span>Связаться</span>
                <i data-lucide="arrow-up-right"></i>
            </a>

            <button class="burger" id="burger" aria-label="Menu">
                <span></span>
            </button>
        </div>
    </header>
    <main class="legal-page">
    <section class="pages">
        <div class="container">
            <span class="section-tag" data-aos="fade-down">Terms & Conditions</span>
            <h1>Условия использования</h1>

            <div class="legal-content">
                <div class="policy-hero-card terms-accent" data-aos="fade-up" style="background: rgba(99, 102, 241, 0.05); border: 1px solid rgba(99, 102, 241, 0.2); padding: 30px; border-radius: 24px; margin-bottom: 40px;">
                    <p style="margin: 0; font-size: 1.1rem; line-height: 1.6;">
                        Добро пожаловать на сайт <strong><?= $domainTitle ?></strong>! Настоящие Условия использования
                        представляют собой юридически обязывающий договор между вами (далее — «Пользователь») и платформой <strong><?= $domainTitle ?></strong>.
                        Используя наш ресурс, вы подтверждаете свое полное согласие с данными правилами.
                    </p>
                </div>

                <div class="legal-section" data-aos="fade-up">
                    <h2>1. Предмет Соглашения</h2>
                    <p>
                        Компания предоставляет Пользователю доступ к функционалу сайта
                        <strong><?= $fullDomain ?></strong>, включая: экспертные статьи в блоге, 
                        инновационные методики карьерного роста, инструменты записи на консультации и 
                        другие цифровые решения, направленные на профессиональное развитие в странах ЕС.
                    </p>
                </div>

                <div class="legal-section" data-aos="fade-up">
                    <h2>2. Обязанности и права Пользователя</h2>
                    <p>При использовании платформы <strong><?= $domainTitle ?></strong> запрещается:</p>
                    <ul class="legal-list">
                        <li>Публиковать или передавать информацию, нарушающую законодательство Италии или нормы ЕС.</li>
                        <li>Использовать автоматизированные системы (скрипты, боты) для сбора данных без письменного разрешения.</li>
                        <li>Предпринимать действия, направленные на дестабилизацию работы цифровой инфраструктуры <strong><?= $domainTitle ?></strong>.</li>
                        <li>Предоставлять заведомо ложные контактные данные при записи на аудит карьеры.</li>
                    </ul>
                </div>

                <div class="legal-section" data-aos="fade-up" style="background: rgba(255, 107, 53, 0.03); padding: 30px; border-radius: 20px; margin: 40px 0;">
                    <div class="property-block" style="display: flex; gap: 20px; align-items: flex-start;">
                        <i data-lucide="copyright" style="color: var(--color-carrot); flex-shrink: 0; margin-top: 5px;"></i>
                        <div>
                            <h3 style="margin-top: 0; color: var(--color-white);">3. Интеллектуальная собственность</h3>
                            <p style="margin-bottom: 0;">
                                Весь контент на <strong><?= $fullDomain ?></strong> (тексты стратегий, программный код анимаций, графика, логотипы) является собственностью Компании. 
                                Вам предоставляется ограниченная лицензия только для личного использования в целях построения карьеры. Коммерческое копирование запрещено.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="legal-section" data-aos="fade-up">
                    <h2>4. Ограничение ответственности</h2>
                    <div class="warning-block" style="border-left: 3px solid var(--color-purple); padding-left: 20px;">
                        <p>
                            Все инструменты и инсайты предоставляются по принципу <strong>«как есть» (as is)</strong>. Компания не несет ответственности за любые прямые или косвенные убытки, 
                            связанные с результатами применения предложенных в блоге методик. Ваша карьера — это зона вашей персональной ответственности.
                        </p>
                    </div>
                </div>

                <div class="legal-section" data-aos="fade-up">
                    <h2>5. Заключительные положения</h2>
                    <p>
                        Мы оставляем за собой право изменять данные Условия без предварительного уведомления. 
                        Все споры решаются путем переговоров в соответствии с действующим законодательством, по месту нахождения офиса Компании в Риме.
                    </p>
                </div>

                <div class="contact-footer-policy" data-aos="zoom-in" style="margin-top: 60px; text-align: center; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 40px;">
                    <h2>Вопросы по Условиям</h2>
                    <p style="color: rgba(255,255,255,0.6);">Если у вас возникли вопросы по юридическим аспектам работы <strong><?= $domainTitle ?></strong>:</p>
                    <div style="margin-top: 20px; display: flex; flex-direction: column; gap: 10px;">
                        <a href="mailto:support@<?= $fullDomain ?>" class="policy-mail" style="font-size: 1.3rem; color: var(--color-carrot); font-weight: 700;">support@<?= $fullDomain ?></a>
                        <span style="font-size: 0.9rem; color: rgba(255,255,255,0.5);">Via del Corso, 18, 00186 Roma, Italy</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>


    <footer class="footer">
        <div class="container footer__grid">
            <div class="footer__col">
                <a href="./#hero" class="logo logo--footer"><?= $domainTitle ?></a>
                <p class="footer__text">
                    Переосмыслите подход к развитию. Мы создаем решения, которые меняют правила игры в вашей индустрии.
                </p>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Навигация</h4>
                <ul class="footer__links">
                    <li><a href="./#hero">Главная</a></li>
                    <li><a href="./#strategies">Стратегии</a></li>
                    <li><a href="./#cases">Кейсы</a></li>
                    <li><a href="./#method">Методология</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Юридическая информация</h4>
                <ul class="footer__links">
                    <li><a href="./privacy.php">Privacy Policy</a></li>
                    <li><a href="./cookies.php">Cookie Policy</a></li>
                    <li><a href="./terms.php">Terms of Service</a></li>
                    <li><a href="./return.php">Return Policy</a></li>
                    <li><a href="./disclaimer.php">Disclaimer</a></li>
                    <li><a href="./contact.php">Contact Us</a></li>
                    <li><a href="./personal-data-policy.php">Data Policy</a></li>
                </ul>
            </div>

            <div class="footer__col">
                <h4 class="footer__title">Контакты</h4>
                <ul class="footer__contact">
                    <li>
                        <i data-lucide="phone"></i>
                        <a href="tel:+390697639419">+39 06 9763 9419</a>
                    </li>
                    <li>
                        <i data-lucide="mail"></i>
                        <a href="mailto:support@<?= $fullDomain ?>">support@<?= $fullDomain ?></a>
                    </li>
                    <li>
                        <i data-lucide="map-pin"></i>
                        <span>Via del Corso, 18, 00186 Roma RM, Italy</span>
                    </li>
                </ul>
            </div>
        </div>
        <div class="container footer__bottom">
            <p>&copy; 2026 <?= $domainTitle ?>. Все права защищены. Предложение активно в странах ЕС.</p>
        </div>
    </footer>
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-menu__content">
            <ul class="mobile-menu__list">
                <li><a href="./#hero" class="mobile-menu__link">Главная</a></li>
                <li><a href="./#strategies" class="mobile-menu__link">Стратегии</a></li>
                <li><a href="./#cases" class="mobile-menu__link">Кейсы</a></li>
                <li><a href="./#method" class="mobile-menu__link">Методология</a></li>
                <li><a href="./#blog" class="mobile-menu__link">Блог</a></li>
                <li><a href="./#contact" class="mobile-menu__link btn btn--primary">Связаться</a></li>
            </ul>
        </div>
    </div>
    
    <div class="cookie-popup" id="cookiePopup">
        <div class="cookie-popup__content">
            <p>Этот сайт использует cookies для улучшения работы. Подробнее — в нашей <a href="./cookies.php">Cookie политике</a>.</p>
            <button class="btn btn--primary" id="acceptCookies">Принять</button>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>