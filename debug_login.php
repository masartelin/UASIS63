<?php
// Test lengkap untuk login
echo "<h3>Test Login Sistem</h3>";

// 1. Test koneksi
echo "<h4>1. Test Koneksi Database:</h4>";
try {
    include_once("koneksi.php");
    echo "✅ Koneksi berhasil<br>";
} catch (Exception $e) {
    echo "❌ Koneksi gagal: " . $e->getMessage() . "<br>";
    exit;
}

// 2. Test database selection
echo "<h4>2. Test Database:</h4>";
$db_selected = mysqli_select_db($koneksi, 'db_resto_nim');
if ($db_selected) {
    echo "✅ Database 'db_resto_nim' selected<br>";
} else {
    echo "❌ Database selection failed: " . mysqli_error($koneksi) . "<br>";
}

// 3. Test tabel users
echo "<h4>3. Test Tabel Users:</h4>";
$query = "SHOW TABLES LIKE 'users'";
$result = mysqli_query($koneksi, $query);
if (mysqli_num_rows($result) > 0) {
    echo "✅ Tabel 'users' ada<br>";
    
    // Test struktur tabel
    $query = "DESCRIBE users";
    $result = mysqli_query($koneksi, $query);
    echo "Struktur tabel:<br>";
    echo "<table border='1'><tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr><td>{$row['Field']}</td><td>{$row['Type']}</td><td>{$row['Null']}</td><td>{$row['Key']}</td></tr>";
    }
    echo "</table>";
    
    // Test data
    $query = "SELECT * FROM users";
    $result = mysqli_query($koneksi, $query);
    $count = mysqli_num_rows($result);
    echo "<br>Jumlah data: $count<br>";
    
    if ($count > 0) {
        echo "<table border='1'><tr><th>ID</th><th>Username</th><th>Password</th></tr>";
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr><td>{$row['id_users']}</td><td>{$row['username']}</td><td>{$row['password']}</td></tr>";
        }
        echo "</table>";
    } else {
        echo "❌ Tabel users kosong<br>";
    }
} else {
    echo "❌ Tabel 'users' tidak ada<br>";
    echo "Silahkan jalankan: <a href='buat_tabel_users_simple.sql'>buat_tabel_users_simple.sql</a><br>";
}

// 4. Test login simulation
echo "<h4>4. Test Login Simulation:</h4>";
$username = 'admin';
$password = 'admin123';

$query = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($koneksi, $query);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo "❌ User '$username' tidak ditemukan<br>";
} else {
    echo "✅ User '$username' ditemukan<br>";
    echo "Password di DB: '{$user['password']}'<br>";
    echo "Password input: '$password'<br>";
    
    if ($password === $user['password']) {
        echo "✅ Password match! Login berhasil<br>";
    } else {
        echo "❌ Password tidak match<br>";
    }
}

// 5. Test session
echo "<h4>5. Test Session:</h4>";
session_start();
$_SESSION['test'] = 'Hello World';
echo "Session test: " . $_SESSION['test'] . "<br>";
session_destroy();
echo "Session destroyed<br>";

echo "<br><h3>Cara Fix:</h3>";
echo "1. Pastikan database 'db_resto_nim' ada<br>";
echo "2. Import SQL: <a href='buat_tabel_users_simple.sql'>buat_tabel_users_simple.sql</a><br>";
echo "3. Test login: <a href='login.php'>login.php</a><br>";
?>
