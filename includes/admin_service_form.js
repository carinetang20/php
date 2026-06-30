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
            return;
        }

        const startTime = form.querySelector('#start_time');
        const endTime = form.querySelector('#end_time');
        if (startTime && endTime && endTime.value !== '' && startTime.value !== '' && endTime.value <= startTime.value) {
            event.preventDefault();
            endTime.classList.add('cc-invalid');
            let error = endTime.parentElement.querySelector('.cc-field-error');
            if (!error) {
                error = document.createElement('div');
                error.className = 'cc-field-error is-visible';
                error.setAttribute('role', 'alert');
                endTime.insertAdjacentElement('afterend', error);
            }
            error.textContent = 'End time must be after the start time.';
            error.classList.add('is-visible');
        }
    });

    const imageInput = document.getElementById('service_image');
    const imagePreview = document.getElementById('serviceImagePreviewImg');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', function () {
            const file = imageInput.files && imageInput.files[0];
            if (!file) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function (event) {
                imagePreview.src = event.target.result;
            };
            reader.readAsDataURL(file);
        });
    }
})();
