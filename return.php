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
            <span class="section-tag" data-aos="fade-down">Payment & Refunds</span>
            <h1>Политика возврата средств</h1>
            
            <div class="legal-content">
                <div class="policy-hero-card refund-accent" data-aos="fade-up" style="background: rgba(255, 107, 53, 0.05); border: 1px solid rgba(255, 107, 53, 0.2); padding: 30px; border-radius: 24px; margin-bottom: 40px;">
                    <p style="margin: 0; font-size: 1.1rem; line-height: 1.6;">
                        Мы стремимся к максимальной прозрачности во взаимоотношениях с нашими клиентами. 
                        В <strong><?= $domainTitle ?></strong> предусмотрена четкая процедура возврата средств, 
                        основанная на качестве предоставляемых консультаций и защите прав потребителей в рамках законодательства ЕС.
                    </p>
                </div>

                <h2 data-aos="fade-up">Условия для оформления возврата</h2>
                <div class="refund-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 25px; margin: 30px 0;">
                    <div class="refund-card" data-aos="zoom-in" style="background: rgba(255,255,255,0.03); padding: 25px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.05);">
                        <i data-lucide="clipboard-list" style="color: var(--color-purple); margin-bottom: 15px;"></i>
                        <h3 style="font-size: 1.2rem; margin-bottom: 10px; color: var(--color-white);">Несоответствие стратегии</h3>
                        <p style="font-size: 0.9rem; color: rgba(255,255,255,0.6);">Если содержание консультации или материалов существенно отличается от заявленного на <strong><?= $domainTitle ?></strong>.</p>
                    </div>
                    <div class="refund-card" data-aos="zoom-in" data-delay="100" style="background: rgba(255,255,255,0.03); padding: 25px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.05);">
                        <i data-lucide="settings-2" style="color: var(--color-purple); margin-bottom: 15px;"></i>
                        <h3 style="font-size: 1.2rem; margin-bottom: 10px; color: var(--color-white);">Технические сбои</h3>
                        <p style="font-size: 0.9rem; color: rgba(255,255,255,0.6);">Критические ошибки при доступе к платформе <strong><?= $fullDomain ?></strong>, которые не были устранены нашей поддержкой.</p>
                    </div>
                    <div class="refund-card" data-aos="zoom-in" data-delay="200" style="background: rgba(255,255,255,0.03); padding: 25px; border-radius: 20px; border: 1px solid rgba(255,255,255,0.05);">
                        <i data-lucide="refresh-cw" style="color: var(--color-purple); margin-bottom: 15px;"></i>
                        <h3 style="font-size: 1.2rem; margin-bottom: 10px; color: var(--color-white);">Право на передумку</h3>
                        <p style="font-size: 0.9rem; color: rgba(255,255,255,0.6);">Отказ от услуг в течение 14 дней с момента оплаты при условии, что консультация еще не была проведена.</p>
                    </div>
                </div>

                <div class="procedure-block" data-aos="fade-up" style="background: rgba(99, 102, 241, 0.03); padding: 40px; border-radius: 24px; margin: 50px 0;">
                    <h2 style="margin-top: 0;">Процедура запроса на возврат</h2>
                    <p>Чтобы инициировать процедуру на платформе <strong><?= $domainTitle ?></strong>, выполните следующие шаги:</p>
                    <div class="steps-mini" style="margin-top: 25px;">
                        <div class="step-mini" style="margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                            <span style="background: var(--color-carrot); width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem; flex-shrink: 0;">1</span>
                            <span>Письмо на <a href="mailto:support@<?= $fullDomain ?>" style="color: var(--color-purple); text-decoration: underline;">support@<?= $fullDomain ?></a></span>
                        </div>
                        <div class="step-mini" style="margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                            <span style="background: var(--color-carrot); width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem; flex-shrink: 0;">2</span>
                            <span>Тема письма: «Запрос на возврат средств — <?= $domainTitle ?>»</span>
                        </div>
                        <div class="step-mini" style="margin-bottom: 15px; display: flex; align-items: center; gap: 15px;">
                            <span style="background: var(--color-carrot); width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem; flex-shrink: 0;">3</span>
                            <span>Данные: ФИО, Email, Дата транзакции и причина обращения</span>
                        </div>
                    </div>
                </div>

                <h2 data-aos="fade-up">Сроки и способ возврата</h2>
                <p data-aos="fade-up">
                    После одобрения вашего запроса, возврат денежных средств будет произведен в течение <strong>7–14 рабочих дней</strong>. 
                    Средства возвращаются тем же способом, которым была совершена оплата. Обратите внимание, что фактический срок зачисления 
                    зависит от регламента вашего банка в Италии или другой стране вашего пребывания в пределах ЕС.
                </p>

                <div class="warning-block" data-aos="fade-up" style="margin-top: 40px; padding: 30px; border: 1px solid rgba(255,255,255,0.05); border-radius: 20px;">
                    <h2 style="color: var(--color-carrot);">Исключения и ограничения</h2>
                    <ul class="legal-list">
                        <li>Запрос подан по истечении 14 календарных дней с момента совершения покупки.</li>
                        <li>Услуга (консультация) была оказана в полном объеме или частично.</li>
                        <li>Технические проблемы возникли на стороне пользователя (нестабильный интернет, устаревшее ПО).</li>
                        <li>Нарушение правил взаимодействия, установленных в Пользовательском соглашении <strong><?= $domainTitle ?></strong>.</li>
                    </ul>
                </div>

                <div class="contact-footer-policy" data-aos="zoom-in" style="text-align: center; margin-top: 60px;">
                    <h2>Служба поддержки</h2>
                    <p style="color: rgba(255,255,255,0.6);">По всем вопросам, связанным с финансовыми операциями, мы на связи:</p>
                    <a href="mailto:support@<?= $fullDomain ?>" class="policy-mail" style="font-size: 1.5rem; color: var(--color-purple); font-weight: 800; font-family: var(--font-heading); display: block; margin-top: 10px;">support@<?= $fullDomain ?></a>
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