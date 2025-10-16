<?php /** @var string|null $error */ ?>

<div class="container">
    <h1>Nuevo Cálculo de Cuadrado</h1>

    <?php if (isset($error)): ?>
        <div class="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif ?>

    <form action="<?= BASE_URL ?>/cuadrados/store" method="post" class="form">
        <div>
            <label for="lado">Lado del Cuadrado (unidades):</label>
            <input type="text" id="lado" name="lado" required 
                   value="<?= htmlspecialchars($_POST['lado'] ?? '') ?>">
        </div>

        <div>
            <label for="detalle">Detalle (opcional):</label>
            <textarea id="detalle" name="detalle"><?= htmlspecialchars($_POST['detalle'] ?? '') ?></textarea>
        </div>

        <div>
            <label for="fecha">Fecha:</label>
            <input type="date" id="fecha" name="fecha" required 
                   value="<?= htmlspecialchars($_POST['fecha'] ?? date('Y-m-d')) ?>">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn">Calcular y Guardar</button>
            <a href="<?= BASE_URL ?>/cuadrados" class="btn">Cancelar</a>
        </div>
    </form>
</div>
