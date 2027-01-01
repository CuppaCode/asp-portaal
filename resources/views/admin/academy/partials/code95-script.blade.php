<script>
    // Hours only with "Code 95-module"; choosing a catalogue training fills in the rest.
    document.querySelectorAll('form').forEach(function (form) {
        var toggle = form.querySelector('[data-code95="toggle"]');
        if (!toggle) { return; }

        var name = form.querySelector('[data-code95="name"]');
        var code = form.querySelector('[data-code95="code"]');
        var hours = form.querySelector('[data-code95="hours"]');
        var dependents = form.querySelectorAll('[data-code95="hours"], [data-code95="dependent"]');

        function refresh() {
            dependents.forEach(function (input) {
                input.disabled = !toggle.checked;
                if (!toggle.checked) {
                    if (input.type === 'checkbox') { input.checked = false; } else { input.value = ''; }
                }
            });
        }

        toggle.addEventListener('change', refresh);

        if (name) name.addEventListener('input', function () {
            var option = Array.prototype.find.call(document.querySelectorAll('#academy-catalog option'), function (item) {
                return item.value === name.value;
            });
            if (!option) { return; }

            code.value = option.dataset.code;
            toggle.checked = option.dataset.code95 === '1';
            refresh();
            if (toggle.checked) { hours.value = option.dataset.hours; }
        });

        refresh();
    });
</script>
