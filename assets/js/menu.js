document.querySelectorAll('.product-card').forEach(function (card) {
    var select = card.querySelector('.product-card__select');
    var buttons = card.querySelectorAll('.product-card__sizes button');

    if (!select || buttons.length === 0) {
        return;
    }

    var base = select.dataset.base;

    function setSize(button) {
        buttons.forEach(function (b) {
            b.classList.remove('is-active');
            b.setAttribute('aria-pressed', 'false');
        });
        button.classList.add('is-active');
        button.setAttribute('aria-pressed', 'true');
        select.href = base + '&size=' + button.dataset.size;
    }

    buttons.forEach(function (button) {
        button.addEventListener('click', function () {
            setSize(button);
        });
    });

    setSize(buttons[0]);
});