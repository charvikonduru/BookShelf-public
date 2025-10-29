<!DOCTYPE html>
 <!--
Sources used: https://www.w3schools.com/html/html_tables.asp
-->
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc">
        <meta name="title" content="Sprint 3 - Bookshelf Profile Page">
        <title>BookShelf - profile</title>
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
                <h2><strong><a href="?command=profile">profile</a></strong></h2>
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
        <section class="user-info">
            <div class="pfp">
                <img src="default_profile_pic.png" alt="default profile picture icon">
                <h3><?=$user?></h3>
                <form action="?command=editProfile" method="post">
                    <button type="submit">edit profile</button>
                </form> 
            </div>
            <div class="stats">
                <h3>5 followers</h3>
                <h3>7 following</h3>
                <h3><?=$total_read?> books read</h3>
            </div>    
        </section>   
        <section class="col-4">
            <h3>Favorite Books</h3>
            <hr>
            <table class="recent-reads-table">
                <tr>
                    <th scope="col"><img src="books/front_and_center_nadal.png" alt="cover of the book Front and Center by Olivia Nadal"></th>
                    <th scope="col"><img src="books/PAP_austen.png" alt="cover of the book Pride and Prejudice by Jane Austen"></th>
                    <th scope="col"><img src="books/TOMATS_hemingway.png" alt="cover of the book The Old Man and The Sea by Hemingway"></th>
                    <th scope="col"><img src="books/the_color_purple_walker.png" alt="cover of the book The Color Purple by Alice Walker"></th>
                </tr>
            </table>
        </section> 
        <section class="col-7">
            <div class="recent-reads">
                <h3>Recent Reads</h3>
                <form action="?command=addRecentRead" method="post">
                    <button type="submit">add book</button>
                </form>
            </div>
            <hr>
            <table class="recent-reads-table">
                <tr>
                    <th scope="col"><img src="books/front_and_center_nadal.png" alt="cover of the book Front and Center by Olivia Nadal"></th>
                    <th scope="col"><img src="books/tuck_everlasting_babbitt.png" alt="cover of the book Tuck Everlasting by Natalie Babbitt"></th>
                    <th scope="col"><img src="books/fahrenheit_451_bradbury.png" alt="cover of the book Fahrenheit 451 by Ray Bradbury"></th>
                    <th scope="col"><img src="books/TOMATS_hemingway.png" alt="cover of the book The Old Man and The Sea by Hemingway"></th>
                    <th scope="col"><img src="books/AIW_carroll.png" alt="cover of the book Alice's Adventures in Wonderland by Lewis Carroll"></th>
                    <th scope="col"><img src="books/PAP_austen.png" alt="cover of the book Pride and Prejudice by Jane Austen"></th>
                    <th scope="col"><img src="books/the_color_purple_walker.png" alt="cover of the book The Color Purple by Alice Walker"></th>
                    <th scope="col"><img src="books/flowers_in_the_attic_andrews.png" alt="cover of the book Flowers in the Attic by V.C. Andrews"></th>
                </tr>
            </table>
        </section> 
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>    
    </body>
</html>