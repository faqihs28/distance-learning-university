(function () {
  document.querySelectorAll('[data-open-modal]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const id = trigger.getAttribute('data-open-modal');
      const modal = document.getElementById(id);
      if (modal) { modal.removeAttribute('hidden'); }
    });
  });

  document.querySelectorAll('[data-close-modal]').forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const modal = trigger.closest('[data-modal]');
      if (modal) { modal.setAttribute('hidden', 'true'); }
    });
  });

  document.querySelectorAll('[data-modal]').forEach((modal) => {
    modal.addEventListener('click', (event) => {
      if (event.target === modal) { modal.setAttribute('hidden', 'true'); }
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      document.querySelectorAll('[data-modal]').forEach((modal) => modal.setAttribute('hidden', 'true'));
    }
  });

  document.querySelectorAll('[data-edit-faq]').forEach((button) => {
    button.addEventListener('click', () => {
      const faq = JSON.parse(button.getAttribute('data-edit-faq'));
      const form = document.getElementById('form-faq-edit');
      if (!form) return;
      form.action = button.getAttribute('data-action');
      form.querySelector('[name="question"]').value = faq.question || '';
      form.querySelector('[name="answer"]').value = faq.answer || '';
      form.querySelector('[name="faq_category_id"]').value = String(faq.faq_category_id || '');
      form.querySelector('[name="status"]').value = faq.status || 'draft';
      form.querySelector('[name="sort_order"]').value = faq.sort_order ?? 0;
      document.getElementById('modal-faq-edit')?.removeAttribute('hidden');
    });
  });

  document.querySelectorAll('[data-edit-category]').forEach((button) => {
    button.addEventListener('click', () => {
      const category = JSON.parse(button.getAttribute('data-edit-category'));
      const form = document.getElementById('form-category-edit');
      if (!form) return;
      form.action = button.getAttribute('data-action');
      form.querySelector('[name="name"]').value = category.name || '';
      form.querySelector('[name="slug"]').value = category.slug || '';
      form.querySelector('[name="description"]').value = category.description || '';
      form.querySelector('[name="icon"]').value = category.icon || '';
      form.querySelector('[name="sort_order"]').value = category.sort_order ?? 0;
      form.querySelector('[name="is_active"]').checked = Boolean(category.is_active);
      document.getElementById('modal-category-edit')?.removeAttribute('hidden');
    });
  });

  document.querySelectorAll('[data-edit-news]').forEach((button) => {
    button.addEventListener('click', () => {
      const news = JSON.parse(button.getAttribute('data-edit-news'));
      const form = document.getElementById('form-news-edit');
      if (!form) return;
      form.action = button.getAttribute('data-action');
      form.querySelector('[name="title"]').value = news.title || '';
      form.querySelector('[name="category"]').value = news.category || '';
      form.querySelector('[name="excerpt"]').value = news.excerpt || '';
      form.querySelector('[name="body"]').value = news.body || '';
      form.querySelector('[name="image"]').value = news.image || '';
      form.querySelector('[name="published_at"]').value = news.published_at ? news.published_at.slice(0, 16) : '';
      form.querySelector('[name="is_published"]').checked = Boolean(news.is_published);
      form.querySelector('[name="is_featured"]').checked = Boolean(news.is_featured);
      document.getElementById('modal-news-edit')?.removeAttribute('hidden');
    });
  });

  // Tab switching pada dasbor admin
  const tabFaqs = document.getElementById('admin-tab-faqs');
  const tabCats = document.getElementById('admin-tab-cats');
  const panelFaqs = document.getElementById('admin-panel-faqs');
  const panelCats = document.getElementById('admin-panel-cats');

  function activate(activeTab, inactiveTab, showPanel, hidePanel) {
    activeTab.setAttribute('aria-selected', 'true');
    activeTab.classList.add('bg-light-surface-container-lowest', 'text-light-primary', 'border', 'border-light-outline-variant');
    activeTab.classList.remove('text-light-on-surface-variant');
    inactiveTab.setAttribute('aria-selected', 'false');
    inactiveTab.classList.remove('bg-light-surface-container-lowest', 'text-light-primary', 'border', 'border-light-outline-variant');
    inactiveTab.classList.add('text-light-on-surface-variant');
    showPanel.removeAttribute('hidden');
    hidePanel.setAttribute('hidden', 'true');
    const url = new URL(window.location.href);
    url.searchParams.set('tab', showPanel === panelCats ? 'kategori' : 'faqs');
    window.history.replaceState({}, '', url);
  }

  if (tabFaqs && tabCats && panelFaqs && panelCats) {
    tabFaqs.addEventListener('click', () => activate(tabFaqs, tabCats, panelFaqs, panelCats));
    tabCats.addEventListener('click', () => activate(tabCats, tabFaqs, panelCats, panelFaqs));
    if (new URL(window.location.href).searchParams.get('tab') === 'kategori') {
      activate(tabCats, tabFaqs, panelCats, panelFaqs);
    }
  }
})();
