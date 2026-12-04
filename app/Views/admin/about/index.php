<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-0 fw-bold" style="font-family: var(--font-heading); color: var(--dg-primary);">Administrar Sección Nosotros</h2>
        <p class="text-muted small mb-0">Gestiona la fotografía, descripción institucional y tarjetas informativas que se muestran públicamente.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('nosotros') ?>" target="_blank" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-external-link-alt me-1"></i> Ver Página Pública
        </a>
    </div>
</div>

<?php if (session()->has('success')): ?>
    <div class="alert alert-success rounded-4 mb-4 shadow-sm border-0 d-flex align-items-center">
        <i class="fas fa-check-circle fa-lg me-2 text-success"></i>
        <div><?= session('success') ?></div>
    </div>
<?php endif; ?>

<?php if (session()->has('error')): ?>
    <div class="alert alert-danger rounded-4 mb-4 shadow-sm border-0 d-flex align-items-center">
        <i class="fas fa-exclamation-circle fa-lg me-2 text-danger"></i>
        <div><?= esc(session('error')) ?></div>
    </div>
<?php endif; ?>

<?php if (session()->has('errors')): ?>
    <div class="alert alert-danger rounded-4 mb-4 shadow-sm border-0">
        <ul class="mb-0">
            <?php foreach (session('errors') as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- ══════════════════════════════════════════════════════════
     SECCIÓN 1: FOTOGRAFÍA Y CONTENIDO PRINCIPAL
═══════════════════════════════════════════════════════════ -->
<div class="card border-0 shadow-sm rounded-4 mb-5">
    <div class="card-header bg-white border-bottom-0 pt-4 px-4">
        <h5 class="fw-bold mb-0 text-dark">
            <i class="fas fa-image me-2 text-primary"></i> 1. Fotografía y Descripción Principal
        </h5>
    </div>
    <div class="card-body p-4">
        <form action="<?= base_url('admin/nosotros/general') ?>" method="POST" enctype="multipart/form-data" id="aboutGeneralForm">
            <?= csrf_field() ?>

            <div class="row g-4">
                <!-- Fotografía Principal con Vista Previa Dinámica -->
                <div class="col-lg-5">
                    <label class="form-label fw-bold">Fotografía Principal de Nosotros *</label>
                    <div class="card border border-2 border-light-subtle rounded-4 p-3 bg-light text-center">
                        <div class="position-relative overflow-hidden rounded-3 mb-3" style="max-height: 280px; min-height: 200px; display: flex; align-items: center; justify-content: center; background: #e9ecef;">
                            <img src="<?= esc($aboutImage) ?>" 
                                 id="aboutImagePreview" 
                                 class="img-fluid rounded-3 shadow-sm w-100" 
                                 style="max-height: 280px; object-fit: cover;" 
                                 alt="Vista previa de Nosotros"
                                 data-original-src="<?= esc($aboutImage) ?>">
                            <span class="position-absolute bottom-0 start-0 m-2 badge bg-dark bg-opacity-75 rounded-pill" id="imageStatusBadge">Fotografía actual</span>
                        </div>

                        <div class="mb-2 text-start">
                            <label for="about_image_file" class="form-label small text-muted fw-bold">Seleccionar nueva fotografía (.jpg, .png, .webp - Máx 3MB):</label>
                            <input type="file" 
                                   class="form-control rounded-3" 
                                   id="about_image_file" 
                                   name="about_image_file" 
                                   accept="image/jpeg,image/png,image/webp">
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-2 d-none" id="previewActions">
                            <span class="small text-info fw-bold"><i class="fas fa-eye me-1"></i>Vista previa activa</span>
                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3" id="btnCancelImage">
                                <i class="fas fa-times me-1"></i> Cancelar cambio
                            </button>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-2">La imagen anterior se conservará de forma segura hasta confirmar el guardado de los cambios.</small>
                </div>

                <!-- Textos y Editor Enriquecido -->
                <div class="col-lg-7">
                    <div class="mb-3">
                        <label for="about_subtitle" class="form-label fw-bold">Encabezado / Subtítulo</label>
                        <input type="text" class="form-control rounded-3" id="about_subtitle" name="about_subtitle" value="<?= esc($aboutSubtitle) ?>" placeholder="Ej: Nuestra Historia">
                    </div>

                    <div class="mb-3">
                        <label for="about_title" class="form-label fw-bold">Título de la Sección *</label>
                        <input type="text" class="form-control rounded-3" id="about_title" name="about_title" value="<?= esc($aboutTitle) ?>" placeholder="Ej: ¿Quiénes somos?" required>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-bold mb-0">Descripción Institucional *</label>
                            <!-- Barra de herramientas del editor enriquecido -->
                            <div class="btn-group btn-group-sm border rounded-pill shadow-sm bg-white" role="group">
                                <button type="button" class="btn btn-light rounded-start-pill editor-tool-btn" data-tag="bold" title="Negrita (Ctrl+B)">
                                    <i class="fas fa-bold"></i>
                                </button>
                                <button type="button" class="btn btn-light editor-tool-btn" data-tag="italic" title="Cursiva (Ctrl+I)">
                                    <i class="fas fa-italic"></i>
                                </button>
                                <button type="button" class="btn btn-light editor-tool-btn" data-tag="p" title="Párrafo">
                                    <i class="fas fa-paragraph"></i>
                                </button>
                                <button type="button" class="btn btn-light editor-tool-btn" data-tag="ul" title="Lista con viñetas">
                                    <i class="fas fa-list-ul"></i>
                                </button>
                                <button type="button" class="btn btn-light rounded-end-pill editor-tool-btn" data-tag="clean" title="Limpiar formato">
                                    <i class="fas fa-eraser"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Área de texto del editor -->
                        <textarea class="form-control rounded-3 font-monospace" 
                                  id="about_description" 
                                  name="about_description" 
                                  rows="6" 
                                  style="font-size: 0.9rem;"
                                  required><?= esc($aboutDescription) ?></textarea>
                        <small class="text-muted d-block mt-1">El contenido es automáticamente sanitizado contra scripts y vulnerabilidades XSS al guardarse.</small>

                        <!-- Vista Previa en tiempo real del texto -->
                        <div class="mt-3 p-3 bg-light rounded-3 border border-light-subtle">
                            <small class="text-muted fw-bold d-block mb-1"><i class="fas fa-desktop me-1 text-primary"></i> Vista Previa del Texto:</small>
                            <div id="liveTextPreview" class="small text-dark lh-base">
                                <?= $aboutDescription ?>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= base_url('admin/nosotros') ?>" class="btn btn-outline-secondary rounded-pill px-4">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-dg-primary rounded-pill px-5 fw-bold shadow-sm">
                            <i class="fas fa-save me-1"></i> Guardar Cambios de Nosotros
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     SECCIÓN 2: TARJETAS INFORMATIVAS DE NOSOTROS
═══════════════════════════════════════════════════════════ -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-header bg-white border-bottom-0 pt-4 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-0 text-dark">
                <i class="fas fa-th-large me-2 text-primary"></i> 2. Tarjetas Informativas Institucionales
            </h5>
            <small class="text-muted">Administra los pilares institucionales (Hecho con Amor, Ingredientes Frescos, Calidad, etc.).</small>
        </div>
        <button type="button" class="btn btn-dg-primary rounded-pill px-4 fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#cardModal" onclick="prepareCreateCard()">
            <i class="fas fa-plus me-1"></i> Nueva Tarjeta
        </button>
    </div>

    <div class="card-body p-4">
        <?php if (empty($cards)): ?>
            <div class="text-center py-5 bg-light rounded-4">
                <i class="fas fa-folder-open fa-3x text-muted mb-3 opacity-50"></i>
                <h6 class="text-muted">No hay tarjetas registradas</h6>
                <p class="text-muted small">Crea la primera tarjeta para mostrar en la sección Nosotros.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle table-hover">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;" class="text-center">Orden</th>
                            <th style="width: 80px;" class="text-center">Icono</th>
                            <th>Título</th>
                            <th>Descripción</th>
                            <th style="width: 120px;" class="text-center">Estado</th>
                            <th style="width: 180px;" class="text-end">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cards as $c): ?>
                            <tr>
                                <td class="text-center fw-bold text-muted">
                                    <span class="badge bg-secondary rounded-pill px-2 py-1"><?= $c->sort_order ?></span>
                                </td>
                                <td class="text-center">
                                    <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center border" style="width: 44px; height: 44px;">
                                        <i class="<?= esc($c->icon) ?> fs-5" style="color: var(--dg-primary);"></i>
                                    </div>
                                </td>
                                <td>
                                    <strong class="text-dark d-block"><?= esc($c->title) ?></strong>
                                    <small class="text-muted">Clase icono: <code><?= esc($c->icon) ?></code></small>
                                </td>
                                <td>
                                    <small class="text-secondary"><?= esc($c->description) ?></small>
                                </td>
                                <td class="text-center">
                                    <?php if ($c->status == 1): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-bold">
                                            <i class="fas fa-eye me-1"></i> Visible
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 fw-bold">
                                            <i class="fas fa-eye-slash me-1"></i> Oculta
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <!-- Botón Toggle Visibilidad -->
                                        <a href="<?= base_url('admin/nosotros/tarjetas/toggle/' . $c->id) ?>" 
                                           class="btn btn-outline-secondary rounded-pill px-2 me-1" 
                                           title="<?= $c->status == 1 ? 'Ocultar tarjeta' : 'Mostrar tarjeta' ?>">
                                            <i class="fas <?= $c->status == 1 ? 'fa-eye-slash text-muted' : 'fa-eye text-success' ?>"></i>
                                        </a>

                                        <!-- Botón Editar -->
                                        <button type="button" 
                                                class="btn btn-outline-primary rounded-pill px-2 me-1 btn-edit-card"
                                                data-id="<?= $c->id ?>"
                                                data-title="<?= esc($c->title) ?>"
                                                data-description="<?= esc($c->description) ?>"
                                                data-icon="<?= esc($c->icon) ?>"
                                                data-sort-order="<?= $c->sort_order ?>"
                                                data-status="<?= $c->status ?>"
                                                title="Editar tarjeta">
                                            <i class="fas fa-edit"></i>
                                        </button>

                                        <!-- Botón Eliminar -->
                                        <button type="button" 
                                                class="btn btn-outline-danger rounded-pill px-2 btn-delete-card"
                                                data-id="<?= $c->id ?>"
                                                data-title="<?= esc($c->title) ?>"
                                                title="Eliminar tarjeta">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     MODAL: CREAR / EDITAR TARJETA
═══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="cardModal" tabindex="-1" aria-labelledby="cardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form action="<?= base_url('admin/nosotros/tarjetas/guardar') ?>" method="POST" id="cardForm">
                <?= csrf_field() ?>
                <input type="hidden" name="card_id" id="card_id" value="0">

                <div class="modal-header border-bottom-0 pb-0 pt-4 px-4">
                    <h5 class="modal-title fw-bold text-dark" id="cardModalLabel">Nueva Tarjeta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body px-4 py-3">
                    <div class="mb-3">
                        <label for="card_title" class="form-label fw-bold">Título de la Tarjeta *</label>
                        <input type="text" class="form-control rounded-3" id="card_title" name="title" placeholder="Ej: Hecho con Amor" required>
                    </div>

                    <div class="mb-3">
                        <label for="card_icon" class="form-label fw-bold">Icono (FontAwesome) *</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white" id="iconPreviewBadge"><i class="fas fa-heart text-primary"></i></span>
                            <input type="text" class="form-control" id="card_icon" name="icon" value="fas fa-heart" placeholder="fas fa-heart, fas fa-star, fas fa-leaf..." required>
                        </div>
                        <div class="d-flex gap-2 flex-wrap mt-2">
                            <span class="badge bg-light text-dark border cursor-pointer quick-icon" data-icon="fas fa-heart"><i class="fas fa-heart text-danger me-1"></i>Amor</span>
                            <span class="badge bg-light text-dark border cursor-pointer quick-icon" data-icon="fas fa-leaf"><i class="fas fa-leaf text-success me-1"></i>Fresco</span>
                            <span class="badge bg-light text-dark border cursor-pointer quick-icon" data-icon="fas fa-star"><i class="fas fa-star text-warning me-1"></i>Calidad</span>
                            <span class="badge bg-light text-dark border cursor-pointer quick-icon" data-icon="fas fa-birthday-cake"><i class="fas fa-birthday-cake text-primary me-1"></i>Torta</span>
                            <span class="badge bg-light text-dark border cursor-pointer quick-icon" data-icon="fas fa-cookie-bite"><i class="fas fa-cookie-bite text-secondary me-1"></i>Galleta</span>
                            <span class="badge bg-light text-dark border cursor-pointer quick-icon" data-icon="fas fa-award"><i class="fas fa-award text-warning me-1"></i>Premio</span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="card_description" class="form-label fw-bold">Descripción *</label>
                        <textarea class="form-control rounded-3" id="card_description" name="description" rows="3" placeholder="Descripción breve y atractiva para la tarjeta..." required></textarea>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <label for="card_sort_order" class="form-label fw-bold">Orden de Aparición</label>
                            <input type="number" class="form-control rounded-3" id="card_sort_order" name="sort_order" value="1" min="0">
                        </div>
                        <div class="col-6">
                            <label for="card_status" class="form-label fw-bold">Estado</label>
                            <select class="form-select rounded-3" id="card_status" name="status">
                                <option value="1">Visible (Activa)</option>
                                <option value="0">Oculta (Inactiva)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-dg-primary rounded-pill px-4 fw-bold">Guardar Tarjeta</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ══════════════════════════════════════════════════════════
     MODAL: CONFIRMACIÓN PARA ELIMINAR TARJETA
═══════════════════════════════════════════════════════════ -->
<div class="modal fade" id="deleteCardModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-body p-4 text-center">
                <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                <h5 class="fw-bold mb-2">¿Eliminar tarjeta?</h5>
                <p class="text-muted mb-4">¿Estás seguro de que deseas eliminar la tarjeta <strong id="deleteCardTitle"></strong>? Esta acción no se puede deshacer.</p>
                
                <div class="d-flex justify-content-center gap-3">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Cancelar</button>
                    <a href="#" id="confirmDeleteCardBtn" class="btn btn-danger rounded-pill px-4 fw-bold">
                        Sí, Eliminar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileInput = document.getElementById('about_image_file');
        const imgPreview = document.getElementById('aboutImagePreview');
        const previewActions = document.getElementById('previewActions');
        const btnCancelImage = document.getElementById('btnCancelImage');
        const statusBadge = document.getElementById('imageStatusBadge');
        const originalSrc = imgPreview.getAttribute('data-original-src');

        // Vista previa de imagen seleccionada antes de guardar
        fileInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imgPreview.src = e.target.result;
                    previewActions.classList.remove('d-none');
                    statusBadge.innerText = 'Nueva imagen (sin guardar)';
                    statusBadge.className = 'position-absolute bottom-0 start-0 m-2 badge bg-warning text-dark rounded-pill';
                };
                reader.readAsDataURL(file);
            }
        });

        // Cancelar cambio de imagen y restaurar original
        btnCancelImage.addEventListener('click', function() {
            fileInput.value = '';
            imgPreview.src = originalSrc;
            previewActions.classList.add('d-none');
            statusBadge.innerText = 'Fotografía actual';
            statusBadge.className = 'position-absolute bottom-0 start-0 m-2 badge bg-dark bg-opacity-75 rounded-pill';
        });

        // Editor de texto enriquecido ligero para descripción
        const descTextarea = document.getElementById('about_description');
        const liveTextPreview = document.getElementById('liveTextPreview');

        function updateLivePreview() {
            liveTextPreview.innerHTML = descTextarea.value;
        }

        descTextarea.addEventListener('input', updateLivePreview);

        document.querySelectorAll('.editor-tool-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const tag = this.getAttribute('data-tag');
                const start = descTextarea.selectionStart;
                const end = descTextarea.selectionEnd;
                const selectedText = descTextarea.value.substring(start, end);

                let replacement = '';
                if (tag === 'bold') {
                    replacement = '<strong>' + (selectedText || 'Texto en negrita') + '</strong>';
                } else if (tag === 'italic') {
                    replacement = '<em>' + (selectedText || 'Texto en cursiva') + '</em>';
                } else if (tag === 'p') {
                    replacement = '<p class="text-muted lh-lg">' + (selectedText || 'Nuevo párrafo...') + '</p>';
                } else if (tag === 'ul') {
                    replacement = '<ul>\n  <li>' + (selectedText || 'Elemento de lista') + '</li>\n</ul>';
                } else if (tag === 'clean') {
                    const temp = document.createElement('div');
                    temp.innerHTML = selectedText;
                    replacement = temp.textContent || temp.innerText || '';
                }

                descTextarea.setRangeText(replacement, start, end, 'end');
                updateLivePreview();
                descTextarea.focus();
            });
        });

        // Gestión de Tarjetas Modal
        const cardModal = new bootstrap.Modal(document.getElementById('cardModal'));
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteCardModal'));
        const iconInput = document.getElementById('card_icon');
        const iconBadge = document.getElementById('iconPreviewBadge');

        iconInput.addEventListener('input', function() {
            iconBadge.innerHTML = '<i class="' + (this.value || 'fas fa-heart') + ' text-primary"></i>';
        });

        document.querySelectorAll('.quick-icon').forEach(badge => {
            badge.addEventListener('click', function() {
                const ic = this.getAttribute('data-icon');
                iconInput.value = ic;
                iconBadge.innerHTML = '<i class="' + ic + ' text-primary"></i>';
            });
        });

        window.prepareCreateCard = function() {
            document.getElementById('cardModalLabel').innerText = 'Nueva Tarjeta';
            document.getElementById('card_id').value = '0';
            document.getElementById('card_title').value = '';
            document.getElementById('card_description').value = '';
            document.getElementById('card_icon').value = 'fas fa-heart';
            iconBadge.innerHTML = '<i class="fas fa-heart text-primary"></i>';
            document.getElementById('card_sort_order').value = '1';
            document.getElementById('card_status').value = '1';
        };

        document.querySelectorAll('.btn-edit-card').forEach(btn => {
            btn.addEventListener('click', function() {
                document.getElementById('cardModalLabel').innerText = 'Modificar Tarjeta';
                document.getElementById('card_id').value = this.getAttribute('data-id');
                document.getElementById('card_title').value = this.getAttribute('data-title');
                document.getElementById('card_description').value = this.getAttribute('data-description');
                
                const icon = this.getAttribute('data-icon') || 'fas fa-heart';
                document.getElementById('card_icon').value = icon;
                iconBadge.innerHTML = '<i class="' + icon + ' text-primary"></i>';

                document.getElementById('card_sort_order').value = this.getAttribute('data-sort-order') || '1';
                document.getElementById('card_status').value = this.getAttribute('data-status') || '1';
                cardModal.show();
            });
        });

        document.querySelectorAll('.btn-delete-card').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const title = this.getAttribute('data-title');
                document.getElementById('deleteCardTitle').innerText = title;
                document.getElementById('confirmDeleteCardBtn').href = '<?= base_url('admin/nosotros/tarjetas/eliminar/') ?>' + id;
                deleteModal.show();
            });
        });
    });
</script>
<?= $this->endSection() ?>
