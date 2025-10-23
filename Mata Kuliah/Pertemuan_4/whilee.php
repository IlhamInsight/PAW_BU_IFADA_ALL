<?php
echo "<===DO WHILE===><br>";

$count = 1;

while ($count <= 10)
{
	echo "Iteration number : " . $count. "<br>";
	$count++;
}

echo "<br><===DO WHILE===><br><br>";

$count_1 = 1;
do
{
	echo "Iteration number : ".$count_1."<br>";
	$count_1++;
}
while ($count_1 >= 10)
	
// perbedaan while sama do while, pengecekan while itu ada diawal, jika kondisi while false maka while tidak akan jalan sama sekali, kalau do while walaupun kondisi false akan tetap menjalankan minimal satu kali setelah kondisi false
?>