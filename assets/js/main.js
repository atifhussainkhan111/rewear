// Only small interface enhancements. All account and marketplace logic is in PHP.
const toggle = document.querySelector('.mobile-toggle');
if (toggle) toggle.addEventListener('click', () => {
    const links = document.querySelector('#navlinks');
    const open = links.classList.toggle('open');
    toggle.setAttribute('aria-expanded', String(open));
});
const input = document.querySelector('#photo-input');
if (input) input.addEventListener('change', () => {
    if (input.files[0]) document.querySelector('#upload-preview').src = URL.createObjectURL(input.files[0]);
});
const type = document.querySelector('#listing-type');
if (type) {
    const price = document.querySelector('#listing-price');
    const update = () => {
        if (type.value === 'Exchange') price.value = 0;
        price.readOnly = type.value === 'Exchange';
    }; 
    type.addEventListener('change', update);
    update();
}
const chat = document.querySelector('.chat-messages');
if (chat) chat.scrollTop = chat.scrollHeight;
