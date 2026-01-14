# Структура ресурсов WordPress темы

## Организация файлов

### Корневая структура темы
```
baztit-robotics-theme/
├── style.css                 # Метаданные темы (обязательный файл)
├── functions.php              # Основные функции темы
├── header.php                 # Шапка сайта
├── footer.php                 # Подвал сайта
├── index.php                  # Главный шаблон
├── front-page.php             # Шаблон главной страницы
├── page.php                   # Шаблон страниц
├── single.php                 # Шаблон постов
├── archive.php                # Шаблон архивов
├── inc/                       # PHP классы
├── template-parts/            # Переиспользуемые компоненты
├── assets/                    # Все статические ресурсы
│   ├── css/                   # Стили
│   ├── js/                    # JavaScript
│   └── images/                # Изображения
└── [документация]            # README, INSTALLATION и т.д.
```

### Структура assets/

```
assets/
├── css/                       # Все CSS файлы
│   ├── main.css              # Основные стили
│   ├── components.css        # Стили компонентов
│   ├── utilities.css        # Утилитарные классы
│   └── animations.css        # Анимации
│
├── js/                       # Все JavaScript файлы
│   ├── main.js              # Основная логика
│   ├── components/          # Компоненты JS
│   │   └── navigation.js   # Навигация
│   └── lib/                 # Библиотеки (если нужны)
│
└── images/                   # Все изображения
    ├── logo.png             # Логотип компании
    ├── icon.ico             # Favicon
    ├── Icon.png             # Apple touch icon
    ├── case-studies/        # Изображения для кейсов
    ├── hero/                # Изображения для hero секций
    ├── industries/          # Изображения индустрий
    ├── products/            # Изображения продуктов
    ├── resources/            # Изображения для ресурсов
    ├── solutions/           # Изображения решений
    └── team/                # Фото команды
```

## Использование путей к ресурсам

### Правильные способы получения путей

1. **Для файлов темы:**
   ```php
   get_template_directory_uri() . '/assets/css/main.css'
   get_template_directory_uri() . '/assets/images/logo.png'
   ```

2. **Для style.css (обязательный файл темы):**
   ```php
   get_stylesheet_uri()
   ```

3. **Вспомогательные функции (из functions.php):**
   ```php
   baztit_get_asset_url( 'css/main.css' )
   baztit_get_image_url( 'logo.png' )
   ```

### Что НЕ должно быть в корне темы

- ❌ Изображения (должны быть в `assets/images/`)
- ❌ CSS файлы (должны быть в `assets/css/`)
- ❌ JS файлы (должны быть в `assets/js/`)
- ❌ Документация (можно оставить, но лучше в отдельной папке)

### Что ДОЛЖНО быть в корне темы

- ✅ `style.css` (обязательный файл с метаданными темы)
- ✅ `functions.php` (основные функции)
- ✅ `index.php` (обязательный шаблон)
- ✅ Шаблоны страниц (header.php, footer.php, page.php и т.д.)

## Проверка структуры

### ✅ Правильно организовано

1. **Все ресурсы в assets/**
   - CSS файлы: `assets/css/`
   - JS файлы: `assets/js/`
   - Изображения: `assets/images/`

2. **Логичная структура изображений**
   - Изображения организованы по категориям (case-studies, hero, industries и т.д.)
   - Логотип и иконки в корне `assets/images/`

3. **Правильное использование WordPress функций**
   - Все пути используют `get_template_directory_uri()`
   - Нет хардкода путей

4. **Нет файлов в корне темы**
   - Все ресурсы в соответствующих папках
   - Корень содержит только PHP шаблоны и обязательные файлы

## Миграция ресурсов из оригинального проекта

### Перенесено из корня проекта:
- ✅ `logo.png` → `assets/images/logo.png`
- ✅ `icon.ico` → `assets/images/icon.ico`
- ✅ `Icon.png` → `assets/images/Icon.png`

### Перенесено из assets/:
- ✅ `assets/css/*` → `assets/css/*` (все CSS файлы)
- ✅ `assets/js/*` → `assets/js/*` (все JS файлы)
- ✅ `assets/images/*` → `assets/images/*` (все изображения с сохранением структуры папок)

### Не перенесено (и не нужно):
- ❌ `assets/videos/` - видео файлы лучше хранить в медиатеке WordPress или на внешних сервисах (YouTube, Vimeo)
- ❌ `assets/fonts/` - шрифты загружаются через Google Fonts (CDN)
- ❌ `assets/icons/` - используются Material Symbols (CDN)

## Рекомендации по использованию

### Изображения

1. **Для статических изображений темы:**
   - Используйте `get_template_directory_uri() . '/assets/images/...'`
   - Или функцию `baztit_get_image_url( 'filename.png' )`

2. **Для изображений контента (загруженных через WordPress):**
   - Используйте функции WordPress: `get_the_post_thumbnail_url()`, `wp_get_attachment_image_src()`
   - Храните в медиатеке WordPress, а не в теме

### CSS и JS

1. **Всегда используйте `wp_enqueue_style()` и `wp_enqueue_script()`**
   - Это реализовано в `inc/class-assets.php`
   - Не подключайте файлы напрямую через `<link>` или `<script>`

2. **Версионирование файлов**
   - Используется константа `BAZTIT_THEME_VERSION`
   - При обновлении темы меняйте версию в `functions.php`

## Проверка целостности

После установки темы на WordPress проверьте:

1. ✅ Все CSS файлы загружаются (проверьте в DevTools → Network)
2. ✅ Все JS файлы загружаются
3. ✅ Изображения отображаются (логотип, favicon)
4. ✅ Пути к ресурсам корректные (нет 404 ошибок)
5. ✅ Структура папок сохранена

## Примечания

- Папки `hero/`, `solutions/`, `industries/` могут быть пустыми - они созданы для будущих изображений
- Видео файлы лучше хранить в медиатеке WordPress или на внешних сервисах
- Шрифты загружаются через CDN (Google Fonts, Material Symbols) - это оптимально для производительности

