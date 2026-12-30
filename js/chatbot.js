document.addEventListener('DOMContentLoaded', function () {
    const chatbot = document.querySelector('.chatbot');
    if (!chatbot) return;

    const toggle = chatbot.querySelector('.chatbot-toggle');
    const panel = chatbot.querySelector('.chatbot-panel');
    const close = chatbot.querySelector('.chatbot-close');
    const answer = chatbot.querySelector('.chatbot-answer');

    function setOpen(open) {
        panel.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
        if (open) close.focus();
        else toggle.focus();
    }

    toggle.addEventListener('click', function () {
        setOpen(panel.hidden);
    });
    close.addEventListener('click', function () {
        setOpen(false);
    });
    chatbot.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && !panel.hidden) setOpen(false);
    });
    chatbot.querySelectorAll('[data-answer]').forEach(function (button) {
        button.addEventListener('click', function () {
            answer.textContent = button.dataset.answer;
        });
    });
});
