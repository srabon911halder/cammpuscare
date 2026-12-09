/* ==========================================================================
   CampusCare — Smart Campus Complaint Management System
   File: public/js/campuscare.js
   ========================================================================== */

(function () {
  "use strict";

  const THEME_KEY = "campuscare_theme";

  function applyTheme(theme) {
    const validTheme = theme === "dark" ? "dark" : "light";
    document.documentElement.setAttribute("data-theme", validTheme);
    localStorage.setItem(THEME_KEY, validTheme);

    document.querySelectorAll("[data-theme-label]").forEach((el) => {
      el.textContent = validTheme === "dark" ? "Light Mode" : "Dark Mode";
    });
  }

  function initThemeToggle() {
    const attrTheme = document.documentElement.getAttribute("data-theme");
    const savedTheme = attrTheme || localStorage.getItem(THEME_KEY) || "light";
    applyTheme(savedTheme);

    document.addEventListener("click", (event) => {
      const btn = event.target.closest("[data-toggle-theme]");
      if (!btn) return;
      const current = document.documentElement.getAttribute("data-theme");
      applyTheme(current === "dark" ? "light" : "dark");
    });
  }

  function initSidebarToggle() {
    const backdrop = document.getElementById("ccBackdrop");

    const closeMobileSidebar = () => {
      document.body.classList.remove("cc-sidebar-open");
      if (backdrop) backdrop.classList.remove("show");
    };

    document.addEventListener("click", (event) => {
      const toggleBtn = event.target.closest("[data-toggle-sidebar]");
      if (toggleBtn) {
        if (window.innerWidth < 992) {
          document.body.classList.toggle("cc-sidebar-open");
          if (backdrop) {
            backdrop.classList.toggle(
              "show",
              document.body.classList.contains("cc-sidebar-open")
            );
          }
        } else {
          document.body.classList.toggle("cc-sidebar-collapsed");
        }
        return;
      }

      if (event.target === backdrop) {
        closeMobileSidebar();
      }
    });

    window.addEventListener("resize", () => {
      if (window.innerWidth >= 992) {
        closeMobileSidebar();
      }
    });
  }

  function initImagePreview() {
    document.addEventListener("change", (event) => {
      const input = event.target.closest("[data-image-preview]");
      if (!input || !input.files) return;

      const targetSelector = input.getAttribute("data-image-preview");
      const previewContainer = document.querySelector(targetSelector);
      if (!previewContainer) return;

      previewContainer.innerHTML = "";

      Array.from(input.files).forEach((file) => {
        if (!file.type.startsWith("image/")) return;

        const reader = new FileReader();
        reader.onload = (e) => {
          const img = document.createElement("img");
          img.src = e.target.result;
          img.alt = file.name;
          img.title = file.name;
          previewContainer.appendChild(img);
        };
        reader.readAsDataURL(file);
      });
    });
  }

  function initTableSearch() {
    document.addEventListener("input", (event) => {
      const searchInput = event.target.closest("[data-table-search]");
      if (!searchInput) return;

      const tableSelector = searchInput.getAttribute("data-table-search");
      const table = document.querySelector(tableSelector);
      if (!table) return;

      const query = searchInput.value.trim().toLowerCase();
      const rows = table.querySelectorAll("tbody tr[data-searchable]");

      rows.forEach((row) => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? "" : "none";
      });
    });
  }

  function initConfirmDialogs() {
    document.addEventListener("click", (event) => {
      const trigger = event.target.closest("[data-confirm]");
      if (!trigger) return;

      const message =
        trigger.getAttribute("data-confirm") ||
        "Are you sure you want to proceed with this action?";

      if (!window.confirm(message)) {
        event.preventDefault();
        event.stopImmediatePropagation();
      }
    });
  }

  function initPasswordVisibility() {
    document.addEventListener("click", (event) => {
      const btn = event.target.closest("[data-toggle-password]");
      if (!btn) return;

      const targetId = btn.getAttribute("data-toggle-password");
      const input = document.getElementById(targetId);
      if (!input) return;

      const isPassword = input.getAttribute("type") === "password";
      input.setAttribute("type", isPassword ? "text" : "password");
      btn.textContent = isPassword ? "Hide" : "Show";
    });
  }

  function getToastContainer() {
    let container = document.getElementById("ccToastContainer");
    if (!container) {
      container = document.createElement("div");
      container.id = "ccToastContainer";
      container.className = "cc-toast-container";
      container.setAttribute("aria-live", "polite");
      document.body.appendChild(container);
    }
    return container;
  }

  function showToast(message, type = "info", duration = 4000) {
    const container = getToastContainer();
    const toast = document.createElement("div");
    toast.className = `cc-toast ${type}`;

    const textSpan = document.createElement("span");
    textSpan.textContent = message;

    const closeBtn = document.createElement("button");
    closeBtn.type = "button";
    closeBtn.className = "cc-btn cc-btn-outline cc-btn-sm";
    closeBtn.textContent = "×";
    closeBtn.setAttribute("aria-label", "Dismiss notification");
    closeBtn.addEventListener("click", () => toast.remove());

    toast.appendChild(textSpan);
    toast.appendChild(closeBtn);
    container.appendChild(toast);

    if (duration > 0) {
      window.setTimeout(() => {
        toast.remove();
      }, duration);
    }
  }

  function initAutoDismissAlerts() {
    const alerts = document.querySelectorAll("[data-auto-dismiss]");
    alerts.forEach((alert) => {
      const delay = parseInt(alert.getAttribute("data-auto-dismiss"), 10) || 5000;
      window.setTimeout(() => {
        alert.style.transition = "opacity 0.3s ease";
        alert.style.opacity = "0";
        window.setTimeout(() => alert.remove(), 300);
      }, delay);
    });
  }

  window.CampusCare = {
    toast: showToast,
    applyTheme: applyTheme,
  };

  document.addEventListener("DOMContentLoaded", () => {
    initThemeToggle();
    initSidebarToggle();
    initImagePreview();
    initTableSearch();
    initConfirmDialogs();
    initPasswordVisibility();
    initAutoDismissAlerts();
  });
})();