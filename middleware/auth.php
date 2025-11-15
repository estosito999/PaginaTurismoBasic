<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__.'/../config/url.php';

function is_logged(){ return !empty($_SESSION['user']); }
function current_user(){ return $_SESSION['user'] ?? null; }

function require_login(){
  if (!is_logged()){
    header("Location: " . url('login.php?m=login_required'));
    exit;
  }
}

function require_editor_or_admin(){
  require_login();
  $role = (int)($_SESSION['user']['id_r'] ?? 1);
  if (!in_array($role,[2,3],true)){
    header("Location: " . url('dashboard.php?m=forbidden'));
    exit;
  }
}

/* NUEVA: solo administradores (id_r = 3) */
function require_admin(){
  require_login();
  $role = (int)($_SESSION['user']['id_r'] ?? 1);
  if ($role !== 3){
    header("Location: " . url('dashboard.php?m=admin_only'));
    exit;
  }
}
function is_editor_or_admin(){
  if (!is_logged()) return false;
  $role = (int)($_SESSION['user']['id_r'] ?? 1);
  return in_array($role,[2,3],true);
}