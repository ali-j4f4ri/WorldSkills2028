<?php
require_once __DIR__ . "/conf/Database.php";

class Api{
    public function register(){
        header("Content-Type: application/json; charset=UTF-8");

        $db = new Database();
        $pdo = $db->connection();
        $method = $_SERVER["REQUEST_METHOD"];
        $input = file_get_contents("php://input");
        $data = json_decode($input, true);
        if ($method !== "POST") {
            http_response_code(405);

            echo json_encode([
                "status" => "error",
                "message" => "Method Not Allowed"
            ]);

            return;
        }
        if($method === "POST"){

            if(!$data){
                echo json_encode(
                    [
                        "status"=> "error",
                        "message"=> "Json is Invalid"
                    ]
                );
                return;
            }

            $username = $data["username"];
            $email = $data["email"];
            $password = $data["password"];

            $password_hash = password_hash($password, PASSWORD_DEFAULT);


            if(!$username || !$email || !$password_hash){
                echo json_encode(
                    [
                        "status"=> "error",
                        "message"=> "username or email or password required"
                    ]
                );
                return;
            }

            $sql = "INSERT INTO users(user,email,password) VALUES (?,?,?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$username, $email, $password_hash]);
            if($stmt->rowCount() > 0){
                echo json_encode(
                    [
                        "status" => "success",
                        "message"=> "user created successfully"
                    ]
                );
                return;
            }

        }
    }


    public function login(){

        header("Content-Type: application/json; charset=UTF-8");

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);

            echo json_encode([
                "status" => "error",
                "message" => "Method Not Allowed"
            ]);

            return;
        }

        $db = new Database();
        $pdo = $db->connection();

        $input = file_get_contents("php://input");
        $data = json_decode($input, true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
            http_response_code(400);

            echo json_encode([
                "status" => "error",
                "message" => "JSON is Invalid",
                "debug" => json_last_error_msg()
            ]);

            return;
        }

        $username = $data["username"] ?? null;
        $password = $data["password"] ?? null;

        if (!$username || !$password) {
            http_response_code(422);

            echo json_encode([
                "status" => "error",
                "message" => "Fields are required"
            ]);

            return;
        }

        $sql = "SELECT * FROM users WHERE user = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || !password_verify($password, $user["password"])) {
            http_response_code(401);

            echo json_encode([
                "status" => "error",
                "message" => "Invalid username or password"
            ]);

            return;
        }

        http_response_code(200);

        echo json_encode([
            "status" => "success",
            "message" => "Login is OK",
            "data" => [
                "id" => $user["id"],
                "username" => $user["user"],
                "email" => $user["email"]
            ]
        ]);
    }

    public function create_post(){
        header("Content-Type: application/json; charset=UTF-8");
        $db = new Database();
        $pdo = $db->connection();
        $input = file_get_contents("php://input");
        $data = json_decode($input, true);  
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);

            echo json_encode([
                "status" => "error",
                "message" => "Method Not Allowed"
            ]);

            return;
        }

        $title = trim($data["title"] ?? "");
        $content = trim($data["content"] ?? "");
        $author = trim($data["author"] ?? "");

        if ($title === "" || $content === "" || $author === "") {
            http_response_code(422);

            echo json_encode([
                "status" => "error",
                "message" => "All fields are required"
            ]);

            return;
        }

    $sql = "INSERT INTO posts(title,content,author) VALUES (?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$title,$content,$author]);
    $post_id = $pdo->lastInsertId();

    http_response_code(201);

    echo json_encode([
        "status" => "success",
        "message" => "Post Created",
        "data" => [
            "id" => $post_id,
            "title" => $title,
            "author" => $author,
            "content" => $content
        ]
    ]);
    }

    public function read_posts(){
        header("Content-Type: application/json; charset=UTF-8");

        $db = new Database();
        $pdo = $db->connection();
        $method = $_SERVER["REQUEST_METHOD"];
        $input = file_get_contents("php://input");
        $data = json_decode($input, true);


        if($method === "GET"){
            $sql = "SELECT * FROM posts ORDER BY created_at DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();

            $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

            http_response_code(200);

            echo json_encode([
                "status" => "success",
                "message" => "Posts Retrieved Successfully",
                "data" => $posts
            ]);


        }
    }
}
