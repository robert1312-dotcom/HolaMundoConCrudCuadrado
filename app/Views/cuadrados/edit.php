<?php /** @var array $mensaje */ ?>
<div class="container">
    <h1>Editar Cuadrado</h1>

    <?php if (isset($error)): ?>
        <div class="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif ?>

    <form action="<?= BASE_URL ?>/cuadrados/update" method="post" class="form">
        <input type="hidden" name="id" value="<?= htmlspecialchars($cuadrado['id_cuadrado']) ?>">

        <div>
            <label for="lado">Lado del Cuadrado (unidades):</label>
            <input type="text" id="lado" name="lado" required 
                   value="<?= htmlspecialchars($cuadrado['lado']) ?>">
        </div>

        <div>
            <label for="detalle">Detalle (opcional):</label>
            <textarea id="detalle" name="detalle"><?= htmlspecialchars($cuadrado['detalle']) ?></textarea>
        </div>

        <div>
            <label for="fecha">Fecha:</label>
            <input type="date" id="fecha" name="fecha" required 
                   value="<?= htmlspecialchars($cuadrado['fecha']) ?>">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Guardar Cambios</button>
            <a href="<?= BASE_URL ?>/cuadrados/show?id=<?= $cuadrado['id_cuadrado'] ?>" class="btn">Cancelar</a>
        </div>
    </form>
</div>
