<?php
// Sources: https://stackoverflow.com/questions/50330109/simple-regex-pattern-for-email, https://stackoverflow.com/questions/16846531/how-to-read-fetchpdofetch-assoc, https://www.darklaunch.com/php-file-upload-error-codes-upload-err-ok.html, https://html.form.guide/php-form/html5-input-type-file/, https://techlister.com/php/check-if-the-uploaded-file-is-an-image-in-php/, https://stackoverflow.com/questions/37523456/display-image-with-base64-string-from-postgresql, https://stackoverflow.com/questions/48940583/how-to-convert-the-postgresql-bytea-value-into-data-url-value-using-php, https://www.base64-image.de/tutorial, https://zetcode.com/db/postgresqlphp/images/
//Authors: Cathy Joseph - hjj2rw, Simone Steverson - vzg5rc, Charvi Konduru - wmd5vb
//Cathy Joseph: Added to login() and create_user() for validation of username and password, created helper function validateLoginFields() to ensure fields exist and use preg_match() to verify correct format of username and password with regex, debugging, implemented getting Others' Collections in showCollections()
//Simone Steverson: created construct() method, worked on run() method, created login() method (excluding email and password verification), re-added username option (separate from email), worked on showLogin(), created showHome,() worked on showCollections(), created showProfile(), created showReadLists(), created showReviews(), created showResults(), implemented addBook(), worked on createUser(), implemented addCollection(), implemented addList(), implemented addReview(), implemented editProfile(), implemented getTotalBooksRead(), implemented getTotalCollections(), implemented getTotalLists(), added to searchBooks(), fixed errors fetching and presenting results from book search, implemented removeRead(), implemented deleteData(), implemented showCollectionBooks(), implemented getTotalFollowers(), implemented getTotalFollowing(), implementied findFriends(), implemented followFriend(), implemented unfollowFriend(), implemented showFriendProfile(), implemented showFriendList(), implemented recentActivity(), implemented getLikes(), implemented likeCollection(), implemented getTotalLikes(), updated "get popular books" and "explore other's collections" queries to reflect db change and liking functionality, implemented showFriendFriends(), added profile picture functionality, implemented deleteAccount(), debugging and troubleshooting
//Charvi Konduru: Added open library API search functionality, implemented searchbooks(), worked on addCurrentlyReading and removeCurrentlyReading(), debugging

// error_reporting(E_ALL);
// ini_set("display_errors", 1);

class BookShelfController {
    
    private $user, $db;
    // email must be in the correct format
    // allow multi-character domain parts and modern TLD lengths
    private $email_regex = '/^[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}$/';
    private $psw_regex = '/^.{8,}$/';    // password must be at least 8 characters

    /**
     * Constructor
     */
    public function __construct($input) {
        // Start the session
        session_start();
        include("db_connect.php");

        $this->input = $input;

        try {
            $this->db = pg_connect($connection_str);
        }
        catch(PDOException $e) {
            die("Database connection failed");
        }
    }

    /**
     * Run the server
     * 
     * Given the input (usually $_GET), then it will determine
     * which command to execute based on the given "command"
     * parameter. Default is the welcome page.
     */
    public function run() {
        // Determine command
        $command = $_POST["command"] ?? $_GET["command"] ?? "login";

        // Handle AJAX searchBooks separately
        if ($command === "searchBooks") {
            $this->searchBooks();
            return; // exit immediately — no templates or redirects
        }

        // Allow public commands (login, createUser) when not authenticated
        $public_commands = ["login", "createUser"];
        if (!isset($_SESSION["user_id"]) && !in_array($command, $public_commands)) {
            if(isset($_POST["command"]) && $_POST["command"] == "createUser")
            {
                $this->createUser();
                return;
            }
            // If the requested command is not public, show login page
            $this->login();
            return; // login handles template or redirect
        }

        // Switch on command
        switch($command) {
            case "login":
                if(!empty($_SESSION["user_id"]))
                {
                    $this->showHome();
                    break;
                }
                $this->login();
                break;
            case "createUser":
                $this->createUser();
                break;
            case "setName":
                $this->setUsername();
                break;
            case "logout":
                $this->logout();
                break;
            case "home":
                $this->showHome();
                break;
            case "collection":
                $this->showCollections();
                break;
            case "showCollectionBooks":
                $this->showCollectionBooks();
                break;
            case "addCollection":
                $this->addCollection();
                break;
            case "profile":
                $this->showProfile();
                break;
            case "editProfile":
                $this->editProfile();
                break;
            case "read-list":
                $this->showReadLists();
                break;
            case "showListBooks":
                $this->showCollectionBooks("Read-List");
                break;
            case "addList":
                $this->addList();
                break;
            case "review":
                $this->showReviews();
                break; 
            case "addReview":
                $this->addReview();
                break; 
            case "searchInfo":
                $this->showResults();
                break;
            case "addBook":
                $this->addBook();
                break;
            case "addToCurrentlyReading":
                $this->addToCurrentlyReading();
                break;
            case "removeFromCurrentlyReading":
                $this->removeFromCurrentlyReading();
                break;
            case "removeRead":
                $this->removeRead();
                break;
            case "deleteData":
                $this->deleteData();
                break;
            case "findFriends":
                $this->findFriends();
                break;
            case "followFriend":
                $this->followFriend();
                break;
            case "unfollowFriend":
                $this->unfollowFriend();
                break;
            case "friendProfile":
                $this->showFriendProfile("Recent Reads");
                break;
            case "showFriendList":
                $this->showFriendList();
                break;
            case "showFriendFollowing":
                $this->showFriendFriend("Following");
                break;
            case "showFriendFollowers":
                $this->showFriendFriend("Followers");
                break;
            case "showFriendReviews":
                $this->showFriendProfile("Reviews");
                break;
            case "showFriendCollections":
                $this->showFriendProfile("Collection");
                break;
            case "showFriendCollectionBooks":
                $this->showCollectionBooks();
                break;
            case "likeCollection":
                $this->likeCollection();
                break;
            case "deleteAccount":
                $this->deleteAccount();
                break;
            default:
                $this->showHome();
                break;
        } 
    }

    /**
     * Login function. 
     */
    public function login() {
        //verify email and password exist
        if (isset($_POST["usr"]) && isset($_POST["psw"])) {
            $email = $_POST["usr"] ?? "";
            $password = $_POST["psw"] ?? "";

            $email = strtolower($email);
            // validate login data
            $validation_results = $this->validateLoginFields($email, $password);

            // show login validation to user
            if(!empty($validation_results)) {
                $this->showLogin($validation_results);
                return;
            }

            $query = "SELECT * FROM bookshelf_users WHERE email = $1;";
            $result = pg_query_params($this->db, $query, [$email]);
            $this->user = pg_fetch_assoc($result);

            if(!$this->user) {
                $this->showLogin(['email' => "Account does not exist. Click the button below to create an account"]);
                return;
            }
            else if(!password_verify($_POST["psw"], $this->user["passwd"]))
            {
                $this->showLogin(['password' => "Incorrect Password"]);
                return;
            }
            $_SESSION["email"] = $this->user["email"];
            $_SESSION["user_id"] = $this->user["id"];
            //need to figure out cookies still

            //redirect to home page with a header
            header("Location: ?command=home");
            return;
        }

        $this->showLogin([]);
    }

    // returns error messages when validating login input
    private function validateLoginFields(string $email, string $password) {
        $error_messages = [];
        // 1) verify username exists
        if(empty($email)) {
            $error_messages['email'] = "Email address required to login.";
        }
        // 2) verify password exists
        if(empty($password)) {
            $error_messages['password'] = "Password required to login.";
        }
        // 3) verify email in email format
        if(!empty($email) && !preg_match($this->email_regex, $email)) {
            $error_messages['email'] = "Valid email address required to login.";
        }
        // 4) verify enough charactesr for password
        if(!empty($password) && !preg_match($this->psw_regex, $password)) {
            $error_messages['password'] = "Password must be at least 8 characters.";
        }

        return $error_messages;
    }

    /**
     * Logout function. 
     */
    public function logout() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        // Destroy the session
        session_destroy();

        // Start a new session
        session_start();

        header("Location: ?command=login");
        exit;
    }

    public function showLogin($messages = "") {
        $message = "";
        $errors = [];
        if(is_array($messages)) {
            $errors = $messages;
        }
        else {
            $message = $messages;
        }
        include("templates/login.php");
    }

    public function showHome($message = "") {
        $user_id = $_SESSION['user_id'];
        // query for recommended books (top 3 only)
        $query = "SELECT b.id, b.title, b.author, b.cover
            FROM bookshelf_books b
            WHERE b.id NOT IN (
                SELECT book_id FROM bookshelf_user_profile WHERE user_id = $1
            )
            ORDER BY b.average_rating DESC
            LIMIT 3; ";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $recommended_books = pg_fetch_all($result) ?: [];

        // query for popular books
        $query = "SELECT b.id, b.title, b.author, b.cover
            FROM bookshelf_books b
            JOIN bookshelf_collection_books cb ON cb.book_id = b.id
            JOIN bookshelf_collections c ON cb.collection_id = c.id
            JOIN bookshelf_likes l ON l.collection_id = c.id
            JOIN bookshelf_likes_list ll ON l.id = ll.likes_id
            GROUP BY b.id
            ORDER BY COUNT(ll.user_id) DESC
            LIMIT 3;
        ";
        $result = pg_query_params($this->db, $query, []);
        $popular_books = pg_fetch_all($result) ?: [];
        $recent_activity = $this->recentActivity();
        include("templates/home.php");
    }

    public function showCollections() {
        $user_id = $_SESSION['user_id'];
        $total_collect = $this->getTotalCollections();
        //query for getting all collections belonging to the user
        $query = "SELECT DISTINCT ON (c.id) c.id, c.title, b.cover
                FROM bookshelf_collections c
                JOIN bookshelf_collection_books cb ON c.id = cb.collection_id
                JOIN bookshelf_books b ON cb.book_id = b.id
                WHERE c.user_id = $1
                ORDER BY c.id, b.id; ";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $collection_covers = pg_fetch_all($result) ?: [];
        $likes = [];
        $c_ids = array_column($collection_covers, 'id');

        //getting and storing the likes for each collection
        foreach ($c_ids as $c)
        {
            $user_likes = $this->getLikes($c);
            $liked_ids = array_column($user_likes, 'user_id');
            //storing heart image depending on if the user has liked the collection or not
            if(in_array($user_id, $liked_ids)) {
                $likes[$c] = ["likes" => $this->getTotalLikes($c), "heart" => "full"];
            }
            else {
                $likes[$c] = ["likes" => $this->getTotalLikes($c), "heart" => "empty"];
            }
        }
        
        // Get Currently Reading collection and its books
        $query = "SELECT b.id, b.title, b.author 
                FROM bookshelf_collections c
                JOIN bookshelf_collection_books cb ON c.id = cb.collection_id
                JOIN bookshelf_books b ON cb.book_id = b.id
                WHERE c.user_id = $1 AND c.title = 'Currently Reading'";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $reading_list = pg_fetch_all($result) ?: [];

        // Get Others' Collections (get top 3 liked collections)
        $query = "SELECT DISTINCT ON (c.id) c.id, c.title, b.cover, u.username
                FROM bookshelf_collections c
                JOIN bookshelf_collection_books cb ON c.id = cb.collection_id
                JOIN bookshelf_books b ON cb.book_id = b.id
                JOIN bookshelf_users u ON c.user_id = u.id
                JOIN bookshelf_likes l ON l.collection_id = c.id
                JOIN bookshelf_likes_list ll ON l.id = ll.likes_id
                WHERE c.user_id != $1
                GROUP BY c.id, b.id, u.username
                ORDER BY c.id, COUNT(ll.user_id) DESC, b.id
                LIMIT 3;";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $other_collections = pg_fetch_all($result) ?: [];
        $other_ids = array_column($other_collections, 'id');

        //getting and storing the likes for each collection
        foreach ($other_ids as $o)
        {
            $user_likes = $this->getLikes($o);
            $liked_ids = array_column($user_likes, 'user_id');
            if(!isset($likes[$o]))
            {
                //storing heart image depending on if the user has liked the collection or not
                if(in_array($user_id, $liked_ids)) {
                    $likes[$o] = ["likes" => $this->getTotalLikes($o), "heart" => "full"];
                }
                else {
                    $likes[$o] = ["likes" => $this->getTotalLikes($o), "heart" => "empty"];
                }
            }
        }
        include("templates/collections.php");
    }

    public function showCollectionBooks($type = "Collection") {
        $user_id = $_SESSION['user_id'];
        $c_id = trim($_GET['q'] ?? '');
        if($type == "Read-List")
        {
            $who = "user";
            //query for getting read-lists belonging to a user
            $query = "SELECT r.id, r.title as collection_title, b.id as book_id, b.cover, b.title as book_title, b.author
                FROM bookshelf_read_lists r
                JOIN bookshelf_read_list_books rb ON r.id = rb.list_id
                JOIN bookshelf_books b ON rb.book_id = b.id
                WHERE r.user_id = $1 AND r.id = $2;";
            $result = pg_query_params($this->db, $query, [$user_id, $c_id]);
        }
        else
        {
            //getting the userid of the owner of the selected query
            $query = "SELECT u.id FROM bookshelf_users u JOIN bookshelf_collections c ON u.id = c.user_id WHERE c.id = $1;";
            $result = pg_query_params($this->db, $query, [$c_id]);
            $collection_owner = pg_fetch_assoc($result);
            $owner_id = $collection_owner['id'];
            if($user_id != $owner_id)
            {
                //get the books within another users collection
                $who = "friend";
                $query = "SELECT c.id, c.title as collection_title, b.id as book_id, b.cover, b.title as book_title, b.author
                        FROM bookshelf_collections c
                        JOIN bookshelf_collection_books cb ON c.id = cb.collection_id
                        JOIN bookshelf_books b ON cb.book_id = b.id
                        WHERE c.user_id = $1 AND c.id = $2;";
                $result = pg_query_params($this->db, $query, [$owner_id, $c_id]);
            }
            else
            {
                //get the books within the user's collection
                $who = "user";
                $query = "SELECT c.id, c.title as collection_title, b.id as book_id, b.cover, b.title as book_title, b.author
                        FROM bookshelf_collections c
                        JOIN bookshelf_collection_books cb ON c.id = cb.collection_id
                        JOIN bookshelf_books b ON cb.book_id = b.id
                        WHERE c.user_id = $1 AND c.id = $2;";
                $result = pg_query_params($this->db, $query, [$user_id, $c_id]);
                
            }
        }
        $collection_books = pg_fetch_all($result) ?: [];
        include("templates/collectionBooks.php");
    }

    public function showProfile($message = "") {
        $user_id = $_SESSION["user_id"];
        //ensures a username was correctly set for the user
        if (empty($_SESSION["set_username"])) {
            $query = "SELECT username FROM bookshelf_users WHERE id = $1;";
            $result = pg_query_params($this->db, $query, [$user_id]);
            $found_user = pg_fetch_assoc($result);
            //makes user set a username if it was not correctly made upon account creation
            if(!$found_user || empty($found_user["username"]))
            {
                return $this->setUsername();
            }
            else
            {
                $user = $found_user["username"];
                $_SESSION["set_username"] = $found_user["username"];
            }         
        }
        else {
            $user = $_SESSION["set_username"];
        }
        //getting user statistics for profile
        $total_read = $this->getTotalBooksRead($user_id); 
        $total_followers = $this->getTotalFollowers($user_id);
        $total_following = $this->getTotalFollowing($user_id);
        //query for getting all the books in a user's recent reads
        $query = "SELECT b.id, b.title, b.author, b.cover
                FROM bookshelf_user_profile p
                JOIN bookshelf_books b ON p.book_id = b.id
                WHERE p.user_id = $1;";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $recent_reads = pg_fetch_all($result) ?? [];

        //query for getting the books that a user has favorited
        $query = "SELECT b.id, b.title, b.author, b.cover
                FROM bookshelf_user_profile p
                JOIN bookshelf_books b ON p.book_id = b.id
                WHERE p.user_id = $1 AND favorited = TRUE;";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $favorited = pg_fetch_all($result) ?? [];
        $pfp = $this->getPFP($user_id);
        include("templates/profile.php");
    }

    public function showFriendProfile($type)
    {
        $user_id = $_SESSION['user_id'];
        $friend_username = trim($_GET['q'] ?? '');
        //get the userid of the other user whose profile is being viewed
        $query = "SELECT id FROM bookshelf_users WHERE username = $1;";
        $result = pg_query_params($this->db, $query, [$friend_username]);
        $friend = pg_fetch_assoc($result);
        $f_id = $friend['id'];
        //getting user statistics for profile
        $total_read = $this->getTotalBooksRead($f_id); 
        $total_followers = $this->getTotalFollowers($f_id);
        $total_following = $this->getTotalFollowing($f_id);
        $pfp = $this->getPFP($f_id);
        //query for getting the books that a user has favorited
        $query = "SELECT b.id, b.title, b.author, b.cover
                FROM bookshelf_user_profile p
                JOIN bookshelf_books b ON p.book_id = b.id
                WHERE p.user_id = $1 AND favorited = TRUE;";
        $result = pg_query_params($this->db, $query, [$f_id]);
        $favorited = pg_fetch_all($result) ?? [];
        $already_following_ids = $this->getFollowingAccounts($user_id);
        if($type == "Collection")
        {
            //query for getting all collections belonging to the user
            $query = "SELECT DISTINCT ON (c.id) c.id, c.title, b.cover
                    FROM bookshelf_collections c
                    JOIN bookshelf_collection_books cb ON c.id = cb.collection_id
                    JOIN bookshelf_books b ON cb.book_id = b.id
                    WHERE c.user_id = $1
                    ORDER BY c.id, b.id; ";
            $result = pg_query_params($this->db, $query, [$f_id]);
            $collection_covers = pg_fetch_all($result) ?: [];
            $likes = [];
            $c_ids = array_column($collection_covers, 'id');

            //getting and storing the likes for each collection
            foreach ($c_ids as $c)
            {
                $user_likes = $this->getLikes($c);
                $liked_ids = array_column($user_likes, 'user_id') ?? [];
                //storing heart image depending on if the user has liked the collection or not
                if(in_array($user_id, $liked_ids)) {
                    $likes[$c] = ["likes" => $this->getTotalLikes($c), "heart" => "full"];
                }
                else {
                    $likes[$c] = ["likes" => $this->getTotalLikes($c), "heart" => "empty"];
                }
            }
        }
        else if($type == "Reviews")
        {
            //getting all the reviews written by the user
            $query = "SELECT b.id, b.title, b.author, b.cover, r.id as review_id, r.review_title, r.stars, r.comment
                    FROM bookshelf_reviews r
                    JOIN bookshelf_books b ON r.book_id = b.id
                    WHERE r.user_id = $1;";
            $result = pg_query_params($this->db, $query, [$f_id]);
            $reviews = pg_fetch_all($result) ?? [];
        }
        else
        {
            $type = "Recent Reads";
            //query for getting all the books in a user's recent reads
            $query = "SELECT b.id, b.title, b.author, b.cover
                    FROM bookshelf_user_profile p
                    JOIN bookshelf_books b ON p.book_id = b.id
                    WHERE p.user_id = $1;";
            $result = pg_query_params($this->db, $query, [$f_id]);
            $recent_reads = pg_fetch_all($result) ?? [];
        }
        include ("templates/friendProfile.php");
    }

    public function findFriends() {
        if(isset($_POST['friend_name']) && !empty($_POST['friend_name'])) {
            $searched_name = $_POST['friend_name'];
            $_SESSION["search_name"] = $searched_name;
            $user_id = $_SESSION['user_id'];
            //gets all the accounts that the user is currently following
            $already_following_ids = $this->getFollowingAccounts($user_id);
            //gets all profiles that fit username search
            $accounts = $this->getProfiles($searched_name);
            $profiles = [];

            foreach($accounts as $a)
            {
                $pfp = $this->getPFP($a['id']);
                $profiles[] = ["profile" => $a, "pfp" => $pfp];
            }
        }
        include("templates/friends.php");
    }

    public function followFriend() {
        $user_id = $_SESSION['user_id'];
        $page = "findFriend";
        if(isset($_POST['friend_id']) && !empty($_POST['friend_id'])) {
            $page = $_POST['page'];
            $f_id = $_POST['friend_id'];
            //query for getting id of user's following list
            $query = "SELECT id FROM bookshelf_users_following WHERE user_id = $1;";
            $result = pg_query_params($this->db, $query, [$user_id]);
            $list = pg_fetch_assoc($result);
            
            //makes following list if does not already exist
            if (!$list) {
                $query = "INSERT INTO bookshelf_users_following (user_id) VALUES ($1) RETURNING id;";
                $result = pg_query_params($this->db, $query, [$user_id]);
                $list = pg_fetch_assoc($result);
            }
            $list_id = $list['id'];

            //checks if other account is already on the user's following list
            $query = "SELECT * FROM bookshelf_following_list WHERE following_id = $1 AND user_id = $2;";
            $result = pg_query_params($this->db, $query, [$list_id, $f_id]);
            if(pg_num_rows($result) == 0)
            {
                //adds other account to user's following list
                $query = "INSERT INTO bookshelf_following_list (following_id, user_id) VALUES ($1, $2);";
                $result = pg_query_params($this->db, $query, [$list_id, $f_id]);
            }

            //gets followers list id of other account
            $query = "SELECT id FROM bookshelf_users_followers WHERE user_id = $1;";
            $result = pg_query_params($this->db, $query, [$f_id]);
            $list = pg_fetch_assoc($result);
            
            //makes followers list if does not already exist
            if (!$list) {
                $query = "INSERT INTO bookshelf_users_followers (user_id) VALUES ($1) RETURNING id;";
                $result = pg_query_params($this->db, $query, [$f_id]);
                $list = pg_fetch_assoc($result);
            }
            $list_id = $list['id'];

            //checks if user is already on the other account's followers list
            $query = "SELECT * FROM bookshelf_followers_list WHERE followers_id = $1 AND user_id = $2;";
            $result = pg_query_params($this->db, $query, [$list_id, $user_id]);
            if(pg_num_rows($result) == 0)
            {
                //adds user to the other account's followers list
                $query = "INSERT INTO bookshelf_followers_list (followers_id, user_id) VALUES ($1, $2);";
                $result = pg_query_params($this->db, $query, [$list_id, $user_id]);
            }

            $query = "SELECT username FROM bookshelf_users WHERE id = $1;";
            $result = pg_query_params($this->db, $query, [$f_id]);
            $friend = pg_fetch_assoc($result);

        }
        $already_following_ids = $this->getFollowingAccounts($user_id);
        $accounts = $this->getProfiles($_SESSION["search_name"]);
        $profiles = [];

        foreach($accounts as $a)
        {
            $pfp = $this->getPFP($a['id']);
            $profiles[] = ["profile" => $a, "pfp" => $pfp];
        }

        //returns to the page the user was on when they clicked to follow the other account
        if($page == "friendProfile")
        {
            header("".join(["Location: ?command=friendProfile&q=", $friend['username']]));
            return;
        }
        else if($page == "friendList")
        {
            header("".join(["Location: ?command=showFriendList&q=", $_SESSION["list_type"]]));
            return;
        }
        else if($page == "f_friendList")
        {
            $f_name = $_POST['friend_username'];
            if($_POST['list_type'] == "Following")
            {
                header("".join(["Location: ?command=showFriendFollowing&q=", $f_name]));
            }
            else 
            {
                header("".join(["Location: ?command=showFriendFollowers&q=", $f_name]));
            }
            return;
        }
        include("templates/friends.php");
    }

    public function showFriendList() {
        $who = "user";
        $list_type = trim($_GET['q'] ?? '');
        $_SESSION["list_type"] = $list_type;
        $user_id = $_SESSION['user_id'];
        //gets all the accounts that the user is currently following
        $following_ids = $this->getFollowingAccounts($user_id) ?? [];
        $profiles = [];
        $searched_name = '';
        if($list_type == "Following")
        {  
            $friend_ids = $following_ids;
        }
        else
        {
            //gets all the accounts that currently follower the user
            $friend_ids = $this->getFollowersAccounts($user_id);
        }
        if(isset($_POST['friend_name']) && !empty($_POST['friend_name'])) {
            //gets list of accounts whose username matches the searched username
            $searched_name = $_POST['friend_name'];
            $searched_profiles = $this->getProfiles($searched_name);
            $searched_ids = array_column($searched_profiles, 'id') ?? [];
        }
        foreach($friend_ids as $f_id)
        {
            //stores the profiles pictures and usernames of either all accounts on the list or only those that match the search if a search was made
            if(!$searched_name || in_array($f_id, $searched_ids))
            {
                $pfp = $this->getPFP($f_id);
                $query = "SELECT username FROM bookshelf_users u WHERE id = $1;";
                $result = pg_query_params($this->db, $query, [$f_id]);
                $friend = pg_fetch_assoc($result);
                $profiles[] = ["user_id" => $f_id, "username" => $friend["username"], "pfp" => $pfp];
            }
            
        }
        include("templates/friendList.php");
    }

    public function showFriendFriend($list) {
        $who = "friend";
        $friend_username = trim($_GET['q'] ?? '');
        $list_type = $list;
        //gets the user id of the other account whose followers/following list is being viewed
        $query = "SELECT id FROM bookshelf_users WHERE username = $1;";
        $result = pg_query_params($this->db, $query, [$friend_username]);
        $friend = pg_fetch_assoc($result);
        $friend_id = $friend['id'];

        $user_id = $_SESSION['user_id'];
        //gets all the accounts that the user is currently following
        $following_ids = $this->getFollowingAccounts($user_id) ?? [];

        if($list_type == "Following")
        {
            //gets all the accounts that the other account is currently following
            $f_friend_ids = $this->getFollowingAccounts($friend_id);
        }
        else
        {
            //gets all the accounts that currently follower the other account
            $f_friend_ids = $this->getFollowersAccounts($friend_id);
        }
        $f_profiles = [];
        $searched_name = '';
        if(isset($_POST['friend_name']) && !empty($_POST['friend_name'])) {
            //gets list of accounts whose username matches the searched username
            $searched_name = $_POST['friend_name'];
            $searched_profiles = $this->getProfiles($searched_name);
            $searched_ids = array_column($searched_profiles, 'id') ?? [];
        }
        foreach($f_friend_ids as $f_id)
        {
            //stores the profiles pictures and usernames of either all accounts on the list or only those that match the search if a search was made
            if(!$searched_name || in_array($f_id, $searched_ids))
            {
                $pfp = $this->getPFP($f_id);
                $query = "SELECT username FROM bookshelf_users u WHERE id = $1;";
                $result = pg_query_params($this->db, $query, [$f_id]);
                $friend = pg_fetch_assoc($result);
                $f_profiles[] = ["user_id" => $f_id, "username" => $friend["username"], "pfp" => $pfp];
            }
            
        }
        include("templates/friendList.php");
    }

    public function getFollowingAccounts($user_id)
    {
        //query for getting all the accounts that a user is currently following
        $query = "SELECT fl.user_id
                FROM bookshelf_users u 
                JOIN bookshelf_users_following f on f.user_id = u.id
                JOIN bookshelf_following_list fl on fl.following_id = f.id
                WHERE u.id = $1;";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $following = pg_fetch_all($result) ?? [];
        return array_column($following, 'user_id');
    }

    public function getFollowersAccounts($user_id)
    {
        //query for getting all the accounts that currently follow a user
        $query = "SELECT fl.user_id, u.username
                FROM bookshelf_users u 
                JOIN bookshelf_users_followers f on f.user_id = u.id
                JOIN bookshelf_followers_list fl on fl.followers_id = f.id
                WHERE u.id = $1;";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $followers = pg_fetch_all($result) ?? [];
        return array_column($followers, 'user_id');
    }

    public function getProfiles($searched_name)
    {
        //gets all the id and username of all users whose username matches the searched username
        $query = "SELECT id, username FROM bookshelf_users WHERE username ILIKE $1;";
        $result = pg_query_params($this->db, $query, ["".join(['%', $searched_name, '%'])]);
        return pg_fetch_all($result) ?? [];
    }

    public function unfollowFriend() {
        $user_id = $_SESSION['user_id'];
        $page = "findFriend";
        if(isset($_POST['friend_id']) && !empty($_POST['friend_id'])) {
            $page = $_POST['page'];
            $f_id = $_POST['friend_id'];
            //query for getting id of user's following list
            $query = "SELECT id FROM bookshelf_users_following WHERE user_id = $1;";
            $result = pg_query_params($this->db, $query, [$user_id]);
            $list = pg_fetch_assoc($result);
            $list_id = $list['id'];

            //removes other account from user's following list
            $query = "DELETE FROM bookshelf_following_list WHERE following_id = $1 AND user_id = $2;";
            $result = pg_query_params($this->db, $query, [$list_id, $f_id]);

            //query for getting id of other account's followers list
            $query = "SELECT id FROM bookshelf_users_followers WHERE user_id = $1;";
            $result = pg_query_params($this->db, $query, [$f_id]);
            $list = pg_fetch_assoc($result);
            $list_id = $list['id'];

            //removes user from other account's followers list
            $query = "DELETE FROM bookshelf_followers_list WHERE followers_id = $1 AND user_id = $2;";
            $result = pg_query_params($this->db, $query, [$list_id, $user_id]);

            $query = "SELECT username FROM bookshelf_users WHERE id = $1;";
            $result = pg_query_params($this->db, $query, [$f_id]);
            $friend = pg_fetch_assoc($result);
        }
        $already_following_ids = $this->getFollowingAccounts($user_id);
        $accounts = $this->getProfiles($_SESSION["search_name"]);
        $profiles = [];

        foreach($accounts as $a)
        {
            $pfp = $this->getPFP($a['id']);
            $profiles[] = ["profile" => $a, "pfp" => $pfp];
        }

        //returns to the page the user was on when they clicked to unfollow the other account
        if($page == "friendProfile")
        {
            header("".join(["Location: ?command=friendProfile&q=", $friend['username']]));
            return;
        }
        else if($page == "friendList")
        {
            header("".join(["Location: ?command=showFriendList&q=", $_SESSION["list_type"]]));
            return;
        }
        else if($page == "f_friendList")
        {
            $f_name = $_POST['friend_username'];
            if($_POST['list_type'] == "Following")
            {
                header("".join(["Location: ?command=showFriendFollowing&q=", $f_name]));
            }
            else 
            {
                header("".join(["Location: ?command=showFriendFollowers&q=", $f_name]));
            }
            return;
        }
        include("templates/friends.php");
    }

    public function showReadLists($message = "") {
        $user_id = $_SESSION['user_id'];
        $total_lists = $this->getTotalLists();

        //query for getting all the read-lists that belong to the user
        $query = "SELECT DISTINCT ON (r.id) r.id, r.title, b.cover
                FROM bookshelf_read_lists r
                JOIN bookshelf_read_list_books rb ON r.id = rb.list_id
                JOIN bookshelf_books b ON rb.book_id = b.id
                WHERE r.user_id = $1
                ORDER BY r.id, b.id; ";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $lists = pg_fetch_all($result) ?: [];

        // query for recommended books (top 3 only)
        $query = "SELECT b.id, b.title, b.author, b.cover
            FROM bookshelf_books b
            WHERE b.id NOT IN (
                SELECT book_id FROM bookshelf_user_profile WHERE user_id = $1
            )
            ORDER BY b.average_rating DESC
            LIMIT 3; ";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $recommended_books = pg_fetch_all($result) ?: [];

        // query for popular books
        $query = "SELECT b.id, b.title, b.author, b.cover
            FROM bookshelf_books b
            JOIN bookshelf_collection_books cb ON cb.book_id = b.id
            JOIN bookshelf_collections c ON cb.collection_id = c.id
            JOIN bookshelf_likes l ON l.collection_id = c.id
            JOIN bookshelf_likes_list ll ON l.id = ll.likes_id
            GROUP BY b.id
            ORDER BY COUNT(ll.user_id) DESC
            LIMIT 3;
        ";
        $result = pg_query_params($this->db, $query, []);
        $popular_books = pg_fetch_all($result) ?: [];

        include("templates/read-list.php");
    }

    public function showReviews($message = "") {
        $user_id = $_SESSION["user_id"];
        //query for getting all the reviews that belong to the user
        $query = "SELECT b.id, b.title, b.author, b.cover, r.id as review_id, r.review_title, r.stars, r.comment
                FROM bookshelf_reviews r
                JOIN bookshelf_books b ON r.book_id = b.id
                WHERE r.user_id = $1;";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $reviews = pg_fetch_all($result) ?? [];
        include("templates/reviews.php");
    }

    public function showResults() {
        $results = $_SESSION['last_search_results'] ?? [];
        include("templates/searchInfo.php");
    }

    public function addBook() {
        $user = $_SESSION["user_id"];
        //gets the type of post that the user is trying to add a book to and the title
        if(isset($_POST["add_type"]) && isset($_POST["title"]))
        {
            $type = $_POST["add_type"];
            $type_title = $_POST["title"];
            $_SESSION["type"] = $_POST["add_type"];
            $_SESSION["type_title"] = $_POST["title"];
        }
        else{
            $type = $_SESSION["type"];
            $type_title =  $_SESSION["type_title"];
        }

        //gets rating and comments if is set for a review
        if(isset($_POST["rating"]) && isset($_POST["comment"]))
        {
            $_SESSION["rating"] = $_POST["rating"];
            $_SESSION["comment"] = $_POST["comment"];
        }

        $selectedBookIds = [];
        //gets all the books selected to be added
        if(isset($_POST["selectedBooks"]))
        {
            $selectedBookIdsJSON = $_POST["selectedBooks"];
            $selectedBookIds = json_decode($selectedBookIdsJSON, true);
                
            if ($type == "Collection") {
                foreach($selectedBookIds as $select)
                {
                    // First check if the book already exists
                    $query = "SELECT id FROM bookshelf_books WHERE title = $1 AND author = $2;";
                    $result = pg_query_params($this->db, $query, [$select['title'], $select['author']]);
                    $book_row = pg_fetch_assoc($result);
                    
                    if (!$book_row) {
                        // Book doesn't exist, insert it
                        $query = "INSERT INTO bookshelf_books (title, author) VALUES ($1, $2) RETURNING id;";
                        $result = pg_query_params($this->db, $query, [$select['title'], $select['author']]);
                        $book_row = pg_fetch_assoc($result);
                    }
                    $book_id = $book_row['id'];

                    //query to get the specific collection the user wants to add books to
                    $query = "SELECT * FROM bookshelf_collections WHERE user_id = $1 AND title = $2;";
                    $result = pg_query_params($this->db, $query, [$user, $type_title]);
                    if(pg_num_rows($result) == 0)
                    {
                        //creates the collection if it does not already exist
                        $query = "INSERT INTO bookshelf_collections (user_id, title) VALUES ($1, $2);";
                        $result = pg_query_params($this->db, $query, [$user, $type_title]);

                        $query = "SELECT * FROM bookshelf_collections WHERE user_id = $1 AND title = $2;";
                        $result = pg_query_params($this->db, $query, [$user, $type_title]);
                    }
                    $entry = pg_fetch_assoc($result);
                    $collection_id = $entry['id'];

                    //checks if the book is already in the collection
                    $query = "SELECT * FROM bookshelf_collection_books WHERE collection_id = $1 AND book_id= $2;";
                    $result = pg_query_params($this->db, $query, [$collection_id, $book_id]);
                    if(pg_num_rows($result) == 0)
                    {
                        //adds the book to the collection if not already in the collection
                        $query = "INSERT INTO bookshelf_collection_books (collection_id, book_id) VALUES ($1, $2);";
                        $result = pg_query_params($this->db, $query, [$collection_id, $book_id]);
                    }
                }
                $this->showCollections();
                return;
            }
            else if ($type == "Read-List") {
                foreach($selectedBookIds as $select)
                {
                    // First check if the book already exists
                    $query = "SELECT id FROM bookshelf_books WHERE title = $1 AND author = $2;";
                    $result = pg_query_params($this->db, $query, [$select['title'], $select['author']]);
                    $book_row = pg_fetch_assoc($result);
                    
                    if (!$book_row) {
                        // Book doesn't exist, insert it
                        $query = "INSERT INTO bookshelf_books (title, author) VALUES ($1, $2) RETURNING id;";
                        $result = pg_query_params($this->db, $query, [$select['title'], $select['author']]);
                        $book_row = pg_fetch_assoc($result);
                    }
                    $book_id = $book_row['id'];

                    //query to get the specific read-list the user wants to add books to
                    $query = "SELECT * FROM bookshelf_read_lists WHERE user_id = $1 AND title = $2;";
                    $result = pg_query_params($this->db, $query, [$user, $type_title]);
                    if(pg_num_rows($result) == 0)
                    {
                        //creates the read-list if it does not already exist
                        $query = "INSERT INTO bookshelf_read_lists (user_id, title) VALUES ($1, $2);";
                        $result = pg_query_params($this->db, $query, [$user, $type_title]);

                        $query = "SELECT * FROM bookshelf_read_lists WHERE user_id = $1 AND title = $2;";
                        $result = pg_query_params($this->db, $query, [$user, $type_title]);
                    }
                    $entry = pg_fetch_assoc($result);
                    $list_id = $entry['id'];

                    //checks if the book is already in the read-list
                    $query = "SELECT * FROM bookshelf_read_list_books WHERE list_id = $1 AND book_id = $2;";
                    $result = pg_query_params($this->db, $query, [$list_id, $book_id]);
                    if(pg_num_rows($result) == 0)
                    {
                        //adds the book to the read-list if not already in the read-list
                        $query = "INSERT INTO bookshelf_read_list_books (list_id, book_id) VALUES ($1, $2);";
                        $result = pg_query_params($this->db, $query, [$list_id, $book_id]);
                    }
                }
                $this->showReadLists();
                return;
            }
            else if ($type == "Review") {
                foreach($selectedBookIds as $select)
                {
                    // First check if the book already exists
                    $query = "SELECT id FROM bookshelf_books WHERE title = $1 AND author = $2;";
                    $result = pg_query_params($this->db, $query, [$select['title'], $select['author']]);
                    $book_row = pg_fetch_assoc($result);
                    
                    if (!$book_row) {
                        // Book doesn't exist, insert it
                        $query = "INSERT INTO bookshelf_books (title, author) VALUES ($1, $2) RETURNING id;";
                        $result = pg_query_params($this->db, $query, [$select['title'], $select['author']]);
                        $book_row = pg_fetch_assoc($result);
                    }
                    $book_id = $book_row['id'];

                    //gets info for review ready
                    $stars = $_SESSION["rating"] ?? 1;
                    $comment = $_SESSION["comment"] ?? "";
                    //checks if the user already reviewed this book
                    $query = "SELECT * FROM bookshelf_reviews WHERE user_id = $1 AND book_id = $2;";
                    $result = pg_query_params($this->db, $query, [$user, $book_id]);
                    if(pg_num_rows($result) == 0)
                    {
                        //adds the review if the user has not already created one for the book
                        $query = "INSERT INTO bookshelf_reviews (user_id, book_id, review_title, stars, comment, when_posted) VALUES ($1, $2, $3, $4, $5, NOW());";
                        $result = pg_query_params($this->db, $query, [$user, $book_id, $type_title, $stars, $comment]);
                    }
                }
                $this->showReviews();
                return;
                }
            else if ($type == "Recent Reads") {
                foreach($selectedBookIds as $select)
                {
                    // First check if the book already exists
                    $query = "SELECT id FROM bookshelf_books WHERE title = $1 AND author = $2;";
                    $result = pg_query_params($this->db, $query, [$select['title'], $select['author']]);
                    $book_row = pg_fetch_assoc($result);
                    
                    if (!$book_row) {
                        // Book doesn't exist, insert it
                        $query = "INSERT INTO bookshelf_books (title, author, cover) VALUES ($1, $2, $3) RETURNING id;";
                        $result = pg_query_params($this->db, $query, [$select['title'], $select['author'], $select['cover']]);
                        $book_row = pg_fetch_assoc($result);
                    }
                    $book_id = $book_row['id'];

                    //checks if the book is already in the users recent reads
                    $query = "SELECT * FROM bookshelf_user_profile WHERE user_id = $1 AND book_id = $2;";
                    $result = pg_query_params($this->db, $query, [$user, $book_id]);
                    if(pg_num_rows($result) == 0)
                    {
                        //adds the book to the user's recent reads if not already added
                        $query = "INSERT INTO bookshelf_user_profile (user_id, book_id, when_read, favorited) VALUES ($1, $2, NOW(), FALSE);";
                        $result = pg_query_params($this->db, $query, [$user, $book_id]);
                    }
                }
                $this->showProfile();
                return;        
            }
        } 
        include("templates/addBooks.php");
    }

    public function createUser()
    {
        if (isset($_POST["usr"]) && isset($_POST["psw"])) {
            $email = $_POST["usr"] ?? "";
            $password = $_POST["psw"] ?? "";

            $email = strtolower($email);
            // validate login data
            $validation_results = $this->validateLoginFields($email, $password);

            // show login validation to user
            if(!empty($validation_results)) {
                $this->showLogin($validation_results);
                return;
            }

            $query = "SELECT * FROM bookshelf_users WHERE email = $1";
            $result = pg_query_params($this->db, $query, [$email]);
            $this->user = pg_fetch_assoc($result);

            if(!$this->user) {
                //insert user into users table
                $query = "INSERT INTO bookshelf_users (email, username, passwd, account_created) VALUES ($1, NULL, $2, NOW());";
                $result = pg_query_params($this->db, $query, [$email, password_hash($_POST["psw"], PASSWORD_DEFAULT)]);

                $query = "SELECT * FROM bookshelf_users WHERE email = $1";
                $result = pg_query_params($this->db, $query, [$email]);
                $this->user = pg_fetch_assoc($result);
            }
            else
            {   
                $validation_results['email'] = "Username already taken/Account already exists";
                $this->showLogin($validation_results);
                return;
            }
            $_SESSION["email"] = $email;
            $_SESSION["user_id"] = $this->user["id"];
            //directs user to set a unique username after account is created
            header("Location: ?command=setName");
            return;
        }

        $this->showLogin("Enter username and password to create account");
        return;
    }

    public function deleteAccount()
    {
        $id = $_SESSION["user_id"];
        //query to remove the user's account
        $query = "DELETE FROM bookshelf_users WHERE id = $1";
        $result = pg_query_params($this->db, $query, [$id]);
        //destroys user's session information
        session_destroy();
        header("Location: ?command=login");
        return;
    }

    public function addCollection() {
        $user = $_SESSION["user_id"];
        $total_collect = $this->getTotalCollections();
        if(isset($_POST["title"]) && !empty($_POST["title"]))
        {
            //query to add the collection
            $title = $_POST["title"];
            $query = "INSERT INTO bookshelf_collections (user_id, title) VALUES ($1, $2);";
            $result = pg_query_params($this->db, $query, [$user, $title]);

            //query to add the list of likes for the collection
            $query = "INSERT INTO bookshelf_likes (collection_id) VALUES ($1);";
            $result = pg_query_params($this->db, $query, [pg_fetch_assoc($result)['id']]);
            //sends user to page to add books to the collection
            include("templates/addBooks.php");
            return;
        }
       
        include("templates/addCollections.php");
    }

    public function addList() {
        $user = $_SESSION["user_id"];
        $total_lists = $this->getTotalLists();
        if(isset($_POST["title"]) && !empty($_POST["title"]))
        {
            //query to add the read-list
            $title = $_POST["title"];
            $query = "INSERT INTO bookshelf_read_lists (user_id, title) VALUES ($1, $2);";
            $result = pg_query_params($this->db, $query, [$user, $title]);
            //sends user to page to add books to the read-list
            include("templates/addBooks.php");
            return;
        }
       
        include("templates/addList.php");
    }

    public function addReview() {
        $user = $_SESSION["user_id"];
        if(isset($_POST["rating"]) && !empty($_POST["rating"]))
        {
            //sends user to select a book for their review
            include("templates/addBooks.php");
            return;
        }
       
        include("templates/addReview.php");
    }

    public function editProfile($message = "") {
        $id = $_SESSION["user_id"];
        $total_read = $this->getTotalBooksRead($id);
        //query to get all the books in a user's recent reads that are NOT favorited
        $query = "SELECT b.id, b.title, b.author, b.cover
                FROM bookshelf_user_profile p
                JOIN bookshelf_books b ON p.book_id = b.id
                WHERE p.user_id = $1 AND favorited = FALSE;";
        $result = pg_query_params($this->db, $query, [$id]);
        $recent_reads = pg_fetch_all($result) ?? [];

        //query to get the user's favorite books
        $query = "SELECT b.id, b.title, b.author, b.cover
                FROM bookshelf_user_profile p
                JOIN bookshelf_books b ON p.book_id = b.id
                WHERE p.user_id = $1 AND favorited = TRUE;";
        $result = pg_query_params($this->db, $query, [$id]);
        $favorited = pg_fetch_all($result) ?? [];

        if((isset($_POST["usr"]) && !empty($_POST["usr"])) || (isset($_POST["selectedBooks"]) && !empty($_POST["selectedBooks"])) || (isset($_FILES["pfp"]) && $_FILES["pfp"]["error"] === UPLOAD_ERR_OK))
        {
            if(isset($_POST["usr"]) && !empty($_POST["usr"]))
            {
                //sets a new unique username for the user if one is entered
                $new_username = $_POST["usr"];
                $query = "SELECT * FROM bookshelf_users WHERE username = $1;";
                $result = pg_query_params($this->db, $query, [$new_username]);
                $this->user = pg_fetch_assoc($result);

                if(!$this->user) {
                    $query = "UPDATE bookshelf_users SET username = $1 WHERE id = $2;";
                    $result = pg_query_params($this->db, $query, [$new_username, $id]);
                    $_SESSION["set_username"] = $new_username;
                }
                else
                {   
                    $this->editProfile("Username already taken/Account already exists");
                    return;
                }
                
            }
            if (isset($_POST["selectedBooks"]) && !empty($_POST["selectedBooks"]))
            {
                //gets all the books in a user's recent reads
                $query = "SELECT b.id, b.title, b.author, b.cover
                        FROM bookshelf_user_profile p
                        JOIN bookshelf_books b ON p.book_id = b.id
                        WHERE p.user_id = $1;";
                $result = pg_query_params($this->db, $query, [$id]);
                $reads = pg_fetch_all($result) ?? [];

                $selectedBookIds = [];
                $selectedBookIdsJSON = $_POST["selectedBooks"];
                $selectedBookIds = json_decode($selectedBookIdsJSON, true);
                foreach($reads as $r)
                {
                    //updates if the book is favorited or not
                    if(in_array($r["id"], $selectedBookIds))
                    {
                        $query = "UPDATE bookshelf_user_profile SET favorited = TRUE WHERE user_id = $1 AND book_id = $2;";
                    }
                    else
                    {
                        $query = "UPDATE bookshelf_user_profile SET favorited = FALSE WHERE user_id = $1 AND book_id = $2;";
                    }
                    $result = pg_query_params($this->db, $query, [$id, $r["id"]]);
                }
            }
            if (isset($_FILES["pfp"]) && $_FILES["pfp"]["error"] === UPLOAD_ERR_OK)
            {
                //checks if the pfp is of a valid file type
                if($_FILES["pfp"]["type"] != 'image/jpeg' && $_FILES["pfp"]["type"] != 'image/jpg' && $_FILES["pfp"]["type"] != 'image/png')
                {
                    return $this->editProfile("Please only upload a JPEG or PNG");
                }
                //gets data of the uploaded image
                $pfp_data = file_get_contents($_FILES['pfp']['tmp_name']);
                $pfp_escaped = pg_escape_bytea($this->db, $pfp_data);

                //query to update the user's profile picture
                $query = "UPDATE bookshelf_users SET profile_pics = $1, pfp_type = $2 WHERE id = $3;";
                $result = pg_query_params($this->db, $query, [$pfp_escaped, $_FILES["pfp"]["type"], $id]);
            }

            $this->showProfile();
            return;
        }  
        include("templates/editProfile.php");
    }

    public function setUsername($message = "")
    {
        $id = $_SESSION["user_id"];
        if(isset($_POST["usr"]) && !empty($_POST["usr"]))
        {
            //sets a new unique username for the user
            $new_username = $_POST["usr"];
            $query = "SELECT * FROM bookshelf_users WHERE username = $1;";
            $result = pg_query_params($this->db, $query, [$new_username]);
            $this->user = pg_fetch_assoc($result);

            if(!$this->user) {
                $query = "UPDATE bookshelf_users SET username = $1 WHERE id = $2;";
                $result = pg_query_params($this->db, $query, [$new_username, $id]);
                $_SESSION["set_username"] = $new_username;
                header("Location: ?command=home");
                return;
            }
            $message = "".join(["The username ", $new_username, " is already taken"]);
        }
        include("templates/setName.php");
    }

    public function getPFP($user_id)
    {
        //gets the data of the saved profile picture and file type for a user 
        $query = "SELECT profile_pics, pfp_type FROM bookshelf_users WHERE id = $1;";
        $result = pg_query_params($this->db, $query, [$user_id]);
        $profile_pic = pg_fetch_assoc($result);
        $pfp_type = $profile_pic['pfp_type'];
        //returns the default pfp is a profile picture is not set
        if(!isset($profile_pic['profile_pics']))
        {
            return "default";
        }
        return "".join(['data:', $pfp_type, ';base64,', base64_encode(pg_unescape_bytea($profile_pic['profile_pics']))]);
    }

    public function getTotalBooksRead($user_id)
    {
        //query to get all the books in a user's recent reads
        $query = "SELECT * FROM bookshelf_user_profile WHERE user_id = $1;";
        $result = pg_query_params($this->db, $query, [$user_id]);

        return pg_num_rows($result);
    }

    public function getTotalFollowers($user_id)
    {
        if($user_id)
        {
            //gets the user's followers list
            $query = "SELECT id FROM bookshelf_users_followers WHERE user_id = $1;";
            $result = pg_query_params($this->db, $query, [$user_id]);
            $followers = pg_fetch_assoc($result);
            
            if (!$followers && $user_id) {
                //creates a followers list for the user if one does not already exist
                $query = "INSERT INTO bookshelf_users_followers (user_id) VALUES ($1) RETURNING id;";
                $result = pg_query_params($this->db, $query, [$user_id]);
                $followers = pg_fetch_assoc($result);
            }
            $followers_id = $followers['id'];

            //gets all the accounts that are on the followers list
            $query = "SELECT * FROM bookshelf_followers_list WHERE followers_id = $1;";
            $result = pg_query_params($this->db, $query, [$followers_id]);

            return pg_num_rows($result);
        }

        return 0;
    }

    public function getTotalFollowing($user_id)
    {
        if($user_id)
        {
            //gets the user's following list
            $query = "SELECT id FROM bookshelf_users_following WHERE user_id = $1;";
            $result = pg_query_params($this->db, $query, [$user_id]);
            $following = pg_fetch_assoc($result);
            
            if (!$following) {
                //creates a following list for the user if one does not already exist
                $query = "INSERT INTO bookshelf_users_following (user_id) VALUES ($1) RETURNING id;";
                $result = pg_query_params($this->db, $query, [$user_id]);
                $following = pg_fetch_assoc($result);
            }
            $following_id = $following['id'];

            //gets all the accounts that are on the following list
            $query = "SELECT * FROM bookshelf_following_list WHERE following_id = $1;";
            $result = pg_query_params($this->db, $query, [$following_id]);

            return pg_num_rows($result);
        }

        return 0;
    }

    public function getTotalCollections()
    {
        $user_id = $_SESSION["user_id"];
        //query to get all of a user's collections
        $query = "SELECT * FROM bookshelf_collections WHERE user_id = $1;";
        $result = pg_query_params($this->db, $query, [$user_id]);

        return pg_num_rows($result);
    }

    public function getTotalLists()
    {
        $user_id = $_SESSION["user_id"];
        //query to get allof a user's read-lists
        $query = "SELECT * FROM bookshelf_read_lists WHERE user_id = $1;";
        $result = pg_query_params($this->db, $query, [$user_id]);

        return pg_num_rows($result);
    }

    public function searchBooks() {
        // Start session if not started
        if (session_status() == PHP_SESSION_NONE) session_start();

        // Disable PHP errors for JSON output
        error_reporting(0);
        ini_set('display_errors', 0);

        // Always return JSON
        header('Content-Type: application/json');

        // Check if user is logged in
        if (!isset($_SESSION["user_id"])) {
            echo json_encode(['results' => [], 'logged_in' => false]);
            exit;
        }

        // Get search query
        $query = trim($_GET['q'] ?? '');
        if ($query === '') {
            echo json_encode(['results' => [], 'logged_in' => true]);
            exit;
        }

        $results = [];

        // Call Open Library API
        $apiUrl = "http://openlibrary.org/search.json?q=" . urlencode($query) . "&limit=10";

        $apiResponse = @file_get_contents($apiUrl); // suppress errors
        if ($apiResponse !== false) {
            $data = json_decode($apiResponse, true);
            if (isset($data['docs'])) {
                foreach ($data['docs'] as $book) {
                    $results[] = [
                        'title' => $book['title'] ?? 'No title',
                        'author' => $book['author_name'][0] ?? 'Unknown',
                        'first_publish_year' => $book['first_publish_year'] ?? 'N/A',
                        'cover' => isset($book['cover_i']) ? "https://covers.openlibrary.org/b/id/{$book['cover_i']}-M.jpg" : '',
                        'ol_id' => $book['key'] ?? null  // Add this to track unique books
                    ];
                }
            }
        }

        $_SESSION['last_search_results'] = $results;
        echo json_encode(['results' => $results, 'logged_in' => true]);
        exit; // IMPORTANT: prevent any extra output
    }

    public function addToCurrentlyReading() {
        $user_id = $_SESSION['user_id'];
        $book_idx = $_POST['book_index'] ?? null;
        
        if ($book_idx === null || !isset($_SESSION['last_search_results'][$book_idx])) {
            header("Location: ?command=collection");
            return;
        }

        $book = $_SESSION['last_search_results'][$book_idx];
        
        // First check if the book already exists
        $query = "SELECT id FROM bookshelf_books WHERE title = $1 AND author = $2";
        $result = pg_query_params($this->db, $query, [$book['title'], $book['author']]);
        $book_row = pg_fetch_assoc($result);
        
        if (!$book_row) {
            // Book doesn't exist, insert it
            $query = "INSERT INTO bookshelf_books (title, author) VALUES ($1, $2) RETURNING id";
            $result = pg_query_params($this->db, $query, [$book['title'], $book['author']]);
            $book_row = pg_fetch_assoc($result);
        }
        
        $book_id = $book_row['id'];

        // Get or create "Currently Reading" collection
        $query = "SELECT id FROM bookshelf_collections 
                WHERE user_id = $1 AND title = 'Currently Reading'";
        $result = pg_query_params($this->db, $query, [$user_id]);
        
        if (!($collection = pg_fetch_assoc($result))) {
            $query = "INSERT INTO bookshelf_collections (user_id, title) 
                    VALUES ($1, 'Currently Reading') 
                    RETURNING id";
            $result = pg_query_params($this->db, $query, [$user_id]);
            $collection = pg_fetch_assoc($result);

            $query = "SELECT * FROM bookshelf_collections WHERE user_id = $1 AND title = $2;";
            $result = pg_query_params($this->db, $query, [$user, $type_title]);
            $current = pg_fetch_assoc($result);

            $query = "INSERT INTO bookshelf_likes (collection_id) VALUES ($1);";
            $result = pg_query_params($this->db, $query, [$current['id']]);
        }

        // Add book to collection
        $query = "INSERT INTO bookshelf_collection_books (collection_id, book_id) 
                VALUES ($1, $2) 
                ON CONFLICT DO NOTHING";
        pg_query_params($this->db, $query, [$collection['id'], $book_id]);

        header("Location: ?command=collection");
    }

    public function removeFromCurrentlyReading() {
        $user_id = $_SESSION['user_id'];
        $book_id = $_POST['book_id'] ?? null;
        
        if (!$book_id) {
            header("Location: ?command=collection");
            return;
        }

        // Get Currently Reading collection
        $query = "SELECT id FROM bookshelf_collections 
                WHERE user_id = $1 AND title = 'Currently Reading'";
        $result = pg_query_params($this->db, $query, [$user_id]);
        
        if ($collection = pg_fetch_assoc($result)) {
            // Remove book from collection
            $query = "DELETE FROM bookshelf_collection_books 
                    WHERE collection_id = $1 AND book_id = $2";
            pg_query_params($this->db, $query, [$collection['id'], $book_id]);
        }

        header("Location: ?command=collection");
    }

    public function removeRead() {
        $user = $_SESSION['user_id'];
        if(isset($_POST['type']) && isset($_POST['book_id']) && !empty($_POST['book_id']))
        {
            $type = $_POST['type'];
            $book_id = $_POST['book_id'];
            //conditional to see where a book is being removed form
            if ($type == "Collection" && isset($_POST['list_id'])) {
                $id = $_POST['list_id'];
                //query to remove a book from a collection
                $query = "DELETE FROM bookshelf_collection_books WHERE collection_id = $1 AND book_id = $2;";
                $result = pg_query_params($this->db, $query, [$id, $book_id]);
                //return the user to the page with the collection's books
                header("".join(["Location: ?command=showCollectionBooks&q=", $id]));
                return;
            }
            else if ($type == "Read-List" && isset($_POST['list_id'])) {
                $id = $_POST['list_id'];
                //query to remove a book from a read-list
                $query = "DELETE FROM bookshelf_read_list_books WHERE list_id = $1 AND book_id = $2;";
                $result = pg_query_params($this->db, $query, [$id, $book_id]);
                //return the user to the page with the read-lists books
                header("".join(["Location: ?command=showListBooks&q=", $id]));
                return;
            }
            else if ($type == "Recent Reads")
            {
                //query to remove a book from the user's recent reads
                $query = "DELETE FROM bookshelf_user_profile WHERE user_id = $1 AND book_id = $2;";
                $result = pg_query_params($this->db, $query, [$user, $book_id]);
                $this->showProfile();
                return;
            }
        }
    }

    public function deleteData() {
        $user = $_SESSION['user_id'];
        if(isset($_POST['add_type']) && isset($_POST['c_id']))
        {
            $type = $_POST['add_type'];
            $c_id = $_POST['c_id'];
            //conditional to see what post is being removed
            if ($type == "Collection") {
                //query to delete a collection
                $query = "DELETE FROM bookshelf_collections WHERE id = $1;";
                $result = pg_query_params($this->db, $query, [$c_id]);
                $this->showCollections();
                return;
            }
            else if ($type == "Read-List") {
                //query to remove a read-list
                $query = "DELETE FROM bookshelf_read_lists WHERE id = $1;";
                $result = pg_query_params($this->db, $query, [$c_id]);
                $this->showReadLists();
                return;
            }
            else if ($type == "Review")
            {
                //query to remove a review
                $query = "DELETE FROM bookshelf_reviews WHERE id = $1;";
                $result = pg_query_params($this->db, $query, [$c_id]);
                $this->showReviews();
                return;
            }
        }
    }

    public function recentActivity() {
        $user_id = $_SESSION['user_id'];
        //gets all the accounts that the user follows
        $following_ids = $this->getFollowingAccounts($user_id);
        $recent_reviews = [];
        foreach($following_ids as $f_id)
        {
            //query to get the other account's information, recently posted reviews, and book information of the reviews
            $query = "SELECT u.username, b.id, b.title, b.author, b.cover, r.id as review_id, r.review_title, r.stars, r.comment
                FROM bookshelf_reviews r
                JOIN bookshelf_books b ON r.book_id = b.id
                JOIN bookshelf_users u ON r.user_id = u.id
                WHERE r.user_id = $1 AND r.when_posted > now() - interval '2 weeks';";
            $result = pg_query_params($this->db, $query, [$f_id]);
            $reviews = pg_fetch_all($result) ?? [];
            $pfp = $this->getPFP($f_id);

            foreach($reviews as $r)
            {
                //store each review with the owner's pfp
                $recent_reviews[] = ["review" => $r, "pfp" => $pfp];
            }
        }
        return $recent_reviews;
    }

    public function getLikes($collection_id)
    {
        //gets the id of the collection's like list
        $query = "SELECT id FROM bookshelf_likes WHERE collection_id = $1;";
        $result = pg_query_params($this->db, $query, [$collection_id]);
        $likes = pg_fetch_assoc($result);
        
        if (!$likes) {
            //makes a list of likes if one does not exist for the collection
            $query = "INSERT INTO bookshelf_likes (collection_id) VALUES ($1) RETURNING id;";
            $result = pg_query_params($this->db, $query, [$collection_id]);
            $likes = pg_fetch_assoc($result);
        }
        $likes_id = $likes['id'];

        //query to get all the accounts that have liked the collection
        $query = "SELECT * FROM bookshelf_likes_list WHERE likes_id = $1;";
        $result = pg_query_params($this->db, $query, [$likes_id]);
        return pg_fetch_all($result) ?? [];
    }

    public function likeCollection() {
        $user_id = $_SESSION['user_id'];
        if(isset($_POST['c_id']) && !empty($_POST['c_id'])) {
            $returnPage = $_POST['returnCommand'];
            $c_id = $_POST['c_id'];
            //gets all id of all the users that have liked the collection
            $likes = $this->getLikes($c_id);
            $liked_ids = array_column($likes, 'user_id');

            //gets the id of the collection's like list
            $query = "SELECT id FROM bookshelf_likes WHERE collection_id = $1;";
            $result = pg_query_params($this->db, $query, [$c_id]);
            $id= pg_fetch_assoc($result);

            //checks what the like status was before the user pressed the like button
            if(in_array($user_id, $liked_ids))
            {
                //removes the user's like if it was previously liked
                $query = "DELETE FROM bookshelf_likes_list WHERE likes_id = $1 AND user_id = $2;";
                $result = pg_query_params($this->db, $query, [$id['id'], $user_id]);
            }
            else
            {
                //adds the user to the list of accounts that liked the collection if not previously liked
                $query = "INSERT INTO bookshelf_likes_list (likes_id, user_id) VALUES ($1, $2);";
                $result = pg_query_params($this->db, $query, [$id['id'], $user_id]);
            }
            //returns the user to the page they were on when they pressed the collection's like button
            header("".join(["Location: ", $returnPage]));
            return;
        }

        $this->showCollections();
    }

    public function getTotalLikes($collection_id)
    {
        //returns the number of likes
        return count($this->getLikes($collection_id));
    }

}
