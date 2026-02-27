<?php
// Generate password hash untuk admin123
$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);
echo "Hash untuk 'admin123': " . $hash . "<br>";

// Test verification
if (password_verify('admin123', $hash)) {
    echo "✅ Verification berhasil<br>";
} else {
    echo "❌ Verification gagal<br>";
}

// Hash untuk staff123
$password2 = 'staff123';
$hash2 = password_hash($password2, PASSWORD_DEFAULT);
echo "Hash untuk 'staff123': " . $hash2 . "<br>";

if (password_verify('staff123', $hash2)) {
    echo "✅ Verification staff berhasil<br>";
} else {
    echo "❌ Verification staff gagal<br>";
}
?>
