<?php
    //Author: Simone Steverson - vzg5rc, wrote db connection, wrote code to create and execute queries to drop tables if they exist
    // DEBUGGING ONLY! Show all errors.
    // error_reporting(E_ALL);
    // ini_set("display_errors", 1);

    //connect to the db
    include("db_connect.php");

    try {
        $db = pg_connect($connection_str);
    }
    catch(PDOException $e) {
        die("Database connection failed");
    }

    //drops the tables if they already exist
    $query = "DROP TABLE IF EXISTS bookshelf_followers_list; DROP TABLE IF EXISTS bookshelf_users_followers; DROP TABLE IF EXISTS bookshelf_following_list; DROP TABLE IF EXISTS bookshelf_users_following; DROP TABLE IF EXISTS bookshelf_user_profile; DROP TABLE IF EXISTS bookshelf_reviews; DROP TABLE IF EXISTS bookshelf_read_list_books; DROP TABLE IF EXISTS bookshelf_read_lists; DROP TABLE IF EXISTS bookshelf_collection_books; DROP TABLE IF EXISTS bookshelf_collections; DROP TABLE IF EXISTS bookshelf_books; DROP TABLE IF EXISTS bookshelf_users;";
    $result = pg_query($db, $query);

    echo "Tables Successfully Dropped";