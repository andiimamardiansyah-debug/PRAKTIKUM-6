<?php
echo "<h2>Tugas Praktikum PHP Dasar</h2>";

$deretA = [4, 6, 9, 13, 18];
$selisih = 5;
for($i = 0; $i < 2; $i++){
    $selisih += 1;
    $deretA[] = end($deretA) + $selisih;
}
echo "<h3>a. Deret: " . implode(" ", $deretA) . "</h3>";

$deretB = [2, 2, 3, 3, 4];
$angkaTerakhir = end($deretB);
$deretB[] = $angkaTerakhir;
$deretB[] = $angkaTerakhir + 1;
echo "<h3>b. Deret: " . implode(" ", $deretB) . "</h3>";

$deretC = [1, 9, 2, 10, 3];
$angka1 = 4;
$angka2 = 11;
$deretC[] = $angka2;
$deretC[] = $angka1;
echo "<h3>c. Deret: " . implode(" ", $deretC) . "</h3>";
?>
