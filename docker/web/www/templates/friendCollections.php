<!DOCTYPE html>
<!--
Sources used: https://www.w3schools.com/cssref/pr_class_clear.php
-->
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc, created page and added all functionality">
        <meta name="title" content="Bookshelf Other Profile Page">
        <title>BookShelf - profile</title>
        <link rel="stylesheet" href="styles/main.css">
        <style>
            .remove {
                background: transparent;
            }    
            #toggle {
                float: left;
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
        <section class="user-info">
            <div class="pfp">
                <img src="default_profile_pic.png" alt="default profile picture icon">
                <h3><?=$friend_username?></h3>
                <?php if (in_array($f_id, $already_following_ids)): ?>
                    <form action="?command=unfollowFriend" method="post">
                        <input type="hidden" name="friend_id" value="<?=$f_id?>">
                        <input type="hidden" name="page" value="friendProfile">
                        <button style="background: transparent; display: inline; color: blue; margin-left: 10px; border-radius: 10px;" id="unfollow" type="submit">following</button>
                    </form>
                <?php else: ?>
                    <form action="?command=followFriend" method="post">
                        <input type="hidden" name="friend_id" value="<?=$f_id?>">
                        <input type="hidden" name="page" value="friendProfile">
                        <button style="margin-left: 10px; border-radius: 10px;" id="follow" type="submit">follow</button>
                    </form>
                <?php endif; ?>
            </div>
            <div>
                <div class="stats">
                    <h3><?=$total_followers?> followers</h3>
                    <h3><?=$total_following?> following</h3>
                    <h3><?=$total_read?> books read</h3>
                </div>
            </div>
        </section>
        <section class="col-12">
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
                                        <?php endif; ?>
                                        <h4><?= htmlspecialchars($book['title']) ?></h4>
                                        <p>By <?= htmlspecialchars($book['author']) ?></p>
                                    </div>
                                </th>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tr>
                </table>
            </section>
            <section class="col-7">
                <div style="display: flex;">
                    <h3><a style="text-decoration: none; color: black;" href=<?=("".join(["?command=friendProfile&q=", $friend_username]))?>>Recent Reads</a></h3>
                    <h3 style="padding-left: 10px; padding-right: 10px;"> || </h3>
                    <h3 style="float: left;">Collections</h3>
                </div>
                <hr>
                <table class="collect-table">
                <tr class="collections">
                    <?php if (!empty($collection_covers)): ?>
                        <?php foreach ($collection_covers as $c): ?>
                            <td class="entry" data-collection-id="<?= $c['id'] ?>"><figure>
                                 <?php if (!empty($c['cover'])): ?>
                                    <img src="<?= htmlspecialchars($c['cover']) ?>" alt="Book cover">
                                <?php endif; ?>
                                <figcaption>
                                    <h4><?= htmlspecialchars($c['title']) ?></h4>
                                    <form action="?command=likeCollection" method="post">
                                        <div class="like">
                                            <input type="hidden" name="c_id" value="<?= $c['id'] ?>">
                                            <input type="hidden" name="returnCommand" value="<?=("".join(["?command=showFriendCollections&q=", $friend_username]))?>">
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
                    <?php endif; ?>
                </tr>
            </table>
            </section>
        </section>
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>    
    </body>
</html>