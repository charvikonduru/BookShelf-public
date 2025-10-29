<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Cathy Joseph - hjj2rw, Simone Steverson - vzg5rc">
        <meta name="title" content="Sprint 3 - Bookshelf Add Collection Page">
        <title>BookShelf - Add Collection</title>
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
                <h2><a href="?command=logout">logout</a></h2> 
            </nav>
            <div class="search-box">
                <form id="book-search-form" style="display: flex; align-items: center;">
                    <button type="submit"><img src="search_icon.png" alt="magnifying glass search icon"></button>
                    <input type="text" id="search-input" placeholder="search" required>
                </form>
            </div>
        </section>
        <div class="login-box">
            <section class="login-form">
                <h2>Add Collection</h2>

                <form action="?command=addCollection" method="post">
                    <div class="container">
                        <div class="input-row">
                            <label for="title">Collection Title:</label>
                            <input type="text" id="title" placeholder="Enter the name of your Collecion" name="title" required><br>
                        </div>

                        <div class="input-row">
                            <!-- <label for="book">Find Book: </label> -->
                            <!-- <input type="text" id="book" placeholder="Find Book"  name="book"><br> -->
                        </div>
                        
                        <button class="button-login" type="submit"><b>Create</b></button>
                    </div>
                </form>
            </section>
        </div>
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>  
    </body>
</html>