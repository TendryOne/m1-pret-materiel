const button = document.getElementById("theme");

button.addEventListener("click", (e) => {
    const html = document.documentElement;
    const dark = html.getAttribute('data-bs-theme') === 'dark';

    html.setAttribute('data-bs-theme', dark ? 'light' : 'dark');
    button.textContent = dark ? 'sombre' : 'clair';
})