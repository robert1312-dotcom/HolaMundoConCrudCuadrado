<?php /** @var array $mensaje */ ?>

<div class="container">
    <h1>Detalles del Cuadrado</h1>

    <?php if (isset($error)): ?>
        <div class="alert"><?= htmlspecialchars($error) ?></div>
    <?php endif ?>

    <div class="card">
        <div class="card-body">
            <h2>Cuadrado #<?= htmlspecialchars($cuadrado['id_cuadrado']) ?></h2>
            
            <div class="details">
                <p><strong>Lado:</strong> <?= htmlspecialchars($cuadrado['lado']) ?> unidades</p>
                <p><strong>Área:</strong> <?= htmlspecialchars($cuadrado['area']) ?> unidades²</p>
                <p><strong>Perímetro:</strong> <?= htmlspecialchars($cuadrado['perimetro']) ?> unidades</p>
                <p><strong>Fecha:</strong> <?= htmlspecialchars($cuadrado['fecha']) ?></p>
                <?php if ($cuadrado['detalle']): ?>
                    <p><strong>Detalle:</strong> <?= htmlspecialchars($cuadrado['detalle']) ?></p>
                <?php endif ?>
            </div>

            <div class="card-actions">
                <a href="<?= BASE_URL ?>/cuadrados/edit?id=<?= $cuadrado['id_cuadrado'] ?>" class="btn">Editar</a>

                <form action="<?= BASE_URL ?>/cuadrados/delete" method="post" style="display:inline" 
                      onsubmit="return confirm('¿Estás seguro de eliminar este registro?')">
                    <input type="hidden" name="id" value="<?= $cuadrado['id_cuadrado'] ?>">
                    <button type="submit" class="btn btn-danger">Eliminar</button>
                </form>

                <a href="<?= BASE_URL ?>/cuadrados" class="btn">Volver a la lista</a>
            </div>
        </div>
    </div>
</div>
