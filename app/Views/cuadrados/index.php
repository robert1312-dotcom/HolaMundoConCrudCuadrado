<?php /** @var array $mensajes */ ?>

<div class="container">
    <h1>Calculadora de Áreas de Cuadrados</h1>
    <a href="<?= BASE_URL ?>/cuadrados/create" class="btn">Nuevo Cuadrado</a>

    <?php if (empty($cuadrados)): ?>
        <p class="empty">No hay cuadrados registrados.</p>
    <?php else: ?>
        <div class="grid">
            <?php foreach ($cuadrados as $cuadrado): ?>
                <article class="card">
                    <div class="card-body">
                        <h2>Cuadrado #<?= htmlspecialchars($cuadrado['id_cuadrado']) ?></h2>
                        <p><strong>Lado:</strong> <?= htmlspecialchars($cuadrado['lado']) ?> unidades</p>
                        <p><strong>Área:</strong> <?= htmlspecialchars($cuadrado['area']) ?> unidades²</p>
                        <p><strong>Perímetro:</strong> <?= htmlspecialchars($cuadrado['perimetro']) ?> unidades</p>
                        <p><strong>Fecha:</strong> <?= htmlspecialchars($cuadrado['fecha']) ?></p>
                        <?php if ($cuadrado['detalle']): ?>
                            <p><strong>Detalle:</strong> <?= htmlspecialchars($cuadrado['detalle']) ?></p>
                        <?php endif ?>
                        <div class="card-actions">
                            <a href="<?= BASE_URL ?>/cuadrados/show?id=<?= $cuadrado['id_cuadrado'] ?>" class="btn">Ver</a>
                            <a href="<?= BASE_URL ?>/cuadrados/edit?id=<?= $cuadrado['id_cuadrado'] ?>" class="btn">Editar</a>
                        </div>
                    </div>
                </article>
            <?php endforeach ?>
        </div>
    <?php endif ?>
</div>