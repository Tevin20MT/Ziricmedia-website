// Ziric Media site scripts
(function () {
  var menu = document.querySelector('.menu');
  var nav = document.querySelector('nav');

  if (menu && nav) {
    menu.addEventListener('click', function () {
      var isOpen = nav.classList.toggle('open');
      menu.setAttribute('aria-expanded', isOpen);
    });
  }

  var form = document.getElementById('enquiry');
  var message = document.getElementById('msg');

  if (!form || !message) {
    return;
  }

  var query = new URLSearchParams(location.search);
  if (query.get('sent') === '1') {
    message.className = 'ok';
    message.textContent = 'Thank you. Your enquiry was sent and we will reply soon.';
  }
  if (query.get('error')) {
    message.className = 'err';
    message.textContent = 'Your enquiry could not be sent. Please check the form or email Info@ziricmedia.co.za.';
  }

  form.addEventListener('submit', function (event) {
    var name = form.elements.namedItem('name').value.trim();
    var email = form.elements.namedItem('email').value.trim();
    var enquiry = form.elements.namedItem('message').value.trim();

    if (!name || !enquiry || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(email)) {
      event.preventDefault();
      message.className = 'err';
      message.textContent = 'Please enter your name, a valid email and a message.';
    }
  });
})();
