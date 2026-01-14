# Инструкция по установке и настройке WordPress темы Baztit Robotics

## Шаг 1: Установка WordPress

1. Загрузите WordPress с официального сайта wordpress.org
2. Загрузите файлы WordPress на ваш shared хостинг через cPanel File Manager или FTP
3. Создайте базу данных MySQL через cPanel → MySQL Databases
4. Запустите установку WordPress, перейдя по адресу вашего домена
5. Следуйте инструкциям мастера установки

## Шаг 2: Базовая настройка WordPress

1. Войдите в админ-панель WordPress
2. Перейдите в Настройки → Общие:
   - Название сайта: Baztit Robotics
   - Краткое описание: Industrial Automation Solutions
   - Адрес WordPress (URL): ваш домен
   - Адрес сайта (URL): ваш домен
   - Email: ваш email
   - Язык: English
   - Часовой пояс: (UTC+4) Dubai
   - Формат даты: выберите нужный формат
3. Сохраните изменения

## Шаг 3: Настройка постоянных ссылок

1. Перейдите в Настройки → Постоянные ссылки
2. Выберите "Название записи" или создайте пользовательскую структуру:
   ```
   /%postname%/
   ```
3. Сохраните изменения

## Шаг 4: Установка темы

1. Загрузите папку `baztit-robotics-theme` в `wp-content/themes/` через FTP или cPanel File Manager
2. Перейдите в Внешний вид → Темы
3. Найдите тему "Baztit Robotics" и нажмите "Активировать"

## Шаг 5: Установка обязательных плагинов

### Rank Math SEO

1. Перейдите в Плагины → Добавить новый
2. Найдите "Rank Math SEO"
3. Нажмите "Установить", затем "Активировать"
4. Запустите мастер настройки:
   - Выберите тип сайта: Business
   - Добавьте данные организации (название, адрес, телефон, email)
   - Включите XML sitemap
   - Включите Schema markup
   - Сохраните настройки

### Contact Form 7

1. Перейдите в Плагины → Добавить новый
2. Найдите "Contact Form 7"
3. Нажмите "Установить", затем "Активировать"
4. Перейдите в Контакт → Контактные формы
5. Создайте новую форму с полями:
   ```
   [text* your-name placeholder "Full Name"]
   [email* your-email placeholder "Email Address"]
   [tel your-phone placeholder "Phone Number"]
   [text your-company placeholder "Company Name"]
   [select* your-subject "General Inquiry" "Request Quote" "Schedule Consultation" "Technical Support" "Partnership Opportunity"]
   [textarea* your-message placeholder "Message"]
   [checkbox* consent "I agree to the Privacy Policy"]
   [submit "Send Message"]
   ```
6. Скопируйте shortcode формы (например: `[contact-form-7 id="123"]`)

### WP Super Cache

1. Перейдите в Плагины → Добавить новый
2. Найдите "WP Super Cache"
3. Нажмите "Установить", затем "Активировать"
4. Перейдите в Настройки → WP Super Cache
5. Включите кэширование
6. Выберите режим: "Use mod_rewrite to serve cache files"
7. Сохраните изменения

### Smush

1. Перейдите в Плагины → Добавить новый
2. Найдите "Smush"
3. Нажмите "Установить", затем "Активировать"
4. Перейдите в Smush → Bulk Smush
5. Нажмите "Bulk Smush Now" для оптимизации существующих изображений
6. Включите автоматическую оптимизацию при загрузке

### UpdraftPlus

1. Перейдите в Плагины → Добавить новый
2. Найдите "UpdraftPlus"
3. Нажмите "Установить", затем "Активировать"
4. Перейдите в Настройки → UpdraftPlus Backups
5. Настройте расписание резервного копирования
6. Выберите место хранения (Google Drive, Dropbox, или локальное)

## Шаг 6: Настройка меню

1. Перейдите в Внешний вид → Меню
2. Создайте новое меню с названием "Primary Menu"
3. Добавьте пункты меню:
   - Solutions → `/solutions/`
   - Industries → `/industries/`
   - Technology → `/technology/`
   - Case Studies → `/case-studies/`
   - Resources → `/resources/`
   - Contact → `/contact/`
4. В разделе "Расположение меню" выберите "Primary Menu"
5. Сохраните меню

## Шаг 7: Создание страниц

### Главная страница

1. Перейдите в Страницы → Добавить новую
2. Название: Home
3. В атрибутах страницы выберите шаблон "Front Page"
4. Опубликуйте страницу
5. Перейдите в Настройки → Чтение
6. Выберите "Статическая страница" → Главная страница: Home
7. Сохраните изменения

### Страница Contact

1. Перейдите в Страницы → Добавить новую
2. Название: Contact
3. Slug: `contact`
4. Вставьте shortcode формы Contact Form 7
5. Опубликуйте страницу

### Другие страницы

Создайте страницы:
- Technology (slug: `technology`)
- Resources (slug: `resources`)
- FAQ (slug: `faq`)
- Thank You (slug: `thank-you`)

## Шаг 8: Создание кастомных постов

### Solutions

1. Перейдите в Solutions → Add New
2. Создайте посты для каждого решения:
   - Vision Systems
   - Robotics Arms
   - AMR Robots
   - Sortation
   - Shelf Monitoring
   - Inventory Control
   - Integration Services
3. Для каждого поста:
   - Заполните заголовок и контент
   - Установите featured image
   - Выберите категорию в "Solution Categories"
   - Опубликуйте

### Case Studies

1. Перейдите в Case Studies → Add New
2. Создайте кейсы:
   - McDonald's Drive-Thru Analytics
   - Tire Recycling
3. Для каждого кейса:
   - Заполните заголовок и контент
   - Установите featured image
   - Добавьте теги в "Case Study Tags"
   - Опубликуйте

### Industries

1. Перейдите в Industries → Add New
2. Создайте посты для каждой индустрии:
   - FMCG & Food
   - Pharmaceuticals
   - Logistics
   - Retail
   - Automotive
   - Rubber & Plastics
3. Для каждого поста:
   - Заполните заголовок и контент
   - Установите featured image
   - Выберите категорию в "Industry Categories"
   - Опубликуйте

## Шаг 9: Настройка SEO для каждой страницы

1. Откройте страницу/пост для редактирования
2. Прокрутите вниз до блока Rank Math SEO
3. Заполните:
   - Focus Keyword (ключевое слово)
   - SEO Title (50-60 символов)
   - Meta Description (150-160 символов)
   - Open Graph изображение
4. Сохраните изменения

## Шаг 10: Финальная проверка

1. Проверьте все страницы на корректное отображение
2. Проверьте работу форм
3. Проверьте мобильную версию
4. Проверьте скорость загрузки (используйте PageSpeed Insights)
5. Проверьте SEO метаданные (используйте Rank Math SEO анализ)

## Дополнительные настройки

### SSL сертификат

1. Установите SSL сертификат через cPanel → SSL/TLS
2. Включите принудительное перенаправление HTTP → HTTPS
3. Обновите URL сайта в Настройки → Общие

### Google Search Console

1. Зарегистрируйтесь в Google Search Console
2. Добавьте свой сайт
3. Подтвердите владение сайтом
4. Отправьте XML sitemap: `ваш-домен/sitemap_index.xml`

### Google Analytics

1. Создайте аккаунт Google Analytics
2. Получите Tracking ID
3. Установите плагин для интеграции (например, MonsterInsights)
4. Добавьте Tracking ID в настройки плагина

## Поддержка

При возникновении проблем обращайтесь к разработчику темы.

