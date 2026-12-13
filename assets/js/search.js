// Live wardrobe search. The server returns only publicly available listings.
(() => {
    const dialog = document.querySelector('#wardrobe-search');
    const opener = document.querySelector('#open-search');
    const input = document.querySelector('#wardrobe-query');
    const results = document.querySelector('#search-results');
    const status = document.querySelector('#search-status');
    const all = document.querySelector('#search-all');
    if (!dialog || !opener || !input) return;

    let timer;
    let controller;
    let generation = 0;

    async function search() {
        const current = ++generation;
        if (controller) controller.abort();
        controller = new AbortController();
        const query = input.value.trim();
        all.href = 'browse.php?q=' + encodeURIComponent(query);
        status.textContent = 'Searching…';
        results.replaceChildren();
        try {
            const response = await fetch('search.php?q=' + encodeURIComponent(query), {
                signal: controller.signal
            });
            if (!response.ok) throw new Error('Search unavailable');
            const items = await response.json();
            if (current !== generation) return;
            status.textContent = items.length ? (query ? 'Matching pieces' : 'Recently listed') : 'No matching pieces found.';
            for (const item of items) {
                const link = document.createElement('a');
                link.className = 'search-result';
                link.href = 'item.php?id=' + encodeURIComponent(item.id);
                const image = document.createElement('img');
                image.src = item.photo;
                image.alt = '';
                image.addEventListener('error', () => { image.src = 'assets/placeholder.svg'; }, { once: true });
                const details = document.createElement('span');
                const name = document.createElement('strong');
                name.textContent = item.name;
                const category = document.createElement('small');
                category.textContent = item.category;
                const price = document.createElement('span');
                price.textContent = item.price;
                details.append(category, name, price);
                link.append(image, details);
                results.append(link);
            }
        } catch (error) {
            if (error.name !== 'AbortError' && current === generation) {
                status.textContent = 'Suggestions unavailable. Use Search to browse products.';
            }
        }
    }

    opener.addEventListener('click', () => {
        dialog.showModal();
        input.focus();
        search();
    });
    document.querySelector('#close-search').addEventListener('click', () => dialog.close());
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            const rect = dialog.getBoundingClientRect();
            if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
        }
    });
    dialog.addEventListener('close', () => {
        clearTimeout(timer);
        generation++;
        if (controller) controller.abort();
        opener.focus();
    });
    input.addEventListener('input', () => {
        clearTimeout(timer);
        generation++;
        if (controller) controller.abort();
        timer = setTimeout(search, 220);
    });
})();
