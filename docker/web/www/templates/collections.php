<!DOCTYPE html>
<!--
Sources used: https://stackoverflow.com/questions/147528/how-do-i-force-a-div-block-to-extend-to-the-bottom-of-a-page-even-if-it-has-no-c
-->
<html lang="en" style="height: 100%;">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc, wrote html and styling, add total collection count, added add collection button functionality, added ability to delete collections, added ability to click a collection and show books inside, added code to display collections (remove dummy data), added ability to like collections, updated display of others collections, updated display so collections will have a scroll bar">
        <meta name="author" content="Charvi Konduru - wmd5vb, implemented add/remove book to/from collection functionality">
        <meta name="author" content="Cathy Joseph - hjj2rw, added implementation for displaying others' collections instead of the previous dummy data">
        <meta name="title" content="Bookshelf Collections Page">
        <title>BookShelf - collections</title>
        <link rel="stylesheet" href="styles/main.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <style>
            .collect-section {
                height: 400px;
                overflow: auto;
            }   
            .remove-button {
                margin: 10px auto;
                font-weight: bold;
                border-radius: 5px;
                background-color: red;
                padding: 5px 15px;
                border-width: 2px;
                cursor: pointer;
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
    <body style="height: 100%;">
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
                    <button class="buttons" type="submit">add collection</button>
                </form>     
            </div>  
            <hr>
            <div class="collect-section">
                <table class="collect-table">
                    <tr class="collections">
                        <?php if (!empty($collection_covers)): ?>
                            <?php foreach ($collection_covers as $c): ?>
                                <td class="entry" data-collection-id="<?= $c['id'] ?>"><figure>
                                    <?php if (!empty($c['cover'])): ?>
                                        <img src="<?= htmlspecialchars($c['cover']) ?>" alt="Book cover">
                                    <?php else: ?>
                                        <img src="default_book_cover.jpg" alt="image not available book cover">
                                    <?php endif; ?>
                                    <figcaption>
                                        <h4><?= htmlspecialchars($c['title']) ?></h4>
                                        <form action="?command=likeCollection" method="post">
                                            <div class="like">
                                                <input type="hidden" name="c_id" value="<?= $c['id'] ?>">
                                                <input type="hidden" name="returnCommand" value="?command=collection">
                                                <?php if($likes[$c['id']]['heart'] == "full"): ?>
                                                    <button><img src="heart.png" alt="red heart"></button>
                                                <?php else: ?>
                                                    <button><img src="empty-heart.png" alt="empty heart"></button>
                                                <?php endif; ?>
                                                <p><?=$likes[$c['id']]['likes']?></p>
                                            </div>
                                        </form>
                                    </figcaption>
                                </figure></td>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p>Add your first collection!</p>
                        <?php endif; ?>
                    </tr>
                    <tr><th colspan="4" scope="row"><?= isset($total_collect) ? $total_collect : 0 ?> collections</th></tr>
                </table>
            </div>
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
                                <button class="remove-button" type="submit">Remove</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No books in your Currently Reading Collection.</p>
                <?php endif; ?>
            </div>
        </section>   

        <!-- Aside: Others' Collections -->
        <section class="explore" style="height: 100%;">
            <h3>Explore Others' Collections</h3>
            <hr>
            <table class="collect-table" id="explore-table">
                <?php if (!empty($other_collections)): ?>
                    <?php foreach ($other_collections as $o): ?>
                        <tr class="collections">    
                            <td class="entry" data-collection-id="<?= $o['id'] ?>">
                                <?php if (!empty($o['cover'])): ?>
                                    <img src="<?= htmlspecialchars($o['cover']) ?>" alt="Book cover">
                                <?php else: ?>
                                    <img src="default_book_cover.jpg" alt="image not available book cover">
                                <?php endif; ?>
                                <div>
                                    <h4><?= htmlspecialchars($o['title']) ?></h4>
                                    <p>created by: <?= htmlspecialchars($o['username']) ?></p>
                                    <form action="?command=likeCollection" method="post">
                                        <div class="like">
                                            <input type="hidden" name="c_id" value="<?= $o['id'] ?>">
                                            <input type="hidden" name="returnCommand" value="?command=collection">
                                            <?php if($likes[$o['id']]['heart'] == "full"): ?>
                                                <button><img src="heart.png" alt="red heart"></button>
                                            <?php else: ?>
                                                <button><img src="empty-heart.png" alt="empty heart"></button>
                                            <?php endif; ?>
                                            <p><?=$likes[$o['id']]['likes']?></p>
                                        </div>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <td>No other collections to explore currently.</td>
                <?php endif; ?>
            </table>
        </section>  
        <div id="search-results"></div>
        <script>
            $(document).ready(function() { 
                $("tr.collections").on("click", "td.entry", function() {
                    const id = $(this).data('collection-id');
                    //for server
                    // window.location.href = window.location.origin + "/vzg5rc/BookShelf/index.php?command=showCollectionBooks&q=" + id;
                    //for local
                    window.location.href = window.location.origin + "/index.php?command=showCollectionBooks&q=" + id;
                    return;
                });
            });
            $(document).ready(function() { 
                $("#explore-table tr.collections").on("click", "td.entry", function() {
                    const id = $(this).data('collection-id');
                    //for server
                    // window.location.href = window.location.origin + "/vzg5rc/BookShelf/index.php?command=showFriendCollectionBooks&q=" + id;
                    //for local
                    window.location.href = window.location.origin + "/index.php?command=showFriendCollectionBooks&q=" + id;
                    return;
                });
            });
        </script>
        <script src="assets/js/search.js"></script>  
    </body>
</html>