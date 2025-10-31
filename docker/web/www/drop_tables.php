<?php
    //Author: Simone Steverson - vzg5rc, wrote db connection, wrote code to create and execute queries to drop tables if they exist
    // DEBUGGING ONLY! Show all errors.
    // error_reporting(E_ALL);
    // ini_set("display_errors", 1);

    //connect to the db
    $db = pg_connect("host=db dbname=bookshelf_main user=root password=password1!");

    //drops the tables if they already exist
    $query = "DROP TABLE IF EXISTS user_profile; DROP TABLE IF EXISTS reviews; DROP TABLE IF EXISTS read_list_books; DROP TABLE IF EXISTS read_lists; DROP TABLE IF EXISTS collection_books; DROP TABLE IF EXISTS collections; DROP TABLE IF EXISTS books; DROP TABLE IF EXISTS users;";
    $result = pg_query($db, $query);

    echo "Tables Successfully Dropped";