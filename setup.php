<?php
$servername = "localhost";
$username = "root";
$password = "Dasun2005#";

// Create connection
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS subagems";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully<br>";
} else {
    echo "Error creating database: " . $conn->error . "<br>";
}

$conn->select_db("subagems");

// Create tables
$tables = [
    "CREATE TABLE IF NOT EXISTS customers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        game_id VARCHAR(50) UNIQUE NOT NULL,
        phone VARCHAR(15) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        gems_count INT NOT NULL,
        image VARCHAR(255),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",
    
    "CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        customer_id INT,
        total_amount DECIMAL(10,2),
        status VARCHAR(20) DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($tables as $sql) {
    if ($conn->query($sql) === TRUE) {
        echo "Table created successfully<br>";
    } else {
        echo "Error creating table: " . $conn->error . "<br>";
    }
}

// Insert products
$products = [
    ["50 Diamonds", "Get 50 premium diamonds for Free Fire", 0.99, 50],
    ["100 Diamonds", "Get 100 premium diamonds for Free Fire", 1.99, 100],
    ["310 Diamonds", "Get 310 premium diamonds for Free Fire", 4.99, 310],
    ["520 Diamonds", "Get 520 premium diamonds for Free Fire", 7.99, 520],
    ["1060 Diamonds", "Get 1060 premium diamonds for Free Fire", 14.99, 1060],
    ["2180 Diamonds", "Get 2180 premium diamonds for Free Fire", 28.99, 2180]
];

foreach ($products as $product) {
    $sql = "INSERT IGNORE INTO products (name, description, price, gems_count) 
            VALUES ('$product[0]', '$product[1]', $product[2], $product[3])";
    if ($conn->query($sql) === TRUE) {
        echo "Product '$product[0]' added<br>";
    }
}

echo "<h2>Setup Complete! <a href='index.php'>Go to Store</a></h2>";
$conn->close();
?>