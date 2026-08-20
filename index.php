<?php
//  variabel
$nama ="jeremy";
echo "halo nama saya $nama";

// if/loops 
$umur = 25;
echo  "<br>";
if ($umur<30) {
    echo "nama saya $nama, umur saya $umur";
} else {
    echo "nama saya $nama dan terlalu tua umur saya $umur";
    
}
$list_buah = ['anggur','durian','apple'];

foreach ($list_buah as $key => $buah) {
    echo "<br>";
    echo "$key.$buah";
}
function greetFunction($name)  {
        echo "hello $name";
}

echo "<br>";
greetFunction("jeremy");



?>