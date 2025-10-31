<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc, wrote html and styling, add total collection count, added add collection button functionality">
        <meta name="author" content="Charvi Konduru - wmd5vb, implemented add/remove book to/from collection functionality">
        <meta name="title" content="Sprint 3 - Bookshelf Collections Page">
        <title>BookShelf - collections</title>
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
                <h2><strong><a href="?command=collection">collections</a></strong></h2>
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
        <section class="col-8">
            <div class="my-collect">
                <h3>My Collections</h3>
                <form action="?command=addCollection" method="post">
                    <button type="submit">add collection</button>
                </form>     
            </div>  
            <hr>
            <table class="collect-table">
                <tr>
                    <td><figure><img src="books/must-reads-collect.png" alt="stagered book stack with The Color Purple by Alice Walker on top">
                        <figcaption>
                            <h4>Must Reads</h4>
                            <div class="like">
                                <button><img src="heart.png" alt="red heart"></button>
                                <p>5</p>
                            </div>
                        </figcaption></figure></td>
                    <td><figure><img src="books/cozy-collect.png" alt="stagered book stack with Alice's Adventures in Wonderland by Lewis Carroll on top">
                        <figcaption>
                            <h4>Cozy Fireplace Stories</h4>
                            <div class="like">
                                <button><img src="heart.png" alt="red heart"></button>
                                <p>2</p>
                            </div>
                        </figcaption></figure></td>
                    <td><figure><img src="books/random-collect.png" alt="stagered book stack with Flowers in the Attic by V.C. Andrews on top">
                        <figcaption>
                            <h4>Random Assortment</h4>
                            <div class="like">
                                <button><img src="heart.png" alt="red heart"></button>
                                <p>1</p>
                            </div>
                        </figcaption></figure></td>
                    <td><figure><img src="books/PAP_austen.png" alt="cover of the book Pride and Prejudice by Jane Austen">
                        <figcaption>
                            <h4>Old-Timey Romance</h4>
                            <div class="like">
                                <button><img src="heart.png" alt="red heart"></button>
                                <p>1</p>
                            </div>
                        </figcaption></figure></td>
                </tr>
                <tr><th colspan="4" scope="row"><?= isset($total_collect) ? $total_collect : 0 ?> collections</th></tr>
            </table>
        </section>     
        <section class="explore">
            <h3>Explore Others' Collections</h3>
            <hr>
            <table>
                <tr>
                    <td>
                        <img src="books/twisty-collect.png" alt="stagered book stack with The Maid's Diary by Loreth Anne White on top">
                        <div>
                            <h4>Twisty Mysteries</h4>
                            <p>created by: achristy&lt;3</p>
                            <div class="like">
                                <button><img src="heart.png" alt="red heart"></button>
                                <p>20k</p>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <img src="books/ghost-collect.png" alt="stagered book stap with Deep and Dark and Dangerous by Mary Downing Hahn on top">
                        <div>
                            <h4>Downing Hahn's Ghost Stories</h4>
                            <p>created by: fearchaser</p>
                            <div class="like">
                                <button><img src="heart.png" alt="red heart"></button>
                                <p>13k</p>
                            </div>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <img src="books/movie-collect.png" alt="stagered book stack  with the Twilight saga: Breaking Dawn by Stephenie Meyer on top">
                        <div>
                            <h4>Movie Adapted Books</h4>
                            <p>created by: screenager67</p>
                            <div class="like">
                                <button><img src="heart.png" alt="red heart"></button>
                                <p>154k</p>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>  
        </section>  
        <hr>
        <div class="currently-reading">
            <h3>Currently Reading</h3>
            
            <!-- Show current books -->
            <?php if (!empty($reading_list)): ?>
                <?php foreach ($reading_list as $book): ?>
                    <div class="book-entry">
                        <h4><?= htmlspecialchars($book['title']) ?></h4>
                        <p>By <?= htmlspecialchars($book['author']) ?></p>
                        
                        <!-- Remove book -->
                        <form action="?command=removeFromCurrentlyReading" method="post">
                            <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                            <button type="submit">Remove</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No books in your Currently Reading Collection.</p>
            <?php endif; ?>
        </div>
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>  
    </body>
</html>