<?php
/** 
 * @var string $mensaje 
 * @var array $productos
 * */
?>

<h1>Productos</h1>

<?php if ($mensaje): ?>
    <p><?= e($mensaje) ?></p>
<?php endif ?>

<table>
    <?php foreach ($productos as $p): ?>
        <td><?= e($p["nombre"]) ?></td>
        <td><?= e($p["precio"]) ?></td>
    <?php endforeach ?>
</table>