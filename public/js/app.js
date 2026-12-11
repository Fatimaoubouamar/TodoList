// ToDo List — comportements côté client (confirmation, validation, animations)
document.addEventListener('DOMContentLoaded', function () {

    var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var ANIMATION_MS = reduced ? 0 : 280;

    document.querySelectorAll('.js-delete-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (form.dataset.busy) { return; }

            if (!window.confirm('Voulez-vous vraiment supprimer cette tâche ?')) {
                return;
            }

            form.dataset.busy = '1';
            var item = form.closest('.task');
            if (item) { item.classList.add('is-leaving'); }
            setTimeout(function () { form.submit(); }, ANIMATION_MS);
        });
    });
    document.querySelectorAll('.check-form').forEach(function (form) {
        form.addEventListener('submit', function (event) {
            event.preventDefault();
            if (form.dataset.busy) { return; }

            form.dataset.busy = '1';
            var item = form.closest('.task');
            if (item) { item.classList.add('is-toggling'); }
            setTimeout(function () { form.submit(); }, ANIMATION_MS);
        });
    });

    document.querySelectorAll('form[data-validate]').forEach(function (form) {
        var input  = form.querySelector('input[name="title"]');
        var button = form.querySelector('button[type="submit"]');
        if (!input || !button) { return; }

        function refresh() {
            button.disabled = input.value.trim() === '';
        }

        input.addEventListener('input', refresh);
        refresh(); 
    });

    var flash = document.querySelector('.flash');
    if (flash) {
        setTimeout(function () {
            flash.classList.add('is-hiding');
            setTimeout(function () { flash.remove(); }, 450);
        }, 4000);
    }
});

window.addEventListener('pageshow', function (event) {
    if (!event.persisted) { return; }
    document.querySelectorAll('.is-leaving, .is-toggling').forEach(function (el) {
        el.classList.remove('is-leaving', 'is-toggling');
    });
    document.querySelectorAll('form[data-busy]').forEach(function (form) {
        delete form.dataset.busy;
    });
});
