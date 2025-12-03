<!DOCTYPE html>
<html lang="en"s>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Charvi Konduru - wmd5vb, Simone Steverson - vzg5rc (added add list button functionality, added ability to delete read-lists, added ability to click a read-list and show books inside, added code to display read-list and updated aside to be same as home page (remove dummy data)), updated display so read-lists will have a scroll bar, added jquery for aside">
        <meta name="title" content="Bookshelf Read List Page">
        <title>BookShelf - read-list</title>
        <link rel="stylesheet" href="styles/main.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <style>
            .col-8 {
                height: 600px;
                overflow: auto;
            }  
            .buttons {
                margin: 10px auto;
                border-radius: 5px;
                padding: 5px 10px;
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
                <h2><strong><a href="?command=read-list">read-list</a></strong></h2>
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

        <section class="col-8">
            <div class="my-collect">
                <h3>My Reading Lists</h3>
                <form action="?command=addList" method="post">
                    <button class="buttons" type="submit">add list</button>
                </form>
            </div>  
            <hr>
            <table class="collect-table">
                <tr class="lists">
                    <?php if (!empty($lists)): ?>
                        <?php foreach ($lists as $l): ?>
                            <td class="entry" data-list-id="<?= $l['id'] ?>"><figure>
                                 <?php if (!empty($l['cover'])): ?>
                                    <img src="<?= htmlspecialchars($l['cover']) ?>" alt="Book cover">
                                <?php else: ?>
                                    <img src="default_book_cover.jpg" alt="image not available book cover">
                                <?php endif; ?>
                                <figcaption>
                                    <h4><?= htmlspecialchars($l['title']) ?></h4>
                                </figcaption>
                            </figure></td>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Add your first read-list!</p>
                    <?php endif; ?>
                </tr>
                <tr>
                    <th colspan="6" scope="row"><?=$total_lists?> lists</th>
                </tr>
            </table>
        </section>     

        <section class="aside">
            <h3>Recommended For You</h3>
            <hr>
            <table class="rec_table">
                <tr class="book_row">
                    <?php if (!empty($recommended_books)): ?>
                        <?php foreach ($recommended_books as $book): ?>
                            <td class="rec_book" data-b_info="<?= htmlspecialchars($book['title']) ?> by <?= htmlspecialchars($book['author']) ?>">
                                <?php if (!empty($book['cover'])):?>
                                    <img src="<?= htmlspecialchars($book['cover']) ?>" alt="cover of <?= htmlspecialchars($book['title']) ?> by <?= htmlspecialchars($book['author']) ?>">
                                <?php else: ?>
                                    <img src="default_book_cover.jpg" alt="image not available book cover">
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No recommended books currently.</p>
                    <?php endif; ?>
                </tr>
                <tr id="rec_header">
                    <?php if (!empty($recommended_books)): ?>
                        <th colspan="3" scope="row">Hover on book to see title and author</th>
                    <?php else: ?>
                        <th colspan="3" scope="row">Nothing to explore</th>
                    <?php endif; ?>
                </tr>
            </table>

            <!-- Popular books -->
            <h3>Popular Books</h3>
            <hr>
            <table class="pop_table">
                <tr class="pop_book_row">
                    <?php if (!empty($popular_books)): ?>
                        <?php foreach ($popular_books as $book): ?>
                            <td class="pop_book" data-b_info="<?= htmlspecialchars($book['title']) ?> by <?= htmlspecialchars($book['author']) ?>">
                                <?php if (!empty($book['cover'])): ?>
                                    <img src="<?= htmlspecialchars($book['cover']) ?>" alt="cover of <?= htmlspecialchars($book['title']) ?> by <?= htmlspecialchars($book['author']) ?>">
                                <?php else: ?>
                                    <img src="default_book_cover.jpg" alt="image not available book cover">
                                <?php endif; ?>
                        </td>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No popular books available.</p>
                    <?php endif; ?>
                </tr>
                <tr id="pop_header">
                    <?php if (!empty($recommended_books)): ?>
                        <th colspan="3" scope="row">Hover on book to see title and author</th>
                    <?php else: ?>
                        <th colspan="3" scope="row">Nothing to explore</th>
                    <?php endif; ?>
                </tr>
            </table>
        </section>
        <div id="search-results"></div>
        <script>
            $(document).ready(function() { 
                $("tr.lists").on("click", "td.entry", function() {
                    const id = $(this).data('list-id');
                    //for server
                    // window.location.href = window.location.origin + "/vzg5rc/BookShelf/index.php?command=showListBooks&q=" + id;
                    //for local
                    window.location.href = window.location.origin + "/index.php?command=showListBooks&q=" + id;
                    return;
                });
                $("table.rec_table").on("mouseleave", "tr.book_row", function() {
                    $('#rec_header').html("<th colspan='3' scope='row'>Hover on book to see title and author</th>");
                });
                $("table.rec_table tr.book_row").on("mouseover", "td.rec_book", function() {
                    const info = $(this).data('b_info');
                    $('#rec_header').html("<th colspan='3' scope='row'>" + info + "</th>");
                });  
                $("table.pop_table").on("mouseleave", "tr.pop_book_row", function() {
                    $('#pop_header').html("<th colspan='3' scope='row'>Hover on book to see title and author</th>");
                });
                $("table.pop_table tr.pop_book_row").on("mouseover", "td.pop_book", function() {
                    const info = $(this).data('b_info');
                    $('#pop_header').html("<th colspan='3' scope='row'>" + info + "</th>");
                });  
            });
        </script>
        <script src="assets/js/search.js"></script>  
    </body>
</html>
