<?php 
 // hash_demo.php - Mencoba password_hash() dan password_verify() 
 $password = "rahasia123"; 
// Membuat dua hash dari password yang berbeda
$password = "Rahasia123";
 $hash1 = password_hash($password, PASSWORD_DEFAULT); 
 $hash2 = password_hash($password, PASSWORD_DEFAULT); 
  
 echo "Password asli : " . htmlspecialchars($password) . "<br>"; 
 echo "Hash pertama  : " . htmlspecialchars($hash1) . "<br>"; 
 echo "Hash kedua    : " . htmlspecialchars($hash2) . "<br>"; 
 echo "Panjang hash  : " . strlen($hash1) . " karakter<br><br>"; 
 
 echo "Verifikasi 'rahasia123' : "; 
 echo password_verify("rahasia123", $hash1) ? "COCOK" : "TIDAK COCOK"; 
 
 echo "<br>Verifikasi 'salah' : "; 
 echo password_verify("salah", $hash1) ? "COCOK" : "TIDAK COCOK";
 
 // Kode Tambahan 
 echo "<br>Verifikasi 'Rahasia123' : ";
echo password_verify("Rahasia123", $hash1) ? "COCOK" : "TIDAK COCOK";
?>