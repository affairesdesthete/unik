const statusLine = document.querySelector('#api-status');
const list = document.querySelector('#api-list');
const form = document.querySelector('#add-form');
let csrf = '';

function show(text) {
    statusLine.textContent = text;
}

async function request(method = 'GET', body) {
    const options = { method, headers: {} };
    if (body) {
        options.headers = { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf };
        options.body = JSON.stringify(body);
    }
    const response = await fetch('api-events.php', options);
    const data = await response.json().catch(() => null);
    if (!response.ok || !data?.success) {
        throw new Error(data?.error || `Ошибка HTTP ${response.status}`);
    }
    return data;
}

function element(tag, text) {
    const node = document.createElement(tag);
    node.textContent = text;
    return node;
}

async function load(message = 'Записи загружены.') {
    show('Загрузка…');
    const data = await request();
    csrf = data.csrf;
    list.replaceChildren(...data.events.map((event) => {
        const card = document.createElement('article');
        const remove = element('button', 'Удалить');
        remove.type = 'button';
        remove.addEventListener('click', () => {
            if (!confirm(`Удалить «${event.title}»?`)) return;
            run(async () => {
                await request('DELETE', { id: Number(event.id) });
                await load('Запись удалена.');
            });
        });
        card.append(element('h3', event.title), element('p', `Дата проведения: ${event.event_date}`),
            element('p', event.content), remove);
        return card;
    }));
    show(data.events.length ? message : 'Список пуст.');
}

async function run(task) {
    try {
        await task();
    } catch (error) {
        show(`Не удалось выполнить: ${error.message}`);
    }
}

document.querySelector('#load').addEventListener('click', () => run(load));

form.addEventListener('submit', (submit) => {
    submit.preventDefault();
    const button = form.querySelector('button');
    button.disabled = true;
    run(async () => {
        show('Сохранение…');
        if (!csrf) await load();
        await request('POST', Object.fromEntries(new FormData(form)));
        form.reset();
        await load('Запись добавлена.');
    }).finally(() => { button.disabled = false; });
});
