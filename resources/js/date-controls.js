import 'bootstrap/dist/js/bootstrap.bundle.min.js';

import $ from 'jquery';
import 'bootstrap-datepicker';

window.jQuery = window.$ = $;

export function addDaysToISO(value, days) {
    const timestamp = isoDateToTimestamp(value);
    if (!Number.isFinite(timestamp)) return '';
    return new Date(timestamp + Number(days) * 86400000).toISOString().slice(0, 10);
}

export function daysBetweenISO(start, end) {
    const first = isoDateToTimestamp(start);
    const last = isoDateToTimestamp(end);
    return Number.isFinite(first) && Number.isFinite(last) ? (last - first) / 86400000 : NaN;
}

export function setDateInput(input, value) {
    if (!input || !value) return;
    if ($(input).data('datepicker')) $(input).datepicker('update', value);
    else input.value = value;
}

export function setDateMinimum(input, value) {
    if (!input || !value) return;
    input.min = value;
    if ($(input).data('datepicker')) $(input).datepicker('setStartDate', value);
}

function isoDateToTimestamp(value) {
    const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(value || '');
    if (!match) return NaN;
    return Date.UTC(Number(match[1]), Number(match[2]) - 1, Number(match[3]));
}

document.querySelectorAll('select').forEach((select) => select.classList.add('form-select'));

document.querySelectorAll('input[type="date"]').forEach((input) => {
    const minimum = input.getAttribute('min');
    input.type = 'text';
    input.classList.add('form-control', 'datepicker-input');
    input.autocomplete = 'off';
    const options = { format: 'yyyy-mm-dd', autoclose: true, todayHighlight: true, orientation: 'auto' };
    if (minimum) options.startDate = minimum;
    $(input).datepicker(options).on('changeDate', () => {
        input.dispatchEvent(new Event('change', { bubbles: true }));
        input.dispatchEvent(new Event('input', { bubbles: true }));
    });
});
