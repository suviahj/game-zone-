/* ============================================================
   GameZone — Lógica JavaScript (Vanilla JS)
   js/main.js
   Implementa los 7 ejercicios de JavaScript sobre HTML5 puro:
     1. Alerta de bienvenida en Inicio (sessionStorage)
     2. Validación del formulario de Contacto con errores inline
     3. Reloj y fecha en tiempo real (new Date + setInterval)
     4. Menús interactivos / acordeón en FAQ y header
     5. Galería de imágenes con Anterior / Siguiente / miniaturas
     6. Cambio de tema claro / oscuro (localStorage + clase .light)
     7. Resumen previo de Contacto conservando los datos al editar
   ============================================================ */

(function () {
  "use strict";

  /* ── Ejercicio 6: Aplicar tema guardado lo antes posible ── */
  const THEME_KEY = "gz-theme";
  const savedTheme = localStorage.getItem(THEME_KEY);
  if (savedTheme === "light") {
    document.documentElement.classList.add("light");
  }

  document.addEventListener("DOMContentLoaded", function () {
    initWelcomeAlert();
    initClock();
    initNavigation();
    initThemeToggle();
    initFaqAccordion();
    initGallery();
    initContactForm();
    initGuidesFilter();
    initBlogComments();
  });

  /* ── Ejercicio 1: Alerta de bienvenida al cargar Inicio ─── */
  function initWelcomeAlert() {
    if (document.body.dataset.page !== "home") return;
    if (!sessionStorage.getItem("gz-welcomed")) {
      sessionStorage.setItem("gz-welcomed", "1");
      alert("¡Bienvenido a GameZone! Noticias y reseñas de videojuegos.");
    }
  }

  /* ── Ejercicio 3: Fecha y hora en tiempo real ────────────── */
  function initClock() {
    const clockEl = document.getElementById("gz-clock-text");
    if (!clockEl) return;

    function updateClock() {
      const ahora = new Date();
      const fecha = ahora.toLocaleDateString("es-AR", {
        day: "2-digit",
        month: "2-digit",
        year: "numeric",
      });
      const hora = ahora.toLocaleTimeString("es-AR");
      clockEl.textContent = "Fecha y hora actual: " + fecha + " " + hora;
    }

    updateClock();
    const intervalId = setInterval(updateClock, 1000);
    window.addEventListener("beforeunload", function () {
      clearInterval(intervalId);
    });
  }

  /* ── Navegación: Dropdown "Más" y Menú móvil ─────────────── */
  function initNavigation() {
    const moreBtn = document.getElementById("gz-more-btn");
    const moreMenu = document.getElementById("gz-more-menu");
    const mobileBtn = document.getElementById("gz-mobile-btn");
    const mobileMenu = document.getElementById("gz-mobile-menu");

    if (moreBtn && moreMenu) {
      moreBtn.addEventListener("click", function (e) {
        e.stopPropagation();
        const isOpen = !moreMenu.classList.contains("hidden");
        moreMenu.classList.toggle("hidden", isOpen);
        moreBtn.setAttribute("aria-expanded", String(!isOpen));
      });

      document.addEventListener("click", function (e) {
        if (!moreMenu.contains(e.target) && e.target !== moreBtn) {
          moreMenu.classList.add("hidden");
          moreBtn.setAttribute("aria-expanded", "false");
        }
      });

      document.addEventListener("keydown", function (e) {
        if (e.key === "Escape") {
          moreMenu.classList.add("hidden");
          moreBtn.setAttribute("aria-expanded", "false");
        }
      });
    }

    if (mobileBtn && mobileMenu) {
      mobileBtn.addEventListener("click", function () {
        const isOpen = !mobileMenu.classList.contains("hidden");
        mobileMenu.classList.toggle("hidden", isOpen);
        mobileBtn.setAttribute("aria-expanded", String(!isOpen));
      });
    }
  }

  /* ── Ejercicio 6: Cambio de tema claro / oscuro ─────────── */
  function initThemeToggle() {
    const buttons = [
      document.getElementById("gz-theme-toggle"),
      document.getElementById("gz-theme-toggle-mobile"),
    ].filter(Boolean);

    if (buttons.length === 0) return;

    function syncThemeButtons() {
      const isLight = document.documentElement.classList.contains("light");
      buttons.forEach(function (btn) {
        btn.textContent = isLight ? "🌙 Modo oscuro" : "☀️ Modo claro";
        btn.setAttribute(
          "title",
          isLight ? "Cambiar a modo oscuro" : "Cambiar a modo claro"
        );
      });
    }

    syncThemeButtons();

    buttons.forEach(function (btn) {
      btn.addEventListener("click", function () {
        const isLight = document.documentElement.classList.toggle("light");
        localStorage.setItem(THEME_KEY, isLight ? "light" : "dark");
        syncThemeButtons();
      });
    });
  }

  /* ── Ejercicio 4: Acordeón interactivo en FAQ ───────────── */
  function initFaqAccordion() {
    const triggers = document.querySelectorAll(".gz-faq-btn");
    if (triggers.length === 0) return;

    triggers.forEach(function (btn) {
      btn.addEventListener("click", function () {
        const targetId = btn.getAttribute("aria-controls");
        const panel = targetId ? document.getElementById(targetId) : null;
        if (!panel) return;

        const isOpen = btn.getAttribute("aria-expanded") === "true";

        triggers.forEach(function (otherBtn) {
          const otherId = otherBtn.getAttribute("aria-controls");
          const otherPanel = otherId ? document.getElementById(otherId) : null;
          otherBtn.setAttribute("aria-expanded", "false");
          if (otherPanel) otherPanel.classList.add("hidden");
        });

        if (!isOpen) {
          btn.setAttribute("aria-expanded", "true");
          panel.classList.remove("hidden");
        }
      });
    });
  }

  /* ── Ejercicio 5: Galería de imágenes ───────────────────── */
  function initGallery() {
    const mainImg = document.getElementById("gz-gallery-img");
    if (!mainImg) return;

    const galleryItems = [
      {
        url: "https://images.unsplash.com/photo-1677734061352-15ae4fcafd10?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxjeWJlcnB1bmslMjBnYW1lJTIwc2NyZWVufGVufDF8fHx8MTc3NjI4MTE1OXww&ixlib=rb-4.1.0&q=80&w=1080",
        title: "Cyberpunk Chronicles",
        genre: "RPG",
        rating: "9.5",
      },
      {
        url: "https://images.unsplash.com/photo-1759688168277-185a0c623968?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxmYW50YXN5JTIwcnBnJTIwZ2FtZSUyMGFydHxlbnwxfHx8fDE3NzYzNzE2MDR8MA&ixlib=rb-4.1.0&q=80&w=1080",
        title: "Fantasy Realm",
        genre: "RPG",
        rating: "9.4",
      },
      {
        url: "https://images.unsplash.com/photo-1762219214303-7e198a76d18e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxob3Jyb3IlMjBnYW1lJTIwYXRtb3NwaGVyZXxlbnwxfHx8fDE3NzYzNzE2MDR8MA&ixlib=rb-4.1.0&q=80&w=1080",
        title: "Shadows of Fear",
        genre: "Terror",
        rating: "9.3",
      },
      {
        url: "https://images.unsplash.com/photo-1723360480597-d21deccaf3d0?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyYWNpbmclMjBnYW1lJTIwY2FyfGVufDF8fHx8MTc3NjM2NTM4OHww&ixlib=rb-4.1.0&q=80&w=1080",
        title: "Racing Legends",
        genre: "Carreras",
        rating: "9.1",
      },
      {
        url: "https://images.unsplash.com/photo-1749069747831-782bda8853ad?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxhY3Rpb24lMjBnYW1lJTIwc2NyZWVuc2hvdHxlbnwxfHx8fDE3NzYzNzE2MDN8MA&ixlib=rb-4.1.0&q=80&w=1080",
        title: "Battle Royale Elite",
        genre: "Acción",
        rating: "9.0",
      },
      {
        url: "https://images.unsplash.com/photo-1633499737221-5e3406d4d952?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxwbGF5c3RhdGlvbiUyMGNvbnRyb2xsZXIlMjBkYXJrfGVufDF8fHx8MTc3NjM3MTYwM3ww&ixlib=rb-4.1.0&q=80&w=1080",
        title: "Sports Arena 2026",
        genre: "Deportes",
        rating: "8.9",
      },
      {
        url: "https://images.unsplash.com/photo-1616093700899-dddbfc0fe7d4?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxnYW1pbmclMjBzZXR1cCUyMG5lb24lMjBsaWdodHN8ZW58MXx8fHwxNzc2MjcyNjMxfDA&ixlib=rb-4.1.0&q=80&w=1080",
        title: "Strategy Master",
        genre: "Estrategia",
        rating: "8.8",
      },
      {
        url: "https://images.unsplash.com/photo-1702834000621-76c4a9d15868?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxlc3BvcnRzJTIwcGxheWVyJTIwa2V5Ym9hcmR8ZW58MXx8fHwxNzc2MzcxNjAyfDA&ixlib=rb-4.1.0&q=80&w=1080",
        title: "Esports Arena",
        genre: "Competitivo",
        rating: "8.7",
      },
    ];

    const titleEl = document.getElementById("gz-gallery-title");
    const metaEl = document.getElementById("gz-gallery-meta");
    const counterEl = document.getElementById("gz-gallery-counter");
    const thumbs = document.querySelectorAll(".gz-thumb-btn");
    const prevBtns = document.querySelectorAll("[data-gallery-prev]");
    const nextBtns = document.querySelectorAll("[data-gallery-next]");

    let current = 0;

    function renderGallery(index) {
      current = (index + galleryItems.length) % galleryItems.length;
      const item = galleryItems[current];

      mainImg.src = item.url;
      mainImg.alt = "Portada del videojuego " + item.title + " – género " + item.genre;
      if (titleEl) titleEl.textContent = item.title;
      if (metaEl) metaEl.textContent = item.genre + " · ★ " + item.rating;
      if (counterEl) counterEl.textContent = current + 1 + " / " + galleryItems.length;

      thumbs.forEach(function (thumb, idx) {
        thumb.classList.toggle("active", idx === current);
      });
    }

    prevBtns.forEach(function (btn) {
      btn.addEventListener("click", function () {
        renderGallery(current - 1);
      });
    });

    nextBtns.forEach(function (btn) {
      btn.addEventListener("click", function () {
        renderGallery(current + 1);
      });
    });

    thumbs.forEach(function (thumb, idx) {
      thumb.addEventListener("click", function () {
        renderGallery(idx);
      });
    });

    document.addEventListener("keydown", function (e) {
      if (e.key === "ArrowLeft") renderGallery(current - 1);
      if (e.key === "ArrowRight") renderGallery(current + 1);
    });

    renderGallery(0);
  }

  /* ── Ejercicios 2 y 7: Validación / contador en Contacto ───── */
  function initContactForm() {
    const form = document.getElementById("gz-contact-form");
    if (!form) return;

    const charCount = document.getElementById("comentarios-count");
    const comentariosInput = document.getElementById("comentarios");
    if (comentariosInput && charCount) {
      comentariosInput.addEventListener("input", function () {
        charCount.textContent = comentariosInput.value.length + " / 300 caracteres";
      });
    }

    /* En Clase 5, la validación y el envío POST se procesan en PHP */
    if (form.dataset.serverPost === "true") return;

    const stepForm = document.getElementById("contact-form-step");
    const stepSummary = document.getElementById("contact-summary-step");
    const stepDone = document.getElementById("contact-done-step");

    const fields = {
      nombre: document.getElementById("nombre"),
      correo: document.getElementById("correo"),
      edad: document.getElementById("edad"),
      pais: document.getElementById("pais"),
      comentarios: document.getElementById("comentarios"),
    };

    const confirmBtn = document.getElementById("btn-confirm-send");
    const backBtn = document.getElementById("btn-back-edit");
    const newMsgBtn = document.getElementById("btn-new-message");

    function validateField(name) {
      const value = fields[name] ? fields[name].value : "";
      if (name === "nombre") {
        const t = value.trim();
        if (!t) return "El nombre es obligatorio.";
        if (t.length < 3) return "El nombre debe tener al menos 3 caracteres.";
        if (t.length > 50) return "El nombre no puede superar los 50 caracteres.";
      }
      if (name === "correo") {
        const t = value.trim();
        if (!t) return "El correo electrónico es obligatorio.";
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(t)) {
          return "Ingresá un correo electrónico válido (ej: usuario@dominio.com).";
        }
      }
      if (name === "edad" && value !== "") {
        const n = Number(value);
        if (!Number.isInteger(n) || n < 13) {
          return "La edad mínima permitida es 13 años.";
        }
        if (n > 100) {
          return "La edad máxima permitida es 100 años.";
        }
      }
      if (name === "pais") {
        if (!value) return "Seleccioná un país de la lista.";
      }
      if (name === "comentarios") {
        const t = value.trim();
        if (!t) return "El comentario es obligatorio.";
        if (t.length < 10) return "El comentario debe tener al menos 10 caracteres.";
        if (t.length > 300) return "El comentario no puede superar los 300 caracteres.";
      }
      return "";
    }

    function showError(name, msg) {
      const input = fields[name];
      const errBox = document.getElementById(name + "-error");
      if (!input || !errBox) return;

      if (msg) {
        input.classList.add("is-invalid");
        input.setAttribute("aria-invalid", "true");
        errBox.textContent = "⚠ " + msg;
        errBox.classList.remove("hidden");
      } else {
        input.classList.remove("is-invalid");
        input.setAttribute("aria-invalid", "false");
        errBox.textContent = "";
        errBox.classList.add("hidden");
      }
    }

    function clearAllErrors() {
      Object.keys(fields).forEach(function (name) {
        showError(name, "");
      });
    }

    function showStep(step) {
      stepForm.classList.toggle("hidden", step !== "form");
      stepSummary.classList.toggle("hidden", step !== "summary");
      stepDone.classList.toggle("hidden", step !== "done");
      window.scrollTo({ top: 0, behavior: "smooth" });
    }

    Object.keys(fields).forEach(function (name) {
      const el = fields[name];
      if (!el) return;
      el.addEventListener("blur", function () {
        showError(name, validateField(name));
      });
    });

    if (fields.comentarios && charCount) {
      fields.comentarios.addEventListener("input", function () {
        charCount.textContent = fields.comentarios.value.length + " / 300 caracteres";
      });
    }

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      let hasErrors = false;

      Object.keys(fields).forEach(function (name) {
        const msg = validateField(name);
        showError(name, msg);
        if (msg) hasErrors = true;
      });

      if (hasErrors) return;

      document.getElementById("sum-nombre").textContent = fields.nombre.value.trim();
      document.getElementById("sum-correo").textContent = fields.correo.value.trim();
      document.getElementById("sum-edad").textContent = fields.edad.value || "No especificada";
      document.getElementById("sum-pais").textContent = fields.pais.value;
      document.getElementById("sum-comentarios").textContent = fields.comentarios.value.trim();
      document.getElementById("done-nombre").textContent = fields.nombre.value.trim();

      showStep("summary");
    });

    form.addEventListener("reset", function () {
      clearAllErrors();
      if (charCount) charCount.textContent = "0 / 300 caracteres";
    });

    /* Volver a editar: los inputs siguen intactos en el DOM sin perder datos */
    if (backBtn) {
      backBtn.addEventListener("click", function () {
        showStep("form");
      });
    }

    if (confirmBtn) {
      confirmBtn.addEventListener("click", function () {
        showStep("done");
      });
    }

    if (newMsgBtn) {
      newMsgBtn.addEventListener("click", function () {
        form.reset();
        clearAllErrors();
        if (charCount) charCount.textContent = "0 / 300 caracteres";
        showStep("form");
      });
    }
  }

  /* ── Buscador y filtros en Guías ────────────────────────── */
  function initGuidesFilter() {
    const searchInput = document.getElementById("guides-search");
    const guideCards = document.querySelectorAll("[data-guide-card]");
    const topicChips = document.querySelectorAll("[data-topic-chip]");
    const emptyMsg = document.getElementById("guides-empty");
    if (!searchInput || guideCards.length === 0) return;

    function filterGuides(query) {
      const q = query.trim().toLowerCase();
      let visible = 0;

      guideCards.forEach(function (card) {
        const text = (card.textContent || "").toLowerCase();
        const match = !q || text.includes(q);
        card.classList.toggle("hidden", !match);
        if (match) visible++;
      });

      if (emptyMsg) {
        emptyMsg.classList.toggle("hidden", visible > 0);
      }
    }

    searchInput.addEventListener("input", function () {
      topicChips.forEach(function (c) { c.classList.remove("active"); });
      filterGuides(searchInput.value);
    });

    topicChips.forEach(function (chip) {
      chip.addEventListener("click", function () {
        const topic = chip.dataset.topicChip || "";
        const isAlready = chip.classList.contains("active");
        topicChips.forEach(function (c) { c.classList.remove("active"); });

        if (isAlready) {
          searchInput.value = "";
          filterGuides("");
        } else {
          chip.classList.add("active");
          searchInput.value = topic;
          filterGuides(topic);
        }
      });
    });
  }

  /* ── Comentarios interactivos en Blog ───────────────────── */
  function initBlogComments() {
    const form = document.getElementById("blog-comment-form");
    const list = document.getElementById("blog-comments-list");
    if (!form || !list) return;

    /* En Clase 5, los comentarios POST se procesan en el servidor PHP */
    if (form.dataset.serverPost === "true") return;

    const authorInput = document.getElementById("blog-author");
    const textInput = document.getElementById("blog-text");
    const errEl = document.getElementById("blog-comment-error");

    form.addEventListener("submit", function (e) {
      e.preventDefault();
      const author = authorInput.value.trim();
      const text = textInput.value.trim();

      if (!author || !text) {
        errEl.textContent = "⚠ Completá tu nombre/alias y el comentario antes de publicar.";
        errEl.classList.remove("hidden");
        return;
      }

      errEl.classList.add("hidden");

      const item = document.createElement("div");
      item.className = "gz-card gz-card-padded";

      const h3 = document.createElement("h3");
      h3.className = "gz-text-purple";
      h3.style.fontSize = "1rem";
      h3.textContent = author + " ";

      const span = document.createElement("span");
      span.className = "gz-text-muted gz-text-sm";
      span.style.fontWeight = "400";
      span.textContent = "· Recién publicado";
      h3.appendChild(span);

      const p = document.createElement("p");
      p.className = "gz-text-sm";
      p.style.marginBottom = "0";
      p.textContent = text;

      item.appendChild(h3);
      item.appendChild(p);
      list.prepend(item);

      form.reset();
    });
  }
})();
