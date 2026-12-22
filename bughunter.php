<?php

declare(strict_types=1);

/**
 * ПЗ №13 — анализ предметной области и проектирование ИС BugHunter.
 *
 * Страница с тремя этапами практической работы:
 *   01 — спецификация требований (FR и NFR);
 *   02 — матрица ролей CRUD;
 *   03 — логическая ER-диаграмма пяти сущностей.
 */

require_once __DIR__ . '/functions.php';

require_login();

$pageTitle = 'BugHunter — проектирование ИС';
$activeNav = 'bughunter';

require __DIR__ . '/partials/header.php';
?>
<header class="page-head">
    <span class="eyebrow">ПЗ №13 · Анализ предметной области</span>
    <h1>BugHunter — проектирование ИС</h1>
    <p>Учебный модуль по моделированию процессов учёта дефектов и проектированию
        реляционной базы данных: спецификация требований, матрица ролей CRUD и
        логическая ER-диаграмма пяти сущностей.</p>
</header>

<div class="tiles">
    <div class="tile">
        <span class="tile__label">Функциональные требования</span>
        <span class="tile__value">7 FR</span>
    </div>
    <div class="tile">
        <span class="tile__label">Нефункциональные требования</span>
        <span class="tile__value">6 NFR</span>
    </div>
    <div class="tile">
        <span class="tile__label">Роли / сущности БД</span>
        <span class="tile__value">4 / 5</span>
    </div>
</div>

<nav class="section-nav" aria-label="Этапы практической работы">
    <a href="#requirements">01 · Спецификация требований</a>
    <a href="#roles">02 · Матрица ролей</a>
    <a href="#er">03 · ER-диаграмма</a>
</nav>

<!-- ===================== Этап 01 ===================== -->
<section class="panel pz-section" id="requirements">
    <div class="pz-section__head">
        <span class="pz-stage" aria-hidden="true">01</span>
        <div>
            <h2 class="pz-section__title">Спецификация требований</h2>
            <p class="pz-section__lead">Перечень функциональных (FR) и нефункциональных (NFR)
                требований к модулю BugHunter.</p>
        </div>
    </div>

    <h3 class="pz-subtitle">Функциональные требования (FR)</h3>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th>ID</th>
                <th>Требование</th>
                <th>Содержание</th>
                <th>Приоритет</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td><span class="req-id">FR-01</span></td>
                <td><strong>Аутентификация и роли</strong></td>
                <td>Вход пользователей по email и паролю; пароли хранятся только в виде хеша;
                    сессия защищена; права разграничиваются по четырём ролям: заказчик,
                    тестировщик, разработчик, администратор.</td>
                <td><span class="prio prio--must">Must</span></td>
            </tr>
            <tr>
                <td><span class="req-id">FR-02</span></td>
                <td><strong>Регистрация дефектов</strong></td>
                <td>Создание карточки ошибки: проект, заголовок, описание, шаги воспроизведения,
                    фактический и ожидаемый результат, важность (severity), приоритет (priority),
                    прикрепление файлов. Карточке присваивается номер вида <code>BH-104</code>.</td>
                <td><span class="prio prio--must">Must</span></td>
            </tr>
            <tr>
                <td><span class="req-id">FR-03</span></td>
                <td><strong>Маршрутизация и статусы</strong></td>
                <td>Назначение исполнителя и смена статусов жизненного цикла:
                    <code>New → Assigned → In Progress → Fixed → Closed</code>;
                    из <code>Fixed</code> возможен возврат в <code>Reopened</code>.
                    При смене статуса участники получают автоматическое уведомление.</td>
                <td><span class="prio prio--must">Must</span></td>
            </tr>
            <tr>
                <td><span class="req-id">FR-04</span></td>
                <td><strong>Поиск и фильтрация</strong></td>
                <td>Отбор тикетов по проекту, приоритету, статусу и исполнителю; поиск по номеру
                    и заголовку; сортировка по дате создания и приоритету.</td>
                <td><span class="prio prio--must">Must</span></td>
            </tr>
            <tr>
                <td><span class="req-id">FR-05</span></td>
                <td><strong>Журнал аудита</strong></td>
                <td>Автоматическая запись каждого изменения полей карточки в <code>BugHistory</code>:
                    поле, старое значение, новое значение, кто и когда изменил. Записи журнала
                    доступны только для чтения.</td>
                <td><span class="prio prio--must">Must</span></td>
            </tr>
            <tr>
                <td><span class="req-id">FR-06</span></td>
                <td><strong>Комментарии</strong></td>
                <td>Обсуждение хода исправления в карточке дефекта: добавление и просмотр
                    комментариев с привязкой к автору и времени создания.</td>
                <td><span class="prio prio--should">Should</span></td>
            </tr>
            <tr>
                <td><span class="req-id">FR-07</span></td>
                <td><strong>Управление проектами и пользователями</strong></td>
                <td>Администратор создаёт проекты, назначает руководителя проекта, управляет
                    учётными записями и ролями доступа пользователей.</td>
                <td><span class="prio prio--must">Must</span></td>
            </tr>
            </tbody>
        </table>
    </div>

    <h3 class="pz-subtitle">Нефункциональные требования (NFR)</h3>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th>Категория</th>
                <th>Метрика качества</th>
                <th>Целевое значение</th>
                <th>Пояснение</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td><strong>Производительность</strong></td>
                <td>Время отклика при поиске тикетов</td>
                <td><code>≤ 300 мс</code></td>
                <td>95-й перцентиль при типовой нагрузке; индексы по <code>project_id</code>,
                    <code>status</code>, <code>priority</code>, <code>assignee_id</code>.</td>
            </tr>
            <tr>
                <td><strong>Надёжность</strong></td>
                <td>Коэффициент доступности сервиса</td>
                <td><code>99,5 %</code></td>
                <td>Плановые работы — вне окна доступности; контроль ошибок и автоматический
                    перезапуск сервисов.</td>
            </tr>
            <tr>
                <td><strong>Безопасность</strong></td>
                <td>Хранение паролей и сессий</td>
                <td><code>Хеш + HTTPS</code></td>
                <td>Argon2id/bcrypt для паролей; передача данных только по HTTPS; cookie
                    <code>HttpOnly</code>, <code>Secure</code>, <code>SameSite</code>; CSRF-защита форм.</td>
            </tr>
            <tr>
                <td><strong>Сохранность данных</strong></td>
                <td>Резервное копирование БД BugHunter</td>
                <td><code>Раз в 24 часа</code></td>
                <td>Ежедневный бэкап с проверкой восстановления; хранение копий вне основного
                    сервера (RPO ≤ 24 ч).</td>
            </tr>
            <tr>
                <td><strong>Удобство использования</strong></td>
                <td>Адаптивный интерфейс</td>
                <td><code>≤ 3 кликов</code> до основного действия</td>
                <td>Создание дефекта, смена статуса и поиск доступны с телефона и десктопа;
                    единая навигация и понятные сообщения об ошибках.</td>
            </tr>
            <tr>
                <td><strong>Сопровождаемость</strong></td>
                <td>Структура кода и журналирование</td>
                <td><code>MVC + логи</code></td>
                <td>Разделение слоёв Model / View / Controller, миграции схемы БД, логирование
                    ошибок и действий пользователей.</td>
            </tr>
            </tbody>
        </table>
    </div>
</section>

<!-- ===================== Этап 02 ===================== -->
<section class="panel pz-section" id="roles">
    <div class="pz-section__head">
        <span class="pz-stage" aria-hidden="true">02</span>
        <div>
            <h2 class="pz-section__title">Матрица ролей CRUD</h2>
            <p class="pz-section__lead">Права на создание, чтение, изменение и удаление объектов
                для четырёх ролей системы.</p>
        </div>
    </div>

    <div class="role-cards">
        <div class="role-card">
            <strong>Заказчик</strong>
            <span>Определяет приоритеты дефектов и принимает релиз.</span>
        </div>
        <div class="role-card">
            <strong>Тестировщик</strong>
            <span>Регистрирует дефекты и проверяет исправления.</span>
        </div>
        <div class="role-card">
            <strong>Разработчик</strong>
            <span>Анализирует причину и устраняет ошибку.</span>
        </div>
        <div class="role-card">
            <strong>Администратор</strong>
            <span>Управляет проектами и правами доступа.</span>
        </div>
    </div>

    <div class="table-wrap">
        <table class="data-table matrix">
            <thead>
            <tr>
                <th>Сущность</th>
                <th>Заказчик</th>
                <th>Тестировщик</th>
                <th>Разработчик</th>
                <th>Администратор</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td><strong>Проекты</strong> <code>Projects</code></td>
                <td><span class="perm perm--r">R</span></td>
                <td><span class="perm perm--r">R</span></td>
                <td><span class="perm perm--r">R</span></td>
                <td>
                    <span class="perm perm--c">C</span>
                    <span class="perm perm--r">R</span>
                    <span class="perm perm--u">U</span>
                    <span class="perm perm--d">D</span>
                </td>
            </tr>
            <tr>
                <td><strong>Дефекты</strong> <code>Bugs</code></td>
                <td>
                    <span class="perm perm--r">R</span>
                    <span class="perm perm--u">U*</span>
                </td>
                <td>
                    <span class="perm perm--c">C</span>
                    <span class="perm perm--r">R</span>
                    <span class="perm perm--u">U*</span>
                </td>
                <td>
                    <span class="perm perm--r">R</span>
                    <span class="perm perm--u">U*</span>
                </td>
                <td>
                    <span class="perm perm--c">C</span>
                    <span class="perm perm--r">R</span>
                    <span class="perm perm--u">U</span>
                    <span class="perm perm--d">D</span>
                </td>
            </tr>
            <tr>
                <td><strong>Комментарии</strong> <code>Comments</code></td>
                <td>
                    <span class="perm perm--c">C</span>
                    <span class="perm perm--r">R</span>
                </td>
                <td>
                    <span class="perm perm--c">C</span>
                    <span class="perm perm--r">R</span>
                </td>
                <td>
                    <span class="perm perm--c">C</span>
                    <span class="perm perm--r">R</span>
                </td>
                <td>
                    <span class="perm perm--c">C</span>
                    <span class="perm perm--r">R</span>
                    <span class="perm perm--u">U</span>
                    <span class="perm perm--d">D</span>
                </td>
            </tr>
            <tr>
                <td><strong>Пользователи</strong> <code>Users</code></td>
                <td><span class="perm perm--none">—</span></td>
                <td><span class="perm perm--r">R</span></td>
                <td><span class="perm perm--r">R</span></td>
                <td>
                    <span class="perm perm--c">C</span>
                    <span class="perm perm--r">R</span>
                    <span class="perm perm--u">U</span>
                    <span class="perm perm--d">D</span>
                </td>
            </tr>
            <tr>
                <td><strong>Журнал аудита</strong> <code>BugHistory</code></td>
                <td><span class="perm perm--r">R</span></td>
                <td><span class="perm perm--r">R</span></td>
                <td><span class="perm perm--r">R</span></td>
                <td><span class="perm perm--r">R</span></td>
            </tr>
            </tbody>
        </table>
    </div>

    <ul class="legend" aria-label="Обозначения матрицы">
        <li><span class="perm perm--c">C</span> Create — создание</li>
        <li><span class="perm perm--r">R</span> Read — чтение</li>
        <li><span class="perm perm--u">U</span> Update — изменение</li>
        <li><span class="perm perm--d">D</span> Delete — удаление</li>
        <li><span class="perm perm--none">—</span> операция недоступна</li>
        <li><span class="perm perm--u">U*</span> изменение с ограничениями</li>
    </ul>

    <ol class="notes">
        <li><strong>Заказчик:</strong> <code>U*</code> только для поля <code>priority</code>
            и подтверждения релиза; создание и удаление дефектов не выполняет.</li>
        <li><strong>Тестировщик:</strong> <code>C</code> — регистрация дефекта; <code>U*</code> —
            редактирование собственного дефекта в статусе <code>New</code> и верификация
            исправления: <code>Fixed → Closed</code> или <code>Fixed → Reopened</code>.</li>
        <li><strong>Разработчик:</strong> <code>U*</code> — только назначенные на него дефекты;
            доступные переходы <code>Assigned → In Progress → Fixed</code>.</li>
        <li><strong>Администратор:</strong> полный CRUD для проектов, дефектов, комментариев
            и пользователей. Удаление дефекта доступно только администратору, связанные
            комментарии и записи истории удаляются каскадно.</li>
        <li><strong>Журнал аудита:</strong> записи создаёт система автоматически при каждом
            изменении полей карточки; для всех ролей доступно только чтение
            (<code>UPDATE</code> и <code>DELETE</code> запрещены).</li>
        <li>Остальные роли видят объекты только тех проектов, в которых участвуют; полный
            обзор всех проектов имеет администратор.</li>
    </ol>
</section>

<!-- ===================== Этап 03 ===================== -->
<section class="panel pz-section" id="er">
    <div class="pz-section__head">
        <span class="pz-stage" aria-hidden="true">03</span>
        <div>
            <h2 class="pz-section__title">Логическая ER-диаграмма</h2>
            <p class="pz-section__lead">Схема пяти сущностей BugHunter с первичными (PK) и
                внешними (FK) ключами и связями 1:M.</p>
        </div>
    </div>

    <figure class="er-figure">
        <a class="er-figure__open" href="assets/bughunter-er.svg" target="_blank" rel="noopener"
           title="Открыть ER-диаграмму в полном размере">
            <img src="assets/bughunter-er.svg"
                 width="1200" height="900"
                 alt="Логическая ER-диаграмма BugHunter: сущности Users, Projects, Bugs, Comments, BugHistory, ключи PK/FK и связи 1:M">
        </a>
        <figcaption>
            Рисунок 1 — Логическая ER-диаграмма ИС BugHunter.
            <span class="er-legend-key">PK</span> — первичный ключ,
            <span class="er-legend-key er-legend-key--fk">FK</span> — внешний ключ,
            <strong>1</strong> — родительская сторона связи, <strong>M</strong> — дочерняя.
            Полный список атрибутов приведён в таблице ниже.
            <a class="er-figure__full" href="assets/bughunter-er.svg" target="_blank" rel="noopener">Открыть в полном размере ↗</a>
        </figcaption>
    </figure>

    <h3 class="pz-subtitle">Сущности и атрибуты</h3>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th>Сущность</th>
                <th>Атрибут</th>
                <th>Тип / ограничение</th>
                <th>Ключ и назначение</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td rowspan="6"><strong>Users</strong><br><span class="muted">Пользователи</span></td>
                <td><code>user_id</code></td>
                <td>INTEGER, AUTOINCREMENT</td>
                <td><span class="key key--pk">PK</span> идентификатор пользователя</td>
            </tr>
            <tr>
                <td><code>full_name</code></td>
                <td>VARCHAR(150) NOT NULL</td>
                <td>ФИО или имя пользователя</td>
            </tr>
            <tr>
                <td><code>email</code></td>
                <td>VARCHAR(150) NOT NULL UNIQUE</td>
                <td>логин для входа</td>
            </tr>
            <tr>
                <td><code>password_hash</code></td>
                <td>VARCHAR(255) NOT NULL</td>
                <td>хеш пароля (Argon2id/bcrypt)</td>
            </tr>
            <tr>
                <td><code>role</code></td>
                <td>VARCHAR(20) NOT NULL, CHECK</td>
                <td>роль: customer, tester, developer, admin</td>
            </tr>
            <tr>
                <td><code>created_at</code></td>
                <td>TIMESTAMP NOT NULL</td>
                <td>дата регистрации</td>
            </tr>

            <tr>
                <td rowspan="5"><strong>Projects</strong><br><span class="muted">Проекты</span></td>
                <td><code>project_id</code></td>
                <td>INTEGER, AUTOINCREMENT</td>
                <td><span class="key key--pk">PK</span> идентификатор проекта</td>
            </tr>
            <tr>
                <td><code>code</code></td>
                <td>VARCHAR(20) NOT NULL UNIQUE</td>
                <td>короткий код проекта</td>
            </tr>
            <tr>
                <td><code>project_name</code></td>
                <td>VARCHAR(200) NOT NULL</td>
                <td>название проекта</td>
            </tr>
            <tr>
                <td><code>lead_id</code></td>
                <td>INTEGER NULL</td>
                <td><span class="key key--fk">FK → Users(user_id)</span> руководитель проекта</td>
            </tr>
            <tr>
                <td><code>created_at</code></td>
                <td>TIMESTAMP NOT NULL</td>
                <td>дата создания проекта</td>
            </tr>

            <tr>
                <td rowspan="12"><strong>Bugs</strong><br><span class="muted">Дефекты</span></td>
                <td><code>bug_id</code></td>
                <td>INTEGER, AUTOINCREMENT</td>
                <td><span class="key key--pk">PK</span> идентификатор дефекта</td>
            </tr>
            <tr>
                <td><code>project_id</code></td>
                <td>INTEGER NOT NULL</td>
                <td><span class="key key--fk">FK → Projects(project_id)</span> проект</td>
            </tr>
            <tr>
                <td><code>author_id</code></td>
                <td>INTEGER NOT NULL</td>
                <td><span class="key key--fk">FK → Users(user_id)</span> автор дефекта</td>
            </tr>
            <tr>
                <td><code>assignee_id</code></td>
                <td>INTEGER NULL</td>
                <td><span class="key key--fk">FK → Users(user_id)</span> исполнитель</td>
            </tr>
            <tr>
                <td><code>title</code></td>
                <td>VARCHAR(200) NOT NULL</td>
                <td>краткое описание ошибки</td>
            </tr>
            <tr>
                <td><code>description</code></td>
                <td>TEXT NOT NULL</td>
                <td>подробное описание</td>
            </tr>
            <tr>
                <td><code>steps_to_reproduce</code></td>
                <td>TEXT NOT NULL</td>
                <td>шаги воспроизведения</td>
            </tr>
            <tr>
                <td><code>expected_result</code>, <code>actual_result</code></td>
                <td>TEXT NULL</td>
                <td>ожидаемый и фактический результат</td>
            </tr>
            <tr>
                <td><code>attachments</code></td>
                <td>TEXT NULL (JSON)</td>
                <td>метаданные вложенных файлов</td>
            </tr>
            <tr>
                <td><code>severity</code>, <code>priority</code></td>
                <td>VARCHAR(20) NOT NULL, CHECK</td>
                <td>важность и приоритет: Low / Medium / High / Critical</td>
            </tr>
            <tr>
                <td><code>status</code></td>
                <td>VARCHAR(20) NOT NULL, CHECK</td>
                <td>New, Assigned, In Progress, Fixed, Closed, Reopened</td>
            </tr>
            <tr>
                <td><code>created_at</code>, <code>updated_at</code></td>
                <td>TIMESTAMP NOT NULL</td>
                <td>дата создания и последнего изменения</td>
            </tr>

            <tr>
                <td rowspan="5"><strong>Comments</strong><br><span class="muted">Комментарии</span></td>
                <td><code>comment_id</code></td>
                <td>INTEGER, AUTOINCREMENT</td>
                <td><span class="key key--pk">PK</span> идентификатор комментария</td>
            </tr>
            <tr>
                <td><code>bug_id</code></td>
                <td>INTEGER NOT NULL, ON DELETE CASCADE</td>
                <td><span class="key key--fk">FK → Bugs(bug_id)</span> дефект</td>
            </tr>
            <tr>
                <td><code>user_id</code></td>
                <td>INTEGER NOT NULL</td>
                <td><span class="key key--fk">FK → Users(user_id)</span> автор комментария</td>
            </tr>
            <tr>
                <td><code>body</code></td>
                <td>TEXT NOT NULL</td>
                <td>текст комментария</td>
            </tr>
            <tr>
                <td><code>created_at</code></td>
                <td>TIMESTAMP NOT NULL</td>
                <td>дата и время публикации</td>
            </tr>

            <tr>
                <td rowspan="7"><strong>BugHistory</strong><br><span class="muted">Журнал аудита</span></td>
                <td><code>history_id</code></td>
                <td>INTEGER, AUTOINCREMENT</td>
                <td><span class="key key--pk">PK</span> идентификатор записи</td>
            </tr>
            <tr>
                <td><code>bug_id</code></td>
                <td>INTEGER NOT NULL, ON DELETE CASCADE</td>
                <td><span class="key key--fk">FK → Bugs(bug_id)</span> изменённый дефект</td>
            </tr>
            <tr>
                <td><code>changed_by</code></td>
                <td>INTEGER NOT NULL</td>
                <td><span class="key key--fk">FK → Users(user_id)</span> кто изменил</td>
            </tr>
            <tr>
                <td><code>field</code></td>
                <td>VARCHAR(50) NOT NULL</td>
                <td>имя изменённого поля</td>
            </tr>
            <tr>
                <td><code>old_val</code></td>
                <td>TEXT NULL</td>
                <td>старое значение</td>
            </tr>
            <tr>
                <td><code>new_val</code></td>
                <td>TEXT NULL</td>
                <td>новое значение</td>
            </tr>
            <tr>
                <td><code>changed_at</code></td>
                <td>TIMESTAMP NOT NULL</td>
                <td>дата и время изменения</td>
            </tr>
            </tbody>
        </table>
    </div>

    <h3 class="pz-subtitle">Связи 1:M</h3>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
            <tr>
                <th>№</th>
                <th>Родительская сущность (1)</th>
                <th>Дочерняя сущность (M)</th>
                <th>Внешний ключ</th>
                <th>Смысл связи</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td>1</td>
                <td><code>Users</code></td>
                <td><code>Projects</code></td>
                <td><code>lead_id</code></td>
                <td>пользователь руководит проектами</td>
            </tr>
            <tr>
                <td>2</td>
                <td><code>Users</code></td>
                <td><code>Bugs</code></td>
                <td><code>author_id</code></td>
                <td>пользователь — автор дефекта</td>
            </tr>
            <tr>
                <td>3</td>
                <td><code>Users</code></td>
                <td><code>Bugs</code></td>
                <td><code>assignee_id</code></td>
                <td>пользователь — исполнитель дефекта</td>
            </tr>
            <tr>
                <td>4</td>
                <td><code>Users</code></td>
                <td><code>Comments</code></td>
                <td><code>user_id</code></td>
                <td>пользователь — автор комментария</td>
            </tr>
            <tr>
                <td>5</td>
                <td><code>Users</code></td>
                <td><code>BugHistory</code></td>
                <td><code>changed_by</code></td>
                <td>пользователь, изменивший карточку</td>
            </tr>
            <tr>
                <td>6</td>
                <td><code>Projects</code></td>
                <td><code>Bugs</code></td>
                <td><code>project_id</code></td>
                <td>проект содержит дефекты</td>
            </tr>
            <tr>
                <td>7</td>
                <td><code>Bugs</code></td>
                <td><code>Comments</code></td>
                <td><code>bug_id</code></td>
                <td>дефект содержит комментарии</td>
            </tr>
            <tr>
                <td>8</td>
                <td><code>Bugs</code></td>
                <td><code>BugHistory</code></td>
                <td><code>bug_id</code></td>
                <td>дефект имеет историю изменений</td>
            </tr>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/partials/footer.php'; ?>
