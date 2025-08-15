import './bootstrap';

document.addEventListener('DOMContentLoaded', () => {
    const msgEl = document.getElementById('rate-limit-msg');
    if (msgEl) {
        let seconds = parseInt(msgEl.dataset.seconds);
        const interval = setInterval(() => {
            seconds--;
            if (seconds > 0) {
                msgEl.textContent = `Too many login attempts. Try again in ${seconds} seconds.`;
            } else {
                msgEl.textContent = '';
                clearInterval(interval);
            }
        }, 1000);
    }
});

// const loginBtn = document.querySelector('button[type="submit"]');
// if (loginBtn) {
//     loginBtn.disabled = true;
//     setTimeout(() => loginBtn.disabled = false, seconds * 1000);
// }
