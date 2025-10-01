# Vacation control project

## A project that helps track the number of days of employee leave, monitor remaining leave, view employee information, and create leave requests.

# Database diagram

![Vacation ERD](docks/graph.png)

## How to run

1.Clone repositiry

```bash
git clone https://git.lemon-solutions.net/project/borscht-holidayhub.git
```

2.Switch to backend directory

```bash
cd backend
```

3.Run server

```bash
php artisan serve
```

4.Install and run vite server

```bash
npm install
npm run dev
```

5.Open localhost in your browser http://127.0.0.1:8000

## Technologies

### Frontend:

- HTML5, CSS3, Tailwind, Alpine.js, JavaScript, Blade-templates

### Backend

- Laravel(v12.23.1), PHP(v8.3.16), MySQL

## Structure blade-templates(Frontend)

- SVG sprite path - public->img->icons.svg

### Blade-templates (Resources -> views)

- auth, components - Laravel Breeze authentication and registration
- documents - Для роботи із документами (documents.create - модальне вікно для завантаження документа), (modal-general-documents - модальне вікно з списком всіх загальних документів, аналогічно для modal-monthly-documents)
- emails - Шаблони для листів:

  - schedule - для відправки листа по робочим графікам:
    - updated - відправка листа працівнику про зміну в певному робочому графіку(Коли тиждень Published і значення змінились)
    - work_schedule_publish - відправка листа про опублікований графік.(Коли чекбокс в стані published)
  - vacation - Для відправки листів про відпустки
    - created - відправка листа адміну про створення працівником нової відпустки
    - updated - відправка листа працівнику про зміну статусу його відпустки

- employees - для роботи з сторінкою працівника.
  - create - шаблон де підключена форма створення працівника.
  - detail - сторінка деталей працівника(Форми редагування, відображення, відпустки і тд.)
  - employee-detail-info - Сторінка редагування/відображення полей моделі Employee. Підключена в шаблоні detail.
  - form-create - форма для створення працівника.
  - vacation-usage-modal - модальне вікно на створення відпустки.
- includes - шаблони для розмітки хедера та сайдбару
- user_page - відображення сторінки користувача (user->role !== admin)

  - profile - сторінка користувача з його інформацією та документами(Без можливості редагування)
  - user-vacations - сторінка з відпустками користувача та можливістю створювати нову відпустку.

- work_schedule.index - сторінка з графіком роботи користувачів(Використовується як і для адміна так і для відображення для користувача(без можливості запису/взаємодії)).
- app - стартовий файл, в якому підключаються всі інші.
- home - Головна сторінка для адміна

### JS (public -> js)

- city-autocomplete - працює із полем employee-> city Логіка: при заповненні користувачем поля йде перевірка чи існує запис в базі даних, якщо існує , користувач бачить випадаюче меню із цим містом, якщо ні - випадаючого меню немає і при втраті фокусу автоматично йде запис в БД
- contact-form - Працює на сторінці employee.detail при натисканні на кнопку Add contact показує випадаюче меню із можливістю додавання контакту.
- datepicker-date - датапікер для зміни стандартного поля date на більш зручний
- schedule-calendar - вся логіка календаря робочих годин.
