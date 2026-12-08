const cards = document.querySelectorAll('.card');
const counter = document.querySelector('#card-count');
const button = document.querySelector('#toggle-summary');
let hidden = false;

// Считаем только карточки, которые видны на странице.
counter.textContent = [...cards].filter((card) => card.getClientRects().length > 0).length;

button.addEventListener('click', () => {
    hidden = !hidden;
    document.querySelectorAll('.card .summary').forEach((text) => {
        text.hidden = hidden;
    });
    button.textContent = hidden ? 'Показать описания' : 'Свернуть описания';
});
