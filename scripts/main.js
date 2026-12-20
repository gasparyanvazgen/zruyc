const rules = {
    username(value, isSignup) {
        const trimmed = value.trim();
        if (trimmed === '') return 'Լրացրեք օգտանունը։';

        // username validation
        if (isSignup && !/^[A-Za-z0-9_]{3,50}$/.test(trimmed)) {
            return 'Միայն լատինատառեր, թվեր և _, 3-50 նիշ։';
        }

        return '';
    },
    password(value, isSignup) {
        if (value === '') return 'Լրացրեք գաղտնաբառը։';

        if (isSignup && value.length < 6) {
            return 'Գաղտնաբառը պետք է լինի առնվազն 6 նիշ։';
        }
        
        return '';
    },
    password_confirm(value, _isSignup, form) {
        return value === form.elements.password.value ? '' : 'Գաղտնաբառերը չեն համընկնում։';
    },
    title(value) {
        const length = value.trim().length;
        return length < 3 || length > 150 ? 'Վերնագիրը պետք է լինի 3-150 նիշ։' : '';
    },
    body(value) {
        return value.trim().length < 10 ? 'Տեքստը պետք է լինի առնվազն 10 նիշ։' : '';
    }
};

function showError(input, message) {
    const group = input.closest('.form-group');
    let errorEl = group.querySelector('.field-error');

    if (message === '' && !errorEl) {
        input.classList.remove('invalid');
        return;
    }

    if (!errorEl) {
        errorEl = document.createElement('span');
        errorEl.className = 'field-error';
        group.appendChild(errorEl);
    }

    errorEl.textContent = message;
    input.classList.toggle('invalid', message !== '');
}

document.querySelectorAll('form.js-validate').forEach((form) => {
    const isSignup = Boolean(form.elements.password_confirm);
    const fields = [...form.querySelectorAll('input[name], textarea[name]')].filter(
        (el) => rules[el.name]
    );

    const validate = (input) => {
        const message = rules[input.name](input.value, isSignup, form);
        showError(input, message);
        return message === '';
    };

    fields.forEach((input) => {
        input.addEventListener('blur', () => validate(input));
        input.addEventListener('input', () => {
            if (input.classList.contains('invalid')) validate(input);
        });
    });

    form.addEventListener('submit', (event) => {
        const firstInvalid = fields.find((input) => !validate(input));
        if (firstInvalid) {
            event.preventDefault();
            firstInvalid.focus();
        }
    });
});

const body = document.getElementById('body');
const bodyCount = document.getElementById('body-count');

if (body && bodyCount) {
    const updateCount = () => {
        bodyCount.textContent = body.value.trim().length;
    };
    body.addEventListener('input', updateCount);
    updateCount();
}
