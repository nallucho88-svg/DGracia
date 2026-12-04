<?= $this->extend('layouts/main') ?>

<?php
$productUrl = base_url('producto/' . $product->slug);
$mainImageUrl = media_url(!empty($images) ? $images[0]->image_path : '', 'assets/img/placeholder.jpg');

$hasDiscount = !empty($product->discount_info) && $product->discount_info['has_discount'];
$originalFmt = '$' . number_format($hasDiscount ? $product->discount_info['original_price'] : $product->price, 0, ',', '.');
$finalFmt    = '$' . number_format($hasDiscount ? $product->discount_info['final_price'] : $product->price, 0, ',', '.');

if ($hasDiscount) {
    $waMessage = "🍰 Mira este producto de Dulce Gracia:\n\n"
        . "*" . $product->name . "*\n\n"
        . "Precio: " . $originalFmt . "\n\n"
        . "🔥 Oferta:\n"
        . "Antes: " . $originalFmt . "\n"
        . "Ahora: " . $finalFmt . "\n\n"
        . "Ver producto:\n"
        . $productUrl;

    $xMessage = "🍰 Mira esta oferta de Dulce Gracia: " . $product->name . " por " . $finalFmt . " (Antes: " . $originalFmt . ") " . $productUrl;
} else {
    $waMessage = "🍰 Mira este producto de Dulce Gracia:\n\n"
        . "*" . $product->name . "*\n\n"
        . "Precio: " . $finalFmt . "\n\n"
        . "Ver producto:\n"
        . $productUrl;

    $xMessage = "🍰 Mira este delicioso postre de Dulce Gracia: " . $product->name . " " . $finalFmt . " " . $productUrl;
}

$waShareUrl = "https://wa.me/?text=" . urlencode($waMessage);
$fbShareUrl = "https://www.facebook.com/sharer/sharer.php?u=" . urlencode($productUrl);
$xShareUrl  = "https://x.com/intent/tweet?text=" . urlencode($xMessage);
?>

<?= $this->section('og_meta') ?>
<meta property="og:type" content="product">
<meta property="og:title" content="<?= esc($product->name) ?> | Dulce Gracia">
<meta property="og:description" content="<?= esc($product->short_description ?: substr(strip_tags($product->description), 0, 160)) ?>">
<meta property="og:image" content="<?= esc($mainImageUrl) ?>">
<meta property="og:url" content="<?= esc($productUrl) ?>">
<meta property="og:site_name" content="<?= esc(setting('site_name', 'Dulce Gracia')) ?>">
<meta property="product:price:amount" content="<?= $hasDiscount ? $product->discount_info['final_price'] : $product->price ?>">
<meta property="product:price:currency" content="COP">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container my-5">
    
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= base_url() ?>" class="text-decoration-none text-muted">Inicio</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('productos') ?>" class="text-decoration-none text-muted">Productos</a></li>
            <li class="breadcrumb-item"><a href="<?= base_url('productos/categoria/'.$category->slug) ?>" class="text-decoration-none text-muted"><?= esc($category->name) ?></a></li>
            <li class="breadcrumb-item active" aria-current="page"><?= esc($product->name) ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <!-- Galería de Imágenes -->
        <div class="col-md-6">
            <div class="card card-dg border-0 mb-3">
                <img id="mainImage" src="<?= $mainImageUrl ?>" class="img-fluid rounded-4" style="object-fit: cover; width: 100%; height: 500px;" alt="<?= esc($product->name) ?>">
            </div>
            
            <?php if(count($images) > 1): ?>
            <div class="d-flex gap-2 overflow-auto py-2">
                <?php foreach($images as $img): ?>
                <img src="<?= media_url($img->image_path) ?>" class="img-thumbnail rounded-3 cursor-pointer gallery-thumb" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;" onclick="document.getElementById('mainImage').src=this.src;">
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Información del Producto -->
        <div class="col-md-6">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <span class="badge bg-secondary mb-2"><?= esc($category->name) ?></span>
                    <h1 class="display-5 fw-bold mb-1" style="color: var(--dg-primary); font-family: var(--font-heading);"><?= esc($product->name) ?></h1>
                </div>
                <!-- Botón de compartir con icono ↗ -->
                <button type="button" class="btn btn-outline-secondary rounded-circle shadow-sm" data-bs-toggle="modal" data-bs-target="#shareProductModal" style="width: 44px; height: 44px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem;" title="Compartir producto">
                    ↗
                </button>
            </div>

            <!-- Promedio de Valoraciones -->
            <div id="topRatingSummaryContainer">
            <?php if (!empty($ratingSummary) && $ratingSummary['total'] > 0): ?>
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="text-warning fs-5 top-stars-container">
                        <?php 
                            $avg = $ratingSummary['average'];
                            for ($st = 1; $st <= 5; $st++) {
                                echo ($st <= floor($avg)) ? '<i class="fas fa-star"></i>' : (($st - $avg < 1) ? '<i class="fas fa-star-half-alt"></i>' : '<i class="far fa-star"></i>');
                            }
                        ?>
                    </div>
                    <span class="fw-bold fs-5 text-dark" id="topAvgNumber"><?= $ratingSummary['average'] ?></span>
                    <span class="text-muted small" id="topTotalCount">(Basado en <?= $ratingSummary['total'] ?> <?= $ratingSummary['total'] == 1 ? 'valoración' : 'valoraciones' ?>)</span>
                </div>
            <?php else: ?>
                <div class="text-muted small mb-3"><i class="far fa-star me-1 text-warning"></i>Sin valoraciones aún</div>
            <?php endif; ?>
            </div>
            
            <!-- Descuento y Precios -->
            <?php if ($hasDiscount): ?>
                <div class="card bg-light border-danger border-opacity-25 rounded-4 p-3 mb-4 shadow-sm">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <span class="badge bg-danger rounded-pill px-3 py-2 fs-6 shadow-sm">
                            🔥 <?= $product->discount_info['discount_percentage'] ?>% OFF
                        </span>
                        <?php if (!empty($product->discount_info['discount_title'])): ?>
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fs-6">
                                <i class="fas fa-tag me-1"></i><?= esc($product->discount_info['discount_title']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class="d-flex flex-column gap-1">
                        <div class="text-muted text-decoration-line-through fs-6">
                            Precio anterior: <?= $product->discount_info['formatted_original'] ?>
                        </div>
                        <div class="text-danger fw-bold fs-6">
                            Descuento: -$<?= number_format($product->discount_info['discount_amount'], 0, ',', '.') ?>
                        </div>
                        <div class="h2 fw-bold text-success mb-0 mt-1">
                            Precio actual: <?= $product->discount_info['formatted_final'] ?>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <h2 class="h3 mb-4 fw-bold" style="color: var(--dg-accent);">
                    Precio: $<?= number_format($product->price, 0, ',', '.') ?>
                </h2>
            <?php endif; ?>
            
            <p class="lead mb-4"><?= esc($product->description) ?></p>

            <div class="card bg-light border-0 rounded-4 mb-4">
                <div class="card-body p-4">
                    <h5 class="card-title fw-bold mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Detalles</h5>
                    
                    <?php if(!empty($product->portions)): ?>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-users text-muted me-3" style="width: 20px;"></i>
                        <div><strong>Porciones:</strong> <?= esc($product->portions) ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <?php if(!empty($product->ingredients)): ?>
                    <div class="d-flex align-items-start">
                        <i class="fas fa-leaf text-muted me-3 mt-1" style="width: 20px;"></i>
                        <div><strong>Ingredientes:</strong> <?= esc($product->ingredients) ?></div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Formulario de Compra -->
            <form id="addToCartForm" class="mt-4">
                <input type="hidden" name="product_id" value="<?= $product->id ?>">
                
                <div class="row align-items-end g-3">
                    <div class="col-auto">
                        <label for="quantity" class="form-label fw-bold">Cantidad</label>
                        <div class="input-group" style="width: 130px;">
                            <button class="btn btn-outline-secondary btn-minus" type="button"><i class="fas fa-minus"></i></button>
                            <input type="text" class="form-control text-center" id="quantity" name="quantity" value="1" readonly>
                            <button class="btn btn-outline-secondary btn-plus" type="button"><i class="fas fa-plus"></i></button>
                        </div>
                    </div>
                    
                    <div class="col d-flex gap-2">
                        <button type="button" class="btn btn-dg-primary btn-lg flex-grow-1 btn-add-cart-detail">
                            <i class="fas fa-cart-plus me-2"></i> Agregar al Carrito
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-lg btn-toggle-favorite px-3 <?= (!empty($isFavorite)) ? 'is-favorite' : '' ?>" data-product-id="<?= $product->id ?>" title="Guardar en favoritos">
                            <i class="<?= (!empty($isFavorite)) ? 'fas fa-heart text-danger' : 'far fa-heart' ?>"></i>
                        </button>
                    </div>
                </div>
            </form>

            <!-- Alerta Disponibilidad -->
            <?php if(!$product->availability): ?>
            <div class="alert alert-warning mt-4 rounded-4">
                <i class="fas fa-exclamation-triangle me-2"></i> Este producto no está disponible temporalmente.
            </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- ══════════════════════════════════════════════════════════
         SECCIÓN DE VALORACIONES Y RESEÑAS DE CLIENTES
    ═══════════════════════════════════════════════════════════ -->
    <div class="row mt-5 pt-4 border-top">
        <div class="col-12 mb-4">
            <h3 class="fw-bold" style="font-family: var(--font-heading); color: var(--dg-primary);">Opiniones y Calificaciones</h3>
        </div>

        <!-- Bloque de Calificación del Cliente -->
        <div class="col-12 mb-4" id="customerRatingActionBlock">
            <?php if (!$isLoggedIn): ?>
                <div class="card border-0 bg-light rounded-4 p-4 text-center shadow-sm">
                    <i class="fas fa-star-half-alt fa-2x text-warning mb-2"></i>
                    <h5 class="fw-bold mb-1">¿Compraste este producto?</h5>
                    <p class="text-muted small mb-3">Inicia sesión con tu cuenta de cliente para compartir tu calificación y experiencia.</p>
                    <div>
                        <a href="<?= base_url('login') ?>" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                            <i class="fas fa-sign-in-alt me-1"></i> Iniciar Sesión para Calificar
                        </a>
                    </div>
                </div>
            <?php elseif (!$userPurchased): ?>
                <div class="card border-0 bg-light rounded-4 p-3 text-center shadow-sm">
                    <p class="text-muted small mb-0"><i class="fas fa-info-circle text-primary me-2"></i>Solo los clientes que hayan comprado y recibido este producto pueden dejar una valoración.</p>
                </div>
            <?php elseif ($canRate): ?>
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white border-top border-4 border-warning" id="ratingFormCard">
                    <h5 class="fw-bold mb-1" style="color: var(--dg-primary);"><i class="fas fa-star text-warning me-2"></i>Califica tu compra de este producto</h5>
                    <p class="text-muted small mb-3">Tu opinión ayuda a otros amantes de los postres. Puedes calificar cada compra entregada que realices.</p>
                    
                    <form id="productRatingForm">
                        <?= csrf_field() ?>
                        <input type="hidden" name="product_id" value="<?= $product->id ?>">
                        <input type="hidden" name="order_item_id" value="<?= $pendingOrderItemId ?>">
                        
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-muted mb-1">Tu puntuación *</label>
                            <div class="d-flex align-items-center gap-2" id="detailStarPicker">
                                <div class="text-warning fs-3" style="cursor: pointer;">
                                    <i class="fas fa-star star-item" data-val="1"></i>
                                    <i class="fas fa-star star-item" data-val="2"></i>
                                    <i class="fas fa-star star-item" data-val="3"></i>
                                    <i class="fas fa-star star-item" data-val="4"></i>
                                    <i class="fas fa-star star-item" data-val="5"></i>
                                </div>
                                <span class="ms-2 fw-bold text-dark fs-6" id="starLabelText">5 de 5 estrellas</span>
                                <input type="hidden" name="rating" id="ratingValueInput" value="5">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="ratingCommentInput" class="form-label small fw-bold text-muted mb-1">Comentario u opinión (Opcional)</label>
                            <textarea class="form-control rounded-3" id="ratingCommentInput" name="comment" rows="2" placeholder="Cuéntanos qué te pareció el sabor, textura y presentación..."></textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-dg-primary rounded-pill px-4 fw-bold" id="btnSubmitRating">
                                <i class="fas fa-paper-plane me-1"></i> Publicar Calificación
                            </button>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="card border-0 bg-light rounded-4 p-3 shadow-sm" id="alreadyRatedCard">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check-circle me-1"></i>Ya calificaste tu compra</span>
                            <?php if (!empty($userLastRating)): ?>
                                <span class="text-warning small">
                                    <?php for($st = 1; $st <= 5; $st++): ?>
                                        <i class="<?= $st <= ($userLastRating['rating'] ?? 5) ? 'fas' : 'far' ?> fa-star"></i>
                                    <?php endfor; ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($userLastRating['comment'])): ?>
                            <div class="w-100 fst-italic text-secondary small mt-1">"<?= esc($userLastRating['comment']) ?>"</div>
                        <?php endif; ?>
                    </div>
                    <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle me-1"></i>Si compras este producto nuevamente en otro pedido, podrás calificar tu nueva compra una vez que sea entregada.</small>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-4 mb-4" id="ratingDistributionContainer" style="<?= empty($ratingSummary['total']) ? 'display:none;' : '' ?>">
            <div class="card border-0 bg-light rounded-4 p-4 text-center h-100 shadow-sm">
                <h1 class="display-3 fw-bold text-dark mb-0" id="mainAvgScore"><?= number_format($ratingSummary['average'] ?? 0, 1) ?></h1>
                <div class="text-warning fs-4 mb-2" id="mainStarsAverage">
                    <?php 
                        $currAvg = $ratingSummary['average'] ?? 0;
                        for ($st = 1; $st <= 5; $st++) {
                            echo ($st <= floor($currAvg)) ? '<i class="fas fa-star"></i>' : (($st - $currAvg < 1) ? '<i class="fas fa-star-half-alt"></i>' : '<i class="far fa-star"></i>');
                        }
                    ?>
                </div>
                <small class="text-muted fw-bold" id="mainTotalReviewsText">Basado en <?= $ratingSummary['total'] ?? 0 ?> <?= ($ratingSummary['total'] ?? 0) == 1 ? 'valoración' : 'valoraciones' ?></small>

                <!-- Desglose de Distribución -->
                <div class="mt-4 text-start">
                    <?php for ($st = 5; $st >= 1; $st--): ?>
                        <?php 
                            $cnt = $ratingSummary['distribution'][$st] ?? 0;
                            $pct = ($ratingSummary['total'] ?? 0) > 0 ? round(($cnt / $ratingSummary['total']) * 100) : 0;
                        ?>
                        <div class="d-flex align-items-center gap-2 mb-2 small">
                            <span class="fw-bold" style="width: 30px;"><?= $st ?> ★</span>
                            <div class="progress flex-grow-1" style="height: 8px;">
                                <div class="progress-bar bg-warning" id="dist-bar-<?= $st ?>" role="progressbar" style="width: <?= $pct ?>%;" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <span class="text-muted" id="dist-cnt-<?= $st ?>" style="width: 30px; text-align: right;"><?= $cnt ?></span>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>

        <div class="<?= empty($ratingSummary['total']) ? 'col-12' : 'col-md-8' ?> mb-4" id="reviewsMainColumn">
            <div class="d-flex flex-column gap-3" id="reviewsListContainer">
                <?php if (!empty($reviews)): ?>
                    <?php foreach ($reviews as $rev): ?>
                        <div class="card border-0 shadow-sm rounded-4 p-3 review-card-item">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                                        <?= strtoupper(substr($rev['customer_name'] ?? 'C', 0, 1)) ?>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark mb-0"><?= esc($rev['customer_name'] ?? 'Cliente') ?></div>
                                        <small class="text-muted" style="font-size: 11px;"><?= date('d/m/Y', strtotime($rev['created_at'])) ?></small>
                                    </div>
                                </div>
                                <div class="text-warning small">
                                    <?php for ($st = 1; $st <= 5; $st++): ?>
                                        <i class="<?= $st <= $rev['rating'] ? 'fas' : 'far' ?> fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <?php if (!empty($rev['comment'])): ?>
                                <p class="mb-0 text-secondary fst-italic">"<?= esc($rev['comment']) ?>"</p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-4 bg-light rounded-4" id="noReviewsPlaceholder">
                        <i class="far fa-comments fa-3x text-muted mb-3 opacity-50"></i>
                        <p class="text-muted mb-0">Este producto aún no tiene valoraciones. ¡Sé el primero en comprarlo y dejar tu opinión!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Compartir Producto -->
<div class="modal fade" id="shareProductModal" tabindex="-1" aria-labelledby="shareProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="shareProductModalLabel">Compartir producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4 p-3 bg-light rounded-3">
                    <img src="<?= $mainImageUrl ?>" class="rounded-3" style="width: 60px; height: 60px; object-fit: cover;" alt="Producto">
                    <div>
                        <div class="fw-bold text-dark"><?= esc($product->name) ?></div>
                        <div class="text-success fw-bold"><?= $hasDiscount ? $product->discount_info['formatted_final'] : '$' . number_format($product->price, 0, ',', '.') ?></div>
                    </div>
                </div>

                <p class="fw-bold small text-muted text-uppercase mb-3">Compartir en:</p>
                <div class="d-grid gap-2">
                    <a href="<?= $waShareUrl ?>" target="_blank" rel="noopener" class="btn btn-success rounded-pill py-2 fw-bold text-white shadow-sm">
                        <i class="fab fa-whatsapp me-2 fs-5"></i> WhatsApp
                    </a>
                    <a href="<?= $fbShareUrl ?>" target="_blank" rel="noopener" class="btn rounded-pill py-2 fw-bold text-white shadow-sm" style="background-color: #1877f2;">
                        <i class="fab fa-facebook-f me-2 fs-5"></i> Facebook
                    </a>
                    <a href="<?= $xShareUrl ?>" target="_blank" rel="noopener" class="btn btn-dark rounded-pill py-2 fw-bold shadow-sm">
                        <i class="fab fa-x-twitter me-2 fs-5"></i> X
                    </a>
                    <button type="button" class="btn btn-outline-secondary rounded-pill py-2 fw-bold mt-2" id="btnCopyProductLink" data-url="<?= esc($productUrl) ?>">
                        <i class="fas fa-link me-2"></i> Copiar enlace
                    </button>
                </div>
            </div>
        </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const baseUrl = '<?= base_url() ?>';
    
    // Control de cantidad
    document.querySelector('.btn-minus').addEventListener('click', function() {
        let input = document.getElementById('quantity');
        let val = parseInt(input.value);
        if(val > 1) input.value = val - 1;
    });

    document.querySelector('.btn-plus').addEventListener('click', function() {
        let input = document.getElementById('quantity');
        input.value = parseInt(input.value) + 1;
    });

    // Añadir al carrito real
    document.querySelector('.btn-add-cart-detail').addEventListener('click', function() {
        let qty = parseInt(document.getElementById('quantity').value) || 1;
        let productId = '<?= $product->id ?>';
        if (typeof window.addToCart === 'function') {
            window.addToCart(productId, qty, this);
        }
    });

    // Copiar enlace al portapapeles
    const btnCopy = document.getElementById('btnCopyProductLink');
    if (btnCopy) {
        btnCopy.addEventListener('click', function() {
            const url = this.getAttribute('data-url') || window.location.href;
            
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(showCopySuccess).catch(fallbackCopy);
            } else {
                fallbackCopy();
            }

            function fallbackCopy() {
                const tempInput = document.createElement('input');
                tempInput.value = url;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                document.body.removeChild(tempInput);
                showCopySuccess();
            }

            function showCopySuccess() {
                if (typeof Toastify === 'function') {
                    Toastify({
                        text: "✓ Enlace copiado correctamente",
                        duration: 3000,
                        gravity: "bottom",
                        position: "center",
                        style: { background: "#198754", borderRadius: "30px" }
                    }).showToast();
                } else {
                    alert('✓ Enlace copiado correctamente');
                }
            }
        });
    }

    // ══════════════════════════════════════════════════════════
    // INTERACTIVIDAD DE VALORACIÓN / CALIFICACIÓN DE PRODUCTO
    // ══════════════════════════════════════════════════════════
    const starPicker = document.getElementById('detailStarPicker');
    if (starPicker) {
        const starItems = starPicker.querySelectorAll('.star-item');
        const ratingInput = document.getElementById('ratingValueInput');
        const labelText = document.getElementById('starLabelText');
        const labels = {
            1: '1 de 5 (Muy malo)',
            2: '2 de 5 (Regular)',
            3: '3 de 5 (Bueno)',
            4: '4 de 5 (Muy bueno)',
            5: '5 de 5 (¡Excelente!)'
        };

        function setStars(val) {
            ratingInput.value = val;
            labelText.innerText = labels[val] || (val + ' de 5');
            starItems.forEach(star => {
                const sVal = parseInt(star.getAttribute('data-val'), 10);
                if (sVal <= val) {
                    star.classList.remove('far');
                    star.classList.add('fas');
                } else {
                    star.classList.remove('fas');
                    star.classList.add('far');
                }
            });
        }

        starItems.forEach(star => {
            star.addEventListener('click', function() {
                const val = parseInt(this.getAttribute('data-val'), 10);
                setStars(val);
            });
            star.addEventListener('mouseenter', function() {
                const val = parseInt(this.getAttribute('data-val'), 10);
                starItems.forEach(s => {
                    const sVal = parseInt(s.getAttribute('data-val'), 10);
                    if (sVal <= val) {
                        s.classList.remove('far');
                        s.classList.add('fas');
                    } else {
                        s.classList.remove('fas');
                        s.classList.add('far');
                    }
                });
            });
        });

        starPicker.addEventListener('mouseleave', function() {
            setStars(parseInt(ratingInput.value, 10));
        });
    }

    // Envío seguro AJAX de la calificación
    const ratingForm = document.getElementById('productRatingForm');
    if (ratingForm) {
        ratingForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const submitBtn = document.getElementById('btnSubmitRating');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Publicando...';

            const formData = new FormData(this);

            fetch(baseUrl + 'valoracion/guardar', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success') {
                    if (typeof Toastify === 'function') {
                        Toastify({
                            text: "⭐ " + data.message,
                            duration: 4000,
                            gravity: "top",
                            position: "center",
                            style: { background: "#198754", borderRadius: "30px", fontWeight: "bold" }
                        }).showToast();
                    } else {
                        alert(data.message);
                    }

                    // 1. Reemplazar formulario por tarjeta de confirmación
                    const actionBlock = document.getElementById('customerRatingActionBlock');
                    if (actionBlock) {
                        actionBlock.innerHTML = `
                            <div class="card border-0 bg-light rounded-4 p-3 shadow-sm animate__animated animate__fadeIn">
                                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-success rounded-pill px-3 py-2"><i class="fas fa-check-circle me-1"></i>Ya calificaste tu compra</span>
                                        <span class="text-warning small">${generateStarsHtml(data.rating)}</span>
                                    </div>
                                    <small class="text-muted">${data.date || 'Hoy'}</small>
                                </div>
                                ${data.comment ? `<div class="w-100 fst-italic text-secondary small mt-1">"${escapeHtml(data.comment)}"</div>` : ''}
                                <small class="text-muted mt-2 d-block"><i class="fas fa-info-circle me-1"></i>Si compras este producto nuevamente en otro pedido, podrás calificar tu nueva compra una vez que sea entregada.</small>
                            </div>
                        `;
                    }

                    // 2. Insertar nueva reseña en la lista de reseñas
                    const reviewsContainer = document.getElementById('reviewsListContainer');
                    const noReviews = document.getElementById('noReviewsPlaceholder');
                    if (noReviews) noReviews.remove();

                    if (reviewsContainer) {
                        const newReviewCard = document.createElement('div');
                        newReviewCard.className = 'card border-0 shadow-sm rounded-4 p-3 review-card-item animate__animated animate__fadeInDown';
                        newReviewCard.innerHTML = `
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                                        ${escapeHtml((data.customer_name || 'C').charAt(0).toUpperCase())}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark mb-0">${escapeHtml(data.customer_name || 'Cliente')}</div>
                                        <small class="text-muted" style="font-size: 11px;">${data.date || 'Hoy'}</small>
                                    </div>
                                </div>
                                <div class="text-warning small">
                                    ${generateStarsHtml(data.rating)}
                                </div>
                            </div>
                            ${data.comment ? `<p class="mb-0 text-secondary fst-italic">"${escapeHtml(data.comment)}"</p>` : ''}
                        `;
                        reviewsContainer.prepend(newReviewCard);
                    }

                    // 3. Actualizar resumen y estadísticas visuales
                    if (data.summary) {
                        const topAvg = document.getElementById('topAvgNumber');
                        const topCount = document.getElementById('topTotalCount');
                        const mainAvg = document.getElementById('mainAvgScore');
                        const mainCount = document.getElementById('mainTotalReviewsText');
                        const mainStars = document.getElementById('mainStarsAverage');
                        const topSummaryCont = document.getElementById('topRatingSummaryContainer');
                        const distCont = document.getElementById('ratingDistributionContainer');
                        const reviewsCol = document.getElementById('reviewsMainColumn');

                        if (topAvg) topAvg.innerText = data.summary.average;
                        if (topCount) topCount.innerText = `(Basado en ${data.summary.total} ${data.summary.total === 1 ? 'valoración' : 'valoraciones'})`;
                        if (mainAvg) mainAvg.innerText = Number(data.summary.average).toFixed(1);
                        if (mainCount) mainCount.innerText = `Basado en ${data.summary.total} ${data.summary.total === 1 ? 'valoración' : 'valoraciones'}`;
                        if (mainStars) mainStars.innerHTML = generateStarsHtml(data.summary.average);
                        if (distCont) distCont.style.display = 'block';
                        if (reviewsCol) {
                            reviewsCol.className = 'col-md-8 mb-4';
                        }

                        // Actualizar barras
                        if (data.summary.distribution) {
                            for (let s = 1; s <= 5; s++) {
                                const cnt = data.summary.distribution[s] || 0;
                                const pct = data.summary.total > 0 ? Math.round((cnt / data.summary.total) * 100) : 0;
                                const bar = document.getElementById('dist-bar-' + s);
                                const cntEl = document.getElementById('dist-cnt-' + s);
                                if (bar) { bar.style.width = pct + '%'; bar.setAttribute('aria-valuenow', pct); }
                                if (cntEl) { cntEl.innerText = cnt; }
                            }
                        }
                    }
                } else if (data.status === 'unauthorized') {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Sesión Requerida',
                            text: data.message || 'Debes iniciar sesión para calificar.',
                            showCancelButton: true,
                            confirmButtonText: 'Iniciar Sesión',
                            cancelButtonText: 'Cancelar'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = data.login_url || (baseUrl + 'login');
                            }
                        });
                    } else {
                        alert(data.message);
                        window.location.href = data.login_url || (baseUrl + 'login');
                    }
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane me-1"></i> Publicar Calificación';
                } else {
                    if (typeof Toastify === 'function') {
                        Toastify({
                            text: "⚠️ " + data.message,
                            duration: 4000,
                            gravity: "top",
                            position: "center",
                            style: { background: "#dc3545", borderRadius: "30px" }
                        }).showToast();
                    } else {
                        alert(data.message);
                    }
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-paper-plane me-1"></i> Publicar Calificación';
                }
            })
            .catch(() => {
                alert('Ocurrió un error al procesar tu solicitud. Por favor intenta nuevamente.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane me-1"></i> Publicar Calificación';
            });
        });
    }

    function generateStarsHtml(val) {
        let html = '';
        for (let i = 1; i <= 5; i++) {
            if (i <= Math.floor(val)) {
                html += '<i class="fas fa-star"></i> ';
            } else if (i - val < 1 && i - val > 0) {
                html += '<i class="fas fa-star-half-alt"></i> ';
            } else {
                html += '<i class="far fa-star"></i> ';
            }
        }
        return html.trim();
    }

    function escapeHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }
</script>
<?= $this->endSection() ?>
