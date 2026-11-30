<?php echo '<h2>Ejercicio 1</h2>'; ?>
<?php
echo "Formato 1 (d/m/Y): " . date("d/m/Y") . "<br>";
echo "Formato 2 (Y-m-d): " . date("Y-m-d") . "<br>";
echo "Formato 3 (d-m-Y H:i:s): " . date("d-m-Y H:i:s") . "<br>";
echo "Formato 4 (l, j \of F Y): " . date("l, j \of F Y") . "<br>";
echo "Formato 5 (D, d M Y H:i:s): " . date("D, d M Y H:i:s") . "<br>";
echo "Formato 6 (h:i:s A): " . date("h:i:s A") . "<br>";
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 2</h2>'; ?>
<?php
$a = 10;
$b = "Hola mundo";
$c = 0;
$d = 3.1416;
$e = true;
$f = array(1, 2, 3);
$g = null;
echo "Valor: $a → Tipo: " . gettype($a) . "<br>";
echo "Valor: $b → Tipo: " . gettype($b) . "<br>";
echo "Valor: $c → Tipo: " . gettype($c) . "<br>";
echo "Valor: $d → Tipo: " . gettype($d) . "<br>";
echo "Valor: $e → Tipo: " . gettype($e) . "<br>";
echo "Valor: (array) → Tipo: " . gettype($f) . "<br>";
echo "Valor: (null) → Tipo: " . gettype($g) . "<br>";
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 3</h2>'; ?>
<?php
$b = "Hola mundo";
var_dump(isset($b));
echo "<br>";
if (isset($b)) {
    echo "La variable \$b ESTÁ definida.";
} else {
    echo "La variable \$b NO está definida.";
}
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 4</h2>'; ?>
<?php
$b = "Hola mundo";
unset($b);
var_dump(isset($b));
echo "<br>";
if (isset($b)) {
    echo "La variable \$b ESTÁ definida.";
} else {
    echo "La variable \$b NO está definida (fue destruida con unset).";
}
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 5</h2>'; ?>
<?php
$c = 0;
var_dump(empty($c));
echo "<br>";
if (empty($c)) {
    echo "La variable \$c está VACÍA.";
} else {
    echo "La variable \$c NO está vacía.";
}
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 6</h2>'; ?>
<?php
$nombres = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];
echo "<h3>Arreglo original:</h3>";
print_r($nombres);
sort($nombres);
echo "<h3>Después de sort() (ascendente):</h3>";
print_r($nombres);
rsort($nombres);
echo "<h3>Después de rsort() (descendente):</h3>";
print_r($nombres);
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 7</h2>'; ?>
<?php
$prendas = [
    48 => "Camisa",
    75 => "Pantalon",
    26 => "Chaqueta",
    35 => "Gorra",
    45 => "Camiseta",
    22 => "Medias",
    17 => "Correa",
    15 => "Zapatos"
];
echo "<h3>Arreglo original:</h3>";
print_r($prendas);
ksort($prendas);
echo "<h3>Después de ksort() (clave ascendente):</h3>";
print_r($prendas);
krsort($prendas);
echo "<h3>Después de krsort() (clave descendente):</h3>";
print_r($prendas);
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 8</h2>'; ?>
<?php
$cadena = "Devuelve una parte del string definida por los parametros start y length.";
$inicio = strpos($cadena, "definida");
$subcadena = substr($cadena, $inicio, 27);
echo "Subcadena obtenida: " . $subcadena;
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 9</h2>'; ?>
<?php
$frase = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";
echo "Cantidad de caracteres (mb_strlen): " . mb_strlen($frase, "UTF-8") . "<br>";
echo "Cantidad de bytes (strlen): " . strlen($frase) . "<br>";
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 10</h2>'; ?>
<?php
$cadena = "Rosa*Juan*Pedro*Jose";
$arreglo = explode("*", $cadena);
echo "<h3>Arreglo resultante:</h3>";
print_r($arreglo);
echo "<ul>";
foreach ($arreglo as $nombre) {
    echo "<li>$nombre</li>";
}
echo "</ul>";
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 11</h2>'; ?>
<?php
$frase = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.";
$vocales_min = ["a", "e", "i", "o", "u"];
$vocales_may = ["A", "E", "I", "O", "U"];
$resultado = str_replace($vocales_min, $vocales_may, $frase);
echo "Frase original:<br>" . $frase . "<br><br>";
echo "Frase modificada:<br>" . $resultado;
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 12</h2>'; ?>
<?php
$nombre = "Stiven";
echo "ucfirst(): " . ucfirst($nombre) . "<br>";
echo "ucwords(): " . ucwords($nombre) . "<br>";
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 13</h2>'; ?>
<?php
$email = "ALEJANDRO@GMAIL.COM";
echo "Email original: " . $email . "<br>";
echo "Email en minúscula: " . strtolower($email);
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 14</h2>'; ?>
<?php
$nombre = "Stiven";
echo "Total de caracteres: " . strlen($nombre) . "<br>";
$solo_letras = str_replace(" ", "", $nombre);
echo "Solo letras (sin espacios): " . strlen($solo_letras);
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 15</h2>'; ?>
<?php
$email = "Stiven@gmail.com";
$usuario = strstr($email, "@", true);
echo "Email: " . $email . "<br>";
echo "Nombre del correo: " . $usuario;
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 16</h2>'; ?>
<?php
$nombre = "Stiven";
$buscar  = ["a", "e", "i"];
$reemplazar = ["@", "3", "1"];
$resultado = str_replace($buscar, $reemplazar, $nombre);
echo "Original: " . $nombre . "<br>";
echo "Modificado: " . $resultado;
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 17</h2>'; ?>
<?php
$email = "Stiven@gmail.com";
$posicion = strpos($email, "@");
echo "Email: " . $email . "<br>";
echo "La '@' está en la posición: " . $posicion;
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 18</h2>'; ?>
<?php
$peso = 70;
$raiz = sqrt($peso);
echo "Peso: " . $peso . " kg<br>";
echo "Raíz cuadrada del peso: " . $raiz;
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 19</h2>'; ?>
<?php
$nombre = "Stiven";
$ultimos4 = substr($nombre, -4);
echo "Nombre: " . $nombre . "<br>";
echo "Últimos 4 caracteres: " . $ultimos4;
?>

<br><hr><br>

<?php echo '<h2>Ejercicio 20</h2>'; ?>
<?php
$nombres = ["Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro"];
$nombre_buscar = "Pedro";
if (in_array($nombre_buscar, $nombres)) {
    echo "El nombre '" . $nombre_buscar . "' SÍ existe en el vector.";
} else {
    echo "El nombre '" . $nombre_buscar . "' NO existe en el vector.";
}
?>