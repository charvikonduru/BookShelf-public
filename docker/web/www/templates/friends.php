<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc, created page and added all functionality">
        <meta name="title" content="Bookshelf Find Friends Page">
        <title>BookShelf - find friends</title>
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
        <div class="login-box" style="width: 80%;">
            <section class="login-form">
                <h2>Search to Find Friends!</h2> 
                <div class="container">                
                    <div class="input-row" style="display: flex; justify-content: center; align-items: center;">  
                        <form action="?command=findFriends" method="post" style="display: flex; align-items: center; justify-content: center; width: 80%;">      
                            <input type="text" name="friend_name" placeholder="Search for a username" required>
                            <button style="background-color: transparent; border: none; cursor: pointer;" type="submit"><img style="width: 25px; height: auto;" src="search_icon.png" alt="magnifying glass search icon"></button>
                        </form>
                    </div>
                    <?php if (!empty($profiles)): ?>
                        <h3>Profiles Found:</h3>
                        <?php foreach ($profiles as $profile_found): ?> 
                            <?php $pfp = $profile_found['pfp']; $p= $profile_found['profile']; ?>           
                            <div style="display: flex; align-items: center;">
                                <?php if ($pfp == "default"): ?>
                                    <img style="width: 50px; height: 50px;" src="default_profile_pic.png" alt="default profile picture icon">
                                <?php else: ?>
                                    <img style="width: 50px; height: 50px; border-radius: 50%;" src=<?=$pfp?> alt="user uploaded profile picture">
                                <?php endif; ?>
                                <p><a style="text-decoration: none; color: black; padding-left: 10px;" href=<?=("".join(["?command=friendProfile&q=", $p['username']]))?>><?= htmlspecialchars($p['username']) ?></a></p>
                                <?php if (in_array($p['id'], $already_following_ids) && $user_id != $p['id']): ?>
                                    <form action="?command=unfollowFriend" method="post">
                                        <input type="hidden" name="friend_id" value="<?=$p['id']?>">
                                        <input type="hidden" name="page" value="findFriend">
                                        <button style="background: transparent; display: inline; color: blue; margin-left: 10px; border-radius: 10px;" id="unfollow" type="submit">following</button>
                                    </form>
                                <?php elseif ($user_id != $p['id']): ?>
                                    <form action="?command=followFriend" method="post">
                                        <input type="hidden" name="friend_id" value="<?=$p['id']?>">
                                        <input type="hidden" name="page" value="findFriend">
                                        <button style="margin-left: 10px; border-radius: 10px;" id="follow" type="submit">follow</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p>No profiles found</p>
                    <?php endif; ?>
                </div>
            </section>
        </div>
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>    
    </body>
</html>