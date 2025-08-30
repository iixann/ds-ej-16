<h1>Editar Gato</h1>
<form action="<?= BASE_URL ?>/Gatos/actualizar/<?= $gato['id'] ?>" method="POST">
    Nombre: <input name="nombre" value="<?= $gato['nombre'] ?>"><br>
    Email: <input name="raza" value="<?= $gato['raza'] ?>"><br>
    <button type="submit">Actualizar</button>
</form>
