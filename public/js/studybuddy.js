/* ==========================================================================
   StudyBuddy Core UI Interactions (Vanilla JS — Zero jQuery)
   ========================================================================== */

(function () {
  'use strict';

  const csrfToken = () =>
    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

  // Toast Notifications
  window.sbToast = function (message, variant = 'default') {
    const region = document.getElementById('sb-toast-region');
    if (!region) return;

    const toast = document.createElement('div');
    toast.className = `sb-toast ${variant === 'success' ? 'is-success' : variant === 'danger' ? 'is-danger' : ''}`;
    toast.setAttribute('role', 'status');

    const text = document.createElement('span');
    text.textContent = message;
    toast.appendChild(text);

    const closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.setAttribute('aria-label', 'Tutup');
    closeBtn.style.cssText =
      'background:transparent;border:0;color:rgba(255,255,255,0.8);font-size:1rem;line-height:1;padding:2px 4px;';
    closeBtn.textContent = '×';
    closeBtn.addEventListener('click', () => toast.remove());
    toast.appendChild(closeBtn);

    region.appendChild(toast);
    setTimeout(() => {
      if (toast.isConnected) toast.remove();
    }, 3800);
  };

  // Modal Open / Close Helpers
  window.sbOpenModal = function (id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    const firstInput = modal.querySelector('input:not([type="hidden"]), textarea, select');
    if (firstInput) setTimeout(() => firstInput.focus(), 40);
  };

  window.sbCloseModal = function (id) {
    const modal = typeof id === 'string' ? document.getElementById(id) : id;
    if (!modal) return;
    modal.classList.remove('is-open');
    if (!document.querySelector('.sb-modal.is-open')) {
      document.body.style.overflow = '';
    }
  };

  // Reusable Confirm Dialog
  let pendingConfirmCallback = null;

  window.sbConfirm = function ({ title, message, confirmLabel = 'Hapus', onConfirm }) {
    const titleEl = document.getElementById('sb-confirm-modal-title');
    const msgEl = document.getElementById('sb-confirm-message');
    const btnEl = document.getElementById('sb-confirm-submit');
    if (!titleEl || !msgEl || !btnEl) {
      if (window.confirm(message)) onConfirm();
      return;
    }

    titleEl.textContent = title || 'Konfirmasi';
    msgEl.textContent = message || 'Apakah Anda yakin ingin melanjutkan?';
    btnEl.textContent = confirmLabel;
    pendingConfirmCallback = onConfirm;
    window.sbOpenModal('sb-confirm-modal');
  };

  // Helper for JSON Fetch
  window.sbFetch = async function (url, options = {}) {
    const headers = {
      Accept: 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': csrfToken(),
      ...(options.headers || {}),
    };

    const response = await fetch(url, { ...options, headers });
    let payload = null;
    try {
      payload = await response.json();
    } catch (_) {
      payload = null;
    }

    if (!response.ok) {
      let errorMsg = payload?.error || payload?.message || 'Terjadi kesalahan. Silakan coba lagi.';
      if (payload?.errors) {
        const firstKey = Object.keys(payload.errors)[0];
        if (firstKey && payload.errors[firstKey]?.[0]) {
          errorMsg = payload.errors[firstKey][0];
        }
      }
      throw new Error(errorMsg);
    }

    return payload;
  };

  document.addEventListener('DOMContentLoaded', () => {
    // 1. Desktop Collapsible Sidebar
    const collapseBtn = document.getElementById('sb-sidebar-collapse');
    if (localStorage.getItem('sb_sidebar_collapsed') === '1' && window.innerWidth > 1024) {
      document.body.classList.add('sb-sidebar-collapsed');
    }
    if (collapseBtn) {
      collapseBtn.addEventListener('click', () => {
        document.body.classList.toggle('sb-sidebar-collapsed');
        const isCollapsed = document.body.classList.contains('sb-sidebar-collapsed');
        localStorage.setItem('sb_sidebar_collapsed', isCollapsed ? '1' : '0');
      });
    }

    // 2. Mobile Drawer
    const sidebar = document.getElementById('sb-sidebar');
    const backdrop = document.getElementById('sb-drawer-backdrop');
    const openDrawer = () => {
      sidebar?.classList.add('is-open');
      backdrop?.classList.add('is-open');
    };
    const closeDrawer = () => {
      sidebar?.classList.remove('is-open');
      backdrop?.classList.remove('is-open');
    };

    document.querySelectorAll('[data-sb-drawer-open]').forEach((btn) => {
      btn.addEventListener('click', openDrawer);
    });
    document.querySelectorAll('[data-sb-drawer-close]').forEach((btn) => {
      btn.addEventListener('click', closeDrawer);
    });
    backdrop?.addEventListener('click', closeDrawer);

    // 3. Modal Triggers & Closers
    document.addEventListener('click', (e) => {
      const opener = e.target.closest('[data-sb-modal-open]');
      if (opener) {
        window.sbOpenModal(opener.getAttribute('data-sb-modal-open'));
        return;
      }

      const closer = e.target.closest('[data-sb-modal-close]');
      if (closer) {
        const modal = closer.closest('.sb-modal');
        if (modal) window.sbCloseModal(modal);
      }
    });

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        const openModal = document.querySelector('.sb-modal.is-open');
        if (openModal) window.sbCloseModal(openModal);
        closeDrawer();
      }
    });

    // Confirm Modal Submit
    const confirmSubmitBtn = document.getElementById('sb-confirm-submit');
    confirmSubmitBtn?.addEventListener('click', async () => {
      if (typeof pendingConfirmCallback !== 'function') return;
      const fn = pendingConfirmCallback;
      confirmSubmitBtn.disabled = true;
      try {
        await fn();
        window.sbCloseModal('sb-confirm-modal');
      } finally {
        confirmSubmitBtn.disabled = false;
        pendingConfirmCallback = null;
      }
    });

    // 4. Password Visibility Toggle
    document.querySelectorAll('[data-sb-password-toggle]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const targetId = btn.getAttribute('data-sb-password-toggle');
        const input = document.getElementById(targetId);
        if (!input) return;
        const showing = input.type === 'text';
        input.type = showing ? 'password' : 'text';
        btn.setAttribute('aria-pressed', showing ? 'false' : 'true');
      });
    });

    // 5. Inline Category Select Update on Catatan Card
    document.addEventListener('change', async (e) => {
      const select = e.target.closest('[data-sb-catatan-kategori]');
      if (!select) return;
      const catatanId = select.getAttribute('data-sb-catatan-kategori');
      const kategoriId = select.value;
      select.disabled = true;

      try {
        const res = await window.sbFetch(`/catatan/${catatanId}/update-kategori`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ kategori_id: kategoriId }),
        });
        window.sbToast(res?.message || 'Kategori diperbarui.', 'success');
      } catch (err) {
        window.sbToast(err.message, 'danger');
      } finally {
        select.disabled = false;
      }
    });

    // 6. Quick Toggle Task Status (Checkbox)
    document.addEventListener('click', async (e) => {
      const checkBtn = e.target.closest('[data-sb-toggle-tugas]');
      if (!checkBtn) return;

      const tugasId = checkBtn.getAttribute('data-sb-toggle-tugas');
      const desk = checkBtn.getAttribute('data-desk');
      const tenggat = checkBtn.getAttribute('data-tenggat');
      const prioritas = checkBtn.getAttribute('data-prioritas');
      const currentStatus = Number(checkBtn.getAttribute('data-status')) === 1 ? 1 : 0;
      const nextStatus = currentStatus === 1 ? 0 : 1;

      checkBtn.disabled = true;
      try {
        const res = await window.sbFetch(`/tugas/${tugasId}`, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            DESK_TUGAS: desk,
            TENGGAT_WAKTU: tenggat,
            STATUS: nextStatus,
            Skala_Prioritas: Number(prioritas),
          }),
        });
        window.sbToast(res?.message || 'Status tugas diperbarui.', 'success');
        window.location.reload();
      } catch (err) {
        window.sbToast(err.message, 'danger');
        checkBtn.disabled = false;
      }
    });

    // 7. Edit Catatan Modal Trigger
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-sb-edit-catatan]');
      if (!btn) return;
      const form = document.getElementById('sb-edit-catatan-form');
      if (!form) return;

      const id = btn.getAttribute('data-sb-edit-catatan');
      form.action = `/updateCatatan/${id}`;
      document.getElementById('edit-catatan-kegiatan').value = btn.getAttribute('data-kegiatan') || '';
      document.getElementById('edit-catatan-hari').value = btn.getAttribute('data-hari') || '';
      document.getElementById('edit-catatan-kategori').value = btn.getAttribute('data-kategori') || '';
      window.sbOpenModal('sb-edit-catatan-modal');
    });

    // 8. Delete Catatan Trigger
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-sb-delete-catatan]');
      if (!btn) return;
      const id = btn.getAttribute('data-sb-delete-catatan');
      const title = btn.getAttribute('data-title') || 'catatan ini';

      window.sbConfirm({
        title: 'Hapus Jadwal & Catatan?',
        message: `Jadwal "${title}" beserta seluruh tugas di dalamnya akan dihapus permanen.`,
        confirmLabel: 'Ya, Hapus',
        onConfirm: async () => {
          try {
            const res = await window.sbFetch(`/deleteCatatan/${id}`, { method: 'DELETE' });
            window.sbToast(res?.message || 'Catatan dihapus.', 'success');
            window.location.reload();
          } catch (err) {
            window.sbToast(err.message, 'danger');
          }
        },
      });
    });

    // 9. Add Tugas Modal Trigger
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-sb-add-tugas]');
      if (!btn) return;
      const catatanId = btn.getAttribute('data-sb-add-tugas');
      const catatanTitle = btn.getAttribute('data-catatan-title') || '';
      const form = document.getElementById('sb-create-tugas-form');
      if (!form) return;

      form.reset();
      document.getElementById('create-tugas-jadwal-id').value = catatanId;
      const label = document.getElementById('sb-create-tugas-context');
      if (label) label.textContent = catatanTitle ? `Untuk jadwal: ${catatanTitle}` : '';
      window.sbOpenModal('sb-create-tugas-modal');
    });

    const createTugasForm = document.getElementById('sb-create-tugas-form');
    createTugasForm?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = createTugasForm.querySelector('button[type="submit"]');
      submitBtn.disabled = true;
      try {
        const formData = new FormData(createTugasForm);
        const res = await window.sbFetch(createTugasForm.action, {
          method: 'POST',
          body: formData,
        });
        window.sbCloseModal('sb-create-tugas-modal');
        window.sbToast(res?.message || 'Tugas berhasil ditambahkan.', 'success');
        window.location.reload();
      } catch (err) {
        window.sbToast(err.message, 'danger');
        submitBtn.disabled = false;
      }
    });

    // 10. Edit Tugas Modal Trigger & Submit
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-sb-edit-tugas]');
      if (!btn) return;
      const form = document.getElementById('sb-edit-tugas-form');
      if (!form) return;

      const id = btn.getAttribute('data-sb-edit-tugas');
      form.action = `/tugas/${id}`;
      document.getElementById('edit-tugas-desk').value = btn.getAttribute('data-desk') || '';
      document.getElementById('edit-tugas-tenggat').value = btn.getAttribute('data-tenggat') || '';
      document.getElementById('edit-tugas-status').value = btn.getAttribute('data-status') || '0';
      document.getElementById('edit-tugas-prioritas').value = btn.getAttribute('data-prioritas') || '0';
      const catatanField = document.getElementById('edit-tugas-catatan');
      if (catatanField) catatanField.value = btn.getAttribute('data-catatan') || '';
      window.sbOpenModal('sb-edit-tugas-modal');
    });

    const editTugasForm = document.getElementById('sb-edit-tugas-form');
    editTugasForm?.addEventListener('submit', async (e) => {
      e.preventDefault();
      const submitBtn = editTugasForm.querySelector('button[type="submit"]');
      submitBtn.disabled = true;
      try {
        const data = Object.fromEntries(new FormData(editTugasForm).entries());
        const res = await window.sbFetch(editTugasForm.action, {
          method: 'PUT',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(data),
        });
        window.sbCloseModal('sb-edit-tugas-modal');
        window.sbToast(res?.message || 'Tugas berhasil diperbarui.', 'success');
        window.location.reload();
      } catch (err) {
        window.sbToast(err.message, 'danger');
        submitBtn.disabled = false;
      }
    });

    // 11. Delete Tugas Trigger
    document.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-sb-delete-tugas]');
      if (!btn) return;
      const id = btn.getAttribute('data-sb-delete-tugas');
      const title = btn.getAttribute('data-title') || 'tugas ini';

      window.sbConfirm({
        title: 'Hapus Tugas?',
        message: `Tugas "${title}" akan dihapus dari jadwal Anda.`,
        confirmLabel: 'Ya, Hapus',
        onConfirm: async () => {
          try {
            const res = await window.sbFetch(`/deleteTugas/${id}`, { method: 'DELETE' });
            window.sbToast(res?.message || 'Tugas dihapus.', 'success');
            window.location.reload();
          } catch (err) {
            window.sbToast(err.message, 'danger');
          }
        },
      });
    });
  });
})();
