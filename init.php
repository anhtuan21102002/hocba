<?php
// init.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/config.php';

function is_logged_in(){ return isset($_SESSION['user']); }
function current_user(){ return $_SESSION['user'] ?? null; }
function require_login(){
    if(!is_logged_in()){
        header('Location: login.php'); exit;
    }
}
function require_role($role){
    $u = current_user();
    if(!$u || $u['role'] !== $role){
        header('Location: index.php'); exit;
    }
}
