<?php 
    $encodedResults = json_encode(['results' => $results, 'logged_in' => true]);
?>

<!-- 
Sources used: https://stackoverflow.com/questions/68175931/how-to-dynamically-style-data-from-a-json-input-via-div-innerhtml, https://developer.mozilla.org/en-US/docs/Web/CSS/flex 
Authors: Simone Steverson - vzg5rc , Charvi Konduru - wmd5vb
Simone Steverson: Formatting and implementing display of search results from open library API
Charvi Konduru: Assisted in formatting and implemented display of search results from open library API, wrote code for looping through and displaying books and ability to add to 'currently reading' collection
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
            .add-button {
                margin: 10px auto;
                font-weight: bold;
                background-color: #5e7e42;
                border-radius: 5px;
                padding: 5px 15px;
                border-width: 2px;
                cursor: pointer;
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

        <div style="display: flex; flex-direction: row; flex-wrap: wrap; align-items: flex-start; padding: 20px; gap: 20px;">
            <?php if (empty($results)): ?>
                <p>No results found.</p>
            <?php else: ?>
                <?php foreach ($results as $idx => $book): ?>
                    <div class="book-result">
                        <h3><?= htmlspecialchars($book['title']) ?></h3>
                        <p>Author: <?= htmlspecialchars($book['author']) ?></p>
                        <p>Published: <?= htmlspecialchars($book['first_publish_year']) ?></p>
                        <?php if (!empty($book['cover'])): ?>
                            <img src="<?= htmlspecialchars($book['cover']) ?>" alt="Book cover">
                        <?php else: ?>
                            <img src="default_book_cover.jpg" alt="image not available book cover">
                        <?php endif; ?>
                        
                        <form action="?command=addToCurrentlyReading" method="post">
                            <input type="hidden" name="book_index" value="<?= $idx ?>">
                            <button class="add-button" type="submit">Add to Currently Reading</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </body>
</html>
