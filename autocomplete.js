// Exercise: create an authenticated or intentionally public JSON endpoint.
// Expected response: array of objects containing a name property.
async function showSuggestions(query, output) {
    output.replaceChildren();
    if (query.length < 2) return;
    try {
        const response = await fetch('suggestions.php?q=' + encodeURIComponent(query));
        if (!response.ok) throw new Error('Request failed');
        const rows = await response.json();
        for (const row of rows) {
            const item = document.createElement('li');
            item.textContent = row.name;
            output.append(item);
        }
    } catch { output.textContent = 'Suggestions unavailable'; }
}
