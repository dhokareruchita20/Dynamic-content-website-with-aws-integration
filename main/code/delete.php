<?php
session_set_cookie_params([
    'httponly' => true,
    'secure' => false,
    'samesite' => 'Strict'
]);

session_start();

if (!isset($_SESSION["admin_logged_in"]) || $_SESSION["admin_logged_in"] !== true) {
    header("Location: login.php");
    exit;
}

require __DIR__ . '/vendor/autoload.php';
use Aws\S3\S3Client;

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request.");
}
if (
    empty($_SESSION["csrf_token"]) ||
    empty($_POST["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    http_response_code(403);
    exit("Invalid security token.");
}
$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

if (!$id) {
    exit("Invalid image ID.");
}

$config = require "/var/www/private/db_config.php";

$conn = new mysqli(
    $config["host"],
    $config["username"],
    $config["password"],
    $config["dbname"],
    $config["port"]
);

if ($conn->connect_error) {
    exit("Database connection failed.");
}

$stmt = $conn->prepare("SELECT s3url FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();

if (!$row) {
    exit("Image record not found.");
}

$bucket = "ruchi-dynamic-image-storage-2026";
$prefix = "s3://" . $bucket . "/";

if (strpos($row["s3url"], $prefix) !== 0) {
    exit("Invalid S3 image path.");
}

$key = substr($row["s3url"], strlen($prefix));

try {
    $s3 = new S3Client([
        "version" => "latest",
        "region" => "ap-south-1"
    ]);

    // Delete image from S3
    $s3->deleteObject([
        "Bucket" => $bucket,
        "Key" => $key
    ]);

    // Delete record from RDS
    $delete = $conn->prepare("DELETE FROM posts WHERE id = ?");
    $delete->bind_param("i", $id);
    $delete->execute();
    $delete->close();

    $conn->close();

    header("Location: gallery.php?deleted=1");
    exit;

} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo "Delete failed. Please check server logs.";
}
?>

