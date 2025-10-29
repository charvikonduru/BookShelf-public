<?php 
    $encodedResults = json_encode(['results' => $results, 'logged_in' => true]);
?>

<!-- 
Sources used: https://stackoverflow.com/questions/68175931/how-to-dynamically-style-data-from-a-json-input-via-div-innerhtml, https://developer.mozilla.org/en-US/docs/Web/CSS/flex 
-->

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc">
        <meta name="title" content="Sprint 3 - Bookshelf Search Result Page">
        <title>BookShelf - Search Results</title>
        <link rel="stylesheet" href="styles/main.css">
        <style>
            .book-result {
                flex: 250px;
                height: 500px;
                border: 1px solid;
                border-radius: 5px;
                padding: 15px;
            }
        </style>
    </head>
    <body>
        <section class="banner">
            <div class="logo">
                <img src="bookshelf_logo.png" alt="a bookshelf with two shelves. books on the top shelf and the bottom shelf divided into two sections: one with a vase and one with more books">
                <h1>BookShelf</h1>
            </div>
            <nav>
                <h2><a href="?command=home">home</a></h2>
                <h2><a href="?command=collection">collections</a></h2>
                <h2><a href="?command=read-list">read-list</a></h2>
                <h2><a href="?command=review">reviews</a></h2>
                <h2><a href="?command=profile">profile</a></h2>
                <h2><a href="?command=login">login</a></h2>  
                <h2><a href="?command=logout">logout</a></h2>
            </nav>
            <div class="search-box">
                <form id="book-search-form" style="display: flex; align-items: center;">
                    <button type="submit"><img src="search_icon.png" alt="magnifying glass search icon"></button>
                    <input type="text" id="search-input" placeholder="search" required>
                </form>
            </div>
        </section>

        <table class="recent-reads-table">
            <tr>
                <th scope="col"><div style="display: flex; flex-direction: row; flex-wrap: wrap; align-items: flex-start; padding-left: 20px; padding-right: 20px;" id="search-results"></div></th>
            </tr>
        </table>   
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const data = <?php echo $encodedResults; ?>;
                const resultsDiv = document.getElementById('search-results');

                if (!data.results || data.results.length === 0) {
                    resultsDiv.innerHTML = '<p>No results found.</p>';
                } else {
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
                }
            });
        </script>
    </body>
</html>
