(function () {
    'use strict';

    function openModal(modal) {
        if (modal) {
            modal.classList.add('is-open');
        }
    }

    function closeModal(modal) {
        if (modal) {
            modal.classList.remove('is-open');
        }
    }

    document.addEventListener('click', function (event) {
        var trigger = event.target.closest('.garan-nested-trigger');
        if (trigger) {
            var modalId = trigger.getAttribute('data-garan-modal');
            if (modalId) {
                openModal(document.getElementById(modalId));
            }
            return;
        }

        var closeButton = event.target.closest('.garan-modal-close');
        if (closeButton) {
            closeModal(closeButton.closest('.garan-modal-overlay'));
            return;
        }

        if (event.target.classList && event.target.classList.contains('garan-modal-overlay')) {
            closeModal(event.target);
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('.garan-modal-overlay.is-open').forEach(closeModal);
            return;
        }

        if ((event.key === 'Enter' || event.key === ' ') &&
            event.target.classList &&
            event.target.classList.contains('garan-nested-trigger')) {
            event.preventDefault();
            var modalId = event.target.getAttribute('data-garan-modal');
            if (modalId) {
                openModal(document.getElementById(modalId));
            }
        }
    });
}());
