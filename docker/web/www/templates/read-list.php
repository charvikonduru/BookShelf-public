<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Charvi Konduru - wmd5vb, Simone Steverson - vzg5rc (added add list button functionality)">
        <meta name="title" content="Sprint 3 - Bookshelf Read List Page">
        <title>BookShelf - read-list</title>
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
                <tr>
                    <td><figure><img src="books/must-reads-collect.png" alt="stagered book stack with The Color Purple by Alice Walker on top"><figcaption><h4>Currently Reading</h4></figcaption></figure></td>
                    <td><figure><img src="books/cozy-collect.png" alt="stagered book stack with Alice's Adventures in Wonderland by Lewis Carroll on top"><figcaption><h4>Books and Blankets</h4></figcaption></figure></td>
                    <td><figure><img src="books/random-collect.png" alt="stagered book stack with Flowers in the Attic by V.C. Andrews on top"><figcaption><h4>Random Assortment</h4></figcaption></figure></td>
                    <td><figure><img src="books/PAP_austen.png" alt="cover of the book Pride and Prejudice by Jane Austen"><figcaption><h4>Weekend Reads</h4></figcaption></figure></td>                
                    <td><figure><img src="books/twisty-collect.png" alt="stagered book stack with The Maid's Diary by Loreth Anne White on top"><figcaption><h4>Mystery</h4></figcaption></figure></td>
                    <td><figure><img src="books/movie-collect.png" alt="stagered book stack  with the Twilight saga: Breaking Dawn by Stephenie Meyer on top"><figcaption><h4>Movie Adapted</h4></figcaption></figure></td>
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
        <script src="assets/js/search.js"></script>  
    </body>
</html>
