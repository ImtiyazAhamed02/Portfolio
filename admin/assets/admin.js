/**
 * Luxora Portfolio — Admin JavaScript
 */
document.addEventListener('DOMContentLoaded', () => {

  // ─── Mobile Sidebar Toggle ─────────────────────────────
  const sidebar   = document.getElementById('admin-sidebar');
  const toggleBtn = document.getElementById('sidebar-toggle');
  if (toggleBtn && sidebar) {
    toggleBtn.style.display = 'flex';
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('open');
    });
    // Close on outside click
    document.addEventListener('click', (e) => {
      if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
        sidebar.classList.remove('open');
      }
    });
  }

  // ─── Auto-dismiss alerts ───────────────────────────────
  document.querySelectorAll('.adm-alert').forEach(alert => {
    setTimeout(() => {
      alert.style.transition = 'opacity 0.5s ease';
      alert.style.opacity    = '0';
      setTimeout(() => alert.remove(), 500);
    }, 5000);
  });

  // ─── Confirm Deletes ───────────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', (e) => {
      if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
  });

  // ─── Image Preview ─────────────────────────────────────
  document.querySelectorAll('input[type="file"][accept*="image"]').forEach(input => {
    input.addEventListener('change', function() {
      if (!this.files[0]) return;
      const reader = new FileReader();
      reader.onload = (e) => {
        let preview = this.parentElement.querySelector('.file-preview');
        if (!preview) {
          preview = document.createElement('img');
          preview.className = 'file-preview';
          preview.style.cssText = 'max-height:80px;border-radius:8px;margin-top:8px;object-fit:cover;';
          this.parentElement.appendChild(preview);
        }
        preview.src = e.target.result;
      };
      reader.readAsDataURL(this.files[0]);
    });
  });

  // ─── Level range slider live display ──────────────────
  const levelSlider = document.querySelector('input[name="level"]');
  const levelDisp   = document.getElementById('level-display');
  if (levelSlider && levelDisp) {
    levelSlider.addEventListener('input', function() {
      levelDisp.textContent = this.value + '%';
    });
  }

  // ─── Drag-to-reorder (sort order helper hint) ─────────
  // Tables with drag-and-drop sort order — basic hint
  document.querySelectorAll('.sortable-table').forEach(table => {
    const rows   = table.querySelectorAll('tbody tr');
    let dragging = null;
    rows.forEach(row => {
      row.draggable = true;
      row.addEventListener('dragstart', () => { dragging = row; row.style.opacity = '.5'; });
      row.addEventListener('dragend',   () => { row.style.opacity = '1'; dragging = null; });
      row.addEventListener('dragover',  (e) => { e.preventDefault(); });
      row.addEventListener('drop', (e) => {
        e.preventDefault();
        if (dragging && dragging !== row) {
          row.parentNode.insertBefore(dragging, row);
        }
      });
    });
  });

  // ─── Responsive sidebar on resize ─────────────────────
  const resizeHandler = () => {
    if (sidebar && window.innerWidth > 900) {
      sidebar.classList.remove('open');
      if (toggleBtn) toggleBtn.style.display = 'none';
    } else if (toggleBtn) {
      toggleBtn.style.display = 'flex';
    }
  };
  window.addEventListener('resize', resizeHandler);
  resizeHandler();
});
