import { REGEX } from './validationRegex.js';

export function setupValidation(formId, fieldsConfig) {
    const form = document.getElementById(formId);
    if (!form) return;

    form.addEventListener('submit', function(event) {
        let isValid = true;
        
        const errorMessages = form.querySelectorAll('.validation-error-message');
        errorMessages.forEach(msg => msg.remove());

        for (const config of fieldsConfig) {
            let input = form.querySelector(`#${config.id}`);
            if (!input) {
                input = form.querySelector(`[name="${config.id}"]`);
            }
            if (!input) continue;

            const val = input.value;
            if (val.length > 0 && !config.regex.test(val)) {
                isValid = false;
                
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message validation-error-message';
                errorDiv.style.color = 'red';
                errorDiv.style.fontSize = '0.8rem';
                errorDiv.style.marginTop = '0.2rem';
                errorDiv.textContent = config.message;
                
                input.parentNode.appendChild(errorDiv);
            }
        }

        if (!isValid) {
            event.preventDefault();
        }
    });
}
