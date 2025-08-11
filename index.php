<?php
// =================================
// FUNCIONES DE LOS EJERCICIOS
// =================================

// 1. Height Checker
function heightChecker($heights) {
    $expected = $heights;
    sort($expected);
    $count = 0;
    for ($i = 0; $i < count($heights); $i++) {
        if ($heights[$i] !== $expected[$i]) $count++;
    }
    return $count;
}

// 2. Insertion Sort - Part 1
function insertionSortPart1($arr) {
    $n = count($arr);
    $last = $arr[$n - 1];
    $i = $n - 2;
    $steps = [];
    while ($i >= 0 && $arr[$i] > $last) {
        $arr[$i + 1] = $arr[$i];
        $steps[] = implode(" ", $arr);
        $i--;
    }
    $arr[$i + 1] = $last;
    $steps[] = implode(" ", $arr);
    return implode("\n", $steps);
}

// 3. Binary Search
function binarySearch($nums, $target) {
    $left = 0; $right = count($nums) - 1;
    while ($left <= $right) {
        $mid = floor(($left + $right) / 2);
        if ($nums[$mid] === $target) return $mid;
        elseif ($nums[$mid] < $target) $left = $mid + 1;
        else $right = $mid - 1;
    }
    return -1;
}

// 4. Happy Number
function isHappy($n) {
    $seen = [];
    while ($n != 1 && !isset($seen[$n])) {
        $seen[$n] = true;
        $n = array_sum(array_map(fn($d) => $d * $d, str_split((string)$n)));
    }
    return $n == 1;
}

// 5. Birthday Cake Candles
function birthdayCakeCandles($candles) {
    $max = max($candles);
    return count(array_filter($candles, fn($c) => $c == $max));
}

// 6. Strong Password
function strongPassword($n, $password) {
    $count = 0;
    if (!preg_match('/[0-9]/', $password)) $count++;
    if (!preg_match('/[a-z]/', $password)) $count++;
    if (!preg_match('/[A-Z]/', $password)) $count++;
    if (!preg_match('/[!@#$%^&*()\-+]/', $password)) $count++;
    return max($count, 6 - $n);
}

// 7. Mars Exploration
function marsExploration($s) {
    $expected = str_repeat("SOS", strlen($s) / 3);
    $count = 0;
    for ($i = 0; $i < strlen($s); $i++) {
        if ($s[$i] !== $expected[$i]) $count++;
    }
    return $count;
}

// 8. Merge Sort
function mergeSort($arr) {
    if (count($arr) <= 1) return $arr;
    $mid = floor(count($arr) / 2);
    $left = mergeSort(array_slice($arr, 0, $mid));
    $right = mergeSort(array_slice($arr, $mid));
    return merge($left, $right);
}
function merge($left, $right) {
    $result = [];
    while (count($left) > 0 && count($right) > 0) {
        if ($left[0] <= $right[0]) $result[] = array_shift($left);
        else $result[] = array_shift($right);
    }
    return array_merge($result, $left, $right);
}

// 9. A Very Big Sum
function aVeryBigSum($arr) {
    return array_sum($arr);
}

// =================================
// PROCESAR FORMULARIO
// =================================
$resultado = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $ejercicio = $_POST["ejercicio"];
    $entrada = trim($_POST["entrada"]);

    switch ($ejercicio) {
        case "height":
            $arr = array_map("intval", explode(",", $entrada));
            $resultado = heightChecker($arr);
            break;
        case "insertion":
            $arr = array_map("intval", explode(",", $entrada));
            $resultado = nl2br(insertionSortPart1($arr));
            break;
        case "binary":
            $partes = explode(";", $entrada);
            $arr = array_map("intval", explode(",", $partes[0]));
            $target = intval($partes[1] ?? 0);
            $resultado = binarySearch($arr, $target);
            break;
        case "happy":
            $resultado = isHappy(intval($entrada)) ? "Es feliz 😀" : "No es feliz 😢";
            break;
        case "candles":
            $arr = array_map("intval", explode(",", $entrada));
            $resultado = birthdayCakeCandles($arr);
            break;
        case "password":
            $partes = explode(";", $entrada);
            $n = intval($partes[0]);
            $pwd = $partes[1] ?? "";
            $resultado = strongPassword($n, $pwd);
            break;
        case "mars":
            $resultado = marsExploration($entrada);
            break;
        case "merge":
            $arr = array_map("intval", explode(",", $entrada));
            $resultado = implode(", ", mergeSort($arr));
            break;
        case "bigsum":
            $arr = array_map("intval", explode(",", $entrada));
            $resultado = aVeryBigSum($arr);
            break;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mini Proyecto PHP - Estructuras de Datos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: auto;
            padding: 20px;
            background: #f9f9f9;
        }
        select, input, button {
            padding: 8px;
            margin-top: 10px;
            width: 100%;
        }
        .resultado {
            background: #eee;
            padding: 10px;
            margin-top: 15px;
            border-left: 4px solid #007BFF;
        }
    </style>
</head>
<body>
    <h1>Mini Proyecto - Ejercicios PHP</h1>
    <form method="POST">
        <label>Selecciona el ejercicio:</label>
        <select name="ejercicio">
            <option value="height">Height Checker</option>
            <option value="insertion">Insertion Sort (Part 1)</option>
            <option value="binary">Binary Search</option>
            <option value="happy">Happy Number</option>
            <option value="candles">Birthday Cake Candles</option>
            <option value="password">Strong Password</option>
            <option value="mars">Mars Exploration</option>
            <option value="merge">Merge Sort</option>
            <option value="bigsum">A Very Big Sum</option>
        </select>

        <label>Entrada:</label>
        <input type="text" name="entrada" placeholder="Ver instrucciones abajo">

        <button type="submit">Ejecutar</button>
    </form>

    <?php if ($resultado !== ""): ?>
        <div class="resultado">
            <strong>Resultado:</strong> <?php echo $resultado; ?>
        </div>
    <?php endif; ?>

    <h3>📌 Formato de Entrada</h3>
    <ul>
        <li><b>Height Checker:</b> lista de enteros (ej: <code>1,1,4,2,1,3</code>)</li>
        <li><b>Insertion Sort:</b> lista de enteros (ej: <code>2,4,6,8,3</code>)</li>
        <li><b>Binary Search:</b> lista;target (ej: <code>-1,0,3,5,9,12;9</code>)</li>
        <li><b>Happy Number:</b> número (ej: <code>19</code>)</li>
        <li><b>Birthday Cake Candles:</b> lista de enteros (ej: <code>3,2,1,3</code>)</li>
        <li><b>Strong Password:</b> longitud;contraseña (ej: <code>3;Ab1</code>)</li>
        <li><b>Mars Exploration:</b> texto recibido (ej: <code>SOSSPSSQSSOR</code>)</li>
        <li><b>Merge Sort:</b> lista de enteros (ej: <code>5,2,9,1,5,6</code>)</li>
        <li><b>A Very Big Sum:</b> lista de enteros grandes (ej: <code>1000000001,1000000002,1000000003</code>)</li>
    </ul>
</body>
</html>
