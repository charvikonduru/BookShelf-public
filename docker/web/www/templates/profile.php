<!DOCTYPE html>
 <!--
Sources used: https://www.w3schools.com/html/html_tables.asp
-->
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc, created page and added all functionality">
        <meta name="title" content="Bookshelf Profile Page">
        <title>BookShelf - profile</title>
        <link rel="stylesheet" href="styles/main.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <style>
            .remove {
                background: transparent;
            }
            .buttons {
                margin: 10px auto;
                border-radius: 5px;
                padding: 5px 10px;
                border-width: 2px;
                cursor: pointer;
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
                <?php if ($pfp == "default"): ?>
                    <img src="default_profile_pic.png" alt="default profile picture icon">
                <?php else: ?>
                    <img style="width: 170px; height: 170px; border-radius: 50%;" src=<?=$pfp?> alt="user uploaded profile picture">
                <?php endif; ?>
                <h3><?=$user?></h3>
                <form action="?command=editProfile" method="post">
                    <button class="buttons" type="submit">edit profile</button>
                </form> 
            </div>
            <div>
                <div class="stats">
                    <h3 class="followers"><?=$total_followers?> followers</h3>
                    <h3 class="following"><?=$total_following?> following</h3>
                    <h3><?=$total_read?> books read</h3>
                </div>
                <form action="?command=findFriends" method="post">
                    <input type="submit" value="Click to Find Friends!" style="border: none; background: transparent; font-weight: bold; color: blue;">
                </form>
            </div>
        </section>   
        <section class="col-4">
            <h3>Favorite Books</h3>
            <hr>
            <table class="recent-reads-table">
                <tr>
                    <?php if (!empty($favorited)): ?>
                        <?php foreach ($favorited as $book): ?>                        
                            <th scope="col">
                                <div>
                                    <?php if (!empty($book['cover'])): ?>
                                        <img src="<?= htmlspecialchars($book['cover']) ?>" alt="Book cover">
                                    <?php else: ?>
                                        <img src="default_book_cover.jpg" alt="image not available book cover">
                                    <?php endif; ?>
                                    <h4><?= htmlspecialchars($book['title']) ?></h4>
                                    <p>By <?= htmlspecialchars($book['author']) ?></p>
                                </div>
                            </th>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Add books to your recent reads, then edit your profile to select your favorite four</p>
                    <?php endif; ?>
                </tr>
            </table>
        </section> 
        <section class="col-7">
            <div class="recent-reads">
                <h3>Recent Reads</h3>
                <form action="?command=addBook" method="post">
                    <input type="hidden" value="Recent Reads" id="Recent Reads" name="add_type">
                    <input type="hidden" value="Recent Reads" id="Recent Reads" name="title">
                    <button class="buttons" type="submit">add book</button>
                </form>
            </div>
            <hr>
            <table class="recent-reads-table">
                <tr>
                    <?php if (!empty($recent_reads)): ?>
                        <?php foreach ($recent_reads as $book): ?>                        
                            <th scope="col">
                                <div>
                                    <?php if (!empty($book['cover'])): ?>
                                        <img src="<?= htmlspecialchars($book['cover']) ?>" alt="Book cover">
                                    <?php else: ?>
                                        <img src="default_book_cover.jpg" alt="image not available book cover">
                                    <?php endif; ?>
                                    <h4><?= htmlspecialchars($book['title']) ?></h4>
                                    <p>By <?= htmlspecialchars($book['author']) ?></p>
                                
                                    <form action="?command=removeRead" method="post">
                                        <input type="hidden" name="type" value="Recent Reads">
                                        <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                                        <button style="border-radius: 5px;" id="remove" type="submit">x</button>
                                    </form>
                                </div>
                            </th>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>Start adding books that you have read!</p>
                    <?php endif; ?>
                </tr>
            </table>
        </section> 
        <div id="search-results"></div>
        <script>
            $(document).ready(function() { 
                $(".stats").on("click", ".following", function() {
                    //for server
                    // window.location.href = window.location.origin + "/vzg5rc/BookShelf/index.php?command=showFriendList&q=Following";
                    //for local
                    window.location.href = window.location.origin + "/index.php?command=showFriendList&q=Following";
                    return;
                });
                $(".stats").on("click", ".followers", function() {
                    //for server
                    // window.location.href = window.location.origin + "/vzg5rc/BookShelf/index.php?command=showFriendList&q=Followers";
                    //for local
                    window.location.href = window.location.origin + "/index.php?command=showFriendList&q=Followers";
                    return;
                });
            });
        </script>
        <script src="assets/js/search.js"></script>    
    </body>
</html>