<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="Simone Steverson - vzg5rc">
        <meta name="title" content="Sprint 3 - Bookshelf Index">
        <title>BookShelf - page</title>
        <link rel="stylesheet" href="styles/main.css">
        <!--
        Link to working version: https://cs4640.cs.virginia.edu/vzg5rc/BookShelf/home.html
        -->
    </head>
    <body>
        <?php
            // DEBUGGING ONLY! Show all errors.
            error_reporting(E_ALL);
            ini_set("display_errors", 1);

            spl_autoload_register(function ($classname) {
                include "$classname.php";
            });

            // Instantiate the front controller
            $bookshelf = new BookShelfController($_GET);

            // Run the controller
            $bookshelf->run();
        ?>
    </body>
</html>