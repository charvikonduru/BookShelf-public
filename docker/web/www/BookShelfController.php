<?php

class BookShelfController {

    private $user, $db;

    /**
     * Constructor
     */
    public function __construct($input) {
        // Start the session
        session_start();

        $this->input = $input;

        try {
            $this->db = pg_connect("host=db dbname=bookshelf_main user=root password=password1!");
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
        // Get the command
        $command = $_POST["command"] ?? $_GET["command"] ?? "login";

        switch($command) {
            case "login":
                $this->login();
                break;
            case "createUser":
                $this->createUser();
                break;
            case "logout":
                $this->logout();
                $this->login();
                break;
            case "home":
                $this->showHome();
                break;
            case "collection":
                $this->showCollections();
                break;
            case "addCollection":
                $this->addCollection();
                break;
            case "profile":
                $this->showProfile();
                break;
            case "read-list":
                $this->showReadLists();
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
        } 
    }

    /**
     * Login function. 
     */
    public function login() {
        //verify email and password
        if (isset($_POST["usr"]) && isset($_POST["psw"]) &&
        !empty($_POST["usr"]) && !empty($_POST["psw"])) {
            $username = $_POST["usr"];

            $query = "SELECT * FROM users WHERE username = $1";
            $result = pg_query_params($this->db, $query, [$username]);
            $this->user = pg_fetch_assoc($result);

            if(!$this->user) {
                $this->showLogin("Account does not exist. Click the button below to create an account");
                return;
            }
            else if(!password_verify($_POST["psw"], $this->user["passwd"]))
            {
                $this->showLogin("Incorrect Password");
                return;
            }
            $_SESSION["username"] = $this->user["username"];
            //for when we have other session info to store
            //need to figure out cookies still
            //$this->initialize();

            //redirect to home page with a header
            header("Location: ?command=home");
            return;
        }

        $this->showLogin("");
    }

    /**
     * Logout function. 
     */
    public function logout() {
        // Destroy the session
        session_destroy();

        // Start a new session.
        session_start();
    }

    public function showLogin($message = "") {
        include("templates/login.php");
    }

    public function showHome($message = "") {
        include("templates/home.php");
    }

    public function showCollections($message = "") {
        include("templates/collections.php");
    }

    public function showProfile($message = "") {
        include("templates/profile.php");
    }

    public function showReadLists($message = "") {
        include("templates/read-list.php");
    }

    public function showReviews($message = "") {
        include("templates/reviews.php");
    }

    public function createUser()
    {
        if (isset($_POST["usr"]) && isset($_POST["psw"]) &&
        !empty($_POST["usr"]) && !empty($_POST["psw"])) {
            $username = $_POST["usr"];

            $query = "SELECT * FROM users WHERE username = $1";
            $result = pg_query_params($this->db, $query, [$username]);
            $this->user = pg_fetch_assoc($result);

            if(!$this->user) {
                //insert user into users table
                $query = "INSERT INTO users (username, passwd, account_created) VALUES ($1, $2, NOW());";
                $result = pg_query_params($this->db, $query, [$username, password_hash($_POST["psw"], PASSWORD_DEFAULT)]);
            }
            else
            {   
                $this->showLogin("Username already taken/Account already exists");
                return;
            }
            $_SESSION["username"] = $username;
            //for when we have other session info to store
            //need to figure out cookies still
            //$this->initialize();

            //redirect to home page with a header
            header("Location: ?command=home");
            return;
        }

        $this->showLogin("Enter username and password to create account");
    }

    public function addCollection() {
        //will link to addCollection page to get collection info (title, books)
        $user = $_SESSION["username"];
        if(isset($_POST["title"]) && !empty($_POST["title"]))
        {
            //ensure user doesnt already have a collection by this name?
            $title = $_POST["title"];
            $query = "INSERT INTO collections (username, title, likes) VALUES ($1, $2, 0);";
            $result = pg_query_params($this->db, $query, [$user, $title]);
            //later link to page to add books to collection
            include("templates/collections.php");
            return;
        }
       
        include("templates/addCollections.php");
    }

    public function addList() {
        //will link to addList page to get read-list info (title, books)
        $user = $_SESSION["username"];
        if(isset($_POST["title"]) && !empty($_POST["title"]))
        {
            //ensure user doesnt already have a read-list by this name?
            $title = $_POST["title"];
            $query = "INSERT INTO read_lists (username, title) VALUES ($1, $2);";
            $result = pg_query_params($this->db, $query, [$user, $title]);
            //later link to page to add books to read-list
            include("templates/read-list.php");
            return;
        }
       
        include("templates/addList.php");
    }

    public function addReview() {
        //will link to addCollection page to get read-list info (title, books)
        $user = $_SESSION["username"];
        //need to get book info then change if condition
        if(isset($_POST["title"]) && !empty($_POST["title"]))
        {
            $comment = $_POST["comment"];
            $query = "INSERT INTO reviews (username, book_id, stars, comment) VALUES ($1, $2, $3, $4);";
            //get stars 
            //$result = pg_query_params($this->db, $query, [$user, $, $, $comment]);
            include("templates/reviews.php");
            return;
        }
       
        include("templates/addReview.php");
    }
}
