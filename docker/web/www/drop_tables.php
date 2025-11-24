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
    $query = "DROP TABLE IF EXISTS bookshelf_likes_list;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_likes;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_followers_list;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_users_followers;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_following_list;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_users_following;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_user_profile;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_reviews;";
    $result = pg_query($db, $query);
    
    $query = "DROP TABLE IF EXISTS bookshelf_read_list_books;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_read_lists;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_collection_books;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_collections;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_books;";
    $result = pg_query($db, $query);

    $query = "DROP TABLE IF EXISTS bookshelf_users;";
    $result = pg_query($db, $query);

    echo "Tables Successfully Dropped";