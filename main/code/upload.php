
<?php
require __DIR__ . '/vendor/autoload.php';

use Aws\S3\S3Client;

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    exit("Invalid request");
}

$name = trim($_POST["name"] ?? "");

if ($name === "" || !isset($_FILES["anyfile"])) {
    exit("Name and image are required.");
}

$file = $_FILES["anyfile"];

if ($file["error"] !== UPLOAD_ERR_OK) {
    exit("File upload error.");
}

if ($file["size"] > 10 * 1024 * 1024) {
    exit("Maximum file size is 10 MB.");
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file["tmp_name"]);

$allowed = [
    "image/jpeg" => "jpg",
    "image/png"  => "png",
    "image/gif"  => "gif"
];

if (!isset($allowed[$mime])) {
    exit("Only JPG, PNG and GIF images are allowed.");
}

$extension = $allowed[$mime];
$filename = bin2hex(random_bytes(16)) . "." . $extension;

$localPath = __DIR__ . "/uploads/" . $filename;

if (!move_uploaded_file($file["tmp_name"], $localPath)) {
    exit("Could not save uploaded file.");
}

try {
    // AWS credentials are automatically obtained from EC2 IAM Role.
    $s3 = new S3Client([
        "version" => "latest",
        "region"  => "ap-south-1"
    ]);

    $bucket = "ruchi-dynamic-image-storage-2026";

    $s3->putObject([
        "Bucket"      => $bucket,
        "Key"         => $filename,
        "SourceFile"  => $localPath,
        "ContentType" => $mime
    ]);

    $config = require "/var/www/private/db_config.php";

    $conn = new mysqli(
        $config["host"],
        $config["username"],
        $config["password"],
        $config["dbname"],
        $config["port"]
    );

    if ($conn->connect_error) {
        throw new Exception("Database connection failed.");
    }

    $s3url = "s3://" . $bucket . "/" . $filename;
$cmd = $s3->getCommand('GetObject', [
    'Bucket' => $bucket,
    'Key' => $filename
]);

$request = $s3->createPresignedRequest($cmd, '+1 hour');
$imageUrl = (string) $request->getUri();
    $cdnurl = "";

    $stmt = $conn->prepare(
        "INSERT INTO posts (name, s3url, cdnurl) VALUES (?, ?, ?)"
    );

    $stmt->bind_param("sss", $name, $s3url, $cdnurl);
    $stmt->execute();

    echo "Image uploaded successfully!<br>";
echo "Database record saved successfully!<br>";
echo "<img src='" . htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') . "' width='300'>";

    $stmt->close();
    $conn->close();

    unlink($localPath);

} catch (Throwable $e) {
    if (file_exists($localPath)) {
        unlink($localPath);
    }

    error_log($e->getMessage());
    http_response_code(500);
    echo "Upload failed. Please check server logs.";
}
?>
