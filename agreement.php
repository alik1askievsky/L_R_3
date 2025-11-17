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
    
    <title>Пользовательское соглашение — Автобусная компания «Столичная»</title>
    <style>
        .document-page .main-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 40px;
            margin-top: 30px;
        }

        .document-page .content-area {
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .document-main-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 40px;
            align-items: start;
        }

        .document-content {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: var(--shadow-light);
        }

        .document-title {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 30px;
            font-weight: 700;
            text-align: center;
        }

        .document-section {
            margin-bottom: 30px;
        }

        .document-section h2 {
            color: var(--primary-color);
            margin-bottom: 20px;
            font-size: 1.5rem;
            font-weight: 700;
            border-bottom: 2px solid var(--accent-color);
            padding-bottom: 10px;
        }

        .document-section h3 {
            color: var(--primary-color);
            margin: 25px 0 15px;
            font-size: 1.3rem;
            font-weight: 600;
        }

        .document-text {
            font-size: 1rem;
            line-height: 1.7;
            color: var(--text-dark);
            margin-bottom: 15px;
            text-align: justify;
        }

        .document-list {
            padding-left: 20px;
            margin-bottom: 20px;
        }

        .document-list li {
            margin-bottom: 10px;
            line-height: 1.6;
        }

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

        @media (max-width: 1200px) {
            .document-main-content {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                position: static;
            }
        }

        @media (max-width: 768px) {
            .document-page .main-container {
                padding: 0 20px;
            }
            
            .document-content {
                padding: 30px;
            }
            
            .sidebar-widget {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .document-content {
                padding: 20px;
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
    <div class="main-container document-page">
        <div class="content-area">
            <!-- Основной контент с боковой панелью -->
            <div class="document-main-content">
                <!-- Левая колонка - основной контент -->
                <div class="document-content">
                    <h1 class="document-title">Пользовательское соглашение</h1>
                    
                    <div class="document-section">
                        <p class="document-text">
                            Настоящее Пользовательское соглашение (далее — «Соглашение») регулирует отношения между Обществом с ограниченной ответственностью «АК СТОЛИЧНАЯ» (ИНН 7709543240 / ОГРНИП 1047796309263, адрес местонахождения/почтовый адрес: 109004, Москва, Николоямский переулок, 4-6, строение 3., телефон +7 (917) 55-11-111, +7 (495) 773-71-11) (далее — «АК СТОЛИЧНАЯ») и любым лицом (далее — «Пользователь»), использующим сайт http://www.moscowbus.ru (далее — «Сайт») и услуги, предоставляемые АК СТОЛИЧНАЯ.
                        </p>
                        <p class="document-text">
                            Используя Сайт и услуги АК СТОЛИЧНАЯ, Пользователь подтверждает, что ознакомился с условиями настоящего Соглашения, понимает их и принимает в полном объеме без каких-либо оговорок и исключений. В случае несогласия Пользователя с какими-либо из положений Соглашения, Пользователь не вправе использовать Сайт и услуги АК СТОЛИЧНАЯ.
                        </p>
                    </div>

                    <div class="document-section">
                        <h2>1. ОБЩИЕ ПОЛОЖЕНИЯ</h2>
                        <p class="document-text">
                            1.1. Настоящее Соглашение является публичной офертой в соответствии со статьей 437 Гражданского кодекса Российской Федерации.
                        </p>
                        <p class="document-text">
                            1.2. Акцептом (принятием) оферты считается совершение Пользователем действий, направленных на использование Сайта и услуг АК СТОЛИЧНАЯ, включая, но не ограничиваясь: регистрация на Сайте, оформление заказа на приобретение билетов, оплата услуг.
                        </p>
                        <p class="document-text">
                            1.3. АК СТОЛИЧНАЯ оставляет за собой право вносить изменения в настоящее Соглашение в одностороннем порядке без специального уведомления Пользователя. Новая редакция Соглашения вступает в силу с момента ее размещения на Сайте.
                        </p>
                    </div>

                    <div class="document-section">
                        <h2>2. ПРЕДМЕТ СОГЛАШЕНИЯ</h2>
                        <p class="document-text">
                            2.1. АК СТОЛИЧНАЯ предоставляет Пользователю услуги по бронированию и приобретению электронных билетов на автобусные перевозки, а также сопутствующие услуги, описанные на Сайте.
                        </p>
                        <p class="document-text">
                            2.2. Услуги предоставляются Пользователю на условиях, являющихся предметом настоящего Соглашения.
                        </p>
                        <p class="document-text">
                            2.3. Все условия приобретения и использования билетов, включая правила перевозки, определяются АК СТОЛИЧНАЯ и доступны на Сайте.
                        </p>
                    </div>

                    <div class="document-section">
                        <h2>3. РЕГИСТРАЦИЯ НА САЙТЕ И УЧЕТНАЯ ЗАПИСЬ</h2>
                        <p class="document-text">
                            3.1. Для полноценного использования Сайта Пользователю необходимо пройти процедуру регистрации, в результате которой будет создана уникальная учетная запись.
                        </p>
                        <p class="document-text">
                            3.2. При регистрации Пользователь обязуется предоставить достоверную и полную информацию о себе по вопросам, предлагаемым в форме регистрации, и поддерживать эту информацию в актуальном состоянии.
                        </p>
                        <p class="document-text">
                            3.3. Пользователь несет ответственность за конфиденциальность своего пароля и за все действия, совершенные под его учетной записью.
                        </p>
                        <p class="document-text">
                            3.4. АК СТОЛИЧНАЯ вправе заблокировать или удалить учетную запись Пользователя, а также запретить доступ с использованием какой-либо учетной записи к определенным услугам Сайта, и удалить любые данные без объяснения причин.
                        </p>
                    </div>

                    <div class="document-section">
                        <h2>4. ПРАВА И ОБЯЗАННОСТИ СТОРОН</h2>
                        <h3>4.1. Права и обязанности АК СТОЛИЧНАЯ:</h3>
                        <ul class="document-list">
                            <li>Обеспечивать функционирование Сайта в соответствии с условиями настоящего Соглашения;</li>
                            <li>Предоставлять Пользователю информацию о порядке использования Сайта и оказываемых услугах;</li>
                            <li>Обрабатывать заявки и предоставлять услуги Пользователю в соответствии с условиями настоящего Соглашения;</li>
                            <li>Не разглашать персональные данные Пользователя, за исключением случаев, предусмотренных законодательством Российской Федерации и Политикой конфиденциальности;</li>
                            <li>В одностороннем порядке изменять условия настоящего Соглашения с уведомлением Пользователя;</li>
                            <li>Отказать в предоставлении услуг Пользователю в случае нарушения им условий настоящего Соглашения.</li>
                        </ul>

                        <h3>4.2. Права и обязанности Пользователя:</h3>
                        <ul class="document-list">
                            <li>Использовать Сайт и услуги АК СТОЛИЧНАЯ в соответствии с условиями настоящего Соглашения;</li>
                            <li>Предоставлять достоверную и полную информацию при регистрации на Сайте и оформлении заказов;</li>
                            <li>Оплачивать услуги АК СТОЛИЧНАЯ в порядке и сроки, установленные на Сайте;</li>
                            <li>Не использовать Сайт для распространения информации запрещенного характера;</li>
                            <li>Не предпринимать действий, которые могут нарушить работоспособность Сайта;</li>
                            <li>Не использовать автоматизированные скрипты (программы) для сбора информации на Сайте и/или взаимодействия с Сайтом и его услугами.</li>
                        </ul>
                    </div>

                    <div class="document-section">
                        <h2>5. УСЛОВИЯ ОФОРМЛЕНИЯ И ОПЛАТЫ ЗАКАЗОВ</h2>
                        <p class="document-text">
                            5.1. Заказ услуг осуществляется Пользователем через Сайт путем заполнения соответствующей формы.
                        </p>
                        <p class="document-text">
                            5.2. После оформления заказа Пользователю предоставляется информация о порядке и сроках оплаты.
                        </p>
                        <p class="document-text">
                            5.3. Оплата услуг осуществляется Пользователем с использованием платежных средств, указанных на Сайте.
                        </p>
                        <p class="document-text">
                            5.4. Моментом оплаты считается поступление денежных средств на расчетный счет АК СТОЛИЧНАЯ.
                        </p>
                        <p class="document-text">
                            5.5. В случае непоступления оплаты в установленный срок, заказ аннулируется.
                        </p>
                    </div>

                    <div class="document-section">
                        <h2>6. ВОЗВРАТ БИЛЕТОВ И ДЕНЕЖНЫХ СРЕДСТВ</h2>
                        <p class="document-text">
                            6.1. Возврат билетов и денежных средств осуществляется в соответствии с Правилами перевозок пассажиров и багажа автомобильным транспортом и Правилами оказания услуг по перевозкам пассажиров автомобильным транспортом.
                        </p>
                        <p class="document-text">
                            6.2. Возврат билетов и денежных средств производится при условии, что Пользователь обратился с заявлением о возврате не позднее установленного срока.
                        </p>
                        <p class="document-text">
                            6.3. Подробные условия возврата билетов и денежных средств размещены на Сайте в разделе «Условия возврата».
                        </p>
                    </div>

                    <div class="document-section">
                        <h2>7. ОГРАНИЧЕНИЕ ОТВЕТСТВЕННОСТИ</h2>
                        <p class="document-text">
                            7.1. АК СТОЛИЧНАЯ не несет ответственности за убытки Пользователя, возникшие в результате неправильного использования Сайта, услуг, либо в результате несанкционированного доступа третьих лиц к учетной записи Пользователя.
                        </p>
                        <p class="document-text">
                            7.2. АК СТОЛИЧНАЯ не несет ответственности за неисполнение или ненадлежащее исполнение обязательств по договору перевозки, заключенному между Пользователем и перевозчиком, поскольку АК СТОЛИЧНАЯ выступает лишь в качестве посредника при оформлении электронного билета.
                        </p>
                        <p class="document-text">
                            7.3. АК СТОЛИЧНАЯ не несет ответственности за содержание и функционирование внешних сайтов, на которые размещены ссылки на Сайте.
                        </p>
                        <p class="document-text">
                            7.4. АК СТОЛИЧНАЯ не гарантирует, что Сайт будет работать бесперебойно и без ошибок.
                        </p>
                    </div>

                    <div class="document-section">
                        <h2>8. ИНТЕЛЛЕКТУАЛЬНАЯ СОБСТВЕННОСТЬ</h2>
                        <p class="document-text">
                            8.1. Все объекты, размещенные на Сайте, в том числе элементы дизайна, текст, графические изображения, иллюстрации, видео, скрипты, программы, музыка, звуки и другие объекты и их подборки (далее — «Контент»), являются объектами интеллектуальной собственности АК СТОЛИЧНАЯ.
                        </p>
                        <p class="document-text">
                            8.2. Использование Контента, а также любых иных элементов Сайта возможно только в рамках функционала, предлагаемого Сайтом.
                        </p>
                        <p class="document-text">
                            8.3. Никакие элементы Контента Сайта не могут быть использованы иным образом без предварительного письменного разрешения АК СТОЛИЧНАЯ.
                        </p>
                    </div>

                    <div class="document-section">
                        <h2>9. ЗАКЛЮЧИТЕЛЬНЫЕ ПОЛОЖЕНИЯ</h2>
                        <p class="document-text">
                            9.1. Настоящее Соглашение регулируется и толкуется в соответствии с законодательством Российской Федерации.
                        </p>
                        <p class="document-text">
                            9.2. Все споры по настоящему Соглашению подлежат разрешению в соответствии с законодательством Российской Федерации.
                        </p>
                        <p class="document-text">
                            9.3. Если по тем или иным причинам одно или несколько положений настоящего Соглашения будут признаны недействительными или не имеющими юридической силы, это не оказывает влияния на действительность или применимость остальных положений Соглашения.
                        </p>
                        <p class="document-text">
                            9.4. Настоящее Соглашение составлено на русском языке и может быть предоставлено Пользователю для ознакомления на другом языке. В случае разночтений между русскоязычной версией Соглашения и версией на ином языке, применяются положения русскоязычной версии Соглашения.
                        </p>
                    </div>

                    <div class="document-section">
                        <h2>10. РЕКВИЗИТЫ АК СТОЛИЧНАЯ</h2>
                        <p class="document-text">
                            Общество с ограниченной ответственностью «АК СТОЛИЧНАЯ»<br>
                            ИНН 7709543240<br>
                            ОГРНИП 1047796309263<br>
                            Юридический адрес: 109004, Москва, Николоямский переулок, 4-6, строение 3.<br>
                            Телефон: +7 (917) 55-11-111, +7 (495) 773-71-11<br>
                            E-mail: info@moscowbus.ru
                        </p>
                    </div>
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