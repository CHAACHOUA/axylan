const toggle=document.querySelector('.menu-toggle'),nav=document.querySelector('#navigation');
function closeMenu(){nav.classList.remove('is-open');toggle.setAttribute('aria-expanded','false')}
toggle.addEventListener('click',()=>{const open=toggle.getAttribute('aria-expanded')!=='true';toggle.setAttribute('aria-expanded',String(open));nav.classList.toggle('is-open',open)});
nav.addEventListener('click',e=>{if(e.target.closest('a'))closeMenu()});
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&nav.classList.contains('is-open')){closeMenu();toggle.focus()}});
document.querySelectorAll('[data-demo]').forEach(a=>a.addEventListener('click',()=>{document.querySelector('#subject').value='Demander une démonstration'}));
const form = document.querySelector('#contact-form');
const result = document.querySelector('#form-result');
const submit = form.querySelector('button[type="submit"]');

function showFormStatus(state, message) {
    result.dataset.state = state;
    result.textContent = message;
    result.hidden = false;
}

form.addEventListener('submit', async (event) => {
    event.preventDefault();
    if (submit.disabled || !form.reportValidity()) return;
    if (window.location.protocol !== 'https:') {
        showFormStatus('error', 'L’envoi est indisponible sur cette page. Écrivez-nous à contact@digitalio.fr.');
        result.focus();
        return;
    }

    submit.disabled = true;
    form.setAttribute('aria-busy', 'true');
    showFormStatus('pending', 'Envoi en cours…');
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'application/json' }
        });
        const data = await response.json();
        if (typeof data?.message !== 'string' || !data.message.trim()) {
            throw new Error('Réponse inattendue');
        }
        if (response.ok && data.sent === true) {
            form.reset();
            showFormStatus('success', data.message);
        } else {
            showFormStatus('error', data.message);
        }
    } catch {
        showFormStatus('error', 'L’envoi n’a pas pu être confirmé. Réessayez ou écrivez-nous à contact@digitalio.fr.');
    } finally {
        submit.disabled = false;
        form.removeAttribute('aria-busy');
        result.focus();
    }
});
