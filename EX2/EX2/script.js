document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('feedback-form');
    const formContainer = document.getElementById('form-container');

    // Регулярные выражения для валидации
    const regex = {
        name: /^[а-яА-Яa-zA-Z\s\-]+$/,
        email: /^[^\s@]+@([^\s@]+\.)+[^\s@]+$/,
        phone: /^[\d\s\+\(\)\-]+$/
    };

    function validateEmail(email) {
        return regex.email.test(email);
    }

    function validatePhone(phone) {
        const phoneClean = phone.replace(/[^0-9]/g, '');
        return phoneClean.length >= 10 && phoneClean.length <= 12;
    }

    function validateName(name) {
        return regex.name.test(name);
    }

    function clearErrors() {
        document.querySelectorAll('.error-message').forEach(el => {
            el.textContent = '';
            el.style.display = 'none';
        });
        document.querySelectorAll('input, textarea').forEach(el => {
            el.classList.remove('error');
            el.classList.remove('valid');
        });
    }

    function showError(element, message) {
        element.classList.add('error');
        element.classList.remove('valid');
        const errorSpan = element.parentElement.querySelector('.error-message');
        if (errorSpan) {
            errorSpan.textContent = message;
            errorSpan.style.display = 'block';
        }
        
        element.style.backgroundColor = '#ffe6e6';
        setTimeout(() => {
            element.style.backgroundColor = '';
        }, 2000);
    }

    function showValid(element) {
        element.classList.remove('error');
        const errorSpan = element.parentElement.querySelector('.error-message');
        if (errorSpan) {
            errorSpan.textContent = '';
            errorSpan.style.display = 'none';
        }
    }

    function validateForm(formData) {
        let isValid = true;
        clearErrors();

        const lastName = formData.get('last_name')?.trim() || '';
        const firstName = formData.get('first_name')?.trim() || '';
        const patronymic = formData.get('patronymic')?.trim() || '';
        const email = formData.get('email')?.trim() || '';
        const phone = formData.get('phone')?.trim() || '';

        // Валидация фамилии
        const lastNameField = document.getElementById('last_name');
        if (!lastName) {
            showError(lastNameField, 'Фамилия обязательна для заполнения');
            isValid = false;
        } else if (lastName.length < 2) {
            showError(lastNameField, 'Фамилия должна содержать минимум 2 символа');
            isValid = false;
        } else if (!validateName(lastName)) {
            showError(lastNameField, 'Фамилия может содержать только буквы, пробелы и дефисы');
            isValid = false;
        } else {
            showValid(lastNameField);
        }

        // Валидация имени
        const firstNameField = document.getElementById('first_name');
        if (!firstName) {
            showError(firstNameField, 'Имя обязательно для заполнения');
            isValid = false;
        } else if (firstName.length < 2) {
            showError(firstNameField, 'Имя должно содержать минимум 2 символа');
            isValid = false;
        } else if (!validateName(firstName)) {
            showError(firstNameField, 'Имя может содержать только буквы, пробелы и дефисы');
            isValid = false;
        } else {
            showValid(firstNameField);
        }

        // Валидация отчества
        const patronymicField = document.getElementById('patronymic');
        if (patronymic && !validateName(patronymic)) {
            showError(patronymicField, 'Отчество может содержать только буквы, пробелы и дефисы');
            isValid = false;
        } else if (patronymic) {
            showValid(patronymicField);
        }

        // Валидация email
        const emailField = document.getElementById('email');
        if (!email) {
            showError(emailField, 'Email обязателен для заполнения');
            isValid = false;
        } else if (!validateEmail(email)) {
            showError(emailField, 'Введите корректный email адрес');
            isValid = false;
        } else {
            showValid(emailField);
        }

        // Валидация телефона
        const phoneField = document.getElementById('phone');
        if (!phone) {
            showError(phoneField, 'Телефон обязателен для заполнения');
            isValid = false;
        } else if (!validatePhone(phone)) {
            showError(phoneField, 'Введите корректный номер телефона (минимум 10 цифр)');
            isValid = false;
        } else {
            showValid(phoneField);
        }

        return isValid;
    }

    function showNotification(message, type = 'error') {
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${type === 'error' ? '#f44336' : (type === 'warning' ? '#ff9800' : '#4caf50')};
            color: white;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            z-index: 1000;
            animation: slideIn 0.3s ease-out;
            max-width: 400px;
            font-size: 14px;
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 5000);
    }

    function escapeHtml(str) {
        if (!str) return '';
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    // Валидация на blur
    ['last_name', 'first_name', 'patronymic', 'email', 'phone'].forEach(inputId => {
        const input = document.getElementById(inputId);
        if (input) {
            input.addEventListener('blur', function() {
                const value = this.value.trim();
                const fieldName = this.name;
                
                if (fieldName === 'last_name') {
                    if (!value) showError(this, 'Фамилия обязательна для заполнения');
                    else if (value.length < 2) showError(this, 'Фамилия должна содержать минимум 2 символа');
                    else if (!validateName(value)) showError(this, 'Фамилия может содержать только буквы');
                    else showValid(this);
                }
                else if (fieldName === 'first_name') {
                    if (!value) showError(this, 'Имя обязательна для заполнения');
                    else if (value.length < 2) showError(this, 'Имя должно содержать минимум 2 символа');
                    else if (!validateName(value)) showError(this, 'Имя может содержать только буквы');
                    else showValid(this);
                }
                else if (fieldName === 'patronymic') {
                    if (value && !validateName(value)) showError(this, 'Отчество может содержать только буквы');
                    else if (value) showValid(this);
                }
                else if (fieldName === 'email') {
                    if (!value) showError(this, 'Email обязателен для заполнения');
                    else if (!validateEmail(value)) showError(this, 'Введите корректный email адрес');
                    else showValid(this);
                }
                else if (fieldName === 'phone') {
                    if (!value) showError(this, 'Телефон обязателен для заполнения');
                    else if (!validatePhone(value)) showError(this, 'Введите корректный номер телефона');
                    else showValid(this);
                }
            });
        }
    });

    // Маска для телефона
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            
            let formatted = '';
            if (value.length > 0) {
                if (value[0] === '7' || value[0] === '8') {
                    formatted = '+7 ';
                    if (value.length > 1) formatted += '(' + value.slice(1, 4);
                    if (value.length > 4) formatted += ') ' + value.slice(4, 7);
                    if (value.length > 7) formatted += '-' + value.slice(7, 9);
                    if (value.length > 9) formatted += '-' + value.slice(9, 11);
                } else {
                    formatted = '+7 ' + value;
                }
                e.target.value = formatted;
            }
        });
    }

    // Обработка отправки формы
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const formData = new FormData(form);
        
        if (!validateForm(formData)) {
            const firstError = document.querySelector('.error');
            if (firstError) {
                firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }
        
        const loadingDiv = document.getElementById('loading');
        const submitBtn = form.querySelector('button');
        
        loadingDiv.style.display = 'block';
        submitBtn.disabled = true;
        submitBtn.textContent = 'Отправка...';

        try {
            const response = await fetch('process_form.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                const successMessage = `
                    <div class="success-message">
                        <h3>Оставлено сообщение из формы обратной связи</h3>
                        <div class="success-details">
                            <p><strong>Имя:</strong> ${escapeHtml(result.data.first_name)}</p>
                            <p><strong>Фамилия:</strong> ${escapeHtml(result.data.last_name)}</p>
                            ${result.data.patronymic ? `<p><strong>Отчество:</strong> ${escapeHtml(result.data.patronymic)}</p>` : ''}
                            <p><strong>E-mail:</strong> ${escapeHtml(result.data.email)}</p>
                            <p><strong>Телефон:</strong> ${escapeHtml(result.data.phone)}</p>
                            <p><strong>С Вами свяжутся после:</strong> ${escapeHtml(result.contact_time)}</p>
                        </div>
                        <button onclick="location.reload()" class="new-request-btn">Отправить новую заявку</button>
                    </div>
                `;
                formContainer.innerHTML = successMessage;
            } else {
                if (result.error === 'rate_limit') {
                    showNotification(`Вы уже отправляли заявку с этого email. Повторную заявку можно создать через ${result.wait_time} минут`, 'warning');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Отправить';
                } else {
                    showNotification(`Ошибка: ${result.error || 'Неизвестная ошибка'}`, 'error');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Отправить';
                }
            }
        } catch (error) {
            console.error('Error:', error);
            showNotification('Ошибка при отправке. Пожалуйста, проверьте соединение с интернетом и попробуйте снова.', 'error');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Отправить';
        } finally {
            loadingDiv.style.display = 'none';
        }
    });
});