<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Charvi Konduru - wmd5vb, Simone Steverson - vzg5rc (added add list button functionality, added ability to delete read-lists, added ability to click a read-list and show books inside, added code to display read-list (remove dummy data))">
        <meta name="title" content="Bookshelf Read List Page">
        <title>BookShelf - read-list</title>
        <link rel="stylesheet" href="styles/main.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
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
                    <button type="submit">add list</button>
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

        <section class="explore">
            <h3>Books you might like!</h3>
            <hr>
            <table>
                <tr>
                    <td>
                        <img src="books/beneath_scarlet_sky_sullivan.png" alt="Beneath a Scarlet Sky by Mark Sullivan">
                        <div class="like">
                            <button><img src="heart.png" alt="red heart icon"></button>
                            <p>12</p>
                        </div>
                    </td>
                    <td>
                        <img src="books/river_is_waiting_lamb.png" alt="River is Waiting by Wally Lamb">
                        <div class="like">
                            <button><img src="heart.png" alt="red heart icon"></button>
                            <p>9</p>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <img src="books/war_and_peace_tolstoy.png" alt="War and Peace by Leo Tolstoy">
                        <div class="like">
                            <button><img src="heart.png" alt="red heart icon"></button>
                            <p>6</p>
                        </div>
                    </td>
                    <td>
                        <img src="books/mockingbird_lee.png" alt="To Kill a Mockingbird by Harper Lee">
                        <div class="like">
                            <button><img src="heart.png" alt="red heart icon"></button>
                            <p>15</p>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th colspan="2" scope="row">Explore More</th>
                </tr>
            </table>
        </section>  
        <div id="search-results"></div>
        <script>
            $(document).ready(function() { 
                $("tr.lists").on("click", "td.entry", function() {
                    const id = $(this).data('list-id');
                    window.location.href = window.location.origin + "/index.php?command=showListBooks&q=" + id;
                    return;
                });
            });
        </script>
        <script src="assets/js/search.js"></script>  
    </body>
</html>
