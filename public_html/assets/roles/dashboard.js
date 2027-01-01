(() => {
  const q = selector => document.querySelector(selector);
  const all = selector => [...document.querySelectorAll(selector)];
  const menu = q('#dropdownMenu');
  const user = q('#userBtn');
  const notifications = q('#notifDropdown');
  const bell = q('.tab[data-go="notifications"]');
  function toggleNotifications(open) {
    if (!notifications) return;
    notifications.classList.toggle('active', open);
    bell.setAttribute('aria-expanded', String(open));
  }
  function toggleMenu(open) {
    menu.classList.toggle('active', open);
    user.setAttribute('aria-expanded', String(open));
  }
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape') toggleNotifications(false);
    if (e.key === 'Escape' && menu.classList.contains('active')) {
      toggleMenu(false);
      user.focus();
    }
  });
  function render() {
    const hash = location.hash.slice(1);
    toggleNotifications(false);
    const panels = all('[data-panel]');
    if (panels.length) {
      const selected = panels.find(p => p.dataset.panel === hash) || panels[0];
      panels.forEach(panel => {
        panel.hidden = panel !== selected;
        panel.classList.toggle('active', !panel.hidden);
      });
      const tab = hash.startsWith('detail-') ? 'classes' : selected.dataset.panel;
      all('.tab').forEach(el => el.classList.toggle('active', el.dataset.go === tab));
      if (hash === 'faculty') q('#faculty')?.scrollIntoView();
      else window.scrollTo(0, 0);
    }
    if (document.body.classList.contains('role-student')) {
      const submitted = hash === 'submissions';
      const tasks = q('[data-work="assignments"]');
      if (!tasks) return;
      tasks.hidden = hash === 'materials';
      q('[data-work="materials"]').hidden = submitted || hash === 'assignments';
      tasks.querySelector('h2').textContent = submitted ? 'My Submissions' : 'Assignments';
      tasks.querySelectorAll('.card').forEach(card => {
        card.hidden = submitted && !!card.querySelector('input[value="handin"]');
      });
      if (q('#no-submissions')) q('#no-submissions').hidden = !submitted || !!tasks.querySelector('.card:not([hidden])');
    }
  }
  window.addEventListener('hashchange', render);
  render();
  function navigate(target) {
    if (document.body.dataset.page !== 'home') location.href = 'demo.php?p=home#' + target;
    else if (location.hash === '#' + target) render();
    else location.hash = target;
  }
  document.addEventListener('click', e => {
    if (notifications && bell.contains(e.target)) {
      toggleMenu(false);
      return toggleNotifications(!notifications.classList.contains('active'));
    }
    if (!notifications?.contains(e.target)) toggleNotifications(false);
    const view = e.target.closest('[data-view]');
    if (view) {
      all('[data-view]').forEach(button => {
        button.classList.toggle('active', button === view);
        document.getElementById(button.dataset.view + '-view').hidden = button !== view;
      });
    }
    const setup = e.target.closest('[data-setup]');
    if (setup) {
      navigate('detail-' + setup.dataset.setup);
      const editor = q('[data-panel="detail-' + setup.dataset.setup + '"] details');
      editor.open = true;
      return;
    }
    if (user.contains(e.target)) return toggleMenu(!menu.classList.contains('active'));
    toggleMenu(false);
    const close = e.target.closest('[data-close]');
    if (close) return close.closest('dialog').close();
    const assign = e.target.closest('[data-assign]');
    if (assign) {
      navigate('classes');
      const teacher = q('.assign-panel select[name="teacher"]');
      if (teacher) {
        teacher.value = assign.dataset.assign;
        requestAnimationFrame(() => { teacher.focus(); teacher.scrollIntoView({block:'center'}); });
      }
      return;
    }
    const action = e.target.closest('[data-go]');
    if (!action) return;
    const target = action.dataset.go;
    if (target === 'logout') {
      if (confirm('Exit the demo and discard your changes?')) q('#switcher input[value="exit"]').form.requestSubmit();
      return;
    }
    const dialog = document.getElementById(target);
    if (dialog instanceof HTMLDialogElement) {
      q('dialog[open]')?.close();
      if (action.dataset.class) dialog.querySelector('select[name="class"]').value = action.dataset.class;
      dialog.showModal();
    } else if (['assignments', 'materials', 'submissions'].includes(target)) {
      location.href = 'demo.php?p=work#' + target;
    } else if (['reports', 'tests', 'work'].includes(target)) {
      location.href = 'demo.php?p=' + target;
    } else navigate(target);
  });
  const search = q('#searchInput');
  function filterFaculty() {
    const query = search.value.trim().toLowerCase();
    const rows = all('.faculty-table tbody tr');
    rows.forEach(row => row.hidden = !row.textContent.toLowerCase().includes(query));
    q('#no-faculty').hidden = rows.some(row => !row.hidden);
  }
  search?.addEventListener('input', filterFaculty);
  q('#searchBtn')?.addEventListener('click', filterFaculty);
  for (const form of all('.file-demo')) {
    const input = form.querySelector('[type=file]');
    const field = form.elements.namedItem('csv');
    const button = form.querySelector('button');
    input.addEventListener('change', async () => {
      const file = input.files[0];
      field.value = '';
      input.setCustomValidity('');
      if (!file) { button.disabled = false; return; }
      button.disabled = true;
      try {
        if (file.size > 4096) throw Error('Choose a sample CSV under 4 KB.');
        const content = await file.text();
        if (file === input.files[0]) field.value = content;
      } catch (error) {
        if (file === input.files[0]) {
          input.setCustomValidity(error.message);
          input.reportValidity();
        }
      } finally {
        if (file === input.files[0]) button.disabled = false;
      }
    });
  }
})();
