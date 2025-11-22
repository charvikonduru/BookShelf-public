<!DOCTYPE html>
<!--
Sources used: https://stackoverflow.com/questions/24089991/using-htmlspecialchars-in-php-html-the-correct-and-professional-way
Authors: Cathy Joseph (added script use recent activity, recommended books, and popular books objects from controller to replace previous dummy data)
-->
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc">
        <meta name="title" content="Bookshelf Home Page">
        <title>BookShelf - home</title>
        <link rel="stylesheet" href="styles/main.css">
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

                <!-- Recent Activity -->
                <h3>Recent Activity</h3>
                <hr>
                <table class="recent-activity">
                    <?php if (!empty($recent_activity)): ?>
                        <?php foreach($recent_activity as $activity): ?>
                            <tr>
                                <td><img class="recent-activity-pfp" src="default_profile_pic.png" alt="default profile picture icon"></td>
                                <td class="recent-activity-review">
                                    <div>
                                        <p><b><?= htmlspecialchars($activity['username']) ?></b> read <?= htmlspecialchars($activity['title']) ?> by <?= htmlspecialchars($activity['author']) ?></p>
                                        <div class="ratings">
                                            <img class="star" src="<?= htmlspecialchars($activity['stars_img']) ?>" alt="<?= htmlspecialchars($activity['stars']) ?> star review">
                                            <div class="like">
                                                <button><img src="heart.png" alt="red heart"></button>
                                                <p><?= htmlspecialchars($activity['likes']) ?></p>
                                            </div> 
                                        </div>
                                        <p><?= htmlspecialchars($activity['comment']) ?></p>
                                    </div>
                                </td>
                                <td><img src="<?= htmlspecialchars($activity['cover']) ?>" alt="cover of <?= htmlspecialchars($activity['title']) ?>"></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3">No recent activity to show.</td></tr>
                    <?php endif; ?>
                    <tr>
                        <th colspan="3" scope="row">Load More Activity</th>
                    </tr>
                </table>       
            </div>

            <!-- Aside: recommended and popular books -->
            <section class="aside">
                <h3>Recommended For You</h3>
                <hr>
                <div class="recommended-books">
                    <?php if (!empty($recommended_books)): ?>
                        <?php foreach ($recommended_books as $book): ?>
                            <div class = "book-item">
                                <img src="<?= htmlspecialchars($book['cover']) ?>" alt="cover of <?= htmlspecialchars($book['title']) ?> by <?= htmlspecialchars($book['author']) ?>">
                                <h4><?= htmlspecialchars($book['title']) ?></h4>
                                <p>By <?= htmlspecialchars($book['author']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No recommended books currently.</p>
                    <?php endif; ?>
                </div>

                <!-- Popular books -->
                <h3>Popular Books</h3>
                <hr>
                <div class="popular-books">
                    <?php if (!empty($popular_books)): ?>
                        <?php foreach ($popular_books as $book): ?>
                            <div class = "book-item">
                                <img src="<?= htmlspecialchars($book['cover']) ?>" alt="cover of <?= htmlspecialchars($book['title']) ?> by <?= htmlspecialchars($book['author']) ?>">
                                <h4><?= htmlspecialchars($book['title']) ?></h4>
                                <p>By <?= htmlspecialchars($book['author']) ?></p>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No popular books available.</p>
                    <?php endif; ?>
                </div>
            </section>
        </section>
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>
    </body>
</html>