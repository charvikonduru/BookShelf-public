<!--
Sources used: https://stackoverflow.com/questions/18813299/changing-image-on-hover-with-css-html, https://stackoverflow.com/questions/67124374/image-hover-is-not-working-when-hovering-on-the-next-element-or-sibling 
-->

<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc, created page and added all functionality">
        <meta name="title" content="Bookshelf Add Review List Page">
        <title>BookShelf - Add Review</title>
        <link rel="stylesheet" href="styles/main.css">
        <style>
            .reviews-star label:hover ~ label img,
            .reviews-star input[type="radio"]:checked ~ label img {
                content: url("selected-single-star.png");
            }

            .reviews-star label:hover img,
            .reviews-star label:hover ~ label img {
                content: url("selected-single-star.png");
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
        <div class="login-box" style="background-color: #5d7d41;">
            <section class="login-form">
                <h2>Add Review</h2>

                <form action="?command=addBook" method="post">
                    <div class="container">
                        <div class="reviews-star" style="display: flex; justify-content: center; align-items: center; flex-direction: row-reverse">
                            <input type="radio" id="star5" name="rating" value="5" style="display: none;">
                            <label for="star5"><img src="unselected-single-star.png" alt="star 5"></label>

                            <input type="radio" id="star4" name="rating" value="4" style="display: none;">
                            <label for="star4"><img src="unselected-single-star.png" alt="star 4"></label>

                            <input type="radio" id="star3" name="rating" value="3" style="display: none;">
                            <label for="star3"><img src="unselected-single-star.png" alt="star 3"></label>

                            <input type="radio" id="star2" name="rating" value="2" style="display: none;">
                            <label for="star2"><img src="unselected-single-star.png" alt="star 2"></label>

                            <input type="radio" id="star1" name="rating" value="1" style="display: none;">
                            <label for="star1"><img src="unselected-single-star.png" alt="star 1"></label>
                        </div>
                        
                        <input type="hidden" value="Review" id="Review" name="add_type">
                        <div class="container">
                            <div class="input-row">
                                <label for="title">Review Title:</label>
                                <input type="text" id="title" placeholder="Enter a title for your Review" name="title" required><br>
                                
                                <label for="book">Comment: </label>
                                <input type="text" id="comment" placeholder="Add Comment"  name="comment"><br>
                            </div>
                            <p style='font-size: smaller;'>Select the reviewed book after you submit</p>
                            <button class="button-login" type="submit" style="background-color: #f0cd40;"><b>Submit</b></button>
                        </div>     
                    </div>
                </form>
            </section>
        </div>
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>  
    </body>
</html>