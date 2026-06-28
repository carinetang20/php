(function () {
    const categoryInput = document.getElementById('categoryInput');
    if (!categoryInput) {
        return;
    }

    const categoryError = document.getElementById('categoryError');
    const chips = document.querySelectorAll('.category-chip');
    const form = categoryInput.closest('form');

    chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
            categoryInput.value = chip.dataset.category;
            categoryError.classList.remove('show');

            chips.forEach(function (item) {
                item.classList.toggle('active', item === chip);
            });
        });
    });

    form.addEventListener('submit', function (event) {
        if (categoryInput.value.trim() === '') {
            event.preventDefault();
            categoryError.classList.add('show');
        }
    });
})();
