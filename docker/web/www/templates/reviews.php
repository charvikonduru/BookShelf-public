<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="author" content="Charvi Konduru - wmd5vb, Simone Steverson - vzg5rc (added add review button functionality)">
    <meta name="title" content="Sprint 3 - Bookshelf Reviews Page">
    <title>BookShelf - reviews</title>
    <link rel="stylesheet" href="styles/main.css">
    <style>
        .star {
            width: 50px;
            height: auto;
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
            <h2><strong><a href="?command=review">reviews</a></strong></h2>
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
            <h3>My Reviews</h3>
            <form action="?command=addReview" method="post">
                    <button type="submit">add review</button>
                </form>
        </div>
        <hr>

        <table class="recent-reads-table">
            <tr>
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $r): ?>
                        <th scope="col">               
                            <div>
                                <h4><?= htmlspecialchars($r['title']) ?></h4>
                                <p>By <?= htmlspecialchars($r['author']) ?></p>
                                <h4><?= htmlspecialchars($r['review_title']) ?></h4>
                                <?php for($total_stars = 1; $total_stars <= 5; $total_stars++): ?>
                                    <?php if($total_stars <= $r['stars'] ): ?>
                                        <img class="star" src="selected-single-star.png" alt="selected star">
                                    <?php else: ?>
                                        <img class="star" src="unselected-single-star.png" alt="unselected star">
                                    <?php endif; ?>
                                <?php endfor; ?>
                                <p><?= htmlspecialchars($r['comment']) ?></p>
                                <?php if (!empty($r['cover'])): ?>
                                    <img src="<?= htmlspecialchars($r['cover']) ?>" alt="Book cover">
                                <?php endif; ?>
                            </div>
                        </th>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>Add your first review!</p>
                <?php endif; ?>
            </tr>
        </table>

        <!-- <div class="reviews-grid">
            <div class="review-card">
                <figure><img src="books/front_and_center_nadal.png" alt="Front and Center book cover"><figcaption><img class="star" src="5-stars.png" alt="5 star review"><p>“ ”</p></figcaption></figure>      
            </div>

            <div class="review-card">
                <figure><img src="books/the_color_purple_walker.png" alt="The Color Purple book cover"><figcaption><img class="star" src="4-stars.png" alt="4 star review"><p>“A powerful story of individual and societal struggles told through unforgettable characters”</p></figcaption></figure>   
            </div>

            <div class="review-card">
                <figure><img src="books/AIW_carroll.png" alt="Alice's Adventures in Wonderland book cover"><figcaption><img class="star" src="4-stars.png" alt="4 star review"><p>“Dreamy—you would be completely mad not to read this book!”</p></figcaption></figure>       
            </div>

            <div class="review-card">
                <figure><img src="books/flowers_in_the_attic_andrews.png" alt="Flowers in the Attic book cover"><figcaption><img class="star" src="3-stars.png" alt="3 star review"><p>“ ”</p></figcaption></figure> 
            </div>
        </div> -->
    </main>
    <div id="search-results"></div>
    <script src="assets/js/search.js"></script>  
</body>
</html>
