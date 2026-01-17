<?php
// config/s3.example.php
// Copy file ini menjadi 's3.php' lalu isi kredensial kamu
require_once __DIR__ . '/../vendor/autoload.php';

use Aws\S3\S3Client;
use Aws\Exception\AwsException;

$s3Config = [
    'region'  => 'ap-southeast-1',
    'version' => 'latest',
    'credentials' => [
        'key'    => 'YOUR_AWS_KEY_HERE',
        'secret' => 'YOUR_AWS_SECRET_HERE',
    ],
];

$bucketName = 'your-bucket-name';

try {
    $s3 = new S3Client($s3Config);
} catch (AwsException $e) {
    die("Error menginisialisasi S3: " . $e->getMessage());
}
