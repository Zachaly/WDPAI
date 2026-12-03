document.querySelectorAll('[data-machine-list]').forEach((list) => {
    const rows = list.querySelector('[data-machine-rows]');
    const template = list.querySelector('[data-machine-template]');
    const addButton = list.querySelector('[data-add-machine]');

    const reindexRows = () => {
        rows.querySelectorAll('[data-machine-row]').forEach((row, index) => {
            row.querySelectorAll('[data-machine-field]').forEach((input) => {
                input.name = `machines[${index}][${input.dataset.machineField}]`;
            });
        });
    };

    addButton.addEventListener('click', () => {
        const row = template.content.firstElementChild.cloneNode(true);
        rows.append(row);
        reindexRows();
        row.querySelector('[data-machine-field="name"]').focus();
    });

    rows.addEventListener('click', (event) => {
        const button = event.target.closest('[data-remove-machine]');
        if (!button) {
            return;
        }

        const row = button.closest('[data-machine-row]');
        if (rows.querySelectorAll('[data-machine-row]').length === 1) {
            row.querySelectorAll('[data-machine-field]').forEach((input) => {
                input.value = '';
            });
        } else {
            row.remove();
        }

        reindexRows();
    });

    reindexRows();
});
