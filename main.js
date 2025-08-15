function showForm(formToShow, formToHide) {
    formToHide.style.opacity = 0;
    setTimeout(() => {
        formToHide.style.display = 'none';
        formToShow.style.display = 'block';
        setTimeout(() => {
            formToShow.style.opacity = 1;
        }, 10);
        resetForm(formToShow);
    }, 200);
}

function resetForm(form) {
    form.reset();
    const message = form.querySelector('.form__message');
    if (message) message.textContent = '';
    form.querySelectorAll('.form__input-error-message').forEach(el => el.textContent = '');
}

document.getElementById('show-create-account').addEventListener('click', function(e) {
    e.preventDefault();
    showForm(
        document.getElementById('createAccount'),
        document.getElementById('login')
    );
});

document.getElementById('show-login').addEventListener('click', function(e) {
    e.preventDefault();
    showForm(
        document.getElementById('login'),
        document.getElementById('createAccount')
    );
});

// Optional: Add fade-in effect on page load
window.addEventListener('DOMContentLoaded', () => {
    document.getElementById('login').style.opacity = 1;
});