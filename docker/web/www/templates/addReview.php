<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Cathy Joseph - hjj2rw, Simone Steverson - vzg5rc">
        <meta name="title" content="Sprint 3 - Bookshelf Add Review List Page">
        <title>BookShelf - Add Review</title>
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
            </nav>
            <div class="search-box">
                <button><img src="search_icon.png" alt="magnifying glass icon"></button>
                <input type="text" placeholder="search">
            </div>
        </section>
        <div class="login-box">
            <section class="login-form">
                <h2>Add Review</h2>

                <form action="?command=addReview" method="post">
                    <div class="container">
                        <div class="input-row">
                            <!-- <label for="title">Review Title:</label>
                            <input type="text" id="title" placeholder="Enter the name of your Read-list" name="title" required><br> -->
                        </div>

                        <!-- <div class="reviews-star" style="display: flex; justify-content: center; align-items: center;">
                            <?php if ($rating == 0): ?>
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 1">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 2">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 3">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 4">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 5">
                            <?php elseif ($rating == 1): ?>
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 1">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 2">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 3">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 4">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 5">
                            <?php elseif ($rating == 2): ?>
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 1">
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 2">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 3">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 4">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 5">
                            <?php elseif ($rating == 3): ?>
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 1">
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 2">
                                <img class="star" src="unselected-single-star.png" alt="yellow/selected star 3">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 4">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 5">
                            <?php elseif ($rating == 4): ?>
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 1">
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 2">
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 3">
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 4">
                                <img class="star" src="unselected-single-star.png" alt="gray/unselected star 5">
                            <?php elseif ($rating == 5): ?>
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 1">
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 2">
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 3">
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 4">
                                <img class="star" src="selected-single-star.png" alt="yellow/selected star 5">
                            <?php endif; ?>
                            <input style="float: right; display: inline; padding-left: 10px; margin-left: 15px;" type="number" name="rating" min="1" max="5" />
                        </div> -->

                        <div class="reviews-star" style="display: flex; justify-content: center; align-items: center; flex-direction: row-reverse;">
                            <input type="radio" id="star5" name="rating" value="5" />
                            <label for="star5"><img src="unselected-single-star.png" alt="star 5"></label>

                            <input type="radio" id="star4" name="rating" value="4" />
                            <label for="star4"><img src="unselected-single-star.png" alt="star 4"></label>

                            <input type="radio" id="star3" name="rating" value="3" />
                            <label for="star3"><img src="unselected-single-star.png" alt="star 3"></label>

                            <input type="radio" id="star2" name="rating" value="2" />
                            <label for="star2"><img src="unselected-single-star.png" alt="star 2"></label>

                            <input type="radio" id="star1" name="rating" value="1" />
                            <label for="star1"><img src="unselected-single-star.png" alt="star 1"></label>
                        </div>
                        
                        <div class="input-row">
                            <label for="book">Comment: </label>
                            <input type="text" id="comment" placeholder="Add Comment"  name="comment"><br>
                        </div>
                        
                        <button class="button-login" type="submit"><b>Submit</b></button>
                    </div>
                </form>
            </section>
        </div>
    </body>
</html>