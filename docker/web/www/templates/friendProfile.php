<!DOCTYPE html>
<!-- 
Sources used: https://www.searchenginejournal.com/link-title-attribute/335415/
-->
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc, created page and added all functionality">
        <meta name="title" content="Bookshelf Other Profile Page">
        <title>BookShelf - profile</title>
        <link rel="stylesheet" href="styles/main.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <style>
            .remove {
                background: transparent;
            }    
            #toggle {
                float: left;
            }
            .reviews {
                flex: 250px;
                border: 1px solid;
                border-radius: 5px;
            }
            .reviews .star {
                width: 30px; 
                height: auto;
            }
            @media (max-width: 1000px) {
                .reviews .star {
                    width: 15px; 
                    height: auto;
                }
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
                <?php if ($pfp == "default"): ?>
                    <img src="default_profile_pic.png" alt="default profile picture icon">
                <?php else: ?>
                    <img style="width: 100px; height: 100px; border-radius: 50%;" src=<?=$pfp?> alt="user uploaded profile picture">
                <?php endif; ?>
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
                    <h3 data-name=<?=$friend_username?> class="followers"><?=$total_followers?> followers</h3>
                    <h3 data-name=<?=$friend_username?> class="following"><?=$total_following?> following</h3>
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
                                        <?php else: ?>
                                            <img src="default_book_cover.jpg" alt="image not available book cover">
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
                <?php if($type == "Reviews"): ?>
                    <div style="display: flex;">
                        <h3><a style="text-decoration: none; color: black;" title="Friend's Recent Reads" href=<?=("".join(["?command=friendProfile&q=", $friend_username]))?>>Recent Reads</a></h3>
                        <h3 style="padding-left: 10px; padding-right: 10px;"> || </h3>
                        <h3 style="float: left;"><a style="float: left; text-decoration: none; color: black;" title="Friend's Collections" href=<?=("".join(["?command=showFriendCollections&q=", $friend_username]))?>>Collections</a></h3>
                        <h3 style="padding-left: 10px; padding-right: 10px;"> || </h3>
                        <h3 style="float: left;"><u>Reviews</u></h3>
                    </div>
                    <hr>
                    <table class="collect-table" id="collect-table">
                        <th scope="col">
                            <?php if (!empty($reviews)): ?>
                                <?php foreach ($reviews as $r): ?>
                                    <div class="reviews">
                                        <?php if (!empty($r['cover'])): ?>
                                            <img src="<?= htmlspecialchars($r['cover']) ?>" alt="Book cover">
                                        <?php else: ?>
                                            <img src="default_book_cover.jpg" alt="image not available book cover">
                                        <?php endif; ?>
                                        <h4><?= htmlspecialchars($r['title']) ?></h4>
                                        <p>By <?= htmlspecialchars($r['author']) ?></p>
                                        <h4><?= htmlspecialchars($r['review_title']) ?></h4>
                                        <?php for($total_stars = 1; $total_stars <= 5; $total_stars++): ?>
                                            <?php if($total_stars <= $r['stars'] ): ?>
                                                <img class="star" src="selected-single-star.png" alt="selected star">
                                            <?php else: ?>
                                                <img class="star" src="unselected-single-star.png" alt="unselected star">
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                        <p><?= htmlspecialchars($r['comment']) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </th>
                    </table>
                <?php elseif ($type == "Collection"): ?>
                    <div style="display: flex;">
                        <h3><a style="text-decoration: none; color: black;" title="Friend's Recent Reads" href=<?=("".join(["?command=friendProfile&q=", $friend_username]))?>>Recent Reads</a></h3>
                        <h3 style="padding-left: 10px; padding-right: 10px;"> || </h3>
                        <h3 style="float: left;"><u>Collections</u></h3>
                        <h3 style="padding-left: 10px; padding-right: 10px;"> || </h3>
                        <h3><a style="text-decoration: none; color: black;" title="Friend's Reviews" href=<?=("".join(["?command=showFriendReviews&q=", $friend_username]))?>>Reviews</a></h3>
                    </div>
                    <hr>
                    <table class="collect-table" id="collect-table">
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
                <?php else: ?>
                    <div style="display: flex;">
                        <h3><u>Recent Reads</u></h3>
                        <h3 style="padding-left: 10px; padding-right: 10px;"> || </h3>
                        <h3 style="float: left;"><a style="float: left; text-decoration: none; color: black;" title="Friend's Collections" href=<?=("".join(["?command=showFriendCollections&q=", $friend_username]))?>>Collections</a></h3>
                        <h3 style="padding-left: 10px; padding-right: 10px;"> || </h3>
                        <h3><a style="text-decoration: none; color: black;" title="Friend's Reviews" href=<?=("".join(["?command=showFriendReviews&q=", $friend_username]))?>>Reviews</a></h3>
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
                                        </div>
                                    </th>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tr>
                    </table>
                <?php endif; ?>
            </section>
        </section>
        <div id="search-results"></div>
        <script>
            $(document).ready(function() { 
                $(".stats").on("click", ".following", function() {
                    const name = $(this).data('name');
                    //for server
                    window.location.href = window.location.origin + "/vzg5rc/BookShelf/index.php?command=showFriendFollowing&q=" + name;
                    //for local
                    // window.location.href = window.location.origin + "/index.php?command=showFriendFollowing&q=" + name;
                    return;
                });
                $(".stats").on("click", ".followers", function() {
                    const name = $(this).data('name');
                    //for server
                    window.location.href = window.location.origin + "/vzg5rc/BookShelf/index.php?command=showFriendFollowers&q=" + name;
                    //for local
                    // window.location.href = window.location.origin + "/index.php?command=showFriendFollowers&q=" + name;
                    return;
                });
                $("#collect-table tr.collections").on("click", "td.entry", function() {
                    const id = $(this).data('collection-id');
                    //for server
                    window.location.href = window.location.origin + "/vzg5rc/BookShelf/index.php?command=showFriendCollectionBooks&q=" + id;
                    //for local
                    // window.location.href = window.location.origin + "/index.php?command=showFriendCollectionBooks&q=" + id;
                    return;
                });
            });
        </script>
        <script src="assets/js/search.js"></script>    
    </body>
</html>