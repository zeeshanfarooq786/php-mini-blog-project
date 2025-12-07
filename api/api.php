<?php
header('Content-Type: application/json');

require_once '../config/config.php';
require_once '../core/Database.php';
require_once '../core/PostManager.php';
$postManager = new PostManager();

// =================== Helper Functions =========================//

function respond($data, $statusCode = 200) {
    http_response_code($statusCode);
    echo json_encode($data);
    exit;
}

function handleError($message, $statusCode = 400) {
    respond(['error' => $message], $statusCode);
}

// ========================== Validation Function ================ //

function validatePostData($data) {
    if (empty($data['title'])) {
        return "Title is required.";
    }
    if (strlen($data['body']) < 10) { 
        return "Body must be at least 10 characters long.";
    }
    return true;
}

// ======================= Main Routing =====================//

$method = $_SERVER['REQUEST_METHOD'];
$requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$pathParts = explode('/', trim($requestUri, '/'));


$apiIndex = array_search('api.php', $pathParts);
if ($apiIndex !== false) {
    $pathParts = array_slice($pathParts, $apiIndex + 1);
} else {
    if (strpos($requestUri, 'posts') === false) {
         handleError("Not Found", 404);
    }
}


//=================Simple routing: expects /api.php/posts or /api.php/posts/123 =====================//

if (in_array('posts', $pathParts)) {
    $postId = null;
    $pathIndex = array_search('posts', $pathParts);
    if (isset($pathParts[$pathIndex + 1]) && is_numeric($pathParts[$pathIndex + 1])) {
        $postId = (int) $pathParts[$pathIndex + 1];
    }
    
    switch ($method) {
        case 'GET':
            //= ===============>GET /posts
            respond($postManager->getAllPosts());
            break;

        case 'POST':
            //================> POST /posts
            $data = json_decode(file_get_contents('php://input'), true);
            
            $validationResult = validatePostData($data);
            if ($validationResult !== true) {
                handleError($validationResult, 422); 
            }
            
            if ($postManager->createPost($data['title'], $data['body'])) {
                respond(['message' => 'Post created successfully!'], 201);
            } else {
                handleError("Failed to create post.", 500);
            }
            break;

        case 'DELETE':
            // DELETE ================> /posts/:id
            if (!$postId) {
                handleError("Post ID is required for deletion.", 400);
            }
            if ($postManager->deletePost($postId)) {
                respond(['message' => 'Post deleted successfully!']);
            } else {
                handleError("Post not found or could not be deleted.", 404);
            }
            break;

        default:
            handleError("Method Not Allowed", 405);
            break;
    }
}

handleError("Endpoint Not Found", 404);