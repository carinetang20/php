/**
 * Expand/collapse detail panels on user request cards.
 */
(function () {
    document.querySelectorAll('.ur-card__toggle').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var card = btn.closest('.ur-card');
            if (!card) {
                return;
            }

            var panel = card.querySelector('.ur-card__details');
            if (!panel) {
                return;
            }

            var isOpen = card.classList.toggle('is-open');
            panel.hidden = !isOpen;
            btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');

            var label = btn.querySelector('.ur-card__toggle-label');
            if (label) {
                label.textContent = isOpen ? 'Hide details' : 'View details';
            }
        });
    });
})();
