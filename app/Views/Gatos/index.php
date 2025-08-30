<h1 class="text-h1">Gatos</h1>
<a href="<?= BASE_URL ?>/Gatos/crear">Agregar nueva</a>
<ul>
<?php foreach ($gatos as $g): ?>
    <li>
        <?= $g['nombre'] ?> (<?= $g['raza'] ?>) - 
        <a href="<?= BASE_URL ?>/Gatos/editar/<?= $g['id'] ?>">Editar</a> | 
        <a href="<?= BASE_URL ?>/Gatos/eliminar/<?= $g['id'] ?>">Eliminar</a>
    </li>
<?php endforeach; ?>
</ul>
