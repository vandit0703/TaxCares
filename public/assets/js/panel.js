(() => {
  const body = document.body;
  const shell = document.querySelector('[data-panel-shell]');
  const sidebar = document.getElementById('panelSidebar');
  const overlay = document.getElementById('sidebarOverlay');
  const desktopToggle = document.querySelector('[data-panel-collapse]');
  const mobileToggle = document.querySelector('[data-panel-mobile-toggle]');
  const commandPalette = document.getElementById('panelCommandPalette');
  const commandInput = document.getElementById('panelCommandInput');
  const commandItems = Array.from(document.querySelectorAll('[data-command-item]'));
  const commandEmpty = document.getElementById('panelCommandEmpty');
  const searchTriggers = document.querySelectorAll('[data-open-command]');
  const storageKey = 'panel-collapsed';

  const setCollapsed = (collapsed) => {
    if (!shell) {
      return;
    }

    shell.classList.toggle('panel-shell-collapsed', collapsed);
    localStorage.setItem(storageKey, collapsed ? '1' : '0');
  };

  const toggleMobileSidebar = () => {
    if (!shell) {
      return;
    }

    shell.classList.toggle('panel-mobile-open');
    overlay?.classList.toggle('show', shell.classList.contains('panel-mobile-open'));
  };

  const closeMobileSidebar = () => {
    if (!shell) {
      return;
    }

    shell.classList.remove('panel-mobile-open');
    overlay?.classList.remove('show');
  };

  if (shell) {
    setCollapsed(localStorage.getItem(storageKey) === '1' && window.innerWidth >= 992);
  }

  desktopToggle?.addEventListener('click', () => {
    setCollapsed(!shell.classList.contains('panel-shell-collapsed'));
  });

  mobileToggle?.addEventListener('click', toggleMobileSidebar);
  overlay?.addEventListener('click', closeMobileSidebar);
  document.querySelectorAll('.sidebar-link[href], .sidebar-footer-link[href]').forEach((link) => {
    link.addEventListener('click', () => {
      if (window.innerWidth < 992) {
        closeMobileSidebar();
      }
    });
  });

  const filterCommandItems = (query) => {
    const normalized = query.trim().toLowerCase();
    let visibleCount = 0;

    commandItems.forEach((item, index) => {
      const haystack = (item.dataset.search || '').toLowerCase();
      const visible = normalized === '' || haystack.includes(normalized);
      item.hidden = !visible;
      item.classList.toggle('is-active', visible && visibleCount === 0 && index >= 0);
      if (visible) {
        visibleCount += 1;
      }
    });

    if (commandEmpty) {
      commandEmpty.hidden = visibleCount > 0;
    }
  };

  const openCommandPalette = () => {
    if (!commandPalette) {
      return;
    }

    commandPalette.classList.add('show');
    body.classList.add('overflow-hidden');
    window.setTimeout(() => commandInput?.focus(), 20);
    filterCommandItems(commandInput?.value || '');
  };

  const closeCommandPalette = () => {
    if (!commandPalette) {
      return;
    }

    commandPalette.classList.remove('show');
    body.classList.remove('overflow-hidden');
  };

  searchTriggers.forEach((trigger) => {
    trigger.addEventListener('click', openCommandPalette);
  });

  commandPalette?.addEventListener('click', (event) => {
    if (event.target === commandPalette || event.target?.matches('[data-close-command]')) {
      closeCommandPalette();
    }
  });

  commandInput?.addEventListener('input', (event) => {
    filterCommandItems(event.target.value || '');
  });

  document.addEventListener('keydown', (event) => {
    if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k') {
      event.preventDefault();
      if (commandPalette?.classList.contains('show')) {
        closeCommandPalette();
      } else {
        openCommandPalette();
      }
    }

    if (event.key === 'Escape') {
      closeCommandPalette();
      closeMobileSidebar();
    }
  });

  const updateUnreadCounters = (unreadCount) => {
    document.querySelectorAll('[data-unread-count]').forEach((element) => {
      if (unreadCount > 0) {
        element.textContent = String(unreadCount);
        element.hidden = false;
      } else {
        element.hidden = true;
      }
    });
  };

  const showToast = (message, tone = 'info') => {
    const container = document.getElementById('panelToastContainer');
    if (!container || !window.bootstrap?.Toast) {
      return;
    }

    const toast = document.createElement('div');
    toast.className = `toast panel-toast panel-toast--${tone}`;
    toast.role = 'status';
    toast.ariaLive = 'polite';
    toast.ariaAtomic = 'true';
    toast.innerHTML = `
      <div class="toast-body">
        <div class="panel-toast-message">${message}</div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
      </div>
    `;

    container.appendChild(toast);
    const instance = new window.bootstrap.Toast(toast, { delay: 3500 });
    toast.addEventListener('hidden.bs.toast', () => toast.remove());
    instance.show();
  };

  window.panelShowToast = showToast;

  document.querySelectorAll('[data-ajax-form]').forEach((form) => {
    form.addEventListener('submit', async (event) => {
      event.preventDefault();

      const submitButton = form.querySelector('[type="submit"]');
      submitButton?.setAttribute('disabled', 'disabled');

      try {
        const response = await fetch(form.action, {
          method: form.method || 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
          },
          body: new FormData(form),
          credentials: 'same-origin',
        });

        const payload = await response.json();
        if (!response.ok || payload.success === false) {
          throw new Error(payload.error || 'Unable to complete this action.');
        }

        if (typeof payload.unreadCount === 'number') {
          updateUnreadCounters(payload.unreadCount);
        }

        if (form.dataset.markAllNotifications !== undefined) {
          document.querySelectorAll('[data-notification-item]').forEach((item) => item.classList.remove('is-unread'));
          const dots = document.querySelectorAll('[data-panel-unread-marker]');
          dots.forEach((item) => item.remove());
        }

        showToast(form.dataset.successMessage || 'Data saved successfully', 'success');
      } catch (error) {
        showToast(error.message || 'Something went wrong.', 'error');
      } finally {
        submitButton?.removeAttribute('disabled');
      }
    });
  });

  if (window.bootstrap?.Toast) {
    document.querySelectorAll('.panel-toast[data-autoshow="true"]').forEach((node) => {
      const instance = new window.bootstrap.Toast(node, { delay: 4000 });
      instance.show();
    });
  }
})();
