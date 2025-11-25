// script.js - small client-side validation + UI helpers
//alert('JS is running!');



document.addEventListener('DOMContentLoaded', function() {
  // Toggle login/register forms
  const showLogin = document.getElementById('show-login');
  const showRegister = document.getElementById('show-register');
  console.log('showLogin:', showLogin);
  console.log('showRegister:', showRegister);
  if (showLogin && showRegister) {
    showLogin.addEventListener('click', () => {
      document.getElementById('login-form').style.display = 'block';
      document.getElementById('register-form').style.display = 'none';
      showLogin.classList.add('active'); showRegister.classList.remove('active');
    });
    showRegister.addEventListener('click', () => {
      document.getElementById('login-form').style.display = 'none';
      document.getElementById('register-form').style.display = 'block';
      showRegister.classList.add('active'); showLogin.classList.remove('active');
    });
  }
});

// Basic login validation
function validateLogin() {
  const id = document.getElementById('identifier').value.trim();
  const pwd = document.getElementById('login-password').value;
  if (!id || !pwd) {
    alert('Enter username/email and password');
    return false;
  }
  return true;
}

// Basic register validation
function validateRegister() {
  const un = document.getElementById('reg-username').value.trim();
  const em = document.getElementById('reg-email').value.trim();
  const pw = document.getElementById('reg-password').value;
  const cf = document.getElementById('reg-confirm').value;
  if (!un || !em || !pw || !cf) {
    alert('Fill all fields.');
    return false;
  }
  if (pw !== cf) {
    alert('Passwords do not match.');
    return false;
  }
  return true;
}

// Validate event create/update forms
function validateEventForm(form) {
  if (!form.name.value.trim() || !form.date.value) {
    alert('Event name and date are required.');
    return false;
  }
  return true;
}

// populate edit form (admin)
function populateEdit(ev) {
  // ev is an object
  document.getElementById('edit-box').style.display = 'block';
  document.getElementById('edit-id').value = ev.id;
  document.getElementById('edit-name').value = ev.name;
  document.getElementById('edit-description').value = ev.description;
  document.getElementById('edit-date').value = ev.date;
  document.getElementById('edit-time').value = ev.time;
  document.getElementById('edit-venue').value = ev.venue;
  document.getElementById('edit-capacity').value = ev.capacity;
  document.getElementById('edit-image_url').value = ev.image_url;
}
