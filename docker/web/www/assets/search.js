document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('book-search-form');
    const searchInput = document.getElementById('search-input');
    const resultsDiv = document.getElementById('search-results');

    if (!searchForm || !searchInput || !resultsDiv) return;

    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const query = searchInput.value.trim();
        if (!query) return;

        fetch(`?command=searchBooks&q=${encodeURIComponent(query)}`, {
            method: 'GET',
            credentials: 'same-origin' // ensures session cookie is sent
        })
        .then(res => res.json())
        .then(data => {
            // If session expired, redirect to login
            if (!data.logged_in) {
                window.location.href = "?command=login";
                return;
            }

            resultsDiv.innerHTML = ''; // clear previous results

            if (data.results && data.results.length > 0) {
                data.results.forEach(book => {
                    const bookEl = document.createElement('div');
                    bookEl.classList.add('book-result');
                    bookEl.innerHTML = `
                        <h3>${book.title}</h3>
                        <p>Author: ${book.author}</p>
                        <p>Published: ${book.first_publish_year}</p>
                        ${book.cover ? `<img src="${book.cover}" alt="${book.title}">` : ''}
                        ${book.summary ? `<p>${book.summary}</p>` : ''}
                    `;
                    resultsDiv.appendChild(bookEl);
                });
            } else {
                resultsDiv.innerHTML = '<p>No results found.</p>';
            }
        })
        .catch(err => console.error(err));
    });
});
