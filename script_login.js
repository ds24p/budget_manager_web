document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.querySelector('form');
    const emailInput = document.getElementById('floatingInput');
    const passwordInput = document.getElementById('floatingPassword');
    
    function validateEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }
    
    function showError(input, message) {
        removeError(input);
        input.classList.add('is-invalid');
        const errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.textContent = message;
        input.parentNode.appendChild(errorDiv);
    }
    
    function removeError(input) {
        input.classList.remove('is-invalid');
        const errorDiv = input.parentNode.querySelector('.invalid-feedback');
        if (errorDiv) {
            errorDiv.remove();
        }
    }
    
    emailInput.addEventListener('blur', function() {
        const email = this.value.trim();
        
        if (email == '') {
            showError(this, 'Email address is required.');
        } else if (!validateEmail(email)) {
            showError(this, 'Please enter a valid email address.');
        } else {
            removeError(this);
        }
    });
    
    passwordInput.addEventListener('blur', function() {
        const password = this.value;
        
        if (password == '') {
            showError(this, 'Password is required.');
        } else if (password.length < 8) {
            showError(this, 'Too short password.');
        } else {
            removeError(this);
        }
    });
    
    emailInput.addEventListener('input', function() {
        if (this.classList.contains('is-invalid')) {
            removeError(this);
        }
    });
    
    passwordInput.addEventListener('input', function() {
        if (this.classList.contains('is-invalid')) {
            removeError(this);
        }
    });
    
    loginForm.addEventListener('submit', function(e) {
        let isValid = true;
        const email = emailInput.value.trim();
        if (email === '') {
            showError(emailInput, 'Email address is required.');
            isValid = false;
        } else if (!validateEmail(email)) {
            showError(emailInput, 'Please enter a valid email address.');
            isValid = false;
        }
        const password = passwordInput.value;
        if (password === '') {
            showError(passwordInput, 'Password is required.');
            isValid = false;
        } else if (password.length < 8) {
            showError(passwordInput, 'Too short password.');
            isValid = false;
        }
        
        if (!isValid) {
            e.preventDefault();
            const firstError = loginForm.querySelector('.is-invalid');
            if (firstError) {
                firstError.focus();
            }
        }
    });
});