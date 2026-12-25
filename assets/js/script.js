// Egypt Through Another Lens - all the JavaScript of the website.
// It is split in small parts. Each part starts with a number.

// ---------- 2. Small toast message ----------
function toast(text) {
  var box = document.createElement("div");
  box.className = "toast-msg";
  box.textContent = text;
  document.body.appendChild(box);
  setTimeout(function () { box.classList.add("show"); }, 10);
  setTimeout(function () {
    box.classList.remove("show");
    setTimeout(function () { box.remove(); }, 300);
  }, 2200);
}

// ---------- 3. Saved stories (kept in the browser with localStorage) ----------
function getSaved() {
  try {
    return JSON.parse(localStorage.getItem("lens-saved")) || [];
  } catch (err) {
    return [];
  }
}

function updateSavedUI() {
  var saved = getSaved();
  // numbers in the menu and in the chip
  var navSaved = document.getElementById("navSaved");
  var chipSaved = document.getElementById("chipSaved");
  if (navSaved) { navSaved.textContent = saved.length; }
  if (chipSaved) { chipSaved.textContent = saved.length; }
  // every save button shows if its story is saved
  document.querySelectorAll(".save-btn").forEach(function (btn) {
    var isSaved = saved.indexOf(Number(btn.dataset.id)) !== -1;
    btn.classList.toggle("on", isSaved);
    var icon = btn.querySelector("i");
    if (icon) { icon.className = isSaved ? "bi bi-bookmark-fill" : "bi bi-bookmark"; }
  });
}

document.addEventListener("click", function (e) {
  var btn = e.target.closest(".save-btn");
  if (!btn) { return; }
  var id = Number(btn.dataset.id);
  var saved = getSaved();
  var position = saved.indexOf(id);
  if (position === -1) {
    saved.push(id);
    toast("Story saved");
  } else {
    saved.splice(position, 1);
    toast("Removed from saved");
  }
  localStorage.setItem("lens-saved", JSON.stringify(saved));
  updateSavedUI();
  // If we are looking at the Saved list, refresh it
  if (typeof loadStories === "function" && state.cat === "saved") { loadStories(); }
});

// ---------- 4. Animated counters in the hero ----------
document.querySelectorAll("[data-count]").forEach(function (el) {
  var target = Number(el.dataset.count);
  var current = 0;
  var step = Math.max(1, Math.ceil(target / 40));
  var timer = setInterval(function () {
    current += step;
    if (current >= target) {
      current = target;
      clearInterval(timer);
    }
    el.textContent = current;
  }, 35);
});

// ---------- 5. Reveal on scroll ----------
function watchReveal() {
  var items = document.querySelectorAll(".reveal:not(.show)");
  if (!("IntersectionObserver" in window)) {
    items.forEach(function (item) { item.classList.add("show"); });
    return;
  }
  var watcher = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
        watcher.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });
  items.forEach(function (item) { watcher.observe(item); });
}
watchReveal();

// ---------- 6. The live explorer (search, chips, sort, view) ----------
var explorer = document.getElementById("explorer");
var state = { q: "", cat: 0, sort: "new", view: "grid" };
var loadStories;

if (explorer) {
  var base = explorer.dataset.base;
  var results = document.getElementById("results");
  var searchInput = document.getElementById("searchInput");
  var sortSelect = document.getElementById("sortSelect");
  var emptyState = document.getElementById("emptyState");
  var resultCount = document.getElementById("resultCount");
  var chips = document.querySelectorAll("#chips .chip");

  // Where do we start? (from the link: ?cat=2 or ?saved=1)
  state.cat = explorer.dataset.saved == "1" ? "saved" : Number(explorer.dataset.cat);

  // Make text safe before we put it inside HTML
  function esc(text) {
    var div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
  }

  // Put <mark> around the searched word
  function highlight(text) {
    var safe = esc(text);
    if (state.q === "") { return safe; }
    var word = esc(state.q).replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
    return safe.replace(new RegExp("(" + word + ")", "gi"), "<mark>$1</mark>");
  }

  // Build one card (same design as story_card() in functions.php)
  function cardHtml(p) {
    var link = base + "destination.php?id=" + p.id;
    return '<article class="story-card reveal" data-id="' + p.id + '">' +
      '<a class="card-media" href="' + link + '"><img src="' + base + esc(p.image) + '" alt="' + esc(p.title) + '" loading="lazy">' +
      '<span class="cat-tag"><i class="bi ' + p.icon + '"></i> ' + esc(p.category) + '</span></a>' +
      '<button type="button" class="save-btn" data-id="' + p.id + '" aria-label="Save this story"><i class="bi bi-bookmark"></i></button>' +
      '<div class="card-text"><h3><a href="' + link + '">' + highlight(p.title) + '</a></h3>' +
      '<p>' + highlight(p.intro) + '</p>' +
      '<div class="card-meta"><span><i class="bi bi-calendar3"></i> ' + esc(p.date) + '</span>' +
      '<span><i class="bi bi-clock"></i> ' + p.minutes + ' min</span>' +
      '<a href="' + link + '" class="go">Read <i class="bi bi-arrow-right"></i></a></div></div></article>';
  }

  // Ask the server for the stories (api/stories.php) and draw them
  loadStories = function () {
    var url = base + "api/stories.php?q=" + encodeURIComponent(state.q) + "&sort=" + state.sort;
    if (state.cat === "saved") {
      url += "&ids=" + getSaved().join(",");
    } else {
      url += "&cat=" + state.cat;
    }

    // Saved list is empty: no need to ask the server
    if (state.cat === "saved" && getSaved().length === 0) {
      showStories([]);
      return;
    }

    fetch(url)
      .then(function (response) { return response.json(); })
      .then(function (data) { showStories(data.items); })
      .catch(function () {
        results.innerHTML = "";
        emptyState.style.display = "block";
        emptyState.querySelector("h3").textContent = "Could not load the stories";
      });
  };

  function showStories(items) {
    results.innerHTML = items.map(cardHtml).join("");
    resultCount.textContent = items.length;
    emptyState.style.display = items.length === 0 ? "block" : "none";
    if (items.length === 0) { emptyState.querySelector("h3").textContent = "No stories found"; }
    updateSavedUI();
    watchReveal();
  }

  function markChips() {
    chips.forEach(function (chip) {
      chip.classList.toggle("active", String(chip.dataset.cat) === String(state.cat));
    });
  }

  // Typing in the search box (wait a little after the last key)
  var typingTimer;
  searchInput.addEventListener("input", function () {
    clearTimeout(typingTimer);
    typingTimer = setTimeout(function () {
      state.q = searchInput.value.trim();
      loadStories();
    }, 200);
  });

  // Press "/" anywhere to jump to the search box
  document.addEventListener("keydown", function (e) {
    var typing = document.activeElement && /INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName);
    if (e.key === "/" && !typing) {
      e.preventDefault();
      searchInput.focus();
    }
  });

  chips.forEach(function (chip) {
    chip.addEventListener("click", function () {
      state.cat = chip.dataset.cat === "saved" ? "saved" : Number(chip.dataset.cat);
      markChips();
      loadStories();
    });
  });

  sortSelect.addEventListener("change", function () {
    state.sort = sortSelect.value;
    loadStories();
  });

  // Grid / list view (only when the switch buttons exist)
  var viewGridBtn = document.getElementById("viewGrid");
  var viewListBtn = document.getElementById("viewList");
  if (viewGridBtn && viewListBtn) {
    viewGridBtn.addEventListener("click", function () { setView("grid"); });
    viewListBtn.addEventListener("click", function () { setView("list"); });
  }
  function setView(view) {
    state.view = view;
    results.classList.toggle("list", view === "list");
    if (viewGridBtn && viewListBtn) {
      viewGridBtn.classList.toggle("active", view === "grid");
      viewListBtn.classList.toggle("active", view === "list");
    }
    localStorage.setItem("lens-view", view);
  }
  setView(localStorage.getItem("lens-view") || "grid");

  document.getElementById("resetBtn").addEventListener("click", function () {
    state.q = "";
    state.cat = 0;
    state.sort = "new";
    searchInput.value = "";
    sortSelect.value = "new";
    markChips();
    loadStories();
  });

  markChips();
  updateSavedUI();
  // When we start on Saved, the page has no cards yet, so load them now
  if (state.cat === "saved") { loadStories(); }
}

// ---------- 7. "Surprise me": open a random story ----------
function randomStory() {
  var prefix = explorer ? explorer.dataset.base : "";
  fetch(prefix + "api/stories.php")
    .then(function (response) { return response.json(); })
    .then(function (data) {
      if (data.items.length > 0) {
        var pick = data.items[Math.floor(Math.random() * data.items.length)];
        window.location.href = prefix + "destination.php?id=" + pick.id;
      }
    });
}
["randomBtn", "heroRandom"].forEach(function (id) {
  var btn = document.getElementById(id);
  if (btn) { btn.addEventListener("click", randomStory); }
});

// ---------- 8. Story page: reading bar, text size, share ----------
var readBar = document.getElementById("readBar");
var articleBody = document.getElementById("articleBody");
if (readBar && articleBody) {
  window.addEventListener("scroll", function () {
    var total = document.documentElement.scrollHeight - window.innerHeight;
    var percent = total > 0 ? (window.scrollY / total) * 100 : 0;
    readBar.style.width = percent + "%";
  });

  var size = Number(localStorage.getItem("lens-size")) || 19;
  function applySize() {
    articleBody.style.fontSize = size + "px";
    localStorage.setItem("lens-size", size);
  }
  applySize();
  document.getElementById("fontUp").addEventListener("click", function () {
    if (size < 26) { size += 1; applySize(); }
  });
  document.getElementById("fontDown").addEventListener("click", function () {
    if (size > 15) { size -= 1; applySize(); }
  });

  document.getElementById("shareBtn").addEventListener("click", function () {
    if (navigator.share) {
      navigator.share({ title: document.title, url: window.location.href });
    } else if (navigator.clipboard) {
      navigator.clipboard.writeText(window.location.href).then(function () {
        toast("Link copied");
      });
    }
  });
}

// ---------- 9. Admin: delete confirmation modal, messages, image preview ----------
// Styled navy/gold delete modal. It replaces the browser confirm().
// Safe fallback: if this script never runs, the category delete form still has
// its inline confirm(), so deleting always asks first, and always uses POST.
(function () {
  var delForms = document.querySelectorAll("form.delete-form");
  if (delForms.length == 0) { return; }

  // Build the modal once and add it to the page
  var overlay = document.createElement("div");
  overlay.className = "del-overlay";
  overlay.innerHTML =
    '<div class="del-modal" role="dialog" aria-modal="true">' +
      '<div class="del-icon"><i class="bi bi-trash3"></i></div>' +
      '<h2 class="del-title">Delete?</h2>' +
      '<p class="del-text"></p>' +
      '<div class="del-actions">' +
        '<button type="button" class="btn-soft del-cancel">Cancel</button>' +
        '<button type="button" class="btn-main del-yes">Yes, delete</button>' +
      '</div>' +
    '</div>';
  document.body.appendChild(overlay);

  var delTitle = overlay.querySelector(".del-title");
  var delText = overlay.querySelector(".del-text");
  var currentForm = null;

  function openModal(form) {
    currentForm = form;
    delTitle.textContent = form.getAttribute("data-title") || "Delete?";
    delText.textContent = form.getAttribute("data-msg") || "This cannot be undone.";
    overlay.classList.add("show");
  }
  function closeModal() {
    overlay.classList.remove("show");
    currentForm = null;
  }

  delForms.forEach(function (form) {
    form.removeAttribute("onsubmit"); // the modal replaces the inline confirm
    form.addEventListener("submit", function (e) {
      e.preventDefault();
      openModal(form);
    });
  });

  overlay.querySelector(".del-cancel").addEventListener("click", closeModal);
  overlay.addEventListener("click", function (e) { if (e.target === overlay) { closeModal(); } });
  document.addEventListener("keydown", function (e) { if (e.key === "Escape") { closeModal(); } });
  overlay.querySelector(".del-yes").addEventListener("click", function () {
    if (currentForm) {
      var f = currentForm;
      closeModal();
      f.submit(); // native submit: sends the POST, skips the form handlers
    }
  });
})();

var messageBox = document.querySelector(".message-box");
if (messageBox) {
  setTimeout(function () { messageBox.style.display = "none"; }, 6000);
}

var imageInput = document.getElementById("imageInput");
var imagePreview = document.getElementById("imagePreview");
if (imageInput && imagePreview) {
  imageInput.addEventListener("change", function () {
    var file = imageInput.files[0];
    if (file) {
      imagePreview.src = URL.createObjectURL(file);
      imagePreview.style.display = "block";
    }
  });
}

updateSavedUI();

// ---------- 10. Contact demo form ----------
var contactForm = document.getElementById("contactForm");
if (contactForm) {
  contactForm.addEventListener("submit", function (e) {
    e.preventDefault();
    var name = document.getElementById("contactName").value.trim();
    var email = document.getElementById("contactEmail").value.trim();
    var msg = document.getElementById("contactMsg").value.trim();
    if (name === "" || email === "" || msg === "") {
      toast("Please fill in all the fields");
      return;
    }
    document.getElementById("contactDone").style.display = "block";
    contactForm.reset();
    toast("Message checked. Thank you!");
  });
}

// ---------- 11. Hero photo slider ----------
var heroSlidesBox = document.getElementById("heroSlides");
if (heroSlidesBox && window.heroSlides && window.heroSlides.length > 1) {
  var slides = heroSlidesBox.querySelectorAll(".hero-slide");
  var dots = document.querySelectorAll("#heroDots .hero-dot");
  var featured = document.getElementById("heroFeatured");
  var featuredTitle = document.getElementById("heroFeaturedTitle");
  var current = 0;
  var heroTimer = null;

  function showSlide(n) {
    current = (n + slides.length) % slides.length;
    slides.forEach(function (s, i) { s.classList.toggle("active", i === current); });
    dots.forEach(function (d, i) { d.classList.toggle("active", i === current); });
    if (featured && featuredTitle) {
      featured.href = window.heroSlides[current].link;
      featuredTitle.textContent = window.heroSlides[current].title;
    }
  }
  function restartHero() {
    if (heroTimer) { clearInterval(heroTimer); }
    heroTimer = setInterval(function () { showSlide(current + 1); }, 5000);
  }
  dots.forEach(function (d) {
    d.addEventListener("click", function () { showSlide(parseInt(d.dataset.slide, 10)); restartHero(); });
  });
  var prevBtn = document.getElementById("heroPrev");
  var nextBtn = document.getElementById("heroNext");
  if (prevBtn) { prevBtn.addEventListener("click", function () { showSlide(current - 1); restartHero(); }); }
  if (nextBtn) { nextBtn.addEventListener("click", function () { showSlide(current + 1); restartHero(); }); }
  restartHero();
}

// ---------- 12. Gallery lightbox ----------
var galleryItems = document.querySelectorAll(".gallery-item");
if (galleryItems.length > 0) {
  var lb = document.createElement("div");
  lb.className = "lightbox";
  lb.innerHTML = '<img src="" alt="Photo">'
    + '<button type="button" class="lb-btn lb-close" aria-label="Close"><i class="bi bi-x-lg"></i></button>'
    + '<button type="button" class="lb-btn lb-prev" aria-label="Previous photo"><i class="bi bi-chevron-left"></i></button>'
    + '<button type="button" class="lb-btn lb-next" aria-label="Next photo"><i class="bi bi-chevron-right"></i></button>';
  document.body.appendChild(lb);
  var lbImg = lb.querySelector("img");
  var lbIndex = 0;

  function lbShow(n) {
    lbIndex = (n + galleryItems.length) % galleryItems.length;
    lbImg.src = galleryItems[lbIndex].dataset.full;
  }
  galleryItems.forEach(function (item, i) {
    item.addEventListener("click", function () { lbShow(i); lb.classList.add("open"); });
  });
  lb.querySelector(".lb-close").addEventListener("click", function () { lb.classList.remove("open"); });
  lb.querySelector(".lb-prev").addEventListener("click", function () { lbShow(lbIndex - 1); });
  lb.querySelector(".lb-next").addEventListener("click", function () { lbShow(lbIndex + 1); });
  lb.addEventListener("click", function (e) { if (e.target === lb) { lb.classList.remove("open"); } });
  document.addEventListener("keydown", function (e) {
    if (!lb.classList.contains("open")) { return; }
    if (e.key === "Escape") { lb.classList.remove("open"); }
    if (e.key === "ArrowLeft") { lbShow(lbIndex - 1); }
    if (e.key === "ArrowRight") { lbShow(lbIndex + 1); }
  });
}

// ---------- 13. Back to top ----------
var backTop = document.createElement("button");
backTop.type = "button";
backTop.className = "back-top";
backTop.setAttribute("aria-label", "Back to top");
backTop.innerHTML = '<i class="bi bi-arrow-up"></i>';
document.body.appendChild(backTop);
backTop.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });
window.addEventListener("scroll", function () {
  backTop.classList.toggle("show", window.scrollY > 600);
}, { passive: true });

// ---------- 14. Gentle page transitions ----------
var reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
if (!reduceMotion) {
  document.querySelectorAll('a[href$=".php"], a[href*=".php?"], a[href*=".php#"]').forEach(function (a) {
    a.addEventListener("click", function (e) {
      if (e.ctrlKey || e.metaKey || a.target === "_blank") { return; }
      e.preventDefault();
      var href = a.href;
      document.body.classList.add("page-leave");
      setTimeout(function () { window.location.href = href; }, 200);
    });
  });
}

// ---------- 15. Inline form validation (login + admin forms) ----------
// Styled inline errors instead of the browser popups. When this script runs it
// adds novalidate and takes over; if the script never runs, the normal browser
// validation and the server-side checks still apply.
(function () {
  var checks = [];

  function fieldOf(form, name) { return form.querySelector('[name="' + name + '"]'); }

  function showError(field, msg) {
    clearError(field);
    field.classList.add("has-error");
    var div = document.createElement("div");
    div.className = "field-error";
    div.innerHTML = '<i class="bi bi-exclamation-circle"></i> ';
    div.appendChild(document.createTextNode(msg));
    field.insertAdjacentElement("afterend", div);
    field._errDiv = div;
  }
  function clearError(field) {
    field.classList.remove("has-error");
    if (field._errDiv) { field._errDiv.remove(); field._errDiv = null; }
  }
  function validateField(field) {
    for (var i = 0; i < checks.length; i++) {
      if (checks[i].field === field && !checks[i].test(field)) {
        showError(field, checks[i].msg);
        return false;
      }
    }
    clearError(field);
    return true;
  }

  function addCheck(field, test, msg) {
    if (!field) { return; }
    checks.push({ field: field, test: test, msg: msg });
    field.addEventListener("input", function () { validateField(field); });
    field.addEventListener("change", function () { validateField(field); });
  }

  function notEmpty(f) { return f.value.trim() != ""; }
  function minLen(n) { return function (f) { return f.value.trim().length >= n; }; }

  // Login form (any non-empty username and password)
  var userInput = document.querySelector('input[name="username"]');
  if (userInput && userInput.closest("form")) {
    addCheck(userInput, notEmpty, "Please enter a username.");
    addCheck(fieldOf(userInput.closest("form"), "password"), notEmpty, "Please enter a password.");
  }

  // Category add / edit forms
  document.querySelectorAll('input[name="name"]').forEach(function (f) {
    addCheck(f, notEmpty, "Please write a category name.");
    addCheck(f, minLen(2), "The name is too short.");
  });

  // Destination add / edit form
  var postForm = document.getElementById("postForm");
  if (postForm) {
    addCheck(fieldOf(postForm, "title"), notEmpty, "Please write a title.");
    addCheck(fieldOf(postForm, "title"), minLen(3), "The title is too short (3 letters at least).");
    addCheck(fieldOf(postForm, "content"), notEmpty, "Please write the story.");
    addCheck(fieldOf(postForm, "content"), minLen(10), "The story is too short.");
    addCheck(fieldOf(postForm, "category_id"), notEmpty, "Please choose a category.");
    var img = document.getElementById("imageInput");
    if (img) {
      addCheck(img, function (f) {
        if (!f.files || f.files.length == 0) { return true; } // the image is optional
        return /\.(jpe?g|png|webp)$/i.test(f.files[0].name);
      }, "Only jpg, png or webp images are allowed.");
      addCheck(img, function (f) {
        if (!f.files || f.files.length == 0) { return true; }
        return f.files[0].size <= 3 * 1024 * 1024;
      }, "The image must be smaller than 3MB.");
    }
  }

  // Wire the submit of every involved form
  var forms = [];
  checks.forEach(function (c) {
    var f = c.field.closest("form");
    if (f && forms.indexOf(f) < 0) { forms.push(f); }
  });
  forms.forEach(function (form) {
    form.setAttribute("novalidate", "novalidate"); // JS is running: we take over
    form.addEventListener("submit", function (e) {
      var firstBad = null;
      var seen = [];
      checks.forEach(function (c) {
        if (c.field.closest("form") !== form || seen.indexOf(c.field) >= 0) { return; }
        seen.push(c.field);
        if (!validateField(c.field) && !firstBad) { firstBad = c.field; }
      });
      if (firstBad) {
        e.preventDefault();
        firstBad.focus();
        firstBad.scrollIntoView({ behavior: "smooth", block: "center" });
      }
    });
  });
})();
