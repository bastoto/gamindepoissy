// Contact Form Handler
(function () {
    'use strict';

    // Wait for DOM to be ready
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('contact-form');
        if (!form) return;

        const submitBtn = form.querySelector('.contact-form__submit');
        const messageDiv = form.parentElement.querySelector('.contact-form__message');

        // Form validation
        function validateField(field) {
            const value = field.value.trim();
            const errorMsg = field.parentElement.querySelector('.contact-form__error-message');
            let isValid = true;
            let message = '';

            // Check if required field is empty
            if (field.hasAttribute('required') && !value) {
                isValid = false;
                message = getTranslation('form.error.required');
            }
            // Email validation
            else if (field.type === 'email' && value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    isValid = false;
                    message = getTranslation('form.error.email');
                }
            }

            // Update UI
            if (isValid) {
                field.classList.remove('error');
                if (errorMsg) {
                    errorMsg.classList.remove('show');
                }
            } else {
                field.classList.add('error');
                if (errorMsg) {
                    errorMsg.textContent = message;
                    errorMsg.classList.add('show');
                }
            }

            return isValid;
        }

        // Validate all fields
        function validateForm() {
            const fields = form.querySelectorAll('input[required], textarea[required]');
            let isValid = true;

            fields.forEach(field => {
                if (!validateField(field)) {
                    isValid = false;
                }
            });

            return isValid;
        }

        // Get translation helper
        function getTranslation(key) {
            const lang = localStorage.getItem('language') || 'fr';
            const translations = {
                fr: {
                    'form.error.required': 'Ce champ est requis',
                    'form.error.email': 'Adresse email invalide',
                    'form.success': 'Message envoyé avec succès !',
                    'form.error.send': 'Erreur lors de l\'envoi. Veuillez réessayer.'
                },
                en: {
                    'form.error.required': 'This field is required',
                    'form.error.email': 'Invalid email address',
                    'form.success': 'Message sent successfully!',
                    'form.error.send': 'Error sending message. Please try again.'
                },
                es: {
                    'form.error.required': 'Este campo es obligatorio',
                    'form.error.email': 'Dirección de correo electrónico no válida',
                    'form.success': '¡Mensaje enviado con éxito!',
                    'form.error.send': 'Error al enviar. Inténtalo de nuevo.'
                },
                de: {
                    'form.error.required': 'Dieses Feld ist erforderlich',
                    'form.error.email': 'Ungültige E-Mail-Adresse',
                    'form.success': 'Nachricht erfolgreich gesendet!',
                    'form.error.send': 'Fehler beim Senden. Bitte versuchen Sie es erneut.'
                },
                it: {
                    'form.error.required': 'Questo campo è obbligatorio',
                    'form.error.email': 'Indirizzo email non valido',
                    'form.success': 'Messaggio inviato con successo!',
                    'form.error.send': 'Errore durante l\'invio. Riprova.'
                },
                pt: {
                    'form.error.required': 'Este campo é obrigatório',
                    'form.error.email': 'Endereço de e-mail inválido',
                    'form.success': 'Mensagem enviada com sucesso!',
                    'form.error.send': 'Erro ao enviar. Tente novamente.'
                }
            };

            return translations[lang]?.[key] || translations.fr[key];
        }

        // Show message
        function showMessage(message, type) {
            if (!messageDiv) {
                console.error('Message div not found');
                return;
            }

            messageDiv.textContent = message;
            messageDiv.className = 'contact-form__message show contact-form__message--' + type;

            // Scroll to message
            messageDiv.scrollIntoView({ behavior: 'smooth', block: 'nearest' });

            // Auto-hide after 5 seconds
            setTimeout(() => {
                messageDiv.classList.remove('show');
            }, 5000);
        }

        // Add real-time validation
        const inputs = form.querySelectorAll('input, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function () {
                validateField(this);
            });

            input.addEventListener('input', function () {
                if (this.classList.contains('error')) {
                    validateField(this);
                }
            });
        });

        // Handle form submission
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            // Validate form
            if (!validateForm()) {
                showMessage(getTranslation('form.error.required'), 'error');
                return;
            }

            // Disable submit button and show loading state
            submitBtn.disabled = true;
            submitBtn.classList.add('contact-form__submit--loading');

            // Get form data
            const formData = new FormData(form);

            // Send AJAX request
            fetch('send_contact.php', {
                method: 'POST',
                body: formData
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showMessage(getTranslation('form.success'), 'success');
                        form.reset();
                        // Remove any error states
                        inputs.forEach(input => {
                            input.classList.remove('error');
                            const errorMsg = input.parentElement.querySelector('.contact-form__error-message');
                            if (errorMsg) {
                                errorMsg.classList.remove('show');
                            }
                        });
                    } else {
                        showMessage(data.message || getTranslation('form.error.send'), 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showMessage(getTranslation('form.error.send'), 'error');
                })
                .finally(() => {
                    // Re-enable submit button and remove loading state
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('contact-form__submit--loading');
                });
        });
    });
})();
