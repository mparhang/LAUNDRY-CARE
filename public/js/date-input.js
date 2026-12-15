document.querySelectorAll('form').forEach((form) => {
    const dateFields = form.querySelectorAll('[data-date-display]');
    if (dateFields.length === 0) {
        return;
    }

    dateFields.forEach((field) => {
        field.addEventListener('input', () => field.setCustomValidity(''));
    });

    form.querySelectorAll('[data-date-picker]').forEach((picker) => {
        picker.addEventListener('change', () => {
            const field = Array.from(dateFields)
                .find((input) => input.dataset.dateDisplay === picker.dataset.datePicker);
            if (!field) {
                throw new Error(`Missing visible date field for "${picker.dataset.datePicker}".`);
            }

            if (!picker.value) {
                return;
            }

            const [year, month, day] = picker.value.split('-');
            field.value = `${day}/${month}/${year}`;
            field.setCustomValidity('');
        });
    });

    form.addEventListener('submit', (event) => {
        for (const field of dateFields) {
            const match = field.value.trim().match(/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/);
            if (!match) {
                field.setCustomValidity('Masukkan tanggal dengan format dd/mm/yyyy.');
                field.reportValidity();
                event.preventDefault();
                return;
            }

            const day = Number(match[1]);
            const month = Number(match[2]);
            const year = Number(match[3]);
            const date = new Date(Date.UTC(year, month - 1, day));
            if (
                year < 1000 ||
                date.getUTCFullYear() !== year ||
                date.getUTCMonth() !== month - 1 ||
                date.getUTCDate() !== day
            ) {
                field.setCustomValidity('Masukkan tanggal yang valid dengan format dd/mm/yyyy.');
                field.reportValidity();
                event.preventDefault();
                return;
            }

            field.setCustomValidity('');
            const hiddenField = Array.from(form.querySelectorAll('[data-date-value]'))
                .find((input) => input.dataset.dateValue === field.dataset.dateDisplay);
            if (!hiddenField) {
                throw new Error(`Missing hidden date field for "${field.dataset.dateDisplay}".`);
            }

            hiddenField.value = `${match[3]}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        }
    });
});
