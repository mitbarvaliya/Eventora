document.addEventListener('DOMContentLoaded', function () {
  var menuToggle = document.querySelector('.menu-toggle');
  var menu = document.querySelector('.main-menu');
  if (menuToggle && menu) {
    menuToggle.addEventListener('click', function () { menu.classList.toggle('is-open'); });
  }

  var sidebarToggle = document.querySelector('.admin-sidebar-toggle');
  var sidebar = document.querySelector('.sidebar');
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function () { sidebar.classList.toggle('is-open'); });
  }

  var slides = Array.prototype.slice.call(document.querySelectorAll('.hero-slide'));
  var dots = Array.prototype.slice.call(document.querySelectorAll('.hero-dot'));
  if (slides.length > 1) {
    var current = 0;
    function showSlide(index) {
      current = index;
      slides.forEach(function (slide, i) { slide.classList.toggle('is-active', i === index); });
      dots.forEach(function (dot, i) { dot.classList.toggle('is-active', i === index); });
    }
    dots.forEach(function (dot, index) { dot.addEventListener('click', function () { showSlide(index); }); });
    setInterval(function () { showSlide((current + 1) % slides.length); }, 6500);
  }

  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      if (!window.confirm(form.getAttribute('data-confirm') || 'Are you sure?')) { event.preventDefault(); }
    });
  });

  document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
    input.addEventListener('change', function () {
      var target = document.querySelector(input.getAttribute('data-preview'));
      if (target && input.files && input.files[0]) {
        target.src = URL.createObjectURL(input.files[0]);
        target.style.display = 'block';
      }
    });
  });

  document.querySelectorAll('.settings-tab').forEach(function (tab) {
    tab.addEventListener('click', function () {
      document.querySelectorAll('.settings-tab').forEach(function (item) { item.classList.remove('is-active'); });
      document.querySelectorAll('.settings-panel').forEach(function (panel) { panel.classList.remove('is-active'); });
      tab.classList.add('is-active');
      var panel = document.getElementById(tab.getAttribute('data-panel'));
      if (panel) { panel.classList.add('is-active'); }
    });
  });

  var toast = document.querySelector('.toast');
  if (toast) { setTimeout(function () { toast.style.opacity = '0'; toast.style.transition = 'opacity .4s'; }, 6000); }

  var backTop = document.querySelector('.back-top');
  if (backTop) {
    window.addEventListener('scroll', function () { backTop.style.display = window.scrollY > 500 ? 'block' : 'none'; });
    backTop.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
  }

  var csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').getAttribute('content') : '';

  var bookingForm = document.getElementById('bookingForm');
  if (bookingForm) {
    var moneyFormatter = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR', maximumFractionDigits: 0 });
    var estimateDisplay = document.getElementById('estimateDisplay');
    var guestInput = document.getElementById('guests');

    function selectedPrice(id) {
      var select = document.getElementById(id);
      if (!select || !select.selectedOptions.length) { return 0; }
      return Number(select.selectedOptions[0].getAttribute('data-price') || 0);
    }

    function updateEstimate() {
      if (!estimateDisplay) { return; }
      var guests = Math.max(0, parseInt(guestInput ? guestInput.value : '0', 10) || 0);
      var base = selectedPrice('package_id') || selectedPrice('event_id');
      var total = base + (guests * 450) + selectedPrice('theme') + selectedPrice('decor') + (selectedPrice('menu') * guests);
      document.querySelectorAll('.addon-option').forEach(function (input) {
        if (input.checked) { total += Number(input.getAttribute('data-price') || 0); }
      });
      estimateDisplay.textContent = moneyFormatter.format(total);
    }

    ['event_id', 'package_id', 'guests', 'theme', 'menu', 'decor'].forEach(function (id) {
      var field = document.getElementById(id);
      if (field) { field.addEventListener('change', updateEstimate); field.addEventListener('input', updateEstimate); }
    });
    document.querySelectorAll('.addon-option').forEach(function (input) { input.addEventListener('change', updateEstimate); });
    updateEstimate();

    var checkDate = document.getElementById('checkDate');
    var availabilityResult = document.getElementById('availabilityResult');
    if (checkDate && availabilityResult) {
      checkDate.addEventListener('click', function () {
        var date = document.getElementById('event_date');
        var venue = document.getElementById('venue');
        availabilityResult.className = 'availability-result is-shown';
        availabilityResult.textContent = 'Checking availability...';
        fetch(bookingForm.getAttribute('data-availability-url') || '/availability/check', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
          body: JSON.stringify({ date: date ? date.value : '', venue: venue ? venue.value : '' })
        }).then(function (response) { return response.json(); }).then(function (data) {
          availabilityResult.className = 'availability-result is-shown ' + (data.available ? 'available' : 'blocked');
          availabilityResult.textContent = data.message || (data.available ? 'This date is available.' : 'This date is not available.');
        }).catch(function () {
          availabilityResult.className = 'availability-result is-shown blocked';
          availabilityResult.textContent = 'Availability could not be checked right now.';
        });
      });
    }
  }

  var lightbox = document.getElementById('lightbox');
  var lightboxImage = document.getElementById('lightboxImage');
  var lightboxCaption = document.getElementById('lightboxCaption');
  function closeLightbox() { if (lightbox) { lightbox.classList.remove('is-open'); lightbox.setAttribute('aria-hidden', 'true'); } }
  document.querySelectorAll('.lightbox-trigger').forEach(function (trigger) {
    trigger.addEventListener('click', function () {
      if (!lightbox || !lightboxImage) { return; }
      lightboxImage.src = trigger.getAttribute('data-src') || '';
      lightboxImage.alt = trigger.getAttribute('data-caption') || '';
      if (lightboxCaption) { lightboxCaption.textContent = trigger.getAttribute('data-caption') || ''; }
      lightbox.classList.add('is-open');
      lightbox.setAttribute('aria-hidden', 'false');
    });
  });
  var lightboxClose = document.getElementById('lightboxClose');
  if (lightboxClose) { lightboxClose.addEventListener('click', closeLightbox); }
  if (lightbox) { lightbox.addEventListener('click', function (event) { if (event.target === lightbox) { closeLightbox(); } }); }
  document.addEventListener('keydown', function (event) { if (event.key === 'Escape') { closeLightbox(); } });

  var chatForm = document.getElementById('chatForm');
  var chatPanel = document.getElementById('chatPanel');
  var chatMessages = document.getElementById('chatMessages');
  var chatToggle = document.getElementById('chatToggle');
  var chatClose = document.getElementById('chatClose');
  var chatInput = document.getElementById('chatInput');

  function addChatBubble(text, type) {
    if (!chatMessages) { return; }
    var bubble = document.createElement('div');
    bubble.className = 'chat-bubble ' + type;
    bubble.textContent = text;
    chatMessages.appendChild(bubble);
    chatMessages.scrollTop = chatMessages.scrollHeight;
  }

  if (chatToggle && chatPanel) {
    chatToggle.addEventListener('click', function () {
      chatPanel.classList.toggle('is-open');
      if (chatPanel.classList.contains('is-open') && chatInput) { chatInput.focus(); }
    });
  }
  if (chatClose && chatPanel) { chatClose.addEventListener('click', function () { chatPanel.classList.remove('is-open'); }); }
  if (chatForm) {
    chatForm.addEventListener('submit', function (event) {
      event.preventDefault();
      if (!chatInput) { return; }
      var message = chatInput.value.trim();
      if (!message) { return; }
      addChatBubble(message, 'user');
      chatInput.value = '';
      fetch(chatForm.getAttribute('data-url') || '/chat', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
        body: JSON.stringify({ message: message })
      }).then(function (response) { return response.json(); }).then(function (data) {
        addChatBubble(data.answer || 'Sorry, I could not answer that.', 'bot');
      }).catch(function () {
        addChatBubble('Sorry, the assistant is unavailable right now.', 'bot');
      });
    });
  }
});
