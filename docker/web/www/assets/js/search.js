document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('book-search-form');
    const searchInput = document.getElementById('search-input');
    const resultsDiv = document.getElementById('search-results');

    if (!searchForm || !searchInput || !resultsDiv) return;

    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const query = searchInput.value.trim();
        if (!query) return;

        fetch(`/index.php?command=searchBooks&q=${encodeURIComponent(query)}`, {
            method: 'GET',
            credentials: 'same-origin'
        })
        .then(res => res.json())
        .then(data => {
            resultsDiv.innerHTML = '';
            if (!data.logged_in) {
                window.location.href = "/index.php?command=login";
                return;
            }
            if (!data.results || data.results.length === 0) {
                resultsDiv.innerHTML = '<p>No results found.</p>';
                return;
            }
            data.results.forEach(book => {
                const div = document.createElement('div');
                div.classList.add('book-result');
                div.innerHTML = `
                    <h3>${book.title}</h3>
                    <p>Author: ${book.author}</p>
                    <p>Published: ${book.first_publish_year}</p>
                    ${book.cover ? `<img src="${book.cover}" alt="${book.title} cover">` : ''}
                    ${book.summary ? `<p>${book.summary}</p>` : ''}
                `;
                resultsDiv.appendChild(div);
            });
        })
        .catch(err => {
            console.error(err);
            resultsDiv.innerHTML = '<p>Error fetching results.</p>';
        });
    });
});