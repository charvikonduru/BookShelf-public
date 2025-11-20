<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Simone Steverson - vzg5rc">
    <meta name="title" content="Sprint 4 - Bookshelf Collection Books Page">
    <title>BookShelf - collection books</title>
    <link rel="stylesheet" href="styles/main.css">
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

    <main>
        <div class="reviews-header">
            <h3><?=$type?>: <?= htmlspecialchars($collection_books[0]['collection_title'])?></h3>
            <?php if(!empty($collection_books['likes'])): ?>
                <p><?= htmlspecialchars($collection_books[0]['likes'])?> Likes</p>
            <?php endif; ?>
            <form action="?command=addBook" method="post">
                <input type="hidden" value="<?=$type?>" name="add_type">
                <input type="hidden" value="<?= htmlspecialchars($collection_books[0]['collection_title'])?>" name="title">
                <button type="submit">add more books</button>
            </form>
        </div>
        <hr>

        <table class="recent-reads-table" style="display: flex; flex-direction: row; flex-wrap: wrap; align-items: flex-start; padding: 20px; gap: 20px;">
            <tr>
                <?php if (!empty($collection_books)): ?>
                    <?php foreach ($collection_books as $b): ?>
                        <th scope="col">               
                            <div>
                                <?php if (!empty($b['cover'])): ?>
                                    <img src="<?= htmlspecialchars($b['cover']) ?>" alt="Book cover">
                                <?php endif; ?>
                                <h4><?= htmlspecialchars($b['book_title']) ?></h4>
                                <p>By <?= htmlspecialchars($b['author']) ?></p>
                                <form action="?command=removeRead" method="post">
                                    <input type="hidden" name="type" value="<?=$type?>">
                                    <input type="hidden" name="list_id" value="<?=$b['id']?>">
                                    <input type="hidden" name="book_id" value="<?= $b['book_id'] ?>">
                                    <button id="remove" type="submit">x</button>
                                </form>
                            </div>
                        </th>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- add option to add collection here, similar to editprofile favorite book selection -->
                    <p>Add a book to your collection</p>
                <?php endif; ?>
            </tr>
        </table>
        <hr>
        <form action="?command=deleteData" method="post">
            <input type="hidden" value="<?=$type?>" name="add_type">
            <input type="hidden" value="<?= $collection_books[0]['id']?>" name="c_id">
            <button style="background-color: red;" type="submit">delete entire <?=$type?></button>
        </form>
    </main>
    <div id="search-results"></div>
    <script src="assets/js/search.js"></script>  
</body>
</html>
