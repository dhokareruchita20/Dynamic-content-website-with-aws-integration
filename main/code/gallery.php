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
if (empty($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
require __DIR__ . '/vendor/autoload.php';
use Aws\S3\S3Client;

$config = require "/var/www/private/db_config.php";

$conn = new mysqli(
    $config["host"],
    $config["username"],
    $config["password"],
    $config["dbname"],
    $config["port"]
);

if ($conn->connect_error) {
    die("Database connection failed.");
}

$s3 = new S3Client([
    "version" => "latest",
    "region" => "ap-south-1"
]);

$bucket = "ruchi-dynamic-image-storage-2026";

$search = trim($_GET["search"] ?? "");

$stmt = $conn->prepare(
    "SELECT * FROM posts WHERE name LIKE ? ORDER BY id DESC"
);

$searchTerm = "%" . $search . "%";
$stmt->bind_param("s", $searchTerm);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Image Gallery</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 25px;
        }

        h1 {
            text-align: center;
            color: #222;
        }

        .search-box {
            text-align: center;
            margin: 25px 0;
        }

        input {
            padding: 12px;
            width: 280px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        button {
            padding: 12px 20px;
            background: #222;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .table-container {
            overflow-x: auto;
            background: white;
            padding: 15px;
            border-radius: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
            overflow-wrap: anywhere;
        }

        th {
            background: #222;
            color: white;
        }

        img {
            width: 100px;
            height: 90px;
            object-fit: cover;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<h1>Dynamic Image Gallery</h1>
<div style="text-align:right; margin-bottom:20px;">
    <a href="logout.php"
       style="background:#dc3545;color:white;padding:10px 20px;
       text-decoration:none;border-radius:5px;">
       Logout
    </a>
</div>
<div class="search-box">
    <form method="GET">
        <input
            type="text"
            name="search"
            placeholder="Search by name..."
            value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit">Search</button>

        <a href="gallery.php">Show All</a>
    </form>
</div>

<h2>All Database Records</h2>

<div class="table-container">

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>S3 URL</th>
    <th>CDN URL</th>
    <th>Image</th>
    <th>Action</th>
</tr>

<?php while ($row = $result->fetch_assoc()):

    $imageUrl = "";

    $prefix = "s3://" . $bucket . "/";

    if (strpos($row["s3url"], $prefix) === 0) {

        $key = substr($row["s3url"], strlen($prefix));

        try {
            $cmd = $s3->getCommand("GetObject", [
                "Bucket" => $bucket,
                "Key" => $key
            ]);

            $request = $s3->createPresignedRequest(
                $cmd,
                "+1 hour"
            );

            $imageUrl = (string) $request->getUri();

        } catch (Throwable $e) {
            error_log($e->getMessage());
        }
    }
?>

<tr>
    <td><?= (int)$row["id"] ?></td>

    <td><?= htmlspecialchars($row["name"]) ?></td>

    <td><?= htmlspecialchars($row["s3url"]) ?></td>

    <td><?= htmlspecialchars($row["cdnurl"] ?? "") ?></td>

    <td>
        <?php if ($imageUrl !== ""): ?>
            <img src="<?= htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') ?>">
        <?php else: ?>
            Image unavailable
        <?php endif; ?>
    </td>
<td>
    <form method="POST" action="delete.php"
          onsubmit="return confirm('Are you sure you want to delete this image?');">

        <input type="hidden" name="id"
               value="<?= (int)$row['id'] ?>">

        <input type="hidden" name="csrf_token"
               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

        <button type="submit"
                style="background:red;color:white;padding:10px;border:0;border-radius:5px;">
            Delete
        </button>
    </form>
</td>
</tr>

<?php endwhile; ?>

</table>

</div>

<?php
$stmt->close();
$conn->close();
?>

</body>
</html>
