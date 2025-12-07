<?php

require_once 'Database.php';

class PostManager {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    //================== GET /posts==================//
    public function getAllPosts() {
        $stmt = $this->db->prepare("SELECT id, title, body, created_at FROM posts ORDER BY created_at DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    //================== POST /posts=================//
    public function createPost($title, $body) {
        $stmt = $this->db->prepare("INSERT INTO posts (title, body) VALUES (?, ?)");
        return $stmt->execute([$title, $body]);
    }

    //==================== DELETE /posts/:id ==================//
    public function deletePost($id) {
        $stmt = $this->db->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->rowCount(); 
    }
}