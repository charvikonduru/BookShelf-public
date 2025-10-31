<?php
    //Author: Simone Steverson - vzg5rc, wrote db connection, designed db, wrote code to create and execute queries to create tables
    // Charvi Konduru - wmd5vb, added implementation to add and delete books from database for users based on their collections

    // DEBUGGING ONLY! Show all errors.
    // error_reporting(E_ALL);
    // ini_set("display_errors", 1);

    //connect to the db
    $db = pg_connect("host=pgsql.cs.virginia.edu port=5432 dbname=COMPUTING_id user=COMPUTING_ID password=PGPASSWORD");

    //will add followers and following table once other user profile views become available

    //users table with account information (uername, password, account creation timestamp) - referenced by collections, read_lists, reviews, user_profiles
    $query = "CREATE TABLE users (id SERIAL PRIMARY KEY, username VARCHAR(30) UNIQUE NOT NULL, passwd VARCHAR(60) NOT NULL, account_created TIMESTAMP NOT NULL DEFAULT NOW());";
    $result = pg_query($db, $query);

    //books table with basic book information - referenced by collection_books, read_list_books, reviews, user_profiles
    $query = "CREATE TABLE books (id SERIAL PRIMARY KEY, title VARCHAR(100) NOT NULL, author VARCHAR(100) NOT NULL, description TEXT, genre VARCHAR(75), average_rating NUMERIC(3,2) CHECK (average_rating BETWEEN 0.00 AND 5.00) NOT NULL DEFAULT 0.00);";
    $result = pg_query($db, $query);

    //public book collections - references users, referenced by collection_books
    $query = "CREATE TABLE collections (id SERIAL PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE, title VARCHAR(75) NOT NULL, likes INTEGER NOT NULL DEFAULT 0, UNIQUE(user_id, title));";
    $result = pg_query($db, $query);

    //books associated with collections - references collections and books
    $query = "CREATE TABLE collection_books (collection_id INTEGER NOT NULL REFERENCES collections (id) ON DELETE CASCADE, book_id INTEGER NOT NULL REFERENCES books (id) ON DELETE CASCADE, PRIMARY KEY (collection_id, book_id));";
    $result = pg_query($db, $query);

    //private read lists - references users, referenced by read_list_books
    $query = "CREATE TABLE read_lists (id SERIAL PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE, title VARCHAR(75) NOT NULL, UNIQUE(user_id, title));";
    $result = pg_query($db, $query);

    //books associated with read lists - references read_lists and books
    $query = "CREATE TABLE read_list_books (list_id INTEGER NOT NULL REFERENCES read_lists (id) ON DELETE CASCADE, book_id INTEGER NOT NULL REFERENCES books (id) ON DELETE CASCADE, PRIMARY KEY (list_id, book_id));";
    $result = pg_query($db, $query);

    //book reviews - references users and books
    $query = "CREATE TABLE reviews (id SERIAL PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE, book_id INTEGER NOT NULL REFERENCES books (id) ON DELETE CASCADE, stars INTEGER CHECK (stars BETWEEN 1 AND 5) NOT NULL DEFAULT 1, comment TEXT, UNIQUE (user_id, book_id));";
    $result = pg_query($db, $query);

    //user profile showing books read and favorite books - references users and books
    $query = "CREATE TABLE user_profile (user_id INTEGER NOT NULL REFERENCES users (id) ON DELETE CASCADE, book_id INTEGER NOT NULL REFERENCES books (id) ON DELETE CASCADE, when_read TIMESTAMP NOT NULL DEFAULT NOW(), favorited BOOLEAN NOT NULL DEFAULT FALSE, PRIMARY KEY (user_id, book_id));";
    $result = pg_query($db, $query);

    echo "Successful Initialization";