/* SparkClean front-end: menu toggle, form validation, delete confirm, live search (Fetch + JSON) */
document.addEventListener('DOMContentLoaded', () => {

  // ---------- 1. Responsive menu ----------
  const toggle = document.getElementById('navToggle');
  const nav = document.getElementById('mainNav');
  if (toggle && nav) toggle.addEventListener('click', () => nav.classList.toggle('open'));

  // ---------- 2. Confirm before delete ----------
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', e => {
      if (!confirm(form.dataset.confirm)) e.preventDefault();
    });
  });

  // ---------- 3. Client-side validation (server still validates again) ----------
  const showError = (input, msg) => {
    input.classList.add('invalid');
    let span = input.parentElement.querySelector('.js-error');
    if (!span) {
      span = document.createElement('span');
      span.className = 'field-error js-error';
      input.parentElement.appendChild(span);
    }
    span.textContent = msg;
  };
  const clearError = input => {
    input.classList.remove('invalid');
    const span = input.parentElement.querySelector('.js-error');
    if (span) span.remove();
  };

  document.querySelectorAll('form[data-validate]').forEach(form => {
    const check = input => {
      clearError(input);
      const v = input.value.trim();
      if (input.required && v === '') return showError(input, 'This field is required.'), false;
      if (input.type === 'email' && v && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v))
        return showError(input, 'Enter a valid email address.'), false;
      if (input.hasAttribute('data-phone') && v && !/^\+?[0-9]{9,15}$/.test(v))
        return showError(input, 'Phone must be 9-15 digits (optional leading +).'), false;
      if (input.hasAttribute('data-password') && v && (v.length < 8 || !/[A-Za-z]/.test(v) || !/[0-9]/.test(v)))
        return showError(input, 'Min 8 characters with letters and numbers.'), false;
      if (input.minLength > 0 && v && v.length < input.minLength)
        return showError(input, 'Minimum ' + input.minLength + ' characters.'), false;
      if (input.type === 'number' && v && (+v < +input.min || +v > +input.max) && input.min !== '' && input.max !== '')
        return showError(input, 'Value must be between ' + input.min + ' and ' + input.max + '.'), false;
      if (input.name === 'confirm') {
        const pw = form.querySelector('[name="password"]');
        if (pw && pw.value !== v) return showError(input, 'Passwords do not match.'), false;
      }
      return true;
    };
    form.querySelectorAll('input, select').forEach(i => i.addEventListener('blur', () => check(i)));
    form.addEventListener('submit', e => {
      let ok = true;
      form.querySelectorAll('input:not([type=hidden]), select').forEach(i => { if (!check(i)) ok = false; });
      if (!ok) e.preventDefault();
    });
  });

  // ---------- 4. Live search with Fetch + JSON API ----------
  const box = document.getElementById('liveSearch');
  if (box) {
    const tbody = document.getElementById('bookingRows');
    const counter = document.getElementById('resultCount');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    let timer;

    const td = (text, cls) => {
      const cell = document.createElement('td');
      cell.textContent = text;            // textContent => no XSS
      if (cls) cell.className = cls;
      return cell;
    };

    const renderRows = (rows, isAdmin, currentUserId) => {
      tbody.replaceChildren();
      if (!rows.length) {
        const tr = document.createElement('tr');
        const c = td('No matching bookings.', 'muted');
        c.colSpan = 8;
        tr.appendChild(c);
        tbody.appendChild(tr);
        return;
      }
      rows.forEach(b => {
        const tr = document.createElement('tr');
        tr.append(td(b.booking_id), td(b.client_name), td(b.client_phone), td(b.cleaner_name), td(b.service_name),
                  td(new Date(b.booking_date.replace(' ', 'T')).toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' })));
        const st = document.createElement('td');
        const badge = document.createElement('span');
        badge.className = 'badge badge-' + b.status;
        badge.textContent = b.status;
        st.appendChild(badge);
        tr.appendChild(st);

        if (isAdmin || Number(b.user_id) === Number(currentUserId)) {
          const actions = td('', 'actions');
          const edit = document.createElement('a');
          edit.className = 'btn btn-sm';
          edit.textContent = 'Edit';
          edit.href = box.dataset.edit + '&id=' + encodeURIComponent(b.booking_id);
          const form = document.createElement('form');
          form.method = 'post';
          form.action = box.dataset.delete;
          form.className = 'inline';
          form.addEventListener('submit', e => { if (!confirm('Delete this booking?')) e.preventDefault(); });
          [['csrf_token', csrf], ['id', b.booking_id]].forEach(([name, value]) => {
            const h = document.createElement('input');
            h.type = 'hidden'; h.name = name; h.value = value;
            form.appendChild(h);
          });
          const del = document.createElement('button');
          del.className = 'btn btn-sm btn-danger';
          del.type = 'submit';
          del.textContent = 'Delete';
          form.appendChild(del);
          actions.append(edit, ' ', form);
          tr.appendChild(actions);
        }
        tbody.appendChild(tr);
      });
    };

    const search = async () => {
      try {
        const res = await fetch(box.dataset.endpoint + '&q=' + encodeURIComponent(box.value.trim()),
                                { headers: { 'Accept': 'application/json' } });
        if (!res.ok) throw new Error('HTTP ' + res.status);
        const json = await res.json();
        renderRows(json.data, json.isAdmin, json.currentUserId);
        counter.textContent = json.count + ' booking(s)';
      } catch (err) {
        counter.textContent = 'Search failed. Please try again.';
      }
    };

    box.addEventListener('input', () => { clearTimeout(timer); timer = setTimeout(search, 300); }); // debounce
  }
});