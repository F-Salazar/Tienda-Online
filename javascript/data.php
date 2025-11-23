<?php
// Definición de la matriz de productos en PHP
$products = array(
    // Productos
    array(
        'id' => 1,
        'img' => 'recursos/monitorelg23.webp',
        'name' => 'MonitorLG Ultragear',
        'desc' => 'Pantalla 23.8" Full HD',
        'price' => 221.47,
        'category' => 'monitores',
    ),
    array(
        'id' => 2,
        'img' => 'recursos/monitorlg28.jpg',
        'name' => '¡MonitorLG Dualup Ergo!',
        'desc' => 'Monitor LG 27.6" 100v/240v',
        'price' => 863.58,
        'category' => 'monitores',
    ),
    array(
        'id' => 3,
        'img' => 'recursos/monitorlg23.webp',
        'name' => 'MonitorLG 24mp400',
        'desc' => 'Monitor LG 23.8" LCD',
        'price' => 140.03,
        'category' => 'monitores',
    ),
    array(
        'id' => 4,
        'img' => 'recursos/monitordell23.webp',
        'name' => 'MonitorDell P2422H',
        'desc' => 'Monitor Dell 23.8" 100v/240v',
        'price' => 321.42,
        'category' => 'monitores',
    ),
    array(
        'id' => 5,
        'img' => 'recursos/monitordell14.webp',
        'name' => 'MonitorDell C1422h',
        'desc' => 'Monitor Portatil Dell 14" Full HD',
        'price' => 449.04,
        'category' => 'monitores',
    ),
    array(
        'id' => 6,
        'img' => 'recursos/monitorsansumg27.webp',
        'name' => 'MonitorSansumg',
        'desc' => 'Monitor Sansumg curvo 27" Fhd 1800r',
        'price' => 189.01,
        'category' => 'monitores',
    ),
    array(
        'id' => 7,
        'img' => 'recursos/monitorlg38.webp',
        'name' => 'MonitorLG UltraWide',
        'desc' => 'Monitor Gamer LG 37.5" curvo',
        'price' => 1616.53,
        'category' => 'monitores',
    ),
    // escritorio
    array(
        'id' => 8,
        'img' => 'recursos/escritorio1.webp',
        'name' => 'PC Gamer',
        'desc' => 'Chasis, Procesador Ryzen5 5600g vega 7, almacenamiento 1T, Ram 16gb, monitor Led 22", teclado+mouse',
        'price' => 531.76,
        'category' => 'escritorio',
    ),
    array(
        'id' => 9,
        'img' => 'recursos/escritorio2.webp',
        'name' => 'Torre Gaming',
        'desc' => 'Chasis: Ryzen5 5600g, Ram 16gb, SSD 512gb, Board A320',
        'price' => 470.31,
        'category' => 'escritorio',
        'recommended' => true,
    ),
    array(
        'id' => 10,
        'img' => 'recursos/escritorio3.webp',
        'name' => 'Torre Gaming2',
        'desc' => 'Chasis: Ryzen7 5700g vega 8, SSD 480gb, Ram 32gb',
        'price' => 614.46,
        'category' => 'escritorio',
    ),
    array(
        'id' => 11,
        'img' => 'recursos/escritorio4.webp',
        'name' => 'Todo En uno Lenovo',
        'desc' => 'Intel Core I5 10400t, SSD 256gb, Ram 12gb',
        'price' => 685.36,
        'category' => 'escritorio',
    ),
    // perefericos
    array(
        'id' => 12,
        'img' => 'recursos/pereferico1.png',
        'name' => 'Mouse Logitech',
        'desc' => 'Logitech G series Lightsync G203 negro',
        'price' => 23,
        'category' => 'perefericos',
    ),
    array(
        'id' => 13,
        'img' => 'recursos/pereferico2.png',
        'name' => 'Mouse Inalambrico',
        'desc' => 'Logitech Serie G Lightspeed G305 blue',
        'price' => 40.71,
        'category' => 'perefericos',
        'recommended' => true,
    ),
    array(
        'id' => 14,
        'img' => 'recursos/pereferico3.png',
        'name' => 'Teclado Gamer',
        'desc' => 'Teclado Mecanico T-dagger T-gk310-rd Naxos',
        'price' => 42.54,
        'category' => 'perefericos',
    ),
    array(
        'id' => 15,
        'img' => 'recursos/pereferico4.jpeg',
        'name' => 'Combo',
        'desc' => 'Teclado + mouse gamer Weibo WB-550',
        'price' => 9.78,
        'category' => 'perefericos',
    ),
);

// Función para obtener los productos populares
function mostPopularProducts() {
    global $products;
    $popularProducts = array();
    for ($i = 0; $i < 16; $i++) {
        if ($i % 2 == 0) {
            $popularProducts[] = $products[$i];
        }
    }
    return $popularProducts;
}
?>
