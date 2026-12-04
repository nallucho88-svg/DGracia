<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5 mt-3">
    <div class="container">
        <!-- Header -->
        <div class="text-center mb-5">
            <h1 class="fw-bold" style="font-family: var(--font-heading); color: var(--dg-primary); font-size: 3rem;"><?= esc($aboutSubtitle ?: 'Nuestra Historia') ?></h1>
            <p class="lead text-muted">Endulzamos tus momentos más especiales con amor, dedicación y recetas tradicionales.</p>
        </div>
        
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6">
                <img src="<?= esc($aboutImage) ?>" 
                     class="img-fluid rounded-4 shadow-lg w-100" 
                     style="max-height: 480px; object-fit: cover;"
                     alt="Nuestra Pastelería">
            </div>
            <div class="col-lg-6">
                <h2 style="font-family: var(--font-heading); color: var(--dg-primary);"><?= esc($aboutTitle ?: '¿Quiénes somos?') ?></h2>
                <div class="about-description-content text-muted lh-lg mb-4">
                    <?= $aboutDescription ?>
                </div>
                <div class="d-flex gap-4 mt-4 flex-wrap">
                    <div class="text-center bg-white border border-light-subtle p-3 rounded-4 shadow-sm px-4">
                        <h3 class="fw-bold mb-0 text-success"><i class="fas fa-check-circle me-1"></i><?= number_format($deliveredOrdersCount, 0, ',', '.') ?></h3>
                        <small class="text-muted fw-semibold">Pedidos Entregados</small>
                    </div>
                    <div class="text-center bg-white border border-light-subtle p-3 rounded-4 shadow-sm px-4">
                        <h3 class="fw-bold mb-0" style="color: var(--dg-primary);"><i class="fas fa-heart me-1"></i><?= number_format($totalCustomersCount, 0, ',', '.') ?></h3>
                        <small class="text-muted fw-semibold">Clientes Felices</small>
                    </div>
                    <div class="text-center bg-white border border-light-subtle p-3 rounded-4 shadow-sm px-4">
                        <h3 class="fw-bold mb-0 text-warning"><i class="fas fa-cookie-bite me-1"></i><?= number_format($activeProductsCount, 0, ',', '.') ?></h3>
                        <small class="text-muted fw-semibold">Variedades Dulces</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tarjetas Dinámicas de Nosotros -->
        <?php if (!empty($aboutCards)): ?>
        <div class="row g-4 text-center mt-3 justify-content-center">
            <?php foreach ($aboutCards as $card): ?>
                <div class="col-md-4 col-sm-6">
                    <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                        <i class="<?= esc($card->icon) ?> fa-3x mb-3" style="color: var(--dg-primary);"></i>
                        <h5 class="fw-bold"><?= esc($card->title) ?></h5>
                        <p class="text-muted small mb-0"><?= esc($card->description) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
