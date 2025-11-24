//Sources: https://www.w3schools.com/js/js_api_fetch.asp, https://www.youtube.com/watch?v=37vxWr0WgQk
//Author: Charvi Konduru - wmd5vb, Handles the search form: sends the query to the server via Fetch, then redirects the user based on login status.
// Simone Steverson: redirected output to searchInfo page, and moved code so searchInfo page would handle being able to display the output and formatting the output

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
                //for server
<<<<<<< HEAD
                window.location.href = window.location.origin + "/vzg5rc/BookShelf/index.php?command=login";
                //for local
                // window.location.href = window.location.origin + "/index.php?command=login";
=======
                window.location.href = window.location.origin + "/hjj2rw/Bookshelf/index.php?command=login";
                //window.location.href = window.location.origin + "/index.php?command=login";
>>>>>>> f4c9a0c58cd0ca78385ee24e299179e96f4fa44d
                return;
            }
            else {
                //for server
<<<<<<< HEAD
                window.location.href = window.location.origin + "/vzg5rc/BookShelf/index.php?command=searchInfo";
                //for local
                // window.location.href = window.location.origin + "/index.php?command=searchInfo";
=======
                window.location.href = window.location.origin + "/hjj2rw/Bookshelf/index.php?command=searchInfo";
                //window.location.href = window.location.origin + "/index.php?command=searchInfo";
>>>>>>> f4c9a0c58cd0ca78385ee24e299179e96f4fa44d
            }
        })
        .catch(err => {
            console.error(err);
            resultsDiv.innerHTML = '<p>Error fetching results.</p>';
        });
    });
});