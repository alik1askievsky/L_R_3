<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Иконки -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Наши стили -->
    <link rel="stylesheet" href="styles/header.css">
    <link rel="stylesheet" href="styles/index.css">
    <link rel="stylesheet" href="styles/footer.css">
    <link rel="stylesheet" href="styles/about.css">
    
    <title>Условия возврата — Автобусная компания «Столичная»</title>
    <style>
        /* Дополнительные стили для страницы возврата */
        .refund-page .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
            margin-top: 30px;
        }

        .refund-page .content-area {
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        /* Герой-секция возврата */
        .refund-hero {
            background: var(--gradient-secondary);
            color: white;
            padding: 80px 60px;
            border-radius: 25px;
            text-align: center;
            position: relative;
            min-height: 300px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-heavy);
            overflow: hidden;
        }

        .refund-hero .hero-content {
            position: relative;
            z-index: 2;
            max-width: 800px;
        }

        .refund-hero .hero-title {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            line-height: 1.1;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
        }

        .refund-hero .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.95;
            line-height: 1.5;
            font-weight: 300;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.5);
        }

        /* Основной контент с боковой панелью */
        .refund-main-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            align-items: start;
        }

        /* Левая колонка - основной контент */
        .refund-content-left {
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        /* Основной контент о возврате */
        .refund-content-section {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: var(--shadow-light);
        }

        .refund-text {
            font-size: 1.1rem;
            line-height: 1.7;
            color: var(--text-dark);
            margin-bottom: 20px;
            text-align: justify;
        }

        .refund-text:last-child {
            margin-bottom: 0;
        }

        /* Важные уведомления */
        .refund-notice {
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            padding: 25px;
            border-radius: 15px;
            border-left: 4px solid #ffc107;
            margin: 25px 0;
        }

        .refund-notice h3 {
            color: #856404;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
        }

        .refund-notice h3 i {
            color: #856404;
        }

        /* Список условий */
        .refund-list {
            list-style: none;
            padding: 0;
            margin: 25px 0;
        }

        .refund-list li {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            transition: all 0.3s ease;
            border-left: 4px solid var(--accent-color);
        }

        .refund-list li:hover {
            transform: translateX(5px);
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        .refund-list-icon {
            font-size: 1.5rem;
            color: var(--accent-color);
            margin-top: 2px;
        }

        /* Карточки информации */
        .info-cards-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin: 30px 0;
        }

        .info-card {
            padding: 25px;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 12px;
            transition: all 0.3s ease;
            border-top: 4px solid var(--accent-color);
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-medium);
        }

        .info-card h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .info-card p {
            color: var(--text-dark);
            font-size: 1rem;
            margin: 0;
            line-height: 1.6;
        }

        /* Блок с шагами возврата */
        .steps-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin: 30px 0;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding: 25px;
            background: white;
            border-radius: 12px;
            border-left: 4px solid var(--accent-color);
            transition: all 0.3s ease;
        }

        .step-item:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .step-number {
            background: var(--gradient-primary);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .step-content h4 {
            color: var(--primary-color);
            margin-bottom: 10px;
            font-size: 1.2rem;
            font-weight: 700;
        }

        .step-content p {
            color: var(--text-dark);
            margin: 0;
            line-height: 1.6;
        }

        /* Боковая панель */
        .sidebar {
            display: flex;
            flex-direction: column;
            gap: 30px;
            position: sticky;
            top: 120px;
        }

        .sidebar-widget {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: var(--shadow-light);
        }

        .widget-title {
            font-size: 1.3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 700;
        }

        .widget-title i {
            color: var(--accent-color);
        }

        /* Поиск по сайту */
        .search-form {
            display: flex;
            gap: 10px;
        }

        .search-input {
            flex: 1;
            padding: 12px 15px;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            border-color: var(--accent-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(182, 18, 139, 0.1);
        }

        .search-btn {
            padding: 12px 20px;
            background: var(--accent-color);
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .search-btn:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
        }

        /* Партнеры */
        .partners-grid {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .partner-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
        }

        .partner-link:hover {
            background: #e9ecef;
            transform: translateX(5px);
            color: inherit;
            text-decoration: none;
        }

        .partner-logo {
            width: 40px;
            height: 40px;
            object-fit: contain;
            border-radius: 8px;
        }

        .partner-link p {
            font-weight: 600;
            color: var(--text-dark);
            margin: 0;
        }

        /* Спецпредложения с картинками автобусов */
        .specials-grid {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .special-card {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .special-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .special-image {
            width: 100%;
            height: 120px;
            object-fit: cover;
        }

        .special-content {
            padding: 15px;
        }

        .special-content h4 {
            color: var(--primary-color);
            margin-bottom: 8px;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .special-content p {
            color: var(--text-dark);
            font-size: 0.9rem;
            margin: 0;
            line-height: 1.5;
        }

        /* Акции и скидки */
        .discounts-grid {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .discount-card {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .discount-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .discount-badge {
            background: var(--gradient-primary);
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.1rem;
            min-width: 60px;
            text-align: center;
        }

        .discount-card h4 {
            color: var(--primary-color);
            margin-bottom: 5px;
            font-size: 1.1rem;
            font-weight: 700;
        }

        .discount-card p {
            color: var(--text-dark);
            font-size: 0.9rem;
            margin: 0;
            line-height: 1.5;
        }

        /* Адаптивность */
        @media (max-width: 1200px) {
            .refund-main-content {
                grid-template-columns: 1fr;
                gap: 30px;
            }
            
            .sidebar {
                position: static;
            }
            
            .info-cards-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .refund-page .main-container {
                padding: 0 20px;
            }
            
            .refund-hero {
                padding: 60px 30px;
                min-height: 250px;
            }
            
            .refund-hero .hero-title {
                font-size: 2rem;
            }
            
            .refund-hero .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .refund-content-section {
                padding: 30px;
            }
            
            .refund-text {
                font-size: 1rem;
                text-align: left;
            }
            
            .sidebar-widget {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .refund-hero {
                padding: 40px 20px;
                min-height: 200px;
            }
            
            .refund-hero .hero-title {
                font-size: 1.8rem;
            }
            
            .refund-hero .hero-subtitle {
                font-size: 1rem;
            }
            
            .refund-content-section {
                padding: 20px;
            }
            
            .info-card {
                padding: 20px 15px;
            }
            
            .step-item {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .sidebar-widget {
                padding: 15px;
            }
            
            .search-form {
                flex-direction: column;
            }
            
            .search-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- Хедер -->
    <header class="custom-header">
        <div class="header-container">
            <!-- Логотип слева -->
            <a href="index.html" class="logo-container">
                <img src="images/log.jpg" alt="Логотип" class="logo-img">
                <div class="company-name">
                    <h1>Автобусная компания</h1>
                    <div class="subtitle">«Столичная»</div>
                </div>
            </a>

            <!-- Главное меню по центру -->
            <nav class="main-nav">
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">
                            <i class="bi bi-house-door"></i>Главная
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="catalog.html">
                            <i class="bi bi-bus-front"></i>Каталог
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contacts.html">
                            <i class="bi bi-telephone"></i>Контакты
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.html">
                            <i class="bi bi-info-circle"></i>О нас
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="partners.html">
                            <i class="bi bi-handshake"></i>Партнерам
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Кнопки авторизации справа -->
            <div class="auth-buttons">
                <a href="auth/login.html" class="btn-login-header">
                    <i class="bi bi-box-arrow-in-right"></i>Войти
                </a>
                <a href="auth/registration.html" class="btn-register-header">
                    <i class="bi bi-person-plus"></i>Регистрация
                </a>
            </div>
        </div>
    </header>

    <!-- Основной контент -->
    <div class="main-container refund-page">
        <div class="content-area">
            <!-- Герой-секция возврата -->
            <section class="refund-hero">
                <div class="hero-content">
                    <h1 class="hero-title">Условия возврата</h1>
                    <p class="hero-subtitle">Прозрачные и удобные условия возврата билетов</p>
                </div>
            </section>

            <!-- Основной контент с боковой панелью -->
            <div class="refund-main-content">
                <!-- Левая колонка - основной контент -->
                <div class="refund-content-left">
                    <!-- Общие условия возврата -->
                    <section class="refund-content-section">
                        <h2 class="section-title">
                            <i class="bi bi-arrow-counterclockwise"></i>Общие условия возврата
                        </h2>
                        
                        <div class="refund-notice">
                            <h3><i class="bi bi-exclamation-triangle"></i> Важная информация</h3>
                            <p class="refund-text">
                                Возврат денежных средств возможен только до того момента, пока транспортное средство 
                                не покинуло начальную точку маршрута.
                            </p>
                        </div>
                        
                        <p class="refund-text">
                            Билет "туда-обратно" можно вернуть только до отправления рейса прямого направления ("туда") 
                            из начальной точки маршрута (Ростов-на-Дону).
                        </p>
                        
                        <h3>Основные условия:</h3>
                        <ul class="refund-list">
                            <li>
                                <div class="refund-list-icon">
                                    <i class="bi bi-clock"></i>
                                </div>
                                <div>
                                    <strong>Сроки возврата</strong>
                                    <p>Возврат возможен только до отправления автобуса из начальной точки маршрута</p>
                                </div>
                            </li>
                            <li>
                                <div class="refund-list-icon">
                                    <i class="bi bi-credit-card"></i>
                                </div>
                                <div>
                                    <strong>Комиссия при возврате</strong>
                                    <p>В случае отмены по инициативе пассажира удерживается комиссия 20% от стоимости билета</p>
                                </div>
                            </li>
                            <li>
                                <div class="refund-list-icon">
                                    <i class="bi bi-person-check"></i>
                                </div>
                                <div>
                                    <strong>Возврат по инициативе перевозчика</strong>
                                    <p>При отмене рейса по вине перевозчика возврат осуществляется в полном объеме без комиссии</p>
                                </div>
                            </li>
                        </ul>
                    </section>

                    <!-- Процесс возврата -->
                    <section class="refund-content-section">
                        <h2 class="section-title">
                            <i class="bi bi-gear"></i>Процесс возврата
                        </h2>
                        
                        <p class="refund-text">
                            Оформление возврата стоимости проезда по электронным билетам, оплаченными банковскими картами, 
                            производится в личном кабинете на сайте.
                        </p>
                        
                        <div class="steps-container">
                            <div class="step-item">
                                <div class="step-number">1</div>
                                <div class="step-content">
                                    <h4>Авторизуйтесь на сайте</h4>
                                    <p>Войдите в свой личный кабинет используя email и пароль</p>
                                </div>
                            </div>
                            
                            <div class="step-item">
                                <div class="step-number">2</div>
                                <div class="step-content">
                                    <h4>Перейдите в раздел "Мои билеты"</h4>
                                    <p>Найдите билет, который хотите вернуть, в списке ваших поездок</p>
                                </div>
                            </div>
                            
                            <div class="step-item">
                                <div class="step-number">3</div>
                                <div class="step-content">
                                    <h4>Нажмите кнопку "Вернуть билет"</h4>
                                    <p>Подтвердите возврат в появившемся окне</p>
                                </div>
                            </div>
                            
                            <div class="step-item">
                                <div class="step-number">4</div>
                                <div class="step-content">
                                    <h4>Ожидайте поступления средств</h4>
                                    <p>Деньги будут возвращены на карту, с которой производилась оплата</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Сроки и особенности возврата -->
                    <section class="refund-content-section">
                        <h2 class="section-title">
                            <i class="bi bi-calendar-check"></i>Сроки и особенности возврата
                        </h2>
                        
                        <div class="info-cards-grid">
                            <div class="info-card">
                                <h3>Сроки возврата средств</h3>
                                <p>
                                    В соответствии с Законом РФ "О защите прав потребителей", возврат средств совершается 
                                    на банковскую карту, с которой поступили средства на оплату билета, в срок от трех дней 
                                    до одного месяца после подачи заявки.
                                </p>
                            </div>
                            
                            <div class="info-card">
                                <h3>Обработка заявки</h3>
                                <p>
                                    С нашей стороны заявка формируется мгновенно, срок возврата зависит от Вашего банка. 
                                    Обычно средства поступают в течение 3-10 рабочих дней.
                                </p>
                            </div>
                        </div>
                        
                        <div class="refund-notice">
                            <h3><i class="bi bi-info-circle"></i> Особые случаи</h3>
                            <p class="refund-text">
                                В случае технических неполадок на сайте или других проблем с оформлением возврата, 
                                обратитесь в нашу службу поддержки для получения помощи.
                            </p>
                        </div>
                    </section>

                    <!-- Часто задаваемые вопросы -->
                    <section class="refund-content-section">
                        <h2 class="section-title">
                            <i class="bi bi-question-circle"></i>Часто задаваемые вопросы
                        </h2>
                        
                        <div class="steps-container">
                            <div class="step-item">
                                <div class="step-number">
                                    <i class="bi bi-question-lg"></i>
                                </div>
                                <div class="step-content">
                                    <h4>Можно ли вернуть билет после отправления автобуса?</h4>
                                    <p>Нет, возврат возможен только до момента отправления автобуса из начальной точки маршрута.</p>
                                </div>
                            </div>
                            
                            <div class="step-item">
                                <div class="step-number">
                                    <i class="bi bi-question-lg"></i>
                                </div>
                                <div class="step-content">
                                    <h4>Как вернуть билет, купленный в кассе?</h4>
                                    <p>Билеты, приобретенные в кассах автовокзалов, возвращаются только в кассах автовокзалов.</p>
                                </div>
                            </div>
                            
                            <div class="step-item">
                                <div class="step-number">
                                    <i class="bi bi-question-lg"></i>
                                </div>
                                <div class="step-content">
                                    <h4>Что делать, если деньги не поступили в указанный срок?</h4>
                                    <p>Свяжитесь с нашей службой поддержки, предоставив номер билета и дату оформления возврата.</p>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Контакты поддержки -->
                    <section class="refund-content-section">
                        <h2 class="section-title">
                            <i class="bi bi-headset"></i>Нужна помощь с возвратом?
                        </h2>
                        <p class="refund-text">
                            Если у вас возникли проблемы с возвратом билета или у вас есть вопросы о процессе возврата, 
                            наша служба поддержки готова помочь вам.
                        </p>
                        
                        <div class="steps-container">
                            <div class="step-item">
                                <div class="step-number">
                                    <i class="bi bi-telephone"></i>
                                </div>
                                <div class="step-content">
                                    <h4>Телефон поддержки</h4>
                                    <p>+7 (495) 123-45-67</p>
                                    <p>Ежедневно с 8:00 до 22:00</p>
                                </div>
                            </div>
                            
                            <div class="step-item">
                                <div class="step-number">
                                    <i class="bi bi-envelope"></i>
                                </div>
                                <div class="step-content">
                                    <h4>Электронная почта</h4>
                                    <p>support@stolichnaya-bus.ru</p>
                                    <p>Ответ в течение 2 часов в рабочее время</p>
                                </div>
                            </div>
                            
                            <div class="step-item">
                                <div class="step-number">
                                    <i class="bi bi-chat-dots"></i>
                                </div>
                                <div class="step-content">
                                    <h4>Онлайн-чат</h4>
                                    <p>Доступен на сайте круглосуточно</p>
                                    <p>Быстрые ответы на ваши вопросы</p>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Правая колонка - боковая панель -->
                <aside class="sidebar">
                    <!-- Поиск -->
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Поиск по сайту</h3>
                        <form class="search-form" id="searchForm">
                            <input type="text" class="search-input" placeholder="Введите запрос...">
                            <button type="submit" class="search-btn">
                                <i class="bi bi-search"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Партнеры с логотипами -->
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Наши партнеры</h3>
                        <div class="partners-grid">
                            <a href="https://bus.tutu.ru" class="partner-link" target="_blank">
                                <img src="images/tutu.png" alt="tutu" class="partner-logo">
                                <p>tutu</p>
                            </a>
                            <a href="https://mosgortrans.ru/" class="partner-link" target="_blank">
                                <img src="images/banner1.png" alt="Московский транспорт" class="partner-logo">
                                <p>Московский транспорт</p>
                            </a>
                            <a href="https://avtovokzaly.ru/" class="partner-link" target="_blank">
                                <img src="images/banner2.png" alt="Расписание автобусов" class="partner-logo">
                                <p>Расписание автобусов</p>
                            </a>
                        </div>
                    </div>

                    <!-- Спецпредложения с картинками автобусов -->
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Наши автобусы</h3>
                        <div class="specials-grid">
                            <div class="special-card">
                                <img src="images/bus-city.png" alt="Комфорт-класс" class="special-image">
                                <div class="special-content">
                                    <h4>Комфорт-класс</h4>
                                    <p>Автобусы с увеличенным пространством для ног и индивидуальными мониторами</p>
                                </div>
                            </div>
                            <div class="special-card">
                                <img src="images/bus-tourist.jpg" alt="Туристические" class="special-image">
                                <div class="special-content">
                                    <h4>Туристические</h4>
                                    <p>Специально оборудованные автобусы для длительных поездок</p>
                                </div>
                            </div>
                            <div class="special-card">
                                <img src="images/bus-city.jpg" alt="Бизнес-класс" class="special-image">
                                <div class="special-content">
                                    <h4>Бизнес-класс</h4>
                                    <p>Премиальные автобусы для корпоративных клиентов</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Акции и скидки -->
                    <div class="sidebar-widget">
                        <h3 class="widget-title">Акции и скидки</h3>
                        <div class="discounts-grid">
                            <div class="discount-card">
                                <div class="discount-badge">-15%</div>
                                <h4>Первая поездка</h4>
                                <p>Скидка 15% на первый заказ для новых клиентов</p>
                            </div>
                            <div class="discount-card">
                                <div class="discount-badge">-25%</div>
                                <h4>Групповой заказ</h4>
                                <p>Скидка до 25% для групп от 10 человек</p>
                            </div>
                        </div>
                    </div>
                </aside>
            </div>
        </div>
    </div>

    <!-- Футер -->
    <footer class="footer-custom">
        <div class="footer-container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <img src="images/log.jpg" alt="Логотип" class="footer-logo-img">
                        <div>
                            <h4>Автобусная компания «Столичная»</h4>
                            <p>Комфортные перевозки по России с 2004 года</p>
                        </div>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h5><i class="bi bi-info-circle"></i> Информация</h5>
                    <ul class="footer-links">
                        <li><a href="about.html"><i class="bi bi-chevron-right"></i>О нас</a></li>
                        <li><a href="catalog.html"><i class="bi bi-chevron-right"></i>Услуги</a></li>
                        <li><a href="contacts.html"><i class="bi bi-chevron-right"></i>Контакты</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h5><i class="bi bi-file-text"></i> Документы</h5>
                    <ul class="footer-links">
                        <li><a href="refund.html"><i class="bi bi-chevron-right"></i>Условия возврата</a></li>
                        <li><a href="payment-terms.html"><i class="bi bi-chevron-right"></i>Условия оплаты</a></li>
                        <li><a href="confidentiality.html"><i class="bi bi-chevron-right"></i>Конфиденциальность</a></li>
                        <li><a href="agreement.html"><i class="bi bi-chevron-right"></i>Пользовательское соглашение</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-bottom-content">
                    <p>&copy; 2004-2025 Автобусная компания «Столичная». Все права защищены.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Подсветка активной страницы в меню
        const currentPage = window.location.pathname.split('/').pop();
        document.querySelectorAll('.nav-link').forEach(link => {
            if (link.getAttribute('href') === currentPage) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });

        // Обработка формы поиска
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const searchQuery = this.querySelector('.search-input').value;
            if (searchQuery.trim() !== '') {
                alert(`Поиск: ${searchQuery}`);
                // В реальном проекте здесь будет переход на страницу поиска
            }
        });
    </script>
</body>
</html>