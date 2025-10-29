document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('book-search-form');
    const searchInput = document.getElementById('search-input');
    const resultsDiv = document.getElementById('search-results');

    if (!searchForm || !searchInput || !resultsDiv) return; // only run if elements exist

    searchForm.addEventListener('submit', function(e) {
        e.preventDefault(); // prevent page reload

        const query = searchInput.value.trim();
        if (!query) return;

        fetch(`?command=searchBooks&q=${encodeURIComponent(query)}`)
            .then(res => res.json())
            .then(data => {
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
