<!DOCTYPE html>
<!--
Authors: Cathy Joseph (added script to show user the appropriate error message for login form input)
-->
<!--
Sources used: https://www.w3schools.com/html/html_forms.asp, https://developer.mozilla.org/en-US/docs/Web/HTML/Reference/Elements/input/password, https://www.w3schools.com/css/css_form.asp, https://www.w3schools.com/howto/howto_css_login_form.asp, Gemini 2.5 Flash to debug and test login validation
-->
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Cathy Joseph - hjj2rw, Simone Steverson - vzg5rc (added button functionality and error message location/display)">
        <meta name="title" content="Sprint 3 - Bookshelf Login Page">
        <title>BookShelf - Login</title>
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
                <h2><strong><a href="?command=login">login</a></strong></h2>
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
                <h2>Login</h2>
                <?php $errors = $errors ?? []; ?>

                <p style="font-size: smaller;"><?=$message?></p>

                <?php if(!empty($errors) && !isset($errors['username']) && !isset($errors['password'])): ?>
                    <p style="font-size: smaller; color: red;">Login failed. Please check your credentials.</p>
                <?php endif; ?>

                <form action="" method="post">
                    <div class="container">
                        <div class="input-row">
                            <label for="usr">Username:</label>
                            <input type="text" id="usr" placeholder="Enter your Username" name="usr" required><br>

                            <?php if(isset($errors['username'])): ?>
                                <p style="font-size: smaller; color: red;"><?=htmlspecialchars($errors['username'])?></p>
                            <?php endif; ?>
                            
                        </div>

                        <div class="input-row">
                            <label for="psw">Password: </label>
                            <input type="password" id="psw" placeholder="Enter your Password"  name="psw" minlength="8" required><br>
                            <p style="font-size: smaller;">Password must be at least 8 characters</p>

                            <?php if(isset($errors['password'])): ?>
                                <p style="font-size: smaller; color: red;"><?=htmlspecialchars($errors['password'])?></p>
                            <?php endif; ?>
                        </div>
                        
                        <label>
                            <input type="checkbox" checked="checked" name="remember"> Remember me
                        </label><br>

                        <button class="button-login" name="command" value="login" type="submit"><b>Sign In</b></button>
                    </div>
                
                    <p class="create_acct">New here?  <button class="button-login" name="command" value="createUser" style="background: transparent; display: inline; color: blue;" type="submit">Create an account</button></p>
                </form>
            </section>
        </div>
        <div id="search-results"></div>
        <script src="assets/js/search.js"></script>  
    </body>
</html>