<!-- Sources used: https://api.jquery.com/data/ -->
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc, created page and added all functionality">
        <meta name="title" content="Bookshelf Edit Profile List Page">
        <title>BookShelf - Edit Profile</title>
        <link rel="stylesheet" href="styles/main.css">
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <style>
            .delete-button {
                margin: 10px auto;
                font-weight: bold;
                background-color: red;
                border-radius: 5px;
                padding: 5px 15px;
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
                <h2>Edit Profile</h2>

                <p style="font-size: smaller; color: red;"><?=$message?></p>
                <div id="error"></div>
                <form action="?command=editProfile" method="post" enctype="multipart/form-data">
                    <div class="container">
                        <div class="input-row">
                            <label for="pfp" style="padding-left: 10px;">Upload a Profile Picture</label>
                            <input id="pfp" name="pfp" type="file">
                        </div>

                        <div class="input-row">
                            <label for="usr">Set Username: </label>
                            <input type="text" id="usr" placeholder="Enter new username" name="usr"><br>
                        </div>

                        <div class="input-row">   
                             <p>Set Favorite Book:<p>
                            <p style="font-size: smaller;">Click a book from <i>Recent Reads</i> to favorite it, or click a book from <i>Currently Selected</i> to remove it</p>

                            <p>Currently Selected:</p>
                            <table id="selected-results" class="recent-reads-table">
                                <tr>
                                    <?php if (!empty($favorited)): ?>
                                        <?php foreach ($favorited as $book): ?>                        
                                            <th scope="col" class="readBooks" data-book-id="<?= $book['id'] ?>">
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
                                        <p>Select your favorite four reads!</p>
                                    <?php endif; ?>
                                </tr>
                            </table>
                            <hr>
                            <p>Recent Reads: </p>  
                            <table id="recent-reads" class="recent-reads-table">
                                <tr>
                                    <?php if (!empty($recent_reads)): ?>
                                        <?php foreach ($recent_reads as $book): ?>
                                            <th scope="col" class="readBooks" data-book-id="<?= $book['id'] ?>">               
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
                                        <p>Add books to your recent reads from the profile page, then select your favorite four here!</p>
                                    <?php endif; ?>
                                </tr>
                            </table>
                        </div>

                        <input type="hidden" name="selectedBooks" id="send-select" value="">
                        <script>
                            hiddenSendSelect = document.getElementById('send-select');
                            selectId = [];

                            $(document).ready(function() { 
                                $("#selected-results th.readBooks").each(function(index, element) {
                                    selectId.push($(this).data("book-id"));
                                    hiddenSendSelect.value = JSON.stringify(selectId);
                                });
                                $("#recent-reads").on("click", "th.readBooks", function() {
                                     if($("#selected-results th").length < 4)
                                    {
                                        $item = $(this).remove();
                                        $("#selected-results tr").append($item);
                                        selectId.push($(this).data("book-id"));
                                        hiddenSendSelect.value = JSON.stringify(selectId);
                                    }
                                    else
                                    {
                                        document.getElementById("error").innerHTML = "<p style='font-size: smaller; color: red;'>You have already selected four books to favorite</p>";
                                    }
                                });
                                $("#selected-results").on("click", "th.readBooks", function() {
                                    $item = $(this).remove();
                                    $("#recent-reads tr").append($item);
                                    const index = selectId.findIndex(id => id == $(this).data("book-id"));
                                    selectId.splice(index, 1);
                                    hiddenSendSelect.value = JSON.stringify(selectId);                                    
                                });
                            });
                        </script>
                        <button class="button-login" type="submit"><b>Update</b></button>
                    </div>
                </form>
                <form action="?command=deleteAccount" method="post">
                    <button class="delete-button" type="submit">Delete Account</button>
                </form>
            </section>
        </div>
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>
    </body>
</html>