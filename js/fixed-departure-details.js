/* Shared Fixed Departure Detail Modal & Lightbox Controller */
(function (window, document) {
  'use strict';

  window.openEnquiryModal = function (tourName, dateStr) {
    var titleEl = document.getElementById('modalTourTitle');
    var tourEl = document.getElementById('modalInputTour');
    var overlayEl = document.getElementById('enquiryModalOverlay');
    var waBtn = document.getElementById('modalWhatsAppBtn');
    if (titleEl) titleEl.innerText = 'Enquire for ' + tourName;
    if (tourEl) tourEl.value = tourName;
    if (overlayEl) {
      overlayEl.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
    if (waBtn) {
      waBtn.href = 'https://wa.me/919848124759?text=' + encodeURIComponent("Hello Dodla's Tours, I am enquiring about " + tourName + ' (' + dateStr + ').');
    }
  };

  window.closeEnquiryModal = function () {
    var overlayEl = document.getElementById('enquiryModalOverlay');
    var successEl = document.getElementById('enquirySuccessMsg');
    if (overlayEl) overlayEl.classList.remove('active');
    document.body.style.overflow = '';
    if (successEl) successEl.style.display = 'none';
  };

  window.handleOverlayClick = function (e) {
    if (e && e.target && e.target.id === 'enquiryModalOverlay') {
      window.closeEnquiryModal();
    }
  };

  window.handleEnquirySubmit = function (e) {
    if (e) e.preventDefault();
    var tour = (document.getElementById('modalInputTour') || {}).value || '';
    var date = (document.getElementById('modalInputDate') || {}).value || '';
    var travellers = (document.getElementById('modalInputTravellers') || {}).value || '';
    var name = (document.getElementById('modalInputName') || {}).value || '';
    var phone = (document.getElementById('modalInputPhone') || {}).value || '';
    var email = (document.getElementById('modalInputEmail') || {}).value || '';
    var msg = (document.getElementById('modalInputMessage') || {}).value || '';

    var successEl = document.getElementById('enquirySuccessMsg');
    var btn = document.getElementById('submitEnquiryBtn');
    var waBtn = document.getElementById('modalWhatsAppBtn');
    if (successEl) successEl.style.display = 'block';
    if (btn) {
      btn.innerText = 'Enquiry Sent Successfully \u2713';
      btn.disabled = true;
      btn.style.background = '#137333';
      btn.style.color = '#FFFFFF';
    }

    var waText = 'New Enquiry for ' + tour + '%0ADate: ' + date + '%0ATravellers: ' + travellers + '%0AName: ' + name + '%0APhone: ' + phone;
    if (email) waText += '%0AEmail: ' + email;
    if (msg) waText += '%0AMessage: ' + encodeURIComponent(msg);
    if (waBtn) waBtn.href = 'https://wa.me/919848124759?text=' + waText;

    setTimeout(function () {
      window.closeEnquiryModal();
      var form = document.getElementById('tourEnquiryForm');
      if (form) form.reset();
      if (btn) {
        btn.innerText = 'Submit Sacred Yatra Enquiry';
        btn.disabled = false;
        btn.style.background = '';
        btn.style.color = '';
      }
    }, 4000);
  };

  window.openLightbox = function (src) {
    var img = document.getElementById('lightboxImage');
    var modal = document.getElementById('lightboxModal');
    if (img) img.src = src;
    if (modal) {
      modal.classList.add('active');
      document.body.style.overflow = 'hidden';
    }
  };

  window.closeLightbox = function () {
    var modal = document.getElementById('lightboxModal');
    if (modal) modal.classList.remove('active');
    document.body.style.overflow = '';
  };

  window.scrollToTop = function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  };

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      window.closeEnquiryModal();
      window.closeLightbox();
    }
  });
})(window, document);
