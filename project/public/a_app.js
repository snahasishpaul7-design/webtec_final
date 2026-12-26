var showPassword = document.querySelector('.show-password');
if (showPassword) {
  showPassword.addEventListener('click', function () {
    var input = document.getElementById('loginPassword');
    if (input.type === 'password') {
      input.type = 'text';
      showPassword.setAttribute('aria-label', 'Hide password');
    } else {
      input.type = 'password';
      showPassword.setAttribute('aria-label', 'Show password');
    }
  });
}

var loginForm = document.getElementById('loginForm');
function showLoginErrors(errors) {
  var elements = loginForm.querySelectorAll('[data-login-error]');
  elements.forEach(function (element) {
    element.textContent = errors[element.dataset.loginError] || '';
  });
}

if (loginForm) {
  loginForm.addEventListener('submit', async function (event) {
    event.preventDefault();
    var button = loginForm.querySelector('button[type="submit"]');
    if (button.disabled) return;
    button.disabled = true;
    loginForm.setAttribute('aria-busy', 'true');
    showLoginErrors({});
    try {
      var response = await fetch(loginForm.getAttribute('action'), {
        method: 'POST',
        body: new FormData(loginForm),
        headers: {Accept: 'application/json'}
      });
      var result = await response.json();
      if (response.ok && result.redirect) {
        location.assign(result.redirect);
        return;
      }
      showLoginErrors(result.errors || {form: 'Sign-in failed. Refresh the page and try again.'});
    } catch (error) {
      showLoginErrors({form: 'Could not reach MediCare. Refresh the page and try again.'});
    } finally {
      button.disabled = false;
      loginForm.removeAttribute('aria-busy');
    }
  });
}

var searchForm = document.getElementById('customerSearchForm');
var customerSearch = document.getElementById('customerSearch');
var searchTimer;
var searchNumber = 0;

async function searchCustomers() {
  var number = ++searchNumber;
  var target = new URL(searchForm.getAttribute('action'), document.baseURI);
  target.search = new URLSearchParams(new FormData(searchForm)).toString();
  var error = document.getElementById('customerSearchError');
  error.textContent = '';
  try {
    var response = await fetch(target);
    if (!response.ok) throw new Error('Search failed');
    var html = await response.text();
    var page = new DOMParser().parseFromString(html, 'text/html');
    if (number !== searchNumber) return;
    var table = page.getElementById('customerTable');
    var footer = page.getElementById('customerTableFoot');
    if (!table || !footer) {
      location.assign(target);
      return;
    }
    document.getElementById('customerTable').replaceWith(table);
    document.getElementById('customerTableFoot').replaceWith(footer);
    history.replaceState(history.state, '', target);
  } catch (problem) {
    if (number === searchNumber) error.textContent = 'Search could not load. Try again.';
  }
}

if (searchForm) {
  searchForm.addEventListener('submit', function (event) {
    event.preventDefault();
    clearTimeout(searchTimer);
    searchCustomers();
  });
}
if (customerSearch) {
  customerSearch.addEventListener('input', function () {
    clearTimeout(searchTimer);
    searchNumber++;
    searchTimer = setTimeout(searchCustomers, 300);
  });
}

var profileButton = document.getElementById('profileButton');
var profileMenu = document.getElementById('profileMenu');
function showProfileMenu(show) {
  profileMenu.classList.toggle('hidden', !show);
  profileButton.setAttribute('aria-expanded', String(show));
}
if (profileButton && profileMenu) {
  profileButton.setAttribute('aria-expanded', 'false');
  profileButton.addEventListener('click', function () {
    showProfileMenu(profileMenu.classList.contains('hidden'));
  });
}

document.querySelectorAll('[data-submit-on-change]').forEach(function (select) {
  select.addEventListener('change', function () {
    select.form.requestSubmit();
  });
});
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
  form.addEventListener('submit', function (event) {
    if (!window.confirm(form.dataset.confirm)) event.preventDefault();
  });
});

document.addEventListener('keydown', function (event) {
  if (event.key === 'Escape' && profileMenu) showProfileMenu(false);
  if ((event.ctrlKey || event.metaKey) && event.key.toLowerCase() === 'k' && document.getElementById('workspace')) {
    event.preventDefault();
    var search = document.getElementById('customerSearch');
    if (search) search.focus();
    else location.href = 'a_app.php?page=customers#customerSearch';
  }
});

var toast = document.getElementById('toast');
if (toast && toast.classList.contains('show')) {
  setTimeout(function () {
    toast.classList.remove('show');
  }, 5000);
}

var deliveryForm = document.getElementById('deliveryConfirm');
if (deliveryForm) {
  deliveryForm.addEventListener('submit', async function (event) {
    event.preventDefault();
    var button = deliveryForm.querySelector('button[type="submit"]');
    var error = document.getElementById('deliveryOtpError');
    if (button.disabled) return;
    button.disabled = true;
    error.textContent = '';
    try {
      var response = await fetch(deliveryForm.getAttribute('action'), {
        method: 'POST',
        body: new FormData(deliveryForm),
        headers: {Accept: 'application/json'}
      });
      var result = await response.json();
      if (response.ok && result.redirect) {
        location.assign(result.redirect);
        return;
      }
      if (result.errors && result.errors.otp) error.textContent = result.errors.otp;
      else error.textContent = 'Refresh the page and try again.';
    } catch (problem) {
      error.textContent = 'Could not confirm delivery. Try again.';
    } finally {
      button.disabled = false;
    }
  });
}
