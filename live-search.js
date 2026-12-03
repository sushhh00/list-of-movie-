const form = document.getElementById('movie-search');
const results = document.getElementById('movie-results');
const status = document.getElementById('search-status');
let timer, controller, generation = 0;
function schedule(delay) {
    clearTimeout(timer);
    controller?.abort();
    const current = ++generation;
    timer = setTimeout(async () => {
        if (!form.checkValidity()) return;
        controller = new AbortController();
        status.textContent = 'Searching…';
        try {
            const query = new URLSearchParams(new FormData(form));
            const response = await fetch('ajax_search.php?' + query, {signal: controller.signal});
            if (!response.ok) throw new Error('Search failed');
            const html = await response.text();
            if (current !== generation) return;
            results.innerHTML = html; // Same-origin Twig fragment with HTML autoescaping enabled.
            status.textContent = 'Results updated.';
        } catch (error) {
            if (current === generation && error.name !== 'AbortError') status.textContent = 'Live search unavailable. Reload the page to retry.';
        }
    }, delay);
}
form.addEventListener('input', () => schedule(250));
form.addEventListener('submit', event => { event.preventDefault(); schedule(0); });
