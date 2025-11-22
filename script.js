// Register Form Submission - FIXED VERSION
registerForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = document.getElementById('register-name').value;
    const email = document.getElementById('register-email').value;
    const phone = document.getElementById('register-phone').value;
    const password = document.getElementById('register-password').value;
    const confirm = document.getElementById('register-confirm').value;
    
    if (password !== confirm) {
        alert('Passwords do not match!');
        return;
    }
    
    // Send registration data to PHP to save in database
    const formData = new FormData();
    formData.append('name', name);
    formData.append('email', email);
    formData.append('phone', phone);
    formData.append('password', password);
    
    fetch('register.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Registration successful!');
            
            // Auto-login after registration
            currentUser = {
                name: name,
                email: email,
                phone: phone,
                joined: new Date().toLocaleDateString()
            };
            localStorage.setItem('currentUser', JSON.stringify(currentUser));
            updateUserIcon();
            
            // Switch to login tab and close modal
            authTabs.forEach(t => t.classList.remove('active'));
            document.querySelector('[data-tab="login"]').classList.add('active');
            
            authForms.forEach(form => {
                form.classList.remove('active');
                if (form.id === 'login-form') {
                    form.classList.add('active');
                }
            });
            
            authModal.classList.remove('active');
            overlay.classList.remove('active');
        } else {
            alert('Registration failed: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Network error during registration');
    });
});
// Login Form Submission - FIXED VERSION
loginForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const email = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;
    
    // Send login data to PHP to verify against database
    const formData = new FormData();
    formData.append('email', email);
    formData.append('password', password);
    
    fetch('login.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            currentUser = data.user;
            localStorage.setItem('currentUser', JSON.stringify(data.user));
            updateUserIcon();
            alert('Login successful!');
            authModal.classList.remove('active');
            overlay.classList.remove('active');
        } else {
            alert('Invalid email or password!');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Network error during login');
    });
});