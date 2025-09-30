<?php

// =======================================================
// 1. Membuat variabel array dan meng-encode-nya ke format JSON
// =======================================================

// Array Asosiatif (PHP Array)
$data_array = [
    "mahasiswa" => "M Hidayatullah Putra Hartanto",
    "nim" => "g231220157",
    "jurusan" => "Teknik Informatika",
    "nilai" => [
        "PW" => 90,
        "Basis_Data" => 85
    ]
];

// Encode array ke string format JSON
$json_encoded = json_encode($data_array, JSON_PRETTY_PRINT); // JSON_PRETTY_PRINT agar output mudah dibaca

echo "## 1. Array ke JSON (Encode)\n";
echo "---------------------------------\n";
echo "### Array Awal (PHP Array):\n";
print_r($data_array);

echo "### JSON Hasil Encode:\n";
echo $json_encoded . "\n\n";

// =======================================================
// 2. Decode JSON ke PHP Object dan PHP Array, lalu akses nilainya
// =======================================================

$data_json_str = '{
    "nama_matkul": "Pemrograman Web",
    "kode_matkul": "G231251-1871",
    "sks": 3,
    "dosen": "Dicky Yudha Pratama, M.Kom"
}';

echo "## 2. Decode JSON dan Akses Nilai\n";
echo "---------------------------------\n";
echo "### JSON Awal:\n";
echo $data_json_str . "\n\n";
$php_object = json_decode($data_json_str);


$php_array = json_decode($data_json_str, true);

echo "---
### Akses Nilai dari PHP OBJECT:\n";
echo "Nama Matkul: " . $php_object->nama_matkul . "\n";
echo "Dosen Pengampu: " . $php_object->dosen . "\n\n";

echo "---
### Akses Nilai dari PHP ARRAY:\n";
echo "Kode Matkul: " . $php_array['kode_matkul'] . "\n";
echo "Jumlah SKS: " . $php_array['sks'] . "\n";

?>