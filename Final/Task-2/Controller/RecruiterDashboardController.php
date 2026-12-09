<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if(!isset($_SESSION["loged_in"]) || $_SESSION["loged_in"] !== true)
    {
        header("Location: Login.php");
        exit();
    }

$loggedInUser = $_SESSION["username"] ?? "Recruiter";

// FIX: Profile er data localStorage theke na, DB theke anbo
$profileData = [
    "fullName" => "",
    "email" => "",
    "phone" => "",
    "designation" => "",
    "username" => $loggedInUser,
    "password" => ""
];
try {
    $db = new Database();
    $row = $db->getUserByUsername($loggedInUser);
    if ($row) {
        $profileData["fullName"] = $row["name"] ?? "";
        $profileData["email"] = $row["email"] ?? "";
        $profileData["phone"] = $row["phone"] ?? "";
        $profileData["designation"] = $row["designation"] ?? "";
        $profileData["username"] = $row["username"] ?? $loggedInUser;
    }
} catch (Throwable $e) { /* DB theke na pele khali thakbe */ }
?>
