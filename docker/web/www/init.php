<?php
    //Author: Simone Steverson - vzg5rc, wrote db connection, designed db, wrote code to create and execute queries to create tables
    // Charvi Konduru - wmd5vb, added implementation to add and delete books from database for users based on their collections ??

    // DEBUGGING ONLY! Show all errors.
    error_reporting(E_ALL);
    ini_set("display_errors", 1);

    //connect to the db
    include("db_connect.php");

    try {
        $db = pg_connect($connection_str);
    }
    catch(PDOException $e) {
        die("Database connection failed");
    }

    var_dump(is_writable('pfp_uploads'));
    chmod('pfp_uploads', 0755);
    // //users table with account information (uername, password, account creation timestamp) - referenced by collections, read_lists, reviews, user_profiles, users_following, users_followers, following_list, followers_list
    // $query = "CREATE TABLE bookshelf_users (id SERIAL PRIMARY KEY, email VARCHAR(30) UNIQUE NOT NULL, username VARCHAR(30) UNIQUE, passwd VARCHAR(60) NOT NULL, profile_pics CHARACTER varying(300), account_created TIMESTAMP NOT NULL DEFAULT NOW());";
    // $result = pg_query($db, $query);

    // //books table with basic book information - referenced by collection_books, read_list_books, reviews, user_profiles
    // $query = "CREATE TABLE bookshelf_books (id SERIAL PRIMARY KEY, title VARCHAR(100) NOT NULL, author VARCHAR(100) NOT NULL, description TEXT, cover CHARACTER varying(300), average_rating NUMERIC(3,2) CHECK (average_rating BETWEEN 0.00 AND 5.00) NOT NULL DEFAULT 0.00);";
    // $result = pg_query($db, $query);
    
    // //public book collections - references users and likes, referenced by collection_books
    // $query = "CREATE TABLE bookshelf_collections (id SERIAL PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES bookshelf_users (id) ON DELETE CASCADE, title VARCHAR(75) NOT NULL, UNIQUE(user_id, title));";
    // $result = pg_query($db, $query);

    // //books associated with collections - references collections and books
    // $query = "CREATE TABLE bookshelf_collection_books (collection_id INTEGER NOT NULL REFERENCES bookshelf_collections (id) ON DELETE CASCADE, book_id INTEGER NOT NULL REFERENCES bookshelf_books (id) ON DELETE CASCADE, PRIMARY KEY (collection_id, book_id));";
    // $result = pg_query($db, $query);

    // //private read lists - references users, referenced by read_list_books
    // $query = "CREATE TABLE bookshelf_read_lists (id SERIAL PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES bookshelf_users (id) ON DELETE CASCADE, title VARCHAR(75) NOT NULL, UNIQUE(user_id, title));";
    // $result = pg_query($db, $query);

    // //books associated with read lists - references read_lists and books
    // $query = "CREATE TABLE bookshelf_read_list_books (list_id INTEGER NOT NULL REFERENCES bookshelf_read_lists (id) ON DELETE CASCADE, book_id INTEGER NOT NULL REFERENCES bookshelf_books (id) ON DELETE CASCADE, PRIMARY KEY (list_id, book_id));";
    // $result = pg_query($db, $query);

    // //book reviews - references users and books
    // $query = "CREATE TABLE bookshelf_reviews (id SERIAL PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES bookshelf_users (id) ON DELETE CASCADE, book_id INTEGER NOT NULL REFERENCES bookshelf_books (id) ON DELETE CASCADE, review_title TEXT NOT NULL, stars INTEGER CHECK (stars BETWEEN 1 AND 5) NOT NULL DEFAULT 1, comment TEXT, when_posted TIMESTAMP NOT NULL DEFAULT NOW(), UNIQUE (user_id, book_id));";
    // $result = pg_query($db, $query);

    // //user profile showing books read and favorite books - references users and books
    // $query = "CREATE TABLE bookshelf_user_profile (user_id INTEGER NOT NULL REFERENCES bookshelf_users (id) ON DELETE CASCADE, book_id INTEGER NOT NULL REFERENCES bookshelf_books (id) ON DELETE CASCADE, when_read TIMESTAMP NOT NULL DEFAULT NOW(), favorited BOOLEAN NOT NULL DEFAULT FALSE, PRIMARY KEY (user_id, book_id));";
    // $result = pg_query($db, $query);

    // //table with the id of a users following list - references users, referenced by following_list
    // $query = "CREATE TABLE bookshelf_users_following (id SERIAL PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES bookshelf_users (id) ON DELETE CASCADE);";
    // $result = pg_query($db, $query);

    // //table containing all the users on a following list - references users_following and users
    // $query = "CREATE TABLE bookshelf_following_list (following_id INTEGER NOT NULL REFERENCES bookshelf_users_following (id) ON DELETE CASCADE, user_id INTEGER NOT NULL REFERENCES bookshelf_users (id) ON DELETE CASCADE, PRIMARY KEY (following_id, user_id));";
    // $result = pg_query($db, $query);

    // //table with the id of a users followers list - references users, referenced by followers_list
    // $query = "CREATE TABLE bookshelf_users_followers (id SERIAL PRIMARY KEY, user_id INTEGER NOT NULL REFERENCES bookshelf_users (id) ON DELETE CASCADE);";
    // $result = pg_query($db, $query);

    // //table containing all the users on a followers list - references users_followers and users
    // $query = "CREATE TABLE bookshelf_followers_list (followers_id INTEGER NOT NULL REFERENCES bookshelf_users_followers (id) ON DELETE CASCADE, user_id INTEGER NOT NULL REFERENCES bookshelf_users (id) ON DELETE CASCADE, PRIMARY KEY (followers_id, user_id));";
    // $result = pg_query($db, $query);

    // //table with the id of a collections likes list - references collections, referenced by likes_list
    // $query = "CREATE TABLE bookshelf_likes (id SERIAL PRIMARY KEY, collection_id INTEGER NOT NULL REFERENCES bookshelf_collections (id) ON DELETE CASCADE);";
    // $result = pg_query($db, $query);

    // //table containing all the users that liked a collection - references likes and users
    // $query = "CREATE TABLE bookshelf_likes_list (likes_id INTEGER NOT NULL REFERENCES bookshelf_likes (id) ON DELETE CASCADE, user_id INTEGER NOT NULL REFERENCES bookshelf_users (id) ON DELETE CASCADE, PRIMARY KEY (likes_id, user_id));";
    // $result = pg_query($db, $query);

    echo "Successful Initialization";