<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc">
        <meta name="title" content="Sprint 3 - Bookshelf Home Page">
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
                <h3>Recent Activity</h3>
                <hr>
                <table class="recent-activity">
                    <tr>
                        <td><img class="recent-activity-pfp" src="default_profile_pic.png" alt="default profile picture icon"></td>
                        <td class="recent-activity-review">
                            <div>
                                <p><b>Sally P.</b> read Dune by Frank Herbert</p>
                                <div class="ratings">
                                    <img class="star" src="5-stars.png" alt="5 star review">
                                    <div class="like">
                                        <button><img src="heart.png" alt="red heart"></button>
                                        <p>20</p>
                                    </div> 
                                </div>
                                <p>Provides great insights into the story that the movie does not encapsulate. Looking forward to continuing the series.</p>
                            </div>
                        </td>
                        <td><img src="books/dune_herbert.png" alt="cover of the book Dune by Frank Herbert"></td>
                    </tr>
                    <tr>
                        <td><img class="recent-activity-pfp" src="default_profile_pic.png" alt="default profile picture icon"></td>
                        <td class="recent-activity-review">
                            <div>
                                <p><b>Pauline G.</b> read It Ends With Us by Colleen Hoover</p>
                                <div class="ratings">
                                    <img class="star" src="1.5-stars.png" alt="1.5 star review">
                                    <div class="like">
                                        <button><img src="heart.png" alt="red heart"></button>
                                        <p>11</p>
                                    </div> 
                                </div>
                                <p>Poor writing and storyline. If you are looking for a good romance book, I would suggest looking elsewhere.</p>
                            </div>
                        </td>
                        <td><img src="books/IEWU_hoover.png" alt="cover of the book It Ends With Us by Colleen Hoover"></td>
                    </tr>
                    <tr>
                        <th colspan="3" scope="row">Load More Activity</th>
                    </tr>
                </table>       
            </div>
            <section class="aside">
                <h3>Recommended For You</h3>
                <hr>
                <table>
                    <tr>
                        <td><img src="books/1984_orwell.png" alt="cover of the book 1984 by George Orwell"></td>
                        <td><img src="books/the_godfather_puzo.png" alt="cover of the book The Godfather by Mario Puzo"></td>
                        <td><img src="books/atlas_shrugged_rand.png" alt="cover of the book Atlas Shrugged by Ayn Rand"></td>
                    </tr>
                    <tr>
                        <th colspan="3" scope="row">Explore More</th>
                    </tr>
                </table>
                <h3>Popular Books</h3>
                <hr>
                <table>
                    <tr>
                        <td><img src="books/PSEN_cicatelli-kuc.png" alt="cover of the book Pumpkin Spice & Everything Nice by Katie Cicatelli-Kuc"></td>
                        <td><img src="books/the_let_them_theory_robbins.png" alt="cover of the book The Let Them Theory by Mel Robbins"></td>
                        <td><img src="books/wild_card_silver.png" alt="cover of the book Wild Card by Elsie Silver"></td>
                    </tr>
                    <tr>
                        <th colspan="3" scope="row">Explore More</th>
                    </tr>
                </table>
            </section>
        </section>  
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>
    </body>
</html>