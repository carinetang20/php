(function () {
    'use strict';

    var VARIANTS = {
        primary: { icon: 'bi-question-circle-fill', defaultTitle: 'Please confirm' },
        success: { icon: 'bi-check-circle-fill', defaultTitle: 'Success' },
        warning: { icon: 'bi-exclamation-triangle-fill', defaultTitle: 'Are you sure?' },
        danger: { icon: 'bi-trash-fill', defaultTitle: 'Confirm deletion' }
    };

    var overlay = null;
    var resolveFn = null;
    var alertModeActive = false;

    function ensureDialog() {
        if (overlay) {
            return overlay;
        }

        overlay = document.createElement('div');
        overlay.className = 'cc-confirm-overlay';
        overlay.setAttribute('role', 'presentation');
        overlay.innerHTML =
            '<div class="cc-confirm-dialog" role="alertdialog" aria-modal="true" aria-labelledby="ccConfirmTitle" aria-describedby="ccConfirmMessage">' +
                '<div class="cc-confirm-icon is-primary" id="ccConfirmIcon"><i class="bi bi-question-circle-fill"></i></div>' +
                '<h2 class="cc-confirm-title" id="ccConfirmTitle">Please confirm</h2>' +
                '<p class="cc-confirm-message" id="ccConfirmMessage"></p>' +
                '<div class="cc-confirm-actions">' +
                    '<button type="button" class="cc-confirm-btn cc-confirm-btn-cancel" id="ccConfirmCancel">Cancel</button>' +
                    '<button type="button" class="cc-confirm-btn cc-confirm-btn-confirm is-primary" id="ccConfirmOk">Confirm</button>' +
                '</div>' +
            '</div>';

        document.body.appendChild(overlay);

        overlay.addEventListener('click', function (event) {
            if (event.target === overlay) {
                closeDialog(alertModeActive);
            }
        });

        overlay.querySelector('#ccConfirmCancel').addEventListener('click', function () {
            closeDialog(false);
        });

        overlay.querySelector('#ccConfirmOk').addEventListener('click', function () {
            closeDialog(true);
        });

        document.addEventListener('keydown', function (event) {
            if (!overlay.classList.contains('is-open')) {
                return;
            }

            if (event.key === 'Escape') {
                event.preventDefault();
                closeDialog(alertModeActive);
            }

            if (event.key === 'Enter') {
                event.preventDefault();
                closeDialog(true);
            }
        });

        return overlay;
    }

    function closeDialog(result) {
        if (!overlay || !resolveFn) {
            return;
        }

        overlay.classList.remove('is-open');
        document.body.style.overflow = '';
        alertModeActive = false;

        var finish = resolveFn;
        resolveFn = null;
        finish(result);
    }

    function readDataset(el) {
        return {
            message: el.getAttribute('data-cc-confirm') || 'Are you sure?',
            title: el.getAttribute('data-cc-confirm-title') || '',
            variant: el.getAttribute('data-cc-confirm-variant') || 'primary',
            confirmText: el.getAttribute('data-cc-confirm-btn') || 'Confirm',
            cancelText: el.getAttribute('data-cc-cancel-btn') || 'Cancel'
        };
    }

    function showDialog(message, options) {
        options = options || {};
        var isAlert = options.alertMode === true;
        var variantKey = options.variant || (isAlert ? 'success' : 'primary');
        var variant = VARIANTS[variantKey] ? variantKey : 'primary';
        var meta = VARIANTS[variant];
        var dialog = ensureDialog();
        var iconWrap = dialog.querySelector('#ccConfirmIcon');
        var titleEl = dialog.querySelector('#ccConfirmTitle');
        var messageEl = dialog.querySelector('#ccConfirmMessage');
        var okBtn = dialog.querySelector('#ccConfirmOk');
        var cancelBtn = dialog.querySelector('#ccConfirmCancel');
        var actionsEl = dialog.querySelector('.cc-confirm-actions');

        iconWrap.className = 'cc-confirm-icon is-' + variant + (isAlert ? ' cc-confirm-icon-pop' : '');
        iconWrap.innerHTML = '<i class="bi ' + (options.icon || meta.icon) + '"></i>';
        titleEl.textContent = options.title || meta.defaultTitle;
        messageEl.textContent = message || 'Are you sure?';
        okBtn.textContent = options.confirmText || (isAlert ? 'OK' : 'Confirm');
        cancelBtn.textContent = options.cancelText || 'Cancel';
        okBtn.className = 'cc-confirm-btn cc-confirm-btn-confirm is-' + variant;

        alertModeActive = isAlert;

        if (isAlert) {
            cancelBtn.style.display = 'none';
            actionsEl.classList.add('is-single');
            dialog.classList.add('is-alert');
        } else {
            cancelBtn.style.display = '';
            actionsEl.classList.remove('is-single');
            dialog.classList.remove('is-alert');
        }

        dialog.classList.add('is-open');
        document.body.style.overflow = 'hidden';
        okBtn.focus();

        return new Promise(function (resolve) {
            resolveFn = function (result) {
                if (isAlert && options.redirect && result) {
                    window.location.href = options.redirect;
                    return;
                }

                resolve(result);
            };
        });
    }

    window.ccConfirm = function (message, options) {
        return showDialog(message, options || {});
    };

    window.ccAlert = function (message, options) {
        options = options || {};
        options.alertMode = true;

        return showDialog(message, options);
    };

    document.addEventListener('submit', function (event) {
        var form = event.target;

        if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-cc-confirm') || form.dataset.ccConfirmed === '1') {
            return;
        }

        if (event.defaultPrevented) {
            return;
        }

        if (form.hasAttribute('data-cc-validate') && typeof window.ccValidateForm === 'function') {
            if (!window.ccValidateForm(form)) {
                event.preventDefault();
                event.stopPropagation();
                return;
            }
        }

        event.preventDefault();
        event.stopPropagation();

        var config = readDataset(form);

        window.ccConfirm(config.message, {
            title: config.title,
            variant: config.variant,
            confirmText: config.confirmText,
            cancelText: config.cancelText
        }).then(function (confirmed) {
            if (!confirmed) {
                return;
            }

            form.dataset.ccConfirmed = '1';
            form.submit();
        });
    });

    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('[data-cc-confirm]');

        if (!trigger || trigger.tagName === 'FORM') {
            return;
        }

        event.preventDefault();
        var config = readDataset(trigger);

        window.ccConfirm(config.message, {
            title: config.title,
            variant: config.variant,
            confirmText: config.confirmText,
            cancelText: config.cancelText
        }).then(function (confirmed) {
            if (!confirmed) {
                return;
            }

            if (trigger.tagName === 'A' && trigger.href) {
                window.location.href = trigger.href;
                return;
            }

            if (trigger.form) {
                trigger.form.dataset.ccConfirmed = '1';
                trigger.form.submit();
            }
        });
    });
})();
