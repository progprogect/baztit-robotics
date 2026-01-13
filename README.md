# Baztit Robotics Website

Статическая версия корпоративного сайта для Baztit Robotics - компании по промышленной робототехнике и автоматизации.

## Структура проекта

```
baztit-robotics/
├── index.html                 # Главная страница
├── pages/                     # Страницы сайта
│   ├── solutions/            # Страницы решений
│   ├── industries/           # Страницы индустрий
│   ├── case-studies/        # Кейсы
│   ├── contact.html         # Контакты
│   ├── about.html           # О компании
│   ├── technology.html      # Технологии
│   ├── resources.html       # Ресурсы
│   ├── faq.html            # FAQ
│   └── thank-you.html      # Страница благодарности
├── assets/
│   ├── css/                # Стили
│   │   ├── main.css        # Основные стили
│   │   ├── components.css   # Компоненты
│   │   ├── utilities.css   # Утилиты
│   │   └── animations.css  # Анимации
│   ├── js/                 # JavaScript
│   │   ├── main.js        # Основная логика
│   │   └── components/    # Компоненты JS
│   └── images/            # Изображения
├── components/             # HTML компоненты
│   ├── header.html
│   ├── footer.html
│   ├── hero-section.html
│   └── forms/
└── config/                 # Конфигурация
    └── site-config.js
```

## Технологии

- **HTML5** - семантическая разметка
- **CSS3** - Tailwind CSS + кастомные стили
- **JavaScript (ES6+)** - ванильный JS
- **Tailwind CSS** - через CDN для быстрой разработки

## Дизайн-система

### Цвета
- Primary: `#0a2461` (Deep Tech Blue)
- Accent: `#FF6B35` (Electric Orange)
- Secondary Accent: `#3BCEAC` (Light Blue)
- Background Dark: `#0B1019`
- Background Light: `#f6f6f8`

### Типографика
- Display Font: Montserrat (заголовки)
- Body Font: Inter (основной текст)

### Spacing System
- xs: 8px
- sm: 16px
- md: 24px
- lg: 48px
- xl: 72px
- xxl: 120px

## Компоненты

### Header
- Фиксированная навигация
- Мобильное меню
- CTA кнопка "Request Quote"

### Footer
- 4 колонки: Company, Solutions, Resources, Contact
- Социальные сети
- Копирайт

### Hero Section
- Фоновое изображение с overlay
- Заголовок и подзаголовок
- CTA кнопки
- Stats Bar (статистика)

### Forms
- Contact Form с валидацией
- Quote Request Form
- Валидация полей в реальном времени

## Страницы

### Главная (index.html)
- Hero Section
- Problems We Solve
- Our Approach
- Core Solutions
- Featured Case Study
- Industries We Serve
- Why Choose Us
- Technology Stack
- CTA Section

### Solutions
- Listing page (`pages/solutions/index.html`)
- Vision Systems (`pages/solutions/vision-systems.html`)
- Robotics Arms (шаблон)
- Control Systems (шаблон)
- Integration Services (шаблон)

### Другие страницы
- Contact (`pages/contact.html`)
- About (`pages/about.html`)
- Technology (`pages/technology.html`)
- Resources (`pages/resources.html`)
- FAQ (`pages/faq.html`)
- Thank You (`pages/thank-you.html`)

## JavaScript функциональность

### Навигация
- Мобильное меню toggle
- Smooth scroll для anchor links
- Header scroll effect

### Формы
- Валидация полей
- Обработка отправки
- Показ ошибок

### Анимации
- Scroll animations (Intersection Observer)
- Counter animations
- Hover effects

## Локальный запуск

1. Откройте `index.html` в браузере
2. Или используйте локальный сервер:
   ```bash
   # Python
   python -m http.server 8000
   
   # Node.js
   npx http-server
   ```

## Готовность к WordPress миграции

- Компоненты структурированы для переиспользования
- CSS переменные для легкой кастомизации
- Модульная структура JavaScript
- SEO мета-теги на всех страницах
- Structured data (JSON-LD)

## Следующие шаги

1. Добавить остальные страницы решений и индустрий
2. Реализовать Case Studies с фильтрами
3. Добавить интерактивные элементы (ROI Calculator, Carousel)
4. Интегрировать GSAP для продвинутых анимаций
5. Оптимизировать изображения (WebP, lazy loading)
6. Добавить больше контента
7. Миграция в WordPress

## Контакты

- Email: info@baztit.com
- Phone: +971-XXX-XXXX
- Location: Dubai, UAE

