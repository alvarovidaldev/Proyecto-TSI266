document.addEventListener('DOMContentLoaded', function() {
    
   
    const loginForm = document.querySelector('.login-form');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const captchaInput = document.getElementById('captcha');
    const loginButton = document.querySelector('.login-button');
    
    
    function validateForm() {
        const email = emailInput.value.trim();
        const password = passwordInput.value.trim();
        const captcha = captchaInput.value.trim();
        
        const isValidEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        const isValidPassword = password.length >= 3;
        const isValidCaptcha = captcha.length > 0 && !isNaN(captcha);
        
      
        loginButton.disabled = !(isValidEmail && isValidPassword && isValidCaptcha);
    }
    
    
    emailInput.addEventListener('input', validateForm);
    passwordInput.addEventListener('input', validateForm);
    captchaInput.addEventListener('input', validateForm);
    
  
    validateForm();
    
   
    loginForm.addEventListener('submit', function(e) {
        const email = emailInput.value.trim();
        const password = passwordInput.value.trim();
        const captcha = captchaInput.value.trim();
        
        
        if (!email) {
            e.preventDefault();
            showError('Por favor ingrese su email');
            emailInput.focus();
            return;
        }
        
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            e.preventDefault();
            showError('Por favor ingrese un email válido');
            emailInput.focus();
            return;
        }
        
        if (!password) {
            e.preventDefault();
            showError('Por favor ingrese su contraseña');
            passwordInput.focus();
            return;
        }
        
        if (password.length < 3) {
            e.preventDefault();
            showError('La contraseña debe tener al menos 3 caracteres');
            passwordInput.focus();
            return;
        }
        
        if (!captcha) {
            e.preventDefault();
            showError('Por favor responda la pregunta de verificación');
            captchaInput.focus();
            return;
        }
        
        if (isNaN(captcha)) {
            e.preventDefault();
            showError('La respuesta del CAPTCHA debe ser un número');
            captchaInput.focus();
            return;
        }
        
       
        showLoading();
    });
    
    
    function showError(message) {
        
        const existingError = document.querySelector('.js-error');
        if (existingError) {
            existingError.remove();
        }
        
       
        const errorDiv = document.createElement('div');
        errorDiv.className = 'error-message js-error';
        errorDiv.innerHTML = `<strong>Error:</strong> ${message}`;
        
    
        loginForm.parentNode.insertBefore(errorDiv, loginForm);
        
      
        errorDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
        

        setTimeout(() => {
            if (errorDiv.parentNode) {
                errorDiv.remove();
            }
        }, 5000);
    }
    
 
    function showLoading() {
        loginButton.classList.add('loading');
        loginButton.disabled = true;
        loginButton.textContent = 'Iniciando sesión...';
    }
    
    
    const demoUsers = document.querySelectorAll('.demo-user');
    demoUsers.forEach(user => {
        user.addEventListener('click', function() {
            const text = this.textContent;
            const emailMatch = text.match(/([a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,})/);
            const passwordMatch = text.match(/\/ ([a-zA-Z0-9]+)/);
            
            if (emailMatch && passwordMatch) {
                emailInput.value = emailMatch[1];
                passwordInput.value = passwordMatch[1];
                validateForm();
                
              
                this.style.backgroundColor = '#667eea';
                this.style.color = 'white';
                setTimeout(() => {
                    this.style.backgroundColor = '';
                    this.style.color = '';
                }, 1000);
            }
        });
        
      
        user.style.cursor = 'pointer';
        user.title = 'Click para auto-completar';
    });
    
   
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentNode.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentNode.classList.remove('focused');
        });
    });
    

    captchaInput.addEventListener('keypress', function(e) {
       
        if (!/\d/.test(e.key) && !['Backspace', 'Delete', 'Tab', 'Enter'].includes(e.key)) {
            e.preventDefault();
        }
    });
    
    
    if (!emailInput.value) {
        emailInput.focus();
    } else if (!passwordInput.value) {
        passwordInput.focus();
    } else if (!captchaInput.value) {
        captchaInput.focus();
    }
    
  
    emailInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            passwordInput.focus();
        }
    });
    
    passwordInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            captchaInput.focus();
        }
    });
    
    captchaInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' && !loginButton.disabled) {
            e.preventDefault();
            loginForm.submit();
        }
    });
});