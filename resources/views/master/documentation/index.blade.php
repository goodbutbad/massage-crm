@extends('master.layout')

@section('title', 'Документация')

@section('content')
<div class="documentation-container">

    <div class="doc-header">
        <div class="header-content">
            <h1 class="header-title">
                <i class="bi bi-journal-bookmark-fill"></i>
                Документация
            </h1>
            <p class="header-subtitle">Руководство по работе с системой для мастеров</p>
        </div>
    </div>

    <div class="doc-nav">
        <h3 class="nav-title">Содержание</h3>
        <ul class="nav-list">
            <li><a href="#getting-started" class="nav-link active">1. Начало работы</a></li>
            <li><a href="#appointments" class="nav-link">2. Работа с записями</a></li>
            <li><a href="#statuses" class="nav-link">3. Статусы записей</a></li>
            <li><a href="#schedule" class="nav-link">4. Расписание</a></li>
            <li><a href="#complete" class="nav-link">5. Завершение сеанса</a></li>
            <li><a href="#faq" class="nav-link">6. Частые вопросы</a></li>
        </ul>
    </div>

    <div class="doc-content">

        {{-- 1. Начало работы --}}
        <section id="getting-started" class="doc-section">
            <h2 class="section-heading">
                <span class="section-number">1</span>
                Начало работы
            </h2>

            <div class="info-block">
                <div class="info-icon"><i class="bi bi-info-circle"></i></div>
                <div class="info-text">
                    <strong>Добро пожаловать!</strong> Ваш аккаунт создаётся администратором салона.
                    После первого входа вы попадаете в кабинет мастера — здесь отображаются все ваши записи на сегодня и ближайшие дни.
                </div>
            </div>

            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3>Войдите в систему</h3>
                    <p>Используйте email и пароль, которые передал вам администратор. После входа вы автоматически попадёте в кабинет мастера.</p>
                    <div class="step-note">
                        <i class="bi bi-key"></i>
                        Смените пароль при первом входе через раздел настроек
                    </div>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3>Кабинет мастера</h3>
                    <p>На главной странице кабинета четыре списка: предстоящие записи, возможно опаздывающие, подтверждённые клиенты и просроченные записи.</p>
                    <div class="step-note">
                        <i class="bi bi-calendar-check"></i>
                        Страница обновляется при каждом действии
                    </div>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3>Расписание</h3>
                    <p>Ваше расписание настраивает администратор — рабочие дни, часы и перерыв между сеансами. На основе этого клиенты выбирают доступное время.</p>
                    <div class="step-note">
                        <i class="bi bi-clock"></i>
                        Если расписание некорректное — обратитесь к администратору
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Работа с записями --}}
        <section id="appointments" class="doc-section">
            <h2 class="section-heading">
                <span class="section-number">2</span>
                Работа с записями
            </h2>

            <p style="color: var(--text-muted); margin-bottom: 24px;">
                Клиенты бронируют время самостоятельно через сайт — вы видите все свои записи в кабинете мастера.
                Ваша задача: вовремя обновлять статус каждой записи.
            </p>

            <div class="feature-list">
                <div class="feature-item">
                    <i class="bi bi-calendar-check"></i>
                    <div>
                        <h4>Предстоящие записи</h4>
                        <p>Все записи со статусом <strong>pending</strong> (ожидает), время которых ещё не наступило.
                        Когда клиент приходит — нажмите <strong>«Подтвердить»</strong>.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="bi bi-clock-history"></i>
                    <div>
                        <h4>Возможно опаздывают</h4>
                        <p>Записи, время которых прошло от <strong>10 до 60 минут назад</strong>, но клиент ещё не подтверждён.
                        Если клиент всё же пришёл — нажмите «Подтвердить». Если нет — дождитесь пока запись перейдёт в просроченные.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="bi bi-person-check-fill"></i>
                    <div>
                        <h4>Клиент пришёл</h4>
                        <p>Записи со статусом <strong>confirmed</strong> — клиент подтверждён, процедура идёт или готова к завершению.
                        После сеанса нажмите <strong>«Завершено»</strong> и заполните данные об оплате.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="bi bi-exclamation-circle"></i>
                    <div>
                        <h4>Просроченные записи</h4>
                        <p>Записи, время которых прошло более <strong>60 минут назад</strong>.
                        Если клиент не пришёл — нажмите <strong>«Пропущено»</strong>.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 3. Статусы записей --}}
        <section id="statuses" class="doc-section">
            <h2 class="section-heading">
                <span class="section-number">3</span>
                Статусы записей
            </h2>

            <table class="instruction-table">
                <thead>
                    <tr>
                        <th>Статус</th>
                        <th>Когда присваивается</th>
                        <th>Ваше действие</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><span class="badge-pending">Ожидает</span></td>
                        <td>Клиент забронировал время через сайт</td>
                        <td>Нажать «Подтвердить» когда клиент пришёл</td>
                    </tr>
                    <tr>
                        <td><span class="badge-confirmed">Подтверждено</span></td>
                        <td>Вы нажали «Подтвердить» — клиент пришёл</td>
                        <td>Нажать «Завершено» после сеанса</td>
                    </tr>
                    <tr>
                        <td><span class="badge-completed">Завершено</span></td>
                        <td>Вы заполнили данные об оплате</td>
                        <td>Ничего — запись закрыта</td>
                    </tr>
                    <tr>
                        <td><span class="badge-missed">Пропущено</span></td>
                        <td>Вы нажали «Пропущено» для просроченной записи</td>
                        <td>Ничего — клиент не пришёл</td>
                    </tr>
                    <tr>
                        <td><span class="badge-cancelled">Отменено</span></td>
                        <td>Клиент отменил запись со своей стороны</td>
                        <td>Ничего — слот освободился автоматически</td>
                    </tr>
                </tbody>
            </table>

            <div class="warning-box">
                <i class="bi bi-exclamation-triangle"></i>
                <p><strong>Важно:</strong> не забывайте нажимать «Пропущено» для клиентов, которые не пришли —
                иначе запись будет висеть в просроченных бесконечно.</p>
            </div>
        </section>

        {{-- 4. Расписание --}}
        <section id="schedule" class="doc-section">
            <h2 class="section-heading">
                <span class="section-number">4</span>
                Расписание
            </h2>

            <div class="info-block">
                <div class="info-icon"><i class="bi bi-calendar-week"></i></div>
                <div class="info-text">
                    Расписание настраивается администратором в разделе управления мастерами.
                    Вы не можете изменить его самостоятельно — если нужно изменить рабочие часы или добавить выходной, обратитесь к администратору.
                </div>
            </div>

            <div class="feature-list">
                <div class="feature-item">
                    <i class="bi bi-clock"></i>
                    <div>
                        <h4>Рабочий блок</h4>
                        <p>Для каждого рабочего дня задаётся время начала и окончания работы. Например: с 10:00 до 20:00.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="bi bi-hourglass-split"></i>
                    <div>
                        <h4>Перерыв между сеансами</h4>
                        <p>Администратор может задать перерыв после каждого сеанса: 0, 10, 15, 20, 30, 45 или 60 минут.
                        Это время добавляется к длительности услуги при формировании слотов.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <i class="bi bi-grid-1x2"></i>
                    <div>
                        <h4>Как формируются слоты</h4>
                        <p>Система автоматически делит рабочий блок на слоты с шагом равным <em>длительность услуги + перерыв</em>.
                        Например: услуга 60 мин + перерыв 15 мин = слоты каждые 75 минут: 10:00, 11:15, 12:30...</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- 5. Завершение сеанса --}}
        <section id="complete" class="doc-section">
            <h2 class="section-heading">
                <span class="section-number">5</span>
                Завершение сеанса
            </h2>

            <p style="color: var(--text-muted); margin-bottom: 24px;">
                После окончания процедуры нажмите кнопку <strong>«Завершено»</strong> в списке «Клиент пришёл».
                Откроется форма с данными об оплате.
            </p>

            <div class="steps-grid">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h3>Сумма оплаты</h3>
                    <p>Введите сумму, которую заплатил клиент. По умолчанию подставляется цена услуги из системы.</p>
                </div>
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h3>Способ оплаты</h3>
                    <p>Выберите <strong>«Наличные»</strong> или <strong>«Перевод»</strong>. При выборе перевода нужно прикрепить скриншот подтверждения.</p>
                    <div class="step-note">
                        <i class="bi bi-image"></i>
                        Форматы: JPG, PNG, WebP до 4 МБ
                    </div>
                </div>
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h3>Заметки</h3>
                    <p>Необязательное поле — можно добавить комментарий к сеансу. Видно только в отчёте администратора.</p>
                </div>
            </div>

            <div class="tip-box">
                <div class="tip-icon"><i class="bi bi-lightbulb"></i></div>
                <div class="tip-content">
                    <strong>Совет:</strong> заполняйте данные об оплате сразу после сеанса, пока информация свежа.
                    Это помогает администратору формировать точные финансовые отчёты.
                </div>
            </div>
        </section>

        {{-- 6. Частые вопросы --}}
        <section id="faq" class="doc-section">
            <h2 class="section-heading">
                <span class="section-number">6</span>
                Частые вопросы
            </h2>

            <div class="faq-list">
                <div class="faq-item">
                    <h4>Почему клиент не отображается в предстоящих записях?</h4>
                    <p>Убедитесь что запись активна — статус должен быть <em>pending</em>. Если клиент отменил запись, она исчезает из списка автоматически.</p>
                </div>
                <div class="faq-item">
                    <h4>Клиент опоздал, но всё же пришёл — что делать?</h4>
                    <p>Найдите запись в списке «Возможно опаздывают» и нажмите «Подтвердить». После сеанса завершите как обычно.</p>
                </div>
                <div class="faq-item">
                    <h4>Как изменить своё расписание?</h4>
                    <p>Расписание настраивает только администратор. Напишите ему с указанием нужных дней и часов — он внесёт изменения в систему.</p>
                </div>
                <div class="faq-item">
                    <h4>Можно ли отменить завершённую запись?</h4>
                    <p>Нет, завершённые и пропущенные записи изменить нельзя. Если допустили ошибку — сообщите администратору, он может скорректировать данные.</p>
                </div>
                <div class="faq-item">
                    <h4>Что значит «слот» в расписании?</h4>
                    <p>Слот — это конкретное доступное время для записи. Система генерирует слоты автоматически на основе вашего рабочего блока и длительности услуги.</p>
                </div>
                <div class="faq-item">
                    <h4>Почему некоторые слоты не отображаются клиентам?</h4>
                    <p>Прошедшее время сегодняшнего дня скрывается автоматически. Клиенты могут бронировать только будущие слоты в пределах 60 дней вперёд.</p>
                </div>
            </div>
        </section>

    </div>
</div>
@endsection

@push('styles')
<style>
:root {
    --primary-green: #10B981;
    --light-green: #ECFDF5;
    --dark-green: #047857;
    --text-secondary: #6B7280;
    --surface-white: #FFFFFF;
    --surface-light: #F9FAFB;
    --border-light: #E5E7EB;
    --text-dark: #1f2937;
    --text-muted: #6b7280;
    --transition-quick: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
}

.documentation-container { max-width: 1200px; margin: 0 auto; padding: 30px 20px; }

/* Header */
.doc-header { margin-bottom: 40px; }
.header-title {
    font-size: 2rem; font-weight: 700; color: var(--text-dark);
    display: flex; align-items: center; gap: 12px; margin: 0 0 8px;
}
.header-title i {
    color: var(--primary-green); background: var(--light-green);
    padding: 12px; border-radius: 16px; font-size: 1.8rem;
}
.header-subtitle { color: var(--text-muted); font-size: .95rem; margin: 0; }

/* Nav */
.doc-nav {
    position: sticky; top: 90px; float: right;
    width: 240px; margin-left: 30px;
    background: var(--surface-white); border: 1px solid var(--border-light);
    border-radius: 16px; padding: 20px;
}
.nav-title { font-size: .95rem; font-weight: 700; color: var(--text-dark); margin: 0 0 12px; padding-bottom: 10px; border-bottom: 1px solid var(--border-light); }
.nav-list { list-style: none; padding: 0; margin: 0; }
.nav-list li { margin-bottom: 4px; }
.nav-link { color: var(--text-muted); text-decoration: none; font-size: .85rem; display: block; padding: 6px 10px; border-radius: 6px; transition: var(--transition-quick); }
.nav-link:hover, .nav-link.active { color: var(--primary-green); background: var(--light-green); }

/* Content */
.doc-content { margin-right: 270px; }
.doc-section { margin-bottom: 60px; scroll-margin-top: 100px; }

.section-heading {
    display: flex; align-items: center; gap: 14px;
    margin-bottom: 28px; padding-bottom: 14px;
    border-bottom: 2px solid var(--border-light);
    font-size: 1.6rem; font-weight: 700; color: var(--text-dark);
}
.section-number {
    width: 38px; height: 38px; background: var(--primary-green); color: #fff;
    border-radius: 10px; display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 1.1rem; flex-shrink: 0;
}

/* Info block */
.info-block {
    background: var(--light-green); border: 1px solid var(--primary-green);
    border-radius: 12px; padding: 18px 20px;
    display: flex; gap: 14px; margin-bottom: 28px;
}
.info-icon i { font-size: 1.6rem; color: var(--primary-green); }
.info-text { color: var(--text-dark); line-height: 1.6; font-size: .92rem; }

/* Steps grid */
.steps-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; margin-bottom: 28px; }
.step-card { background: var(--surface-white); border: 1px solid var(--border-light); border-radius: 14px; padding: 22px; position: relative; }
.step-number {
    position: absolute; top: -10px; left: 18px;
    width: 28px; height: 28px; background: var(--primary-green); color: #fff;
    border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: .9rem;
}
.step-card h3 { font-size: 1rem; font-weight: 700; color: var(--text-dark); margin: 10px 0 10px; }
.step-card p { color: var(--text-muted); font-size: .88rem; line-height: 1.6; margin-bottom: 14px; }
.step-note { background: var(--surface-light); border-radius: 8px; padding: 9px 12px; font-size: .82rem; display: flex; align-items: center; gap: 7px; color: var(--text-dark); }
.step-note i { color: var(--primary-green); }

/* Feature list */
.feature-list { display: flex; flex-direction: column; gap: 14px; margin-bottom: 28px; }
.feature-item { display: flex; gap: 14px; align-items: flex-start; padding: 16px; background: var(--surface-light); border-radius: 12px; }
.feature-item > i { font-size: 1.5rem; color: var(--primary-green); background: var(--light-green); padding: 10px; border-radius: 10px; flex-shrink: 0; }
.feature-item h4 { font-size: .95rem; font-weight: 700; color: var(--text-dark); margin: 0 0 5px; }
.feature-item p { color: var(--text-muted); margin: 0; font-size: .88rem; line-height: 1.6; }

/* Table */
.instruction-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; font-size: .88rem; }
.instruction-table th { text-align: left; padding: 11px 14px; background: var(--surface-light); color: var(--text-dark); font-weight: 700; border-bottom: 2px solid var(--border-light); }
.instruction-table td { padding: 11px 14px; border-bottom: 1px solid var(--border-light); color: var(--text-muted); vertical-align: middle; }
.instruction-table tbody tr:hover { background: var(--surface-light); }

.badge-pending   { background: #FEF3C7; color: #D97706; padding: 3px 10px; border-radius: 99px; font-size: .78rem; font-weight: 700; }
.badge-confirmed { background: var(--light-green); color: var(--dark-green); padding: 3px 10px; border-radius: 99px; font-size: .78rem; font-weight: 700; }
.badge-completed { background: #DBEAFE; color: #1D4ED8; padding: 3px 10px; border-radius: 99px; font-size: .78rem; font-weight: 700; }
.badge-missed    { background: #FEE2E2; color: #DC2626; padding: 3px 10px; border-radius: 99px; font-size: .78rem; font-weight: 700; }
.badge-cancelled { background: #F3F4F6; color: #6B7280; padding: 3px 10px; border-radius: 99px; font-size: .78rem; font-weight: 700; }

/* Warning */
.warning-box { background: #FEF3C7; border: 1px solid #FBBF24; border-radius: 12px; padding: 18px 20px; display: flex; gap: 14px; }
.warning-box i { font-size: 1.5rem; color: #D97706; flex-shrink: 0; }
.warning-box p { margin: 0; color: var(--text-dark); font-size: .9rem; line-height: 1.6; }

/* Tip */
.tip-box { background: var(--surface-white); border: 1px solid #FBBF24; border-radius: 12px; padding: 18px 20px; display: flex; gap: 14px; margin-top: 24px; }
.tip-icon i { font-size: 1.5rem; color: #FBBF24; }
.tip-content { color: var(--text-dark); font-size: .9rem; line-height: 1.6; }

/* FAQ */
.faq-list { display: flex; flex-direction: column; gap: 12px; }
.faq-item { background: var(--surface-white); border: 1px solid var(--border-light); border-radius: 12px; padding: 18px 20px; }
.faq-item h4 { font-size: .95rem; font-weight: 700; color: var(--text-dark); margin: 0 0 8px; display: flex; align-items: center; gap: 8px; }
.faq-item h4::before { content: "Q:"; color: var(--primary-green); font-weight: 800; }
.faq-item p { color: var(--text-muted); margin: 0; font-size: .88rem; line-height: 1.6; padding-left: 28px; }

/* Responsive */
@media (max-width: 992px) {
    .doc-nav { position: static; float: none; width: 100%; margin: 0 0 28px; }
    .doc-content { margin-right: 0; }
    .steps-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 640px) {
    .steps-grid { grid-template-columns: 1fr; }
    .section-heading { font-size: 1.3rem; }
}
</style>

@push('scripts')
<script>
// Подсветка активного пункта при скролле
const sections = document.querySelectorAll('.doc-section');
const navLinks = document.querySelectorAll('.nav-link');

const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            navLinks.forEach(l => l.classList.remove('active'));
            const active = document.querySelector(`.nav-link[href="#${entry.target.id}"]`);
            if (active) active.classList.add('active');
        }
    });
}, { rootMargin: '-20% 0px -70% 0px' });

sections.forEach(s => observer.observe(s));
</script>
@endpush