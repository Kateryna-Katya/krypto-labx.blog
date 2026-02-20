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
            <span class="section-tag" data-aos="fade-down">Privacy & Security</span>
            <h1>Политика обработки персональных данных</h1>

            <div class="legal-content">
                <div class="policy-intro" data-aos="fade-up">
                    <h2>1. Общие положения</h2>
                    <p>
                        Настоящая политика обработки персональных данных (далее —
                        «Политика») определяет порядок и условия обработки персональных
                        данных, предпринимаемые платформой <strong><?= $domainTitle ?></strong> (далее — «Оператор»), и
                        устанавливает меры по обеспечению безопасности этих данных согласно стандартам ЕС (GDPR).
                    </p>
                    <p>
                        1.1. Важнейшей целью и условием осуществления своей деятельности
                        Оператор считает соблюдение прав и свобод человека при
                        обработке его данных, в том числе защиты прав на
                        неприкосновенность частной жизни и профессиональную тайну.
                    </p>
                    <p>
                        1.2. Настоящая Политика применяется ко всей информации, которую
                        Оператор может получить о посетителях (далее — «Пользователи»)
                        веб-сайта <strong><?= $fullDomain ?></strong>.
                    </p>
                </div>

                <div class="policy-section" data-aos="fade-up">
                    <h2>2. Основные понятия</h2>
                    <ul class="terminology-list" style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 15px;">
                            <strong style="color: var(--color-carrot);">Веб-сайт</strong> — совокупность графических и
                            информационных материалов, доступных по адресу <strong><?= $fullDomain ?></strong>.
                        </li>
                        <li style="margin-bottom: 15px;"><strong>Пользователь</strong> — любой посетитель блога и сервисов платформы.</li>
                        <li style="margin-bottom: 15px;">
                            <strong style="color: var(--color-carrot);">Персональные данные</strong> — любая информация,
                            относящаяся прямо или косвенно к определенному Пользователю.
                        </li>
                    </ul>
                </div>

                <div class="policy-section" data-aos="fade-up">
                    <h2>3. Данные, которые мы обрабатываем</h2>
                    <div class="data-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin: 30px 0;">
                        <div class="data-item" style="background: rgba(255,255,255,0.03); padding: 20px; border-radius: 15px; display: flex; align-items: center; gap: 15px;">
                            <i data-lucide="shield-check" style="color: var(--color-purple);"></i>
                            <div>
                                <strong style="display: block; font-size: 0.9rem;">Личные данные:</strong>
                                <span style="font-size: 0.8rem; color: rgba(255,255,255,0.6);">ФИО, Email, номер телефона.</span>
                            </div>
                        </div>
                        <div class="data-item" style="background: rgba(255,255,255,0.03); padding: 20px; border-radius: 15px; display: flex; align-items: center; gap: 15px;">
                            <i data-lucide="cpu" style="color: var(--color-purple);"></i>
                            <div>
                                <strong style="display: block; font-size: 0.9rem;">Технические данные:</strong>
                                <span style="font-size: 0.8rem; color: rgba(255,255,255,0.6);">Cookies, IP-адрес, данные браузера.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="policy-section" data-aos="fade-up">
                    <h2>4. Цели обработки данных</h2>
                    <ul class="legal-list">
                        <li>Предоставление доступа к экспертным материалам блога.</li>
                        <li>Установление обратной связи для проведения карьерных консультаций.</li>
                        <li>Направление уведомлений о новых инновационных стратегиях роста.</li>
                        <li>Улучшение качества работы платформы <strong><?= $domainTitle ?></strong>.</li>
                    </ul>
                </div>

                <div class="policy-section" data-aos="fade-up">
                    <h2>5. Правовые основания</h2>
                    <p>
                        Оператор обрабатывает данные только при наличии вашего добровольного согласия, выраженного путем заполнения форм на сайте 
                        или если сохранение файлов «cookie» разрешено в настройках вашего программного обеспечения.
                    </p>
                </div>

                <div class="policy-section contact-footer-policy" data-aos="zoom-in" style="margin-top: 50px; padding: 30px; background: rgba(99, 102, 241, 0.05); border-radius: 20px; border: 1px dashed rgba(99, 102, 241, 0.3);">
                    <h2>6. Вопросы и обратная связь</h2>
                    <p>По всем вопросам обработки данных в Италии и странах ЕС вы можете связаться с нами:</p>
                    <div style="margin-top: 15px; display: flex; flex-direction: column; gap: 10px;">
                        <a href="mailto:support@<?= $fullDomain ?>" class="policy-mail" style="color: var(--color-carrot); font-weight: 600; font-size: 1.1rem;">support@<?= $fullDomain ?></a>
                        <span style="color: rgba(255,255,255,0.5);">Телефон: +39 06 9763 9419</span>
                        <span style="color: rgba(255,255,255,0.5);">Адрес: Via del Corso, 18, 00186 Roma, Italy</span>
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