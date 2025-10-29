document.addEventListener('DOMContentLoaded', function() {
    const searchForm = document.getElementById('book-search-form');
    const searchInput = document.getElementById('search-input');
    const resultsDiv = document.getElementById('search-results');

    if (!searchForm || !searchInput || !resultsDiv) return;

    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const query = searchInput.value.trim();
        if (!query) return;

        fetch(`index.php?command=searchBooks&q=${encodeURIComponent(query)}`, {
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
            else {
                window.location.href = '/index.php?command=searchInfo';
            }
        })
        .catch(err => {
            console.error(err);
            resultsDiv.innerHTML = '<p>Error fetching results.</p>';
        });
    });
});