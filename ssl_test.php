<?php
$caPath = 'C:\\xampp\\php\\extras\\ssl\\cacert.pem';

echo "Archivo existe: " . (file_exists($caPath) ? 'SÍ' : 'NO') . "<br>";
echo "Legible: " . (is_readable($caPath) ? 'SÍ' : 'NO') . "<br>";
echo "Tamaño: " . filesize($caPath) . " bytes<br>";
echo "curl.cainfo en php.ini: " . ini_get('curl.cainfo') . "<br>";
echo "openssl.cafile en php.ini: " . ini_get('openssl.cafile') . "<br>";