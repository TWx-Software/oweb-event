/* global OWEBFormCreator */
(function () {
    'use strict';

    var cfg = window.OWEBFormCreator || { fields: {}, i18n: {} };

    var rowsContainer = null;
    var rowsField = null;

    var kindLabels = {
        field: 'Feld',
        line: 'Überschrift',
        separator: 'Trenner',
        fieldset_block: 'Abschnitt',
        project_number: 'Projektnummer',
        hidden: 'Verstecktes Feld',
        participant: 'Teilnehmer-Block',
        single_person_mode: 'Einzelpersonenmodus'
    };

    var rowDefaults = {
        field: { kind: 'field', api_field: '', placeholder: '', required: false, guardian: false, fixed: false, fixed_value: '', special: '', title: '', type: '', options: {}, link: '', text: '', invoice_recipient: false, legal_guardian: false, legal_guardian_group: 1 },
        line: { kind: 'line', title: '' },
        separator: { kind: 'separator' },
        fieldset_block: { kind: 'fieldset_block' },
        project_number: { kind: 'project_number', multi: false, value: '', title: '', projects: {} },
        hidden: { kind: 'hidden', key: '', value: '' },
        participant: { kind: 'participant', value: '' },
        single_person_mode: { kind: 'single_person_mode' }
    };

    function i18n(key) {
        return cfg.i18n && cfg.i18n[key] ? cfg.i18n[key] : key;
    }

    function input(attrs) {
        var el = document.createElement('input');
        for (var key in attrs) {
            if (Object.prototype.hasOwnProperty.call(attrs, key)) {
                if (key === 'checked' && attrs[key]) {
                    el.checked = true;
                } else if (key !== 'checked') {
                    el.setAttribute(key, attrs[key]);
                }
            }
        }
        return el;
    }

    function label(text, control, dataFor) {
        var el = document.createElement('label');
        el.className = 'oweb-builder-label';
        if (dataFor) {
            el.setAttribute('data-for', dataFor);
        }
        var span = document.createElement('span');
        span.textContent = text;
        el.appendChild(span);
        el.appendChild(control);
        return el;
    }

    function select(options, value, name) {
        var el = document.createElement('select');
        el.setAttribute('data-name', name);
        for (var i = 0; i < options.length; i++) {
            var opt = document.createElement('option');
            opt.value = options[i];
            opt.textContent = options[i] === '' ? '—' : options[i];
            if (String(options[i]) === String(value || '')) {
                opt.selected = true;
            }
            el.appendChild(opt);
        }
        return el;
    }

    function textarea(valueObj, name, section) {
        var el = document.createElement('textarea');
        el.setAttribute('data-name', name);
        if (section) {
            el.setAttribute('data-section', section);
        }
        el.rows = 2;
        var lines = [];
        for (var key in valueObj) {
            if (Object.prototype.hasOwnProperty.call(valueObj, key)) {
                lines.push(String(valueObj[key]) === key ? key : key + '=' + valueObj[key]);
            }
        }
        el.value = lines.join('\n');
        return el;
    }

    function buildFields(kind, row) {
        var frag = document.createDocumentFragment();

        switch (kind) {
            case 'field':
                frag.appendChild(label('API-Feld', input({
                    type: 'text', 'data-name': 'api_field', list: 'oweb-known-fields',
                    value: row.api_field, required: 'required'
                })));
                frag.appendChild(label('Platzhalter', input({
                    type: 'text', 'data-name': 'placeholder', value: row.placeholder
                })));

                var flags = document.createElement('span');
                flags.className = 'oweb-row-flags';
                flags.appendChild(label('Pflicht', input({ type: 'checkbox', 'data-name': 'required', checked: row.required })));
                flags.appendChild(label('Betreuer', input({ type: 'checkbox', 'data-name': 'guardian', checked: row.guardian })));
                flags.appendChild(label('Fix', input({ type: 'checkbox', 'data-name': 'fixed', checked: row.fixed })));
                flags.appendChild(label('Rechnungsempfänger', input({ type: 'checkbox', 'data-name': 'invoice_recipient', checked: row.invoice_recipient })));
                flags.appendChild(label('Rechtl. Betreuer (lg_)', input({ type: 'checkbox', 'data-name': 'legal_guardian', checked: row.legal_guardian })));
                frag.appendChild(flags);

                frag.appendChild(label('Betreuer-Gruppe', input({
                    type: 'number', min: '1', step: '1', 'data-name': 'legal_guardian_group',
                    value: row.legal_guardian_group || 1
                }), 'legal_guardian_group'));

                frag.appendChild(label('Fester Wert', input({
                    type: 'text', 'data-name': 'fixed_value', value: row.fixed_value
                }), 'fixed_value'));

                frag.appendChild(label('Spezial', select(['', 'box', 'text', 'atb', 'atb_accepted'], row.special, 'special')));

                frag.appendChild(label('Titel', input({ type: 'text', 'data-name': 'title', value: row.title }), 'title'));
                frag.appendChild(label('Typ', select(['', 'text', 'date', 'email', 'tel', 'number', 'url'], row.type, 'type'), 'type'));
                frag.appendChild(label('Optionen (Schlüssel=Label)', textarea(row.options, 'options'), 'options'));
                frag.appendChild(label('Link', input({ type: 'url', 'data-name': 'link', value: row.link }), 'link'));
                frag.appendChild(label('Bestätigungstext', input({ type: 'text', 'data-name': 'text', value: row.text }), 'text'));
                break;

            case 'line':
                frag.appendChild(label('Überschrift', input({ type: 'text', 'data-name': 'title', value: row.title })));
                break;

            case 'project_number':
                frag.appendChild(label('Mehrere Projekte', input({ type: 'checkbox', 'data-name': 'multi', checked: row.multi })));
                frag.appendChild(label('Projektnummer', input({ type: 'text', 'data-name': 'value', value: row.value }), 'value'));
                frag.appendChild(label('Auswahl-Titel', input({ type: 'text', 'data-name': 'title', value: row.title }), 'title'));
                frag.appendChild(label('Projekte (Nummer=Label)', textarea(row.projects, 'projects'), 'projects'));
                break;

            case 'hidden':
                frag.appendChild(label('Name', input({ type: 'text', 'data-name': 'key', value: row.key, required: 'required' })));
                frag.appendChild(label('Wert', input({ type: 'text', 'data-name': 'value', value: row.value })));
                break;
        }

        return frag;
    }

    function toggleVisibility(rowEl) {
        var special = read(rowEl, 'special');
        var fixed = read(rowEl, 'fixed');

        rowEl.classList.toggle('show-box', special === 'box');
        rowEl.classList.toggle('show-text', special === 'text');
        rowEl.classList.toggle('show-atb', special === 'atb');
        rowEl.classList.toggle('show-atb-accepted', special === 'atb_accepted');
        rowEl.classList.toggle('show-fixed-value', Boolean(fixed));
        rowEl.classList.toggle('show-multi', Boolean(read(rowEl, 'multi')));
        rowEl.classList.toggle('show-lg-group', Boolean(read(rowEl, 'legal_guardian')));
    }

    function renderRow(kind, row) {
        var rowEl = document.createElement('div');
        rowEl.className = 'oweb-builder-row';
        rowEl.setAttribute('data-kind', kind);

        var header = document.createElement('div');
        header.className = 'oweb-row-header';
        var kindLabel = document.createElement('span');
        kindLabel.className = 'oweb-row-kind';
        kindLabel.textContent = kindLabels[kind] || kind;
        header.appendChild(kindLabel);

        var actions = document.createElement('span');
        actions.className = 'oweb-row-actions';
        var addAbove = document.createElement('button');
        addAbove.type = 'button';
        addAbove.className = 'oweb-add-above';
        addAbove.textContent = '▲+';
        addAbove.title = i18n('addAbove');
        var addBelow = document.createElement('button');
        addBelow.type = 'button';
        addBelow.className = 'oweb-add-below';
        addBelow.textContent = '+▼';
        addBelow.title = i18n('addBelow');
        var up = document.createElement('button');
        up.type = 'button';
        up.className = 'oweb-move-up';
        up.textContent = '↑';
        up.title = i18n('moveUp');
        var down = document.createElement('button');
        down.type = 'button';
        down.className = 'oweb-move-down';
        down.textContent = '↓';
        down.title = i18n('moveDown');
        var remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'oweb-remove';
        remove.textContent = '✕';
        remove.title = i18n('removeRow');
        actions.appendChild(addAbove);
        actions.appendChild(addBelow);
        actions.appendChild(up);
        actions.appendChild(down);
        actions.appendChild(remove);
        header.appendChild(actions);
        rowEl.appendChild(header);

        var body = document.createElement('div');
        body.className = 'oweb-row-body';
        body.appendChild(buildFields(kind, row));
        rowEl.appendChild(body);

        rowEl.addEventListener('change', toggleVisibility.bind(null, rowEl));

        toggleVisibility(rowEl);
        return rowEl;
    }

    function read(rowEl, name) {
        var node = rowEl.querySelector('[data-name="' + name + '"]');
        if (node && (node.type === 'checkbox')) {
            return node.checked;
        }
        return node ? node.value : '';
    }

    function parseOptions(text) {
        var result = {};
        var lines = String(text).split(/\r?\n/);
        for (var i = 0; i < lines.length; i++) {
            var line = lines[i].trim();
            if (line === '') {
                continue;
            }
            var eq = line.indexOf('=');
            if (eq > -1) {
                result[line.slice(0, eq).trim()] = line.slice(eq + 1).trim();
            } else {
                result[line] = line;
            }
        }
        return result;
    }

    function serializeRow(rowEl) {
        var kind = rowEl.getAttribute('data-kind');
        var row = { kind: kind };
        var names = rowEl.querySelectorAll('[data-name]');

        for (var i = 0; i < names.length; i++) {
            var name = names[i].getAttribute('data-name');
            if (names[i].type === 'checkbox') {
                row[name] = names[i].checked;
            } else if (name === 'options' || name === 'projects') {
                row[name] = parseOptions(names[i].value);
            } else {
                row[name] = names[i].value;
            }
        }

        if (kind === 'separator' || kind === 'fieldset_block' || kind === 'single_person_mode') {
            delete row.value;
        }

        return row;
    }

    function serialize() {
        var rows = [];
        var children = rowsContainer.children;
        for (var i = 0; i < children.length; i++) {
            rows.push(serializeRow(children[i]));
        }
        rowsField.value = JSON.stringify(rows);
    }

    function addKnownFieldsDatalist() {
        var datalist = document.createElement('datalist');
        datalist.id = 'oweb-known-fields';
        var keys = Object.keys(cfg.fields || {});
        for (var i = 0; i < keys.length; i++) {
            var opt = document.createElement('option');
            opt.value = keys[i];
            opt.label = cfg.fields[keys[i]];
            datalist.appendChild(opt);
        }
        document.body.appendChild(datalist);
    }

    function loadRows() {
        var rows = [];
        try {
            rows = JSON.parse(rowsField.value || '[]');
        } catch (e) {
            rows = [];
        }
        for (var i = 0; i < rows.length; i++) {
            rowsContainer.appendChild(renderRow(rows[i].kind, rows[i]));
        }
    }

    function init() {
        rowsContainer = document.getElementById('oweb-builder-rows');
        var form = document.getElementById('oweb-form-creator-form');
        rowsField = document.getElementById('oweb_rows');

        if (!rowsContainer || !form || !rowsField) {
            if (window.console && console.error) {
                console.error('OWEB Form Creator: builder markup not found, init aborted.');
            }
            return;
        }

        var templatePick = document.getElementById('oweb-template-pick');
        if (templatePick) {
            templatePick.addEventListener('change', function () {
                if (templatePick.value !== '' && cfg.templateBase) {
                    window.location.href = cfg.templateBase + encodeURIComponent(templatePick.value);
                }
            });
        }

        form.addEventListener('submit', serialize);
        addKnownFieldsDatalist();
        loadRows();
    }

    function addRowAt(referenceRow, position) {
        if (!rowsContainer || !referenceRow) {
            return;
        }
        var addKind = document.getElementById('oweb-add-kind');
        var kind = addKind ? addKind.value : 'field';
        var newRow = renderRow(kind, rowDefaults[kind] || rowDefaults.field);
        if (position === 'above') {
            rowsContainer.insertBefore(newRow, referenceRow);
        } else {
            rowsContainer.insertBefore(newRow, referenceRow.nextSibling);
        }
    }

    function handleClick(event) {
        var target = event.target;

        if (target && target.closest && target.closest('#oweb-add-row')) {
            event.preventDefault();
            if (!rowsContainer) {
                return;
            }
            var addKind = document.getElementById('oweb-add-kind');
            var kind = addKind ? addKind.value : 'field';
            rowsContainer.appendChild(renderRow(kind, rowDefaults[kind] || rowDefaults.field));
            return;
        }

        var rowEl = target && target.closest ? target.closest('.oweb-builder-row') : null;
        if (!rowEl) {
            return;
        }

        if (target.classList && target.classList.contains('oweb-add-above')) {
            event.preventDefault();
            addRowAt(rowEl, 'above');
        } else if (target.classList && target.classList.contains('oweb-add-below')) {
            event.preventDefault();
            addRowAt(rowEl, 'below');
        } else if (target.classList && target.classList.contains('oweb-move-up') && rowEl.previousElementSibling) {
            rowsContainer.insertBefore(rowEl, rowEl.previousElementSibling);
        } else if (target.classList && target.classList.contains('oweb-move-down') && rowEl.nextElementSibling) {
            rowsContainer.insertBefore(rowEl.nextElementSibling, rowEl);
        } else if (target.classList && target.classList.contains('oweb-remove')) {
            if (window.confirm(i18n('confirmRemove'))) {
                rowEl.remove();
            }
        }
    }

    document.addEventListener('click', handleClick);

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
