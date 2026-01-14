# Baztit Robotics WordPress Theme

Кастомная тема WordPress для сайта Baztit Robotics - Industrial Automation Solutions.

## Установка

1. Загрузите папку `baztit-robotics-theme` в `wp-content/themes/` вашего WordPress сайта
2. Активируйте тему в админ-панели WordPress: Внешний вид → Темы
3. Настройте меню: Внешний вид → Меню (создайте меню и назначьте его в "Primary Menu")

## Требования

- WordPress 6.0 или выше
- PHP 8.1 или выше
- MySQL 8.0 или выше

## Рекомендуемые плагины

### Обязательные:
- **Rank Math SEO** (бесплатный) - для SEO оптимизации
- **Contact Form 7** или **WPForms Lite** - для форм обратной связи
- **WP Super Cache** - для кэширования
- **Smush** или **ShortPixel** - для оптимизации изображений
- **UpdraftPlus** - для резервного копирования

### Опциональные:
- **Classic Editor** - если нужен классический редактор вместо Gutenberg

## Настройка темы

### 1. Настройка меню

1. Перейдите в Внешний вид → Меню
2. Создайте новое меню с пунктами:
   - Solutions (ссылка на `/solutions/`)
   - Industries (ссылка на `/industries/`)
   - Technology (ссылка на `/technology/`)
   - Case Studies (ссылка на `/case-studies/`)
   - Resources (ссылка на `/resources/`)
   - Contact (ссылка на `/contact/`)
3. Назначьте меню в "Primary Menu"

### 2. Настройка Hero секции

Hero секция использует настройки темы (Customizer). Перейдите в Внешний вид → Настроить → Hero Section для настройки:
- Заголовок
- Подзаголовок
- Фоновое изображение
- Текст кнопок и ссылки

### 3. Настройка статистики

В Внешний вид → Настроить → Statistics можно настроить:
- Years Experience
- Projects Completed
- Uptime Guaranteed
- Global Support

### 4. Настройка CTA секции

В Внешний вид → Настроить → CTA Section можно настроить:
- Заголовок
- Описание
- Текст кнопок и ссылки

## Кастомные типы постов

Тема включает три кастомных типа постов:

### Solutions (`solution`)
- Slug: `/solutions/`
- Таксономия: `solution_category`
- Используется для страниц решений (Vision Systems, Robotics Arms, etc.)

### Case Studies (`case_study`)
- Slug: `/case-studies/`
- Таксономия: `case_study_tag`
- Используется для кейсов

### Industries (`industry`)
- Slug: `/industries/`
- Таксономия: `industry_category`
- Используется для страниц индустрий

## Миграция контента

### Создание страниц Solutions

1. Перейдите в Solutions → Add New
2. Заполните заголовок, контент, установите featured image
3. Выберите категорию в "Solution Categories"
4. Опубликуйте

### Создание Case Studies

1. Перейдите в Case Studies → Add New
2. Заполните заголовок, контент, установите featured image
3. Добавьте теги в "Case Study Tags"
4. Опубликуйте

### Создание Industries

1. Перейдите в Industries → Add New
2. Заполните заголовок, контент, установите featured image
3. Выберите категорию в "Industry Categories"
4. Опубликуйте

## Настройка форм

### Contact Form 7

1. Установите плагин Contact Form 7
2. Создайте форму с полями:
   - Name (text, required)
   - Email (email, required)
   - Phone (tel)
   - Company (text)
   - Subject (select, required)
   - Message (textarea, required)
   - Consent (checkbox, required)
3. Скопируйте shortcode формы
4. Вставьте shortcode на страницу Contact

### WPForms Lite

1. Установите плагин WPForms Lite
2. Создайте форму через визуальный редактор
3. Добавьте те же поля, что указаны выше
4. Вставьте shortcode на страницу Contact

## SEO настройка

### Rank Math SEO

1. Установите и активируйте Rank Math SEO
2. Запустите мастер настройки:
   - Выберите тип сайта: Business
   - Добавьте данные организации
   - Настройте XML sitemap
   - Включите Schema markup
3. Для каждой страницы:
   - Заполните Focus Keyword
   - Напишите SEO Title (50-60 символов)
   - Напишите Meta Description (150-160 символов)
   - Добавьте Open Graph изображение

### Schema Markup

Тема автоматически добавляет Schema.org разметку:
- Organization (на главной странице)
- WebSite (на главной странице)
- Service (на страницах Solutions)
- Article (на Case Studies)
- BreadcrumbList (на всех страницах)

## Оптимизация производительности

### Кэширование

1. Установите WP Super Cache
2. Включите кэширование страниц
3. Настройте preload для важных страниц

### Оптимизация изображений

1. Установите Smush или ShortPixel
2. Настройте автоматическую оптимизацию при загрузке
3. Включите конвертацию в WebP

### Минификация

Используйте плагин Autoptimize для минификации CSS/JS:
1. Установите Autoptimize
2. Включите минификацию CSS и JS
3. Включите агрегацию файлов

## Структура файлов

```
baztit-robotics-theme/
├── style.css                 # Метаданные темы
├── functions.php             # Основные функции темы
├── header.php                # Шапка сайта
├── footer.php                # Подвал сайта
├── index.php                 # Главный шаблон
├── front-page.php            # Шаблон главной страницы
├── page.php                  # Шаблон страниц
├── single.php                # Шаблон постов
├── archive.php               # Шаблон архивов
├── assets/                   # Статические файлы
│   ├── css/                  # Стили
│   ├── js/                   # JavaScript
│   └── images/               # Изображения
├── inc/                      # Вспомогательные классы
│   ├── class-theme-setup.php
│   ├── class-assets.php
│   ├── class-menus.php
│   ├── class-post-types.php
│   └── class-seo.php
└── template-parts/            # Переиспользуемые части
    ├── hero-section.php
    ├── cta-section.php
    └── content.php
```

## Поддержка

Для вопросов и поддержки обращайтесь к разработчику темы.

## Лицензия

Proprietary - Все права защищены © 2026 Baztit Robotics

