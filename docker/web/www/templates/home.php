<!DOCTYPE html>
<!--
Sources used: https://stackoverflow.com/questions/8232713/how-to-display-scroll-bar-onto-a-html-table, https://stackoverflow.com/questions/24089991/using-htmlspecialchars-in-php-html-the-correct-and-professional-way
Authors: Cathy Joseph (added queries to get recommended books and popular books objects from controller to replace previous dummy data)
-->
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc, created page, added functionality for recent activity, added jquery for aside section">
        <meta name="title" content="Bookshelf Home Page">
        <title>BookShelf - home</title>
        <link rel="stylesheet" href="styles/main.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <style>
            .activity-table {
                height: 450px;
                overflow: auto;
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
                <h2><strong><a href="?command=home">home</a></strong></h2>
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
        <section>
            <div class="activity">
                <section class="intro">
                <h2>Welcome to BookShelf!</h2>
                <h3>Discover, track, rate, and review books</h3>
                </section>
                <h3>Recent Activity</h3>
                <hr>
                <div class="activity-table">
                    <table class="recent-activity">
                        <?php if (!empty($recent_activity)): ?>
                            <?php foreach($recent_activity as $review): ?>
                                <?php $pfp = $review['pfp']; $r = $review['review']; ?>
                                <tr>
                                    <td>
                                        <?php if ($pfp == "default"): ?>
                                            <img style="width: 150px; height: 150px;" src="default_profile_pic.png" alt="default profile picture icon">
                                        <?php else: ?>
                                            <img style="width: 150px; height: 150px; border-radius: 50%;" src=<?=$pfp?> alt="user uploaded profile picture">
                                        <?php endif; ?>
                                    </td>
                                    <td class="recent-activity-review">
                                        <div>
                                            <p><a style="text-decoration: none; color: black;" href=<?=("".join(["?command=friendProfile&q=", htmlspecialchars($r['username'])]))?>><b><?= htmlspecialchars($r['username']) ?></b></a> read <?= htmlspecialchars($r['title']) ?> by <?= htmlspecialchars($r['author']) ?></p>
                                            <p><b><?= htmlspecialchars($r['review_title']) ?></b></p>
                                            <div class="ratings">
                                                <?php for($total_stars = 1; $total_stars <= 5; $total_stars++): ?>
                                                    <?php if($total_stars <= $r['stars'] ): ?>
                                                        <img style="width: 30px; height: auto; padding: 3px;" class="star" src="selected-single-star.png" alt="selected star">
                                                    <?php else: ?>
                                                        <img style="width: 30px; height: auto; padding: 3px;" class="star" src="unselected-single-star.png" alt="unselected star">
                                                    <?php endif; ?>
                                                <?php endfor; ?>
                                            </div>
                                            <p><?= htmlspecialchars($r['comment']) ?></p>
                                        </div>
                                    </td>
                                    <td>    
                                        <?php if (!empty($r['cover'])): ?>
                                            <img src="<?= htmlspecialchars($r['cover']) ?>" alt="Book cover">
                                        <?php else: ?>
                                            <img src="default_book_cover.jpg" alt="image not available book cover">
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <tr>
                            <th colspan="3" scope="row">No More Recent Activity</th>
                        </tr>
                    </table>
                </div>       
            </div>

            <!-- Aside: recommended and popular books -->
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
        </section>
        <script>
            $(document).ready(function() { 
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
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>
    </body>
</html>