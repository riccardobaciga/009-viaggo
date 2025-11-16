document.addEventListener('DOMContentLoaded', function () {
    const objectTypeSelect = document.getElementById('object_type');
    const propertySelector = document.getElementById('property-selector');
    const addPropertyButton = document.getElementById('add-property-button');
    const dynamicContainer = document.getElementById('dynamic-properties-container');
    const dynamicFields = document.getElementById('dynamic-fields');
    const saveButton = document.getElementById('save-item-button');

    let availableProperties = [];

    objectTypeSelect.addEventListener('change', async function () {
        const type = this.value;
        propertySelector.innerHTML = '<option value="">Scegli una proprietà da aggiungere...</option>';
        dynamicFields.innerHTML = '';
        dynamicContainer.style.display = 'none';
        saveButton.disabled = true;

        if (!type) return;

        const response = await fetch(`/api/properties/${type}`);
        const definitions = await response.json();

        if (!Array.isArray(definitions)) return;

        availableProperties = definitions;
        dynamicContainer.style.display = 'block';

        definitions.forEach(def => {
            const option = document.createElement('option');
            option.value = def.code;
            option.textContent = def.label;
            propertySelector.appendChild(option);
        });
    });

    propertySelector.addEventListener('change', function () {
        addPropertyButton.disabled = !this.value;
    });

    addPropertyButton.addEventListener('click', function () {
        const selectedCode = propertySelector.value;
        const selectedLabel = propertySelector.options[propertySelector.selectedIndex].text;

        if (!selectedCode) return;

        const wrapper = document.createElement('div');
        wrapper.className = 'mb-2';

        const label = document.createElement('label');
        label.className = 'form-label';
        label.textContent = selectedLabel;

        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-control';
        input.name = `property_${selectedCode}[]`; // array per proprietà ripetute
        input.dataset.propertyCode = selectedCode;

        wrapper.appendChild(label);
        wrapper.appendChild(input);
        dynamicFields.appendChild(wrapper);

        saveButton.disabled = false;
        propertySelector.value = '';
        addPropertyButton.disabled = true;
    });

    document.getElementById('add-item-form').addEventListener('submit', async function (e) {
        e.preventDefault();

        const form = e.target;
        const properties = {};

        dynamicFields.querySelectorAll('input').forEach(input => {
            const code = input.dataset.propertyCode;
            const value = input.value.trim();
            if (value) {
                if (!properties[code]) properties[code] = [];
                properties[code].push(value);
            }
        });

        if (Object.keys(properties).length === 0) {
            alert('Inserisci almeno una proprietà.');
            return;
        }

        const payload = {
            item_title: form.item_title.value,
            object_type: form.object_type.value,
            option_title: form.option_title.value,
            properties: properties
        };

        const response = await fetch('/trip/addItemToSession', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });

        const result = await response.json();
        if (result.success) {
            location.reload(); // oppure aggiorna dinamicamente la lista
        }
    });
});
