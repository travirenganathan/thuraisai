document.addEventListener("DOMContentLoaded", function () {
  // 1. Mobile navigation drawer
  var toggle = document.getElementById("taip-mobile-toggle");
  var drawer = document.getElementById("taip-mobile-drawer");
  if (toggle && drawer) {
    toggle.addEventListener("click", function () {
      var isHidden = drawer.hasAttribute("hidden");
      if (isHidden) {
        drawer.removeAttribute("hidden");
        toggle.setAttribute("aria-expanded", "true");
      } else {
        drawer.setAttribute("hidden", "");
        toggle.setAttribute("aria-expanded", "false");
      }
    });
  }

  // 2. Courses Accordion
  document.querySelectorAll("[data-taip-accordion]").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var targetId = btn.getAttribute("data-taip-accordion");
      var panel = document.getElementById(targetId);
      if (!panel) return;
      var wasHidden = panel.hasAttribute("hidden");
      document.querySelectorAll(".taip-accordion-panel").forEach(function (p) {
        p.setAttribute("hidden", "");
      });
      document.querySelectorAll("[data-taip-accordion]").forEach(function (b) {
        b.setAttribute("aria-expanded", "false");
      });
      if (wasHidden) {
        panel.removeAttribute("hidden");
        btn.setAttribute("aria-expanded", "true");
      }
    });
  });

  // 3. Faculty Detail Modal
  var modal = document.getElementById("taip-faculty-modal");
  var modalClose = document.getElementById("taip-modal-close");
  if (modal) {
    document.querySelectorAll("[data-taip-faculty]").forEach(function (card) {
      card.addEventListener("click", function () {
        document.getElementById("taip-modal-role").textContent = card.getAttribute("data-role") || "";
        document.getElementById("taip-modal-name").textContent = card.getAttribute("data-name") || "";
        document.getElementById("taip-modal-disc").textContent = card.getAttribute("data-disc") || "";
        document.getElementById("taip-modal-bio").textContent = card.getAttribute("data-bio") || "";
        modal.removeAttribute("hidden");
      });
    });
    if (modalClose) {
      modalClose.addEventListener("click", function () {
        modal.setAttribute("hidden", "");
      });
    }
    modal.addEventListener("click", function (e) {
      if (e.target === modal) modal.setAttribute("hidden", "");
    });
  }

  // 3b. Course Grade Tabs (works in page or inside Syllabus modal via delegation)
  document.addEventListener("click", function (e) {
    var btn = e.target.closest("[data-taip-grade-target]");
    if (!btn) return;
    var group = btn.getAttribute("data-taip-grade-group");
    var targetId = btn.getAttribute("data-taip-grade-target");
    var scope = btn.closest(".taip-modal") || document;
    scope.querySelectorAll('[data-taip-grade-group="' + group + '"]').forEach(function (b) {
      b.classList.remove("is-active");
    });
    btn.classList.add("is-active");
    scope.querySelectorAll('[data-taip-grade-panel="' + group + '"]').forEach(function (p) {
      if (p.id === targetId) {
        p.removeAttribute("hidden");
      } else {
        p.setAttribute("hidden", "");
      }
    });
  });

  // 3c. Course Syllabus Modal Viewer
  var courseModal = document.getElementById("taip-course-modal");
  var courseBody = document.getElementById("taip-course-modal-body");
  var courseTitle = document.getElementById("taip-course-modal-title");
  var courseClose = document.getElementById("taip-course-modal-close");
  if (courseModal && courseBody) {
    document.querySelectorAll("[data-taip-course-tpl]").forEach(function (trigger) {
      trigger.addEventListener("click", function () {
        var tpl = document.getElementById(trigger.getAttribute("data-taip-course-tpl"));
        if (!tpl) return;
        if (courseTitle) {
          courseTitle.textContent = trigger.getAttribute("data-taip-course-title") || "";
        }
        courseBody.innerHTML = tpl.innerHTML;
        courseModal.removeAttribute("hidden");
      });
    });
    if (courseClose) {
      courseClose.addEventListener("click", function () {
        courseModal.setAttribute("hidden", "");
      });
    }
    courseModal.addEventListener("click", function (e) {
      if (e.target === courseModal) courseModal.setAttribute("hidden", "");
    });
  }

  // 4. Filter Pills (News & Gallery)
  document.querySelectorAll("[data-taip-filter]").forEach(function (pill) {
    pill.addEventListener("click", function () {
      var group = pill.getAttribute("data-group");
      var value = pill.getAttribute("data-taip-filter");
      document.querySelectorAll('[data-group="' + group + '"]').forEach(function (b) {
        b.classList.remove("is-active");
      });
      pill.classList.add("is-active");
      document.querySelectorAll('[data-filter-item="' + group + '"]').forEach(function (item) {
        var cat = item.getAttribute("data-cat");
        if (value === "all" || cat === value) {
          item.removeAttribute("hidden");
        } else {
          item.setAttribute("hidden", "");
        }
      });
    });
  });

  // 5. Fullscreen Image / Clipping Zoom Lightbox
  var zoomModal = document.getElementById("taip-zoom-modal");
  var zoomImg = document.getElementById("taip-zoom-img");
  var zoomClose = document.getElementById("taip-zoom-close");
  if (zoomModal && zoomImg) {
    document.querySelectorAll("[data-taip-zoom]").forEach(function (btn) {
      btn.addEventListener("click", function () {
        zoomImg.src = btn.getAttribute("data-taip-zoom") || "";
        zoomModal.removeAttribute("hidden");
      });
    });
    if (zoomClose) {
      zoomClose.addEventListener("click", function () {
        zoomModal.setAttribute("hidden", "");
      });
    }
    zoomModal.addEventListener("click", function (e) {
      if (e.target === zoomModal) zoomModal.setAttribute("hidden", "");
    });
  }
});
