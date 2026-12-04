<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container my-5">
    <h2 class="mb-4" style="font-family: var(--font-heading); color: var(--dg-primary);">Finalizar Pedido</h2>
    
    <?php if (session()->has('errors')): ?>
        <div class="alert alert-danger rounded-4">
            <ul class="mb-0">
            <?php foreach (session('errors') as $error): ?>
                <li><?= esc($error) ?></li>
            <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>

    <?php if (session()->has('error')): ?>
        <div class="alert alert-danger rounded-4">
            <i class="fas fa-exclamation-circle me-2"></i><?= esc(session('error')) ?>
        </div>
    <?php endif ?>

    <form action="<?= base_url('checkout/procesar') ?>" method="POST" id="checkoutForm">
        <?= csrf_field() ?>
        
        <div class="row g-4">
            <!-- Formulario de Datos -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4 border-bottom pb-2">1. Datos Personales</h4>
                        
                        <?php
                            $defaultName     = old('customer_name') ?: ($userData ? trim(($userData->name ?? '') . ' ' . ($userData->lastname ?? '')) : '');
                            $defaultPhone    = old('phone') ?: ($userData->phone ?? '');
                            $defaultWhatsapp = old('whatsapp') ?: ($userData->whatsapp ?? '');
                            $defaultEmail    = old('customer_email') ?: ($userData->email ?? '');
                        ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="customer_name" class="form-label">Nombre Completo *</label>
                                <input type="text" class="form-control" id="customer_name" name="customer_name" value="<?= esc($defaultName) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="customer_email" class="form-label">Correo electrónico <span class="text-muted small">(Opcional)</span></label>
                                <input type="email" class="form-control" id="customer_email" name="customer_email" value="<?= esc($defaultEmail) ?>" placeholder="ejemplo@correo.com">
                                <small class="text-muted" style="font-size:0.75rem;">Puedes recibir el comprobante de tu compra aquí.</small>
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label">Teléfono *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" value="<?= esc($defaultPhone) ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="whatsapp" class="form-label">WhatsApp <span class="text-muted small">(Opcional)</span></label>
                                <input type="tel" class="form-control" id="whatsapp" name="whatsapp" value="<?= esc($defaultWhatsapp) ?>">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4 border-bottom pb-2">2. Entrega y Domicilio</h4>
                        
                        <div class="mb-3">
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="delivery_type" id="delivery_domicilio" value="domicilio" <?= old('delivery_type', 'domicilio') === 'domicilio' ? 'checked' : '' ?>>
                                <label class="form-check-label fw-bold" for="delivery_domicilio"><i class="fas fa-motorcycle me-1 text-primary"></i> Envío a Domicilio</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="delivery_type" id="delivery_recoger" value="recoger" <?= old('delivery_type') === 'recoger' ? 'checked' : '' ?>>
                                <label class="form-check-label fw-bold" for="delivery_recoger"><i class="fas fa-store me-1 text-secondary"></i> Recoger en Tienda</label>
                            </div>
                        </div>

                        <div id="domicilio-fields">
                            <div class="row g-3">
                                <!-- Campo Departamento -->
                                <div class="col-md-6">
                                    <label for="department" class="form-label fw-bold">Departamento *</label>
                                    <select class="form-select" id="department" name="department" required>
                                        <option value="">Selecciona un departamento...</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= esc($dept) ?>" <?= old('department', 'Antioquia') === $dept ? 'selected' : '' ?>><?= esc($dept) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Campo Municipio Dinámico -->
                                <div class="col-md-6">
                                    <label for="municipality" class="form-label fw-bold">Municipio *</label>
                                    <select class="form-select" id="municipality" name="municipality" required <?= empty(old('department', 'Antioquia')) ? 'disabled' : '' ?>>
                                        <option value="">Selecciona un municipio...</option>
                                        <?php if (!empty($antioquiaMunicipalities)): ?>
                                            <?php foreach ($antioquiaMunicipalities as $mun): ?>
                                                <?php $hasCost = ($mun->cost !== null && (int)$mun->cost > 0); ?>
                                                <option value="<?= esc($mun->municipality) ?>" 
                                                        data-cost="<?= $hasCost ? (int)$mun->cost : '' ?>"
                                                        data-has-rate="<?= $hasCost ? '1' : '0' ?>"
                                                        <?= old('municipality') === $mun->municipality ? 'selected' : '' ?>>
                                                    <?= esc($mun->municipality) ?><?= $hasCost ? ' (+$' . number_format($mun->cost, 0, ',', '.') . ')' : ' (Sin cobertura)' ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </select>
                                    <small class="text-muted" id="municipality-helper">Selecciona tu municipio para calcular el valor del domicilio.</small>
                                </div>

                                <!-- Mensaje de Advertencia si el Municipio NO tiene tarifa configurada -->
                                <div class="col-12 d-none" id="no-rate-alert">
                                    <div class="alert alert-warning border-0 rounded-4 d-flex align-items-center mb-0">
                                        <i class="fas fa-exclamation-triangle fa-2x me-3 text-warning"></i>
                                        <div>
                                            <strong class="d-block text-dark">Domicilio aún no habilitado</strong>
                                            <span class="text-muted small" id="no-rate-text">El domicilio para este municipio aún no está habilitado para entregas automatizadas. Por favor comunícate a nuestra línea de atención para coordinar un envío especial o selecciona recoger en tienda.</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="neighborhood" class="form-label">Barrio</label>
                                    <input type="text" class="form-control" id="neighborhood" name="neighborhood" value="<?= old('neighborhood') ?>" placeholder="Ej: Laureles, El Poblado, Boston...">
                                </div>
                                <div class="col-md-6">
                                    <label for="address" class="form-label">Dirección Detallada *</label>
                                    <input type="text" class="form-control" id="address" name="address" value="<?= old('address') ?>" placeholder="Calle, Carrera, Circular...">
                                </div>
                                <div class="col-md-12">
                                    <label for="delivery_instructions" class="form-label">Instrucciones de entrega (Opcional)</label>
                                    <input type="text" class="form-control" id="delivery_instructions" name="delivery_instructions" placeholder="Número de apartamento, torre, casa, conjunto o indicaciones" value="<?= old('delivery_instructions') ?>">
                                </div>
                            </div>
                        </div>

                        <div id="recoger-info" class="d-none">
                            <div class="alert alert-info border-0 rounded-4 p-3 mt-3">
                                <i class="fas fa-store me-2 text-primary"></i> <strong>Recoger en Tienda:</strong> Podrás recoger tu pedido en nuestra sede principal sin costo de envío adicional una vez confirmado el pedido.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-4 border-bottom pb-2">3. Pago y Notas</h4>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Método de Pago *</label>
                            <div class="row g-2">
                                <div class="col-sm-4">
                                    <div class="form-check border rounded-3 p-3 text-center">
                                        <input class="form-check-input float-none ms-0 mb-2" type="radio" name="payment_method" id="pay_nequi" value="Nequi/Daviplata" required <?= old('payment_method', 'Nequi/Daviplata') === 'Nequi/Daviplata' ? 'checked' : '' ?>>
                                        <label class="form-check-label d-block fw-bold" for="pay_nequi">
                                            Transferencia (Nequi/Daviplata)
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-check border rounded-3 p-3 text-center">
                                        <input class="form-check-input float-none ms-0 mb-2" type="radio" name="payment_method" id="pay_cash" value="Efectivo" <?= old('payment_method') === 'Efectivo' ? 'checked' : '' ?>>
                                        <label class="form-check-label d-block fw-bold" for="pay_cash">
                                            Efectivo al recibir
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label for="notes" class="form-label">Notas Adicionales sobre tu pedido (Opcional)</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Mensajes especiales para tarjetas, preferencias de entrega, etc."><?= old('notes') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Resumen y Total -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 sticky-top" style="top: 20px;">
                    <div class="card-body p-4 bg-light rounded-4">
                        <h5 class="fw-bold mb-4">Tu Pedido</h5>
                        
                        <ul class="list-group list-group-flush mb-4 bg-transparent">
                            <?php foreach($cart as $item): ?>
                            <li class="list-group-item bg-transparent px-0 d-flex justify-content-between align-items-center border-bottom-0 pb-2">
                                <div>
                                    <h6 class="my-0"><?= esc($item['name']) ?></h6>
                                    <small class="text-muted">Cant: <?= $item['quantity'] ?></small>
                                </div>
                                <span class="text-muted">$<?= number_format($item['subtotal'], 0, ',', '.') ?></span>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                        
                        <div class="border-top pt-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal productos:</span>
                                <strong id="checkout-original-subtotal"><?= $summary['formatted']['original_price_subtotal'] ?></strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2 text-danger <?= ($summary['product_discount_total'] > 0) ? '' : 'd-none' ?>" id="checkout-product-discount-row">
                                <span>Descuentos productos:</span>
                                <strong id="checkout-product-discount"><?= $summary['formatted']['product_discount_total'] ?></strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Subtotal con descuento:</span>
                                <strong id="checkout-subtotal-after-discount"><?= $summary['formatted']['subtotal_after_product_discount'] ?></strong>
                            </div>

                            <div class="d-flex justify-content-between mb-2 text-success <?= ($summary['coupon_discount_total'] > 0) ? '' : 'd-none' ?>" id="checkout-coupon-discount-row">
                                <span>Descuento Cupón (<?= esc($appliedCoupon['code'] ?? '') ?>):</span>
                                <strong id="checkout-coupon-discount"><?= $summary['formatted']['coupon_discount_total'] ?></strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3 text-secondary" id="shipping-row">
                                <span>Valor del Envío:</span>
                                <strong id="shipping-cost" class="text-dark">$0</strong>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-4 border-top pt-2">
                                <h5 class="fw-bold">TOTAL A PAGAR:</h5>
                                <h4 class="fw-bold" style="color: var(--dg-primary);" id="final-total" data-subtotal-after-coupon="<?= $summary['subtotal_after_coupon'] ?>"><?= $summary['formatted']['final_total'] ?></h4>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-dg-primary btn-lg w-100 rounded-pill" id="btnConfirmOrder">
                            <i class="fas fa-check-circle me-2"></i> Confirmar Pedido
                        </button>

                        <div id="btn-disabled-msg" class="text-danger small text-center mt-2 d-none">
                            <i class="fas fa-lock me-1"></i> Selecciona un municipio con cobertura para confirmar tu compra.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeDomicilio = document.getElementById('delivery_domicilio');
        const typeRecoger = document.getElementById('delivery_recoger');
        const domicilioFields = document.getElementById('domicilio-fields');
        const recogerInfo = document.getElementById('recoger-info');
        const deptSelect = document.getElementById('department');
        const munSelect = document.getElementById('municipality');
        const addressInput = document.getElementById('address');
        const shippingCostEl = document.getElementById('shipping-cost');
        const finalTotalEl = document.getElementById('final-total');
        const btnConfirm = document.getElementById('btnConfirmOrder');
        const btnDisabledMsg = document.getElementById('btn-disabled-msg');
        const noRateAlert = document.getElementById('no-rate-alert');
        const noRateText = document.getElementById('no-rate-text');
        const munHelper = document.getElementById('municipality-helper');

        const baseSubtotal = parseFloat(finalTotalEl.getAttribute('data-subtotal-after-coupon')) || 0;
        const baseUrl = '<?= base_url() ?>';

        function formatCOP(val) {
            return '$' + new Intl.NumberFormat('es-CO', { maximumFractionDigits: 0 }).format(Math.round(val));
        }

        // Alternar campos de domicilio vs recoger
        function toggleDeliveryFields() {
            if (typeDomicilio.checked) {
                domicilioFields.style.display = 'block';
                recogerInfo.classList.add('d-none');
                deptSelect.required = true;
                munSelect.required = true;
                addressInput.required = true;
                calculateShippingAuto();
            } else {
                domicilioFields.style.display = 'none';
                recogerInfo.classList.remove('d-none');
                deptSelect.required = false;
                munSelect.required = false;
                addressInput.required = false;
                noRateAlert.classList.add('d-none');
                btnConfirm.disabled = false;
                btnDisabledMsg.classList.add('d-none');
                shippingCostEl.innerText = '$0';
                shippingCostEl.className = 'text-success fw-bold';
                finalTotalEl.innerText = formatCOP(baseSubtotal);
            }
        }

        // Cargar municipios dinámicamente si cambia de departamento
        deptSelect.addEventListener('change', function() {
            const selectedDept = this.value.trim();
            munSelect.innerHTML = '<option value="">Selecciona un municipio...</option>';
            munSelect.value = '';
            noRateAlert.classList.add('d-none');
            
            if (!selectedDept) {
                munSelect.disabled = true;
                calculateShippingAuto();
                return;
            }

            munSelect.disabled = true;
            munHelper.innerText = 'Cargando municipios de ' + selectedDept + '...';

            fetch(baseUrl + 'checkout/municipios/' + encodeURIComponent(selectedDept))
                .then(res => res.json())
                .then(data => {
                    munSelect.disabled = false;
                    munHelper.innerText = 'Selecciona tu municipio para calcular el valor del domicilio.';
                    if (data.status === 'success' && data.municipalities) {
                        data.municipalities.forEach(m => {
                            const opt = document.createElement('option');
                            opt.value = m.municipality;
                            opt.text = m.municipality + (m.has_rate ? ' (+' + m.formatted_cost + ')' : ' (Sin cobertura)');
                            opt.setAttribute('data-cost', m.cost !== null ? m.cost : '');
                            opt.setAttribute('data-has-rate', m.has_rate ? '1' : '0');
                            munSelect.appendChild(opt);
                        });
                    }
                    calculateShippingAuto();
                })
                .catch(() => {
                    munSelect.disabled = false;
                    munHelper.innerText = 'Error al cargar municipios. Intenta de nuevo.';
                });
        });

        // Calcular y validar domicilio al cambiar municipio
        function calculateShippingAuto() {
            if (!typeDomicilio.checked) return;

            const selectedDept = deptSelect.value.trim();
            const selectedMun = munSelect.value.trim();

            if (!selectedDept || !selectedMun) {
                shippingCostEl.innerText = '$0';
                shippingCostEl.className = 'text-muted';
                finalTotalEl.innerText = formatCOP(baseSubtotal);
                noRateAlert.classList.add('d-none');
                btnConfirm.disabled = true;
                btnDisabledMsg.classList.remove('d-none');
                return;
            }

            const selectedOpt = munSelect.options[munSelect.selectedIndex];
            const hasRate = selectedOpt ? selectedOpt.getAttribute('data-has-rate') === '1' : false;

            if (!hasRate) {
                // Municipio sin tarifa configurada (Regla 1.6)
                shippingCostEl.innerText = 'No disponible';
                shippingCostEl.className = 'text-danger fw-bold';
                finalTotalEl.innerText = formatCOP(baseSubtotal);
                noRateText.innerText = 'El domicilio para ' + selectedMun + ' (' + selectedDept + ') aún no está habilitado para entregas automatizadas. No es posible completar el pedido hasta contar con una tarifa válida.';
                noRateAlert.classList.remove('d-none');
                btnConfirm.disabled = true;
                btnDisabledMsg.classList.remove('d-none');
                return;
            }

            // Consultar tarifa al servidor para validación segura
            noRateAlert.classList.add('d-none');
            const formData = new FormData();
            formData.append('department', selectedDept);
            formData.append('municipality', selectedMun);

            fetch(baseUrl + 'checkout/calcular-domicilio', {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 'success' && data.has_rate) {
                    const cost = parseInt(data.cost, 10);
                    shippingCostEl.innerText = data.formatted_cost;
                    shippingCostEl.className = 'text-dark fw-bold';
                    
                    if (data.summary && data.summary.formatted) {
                        finalTotalEl.innerText = data.summary.formatted.final_total;
                    } else {
                        finalTotalEl.innerText = formatCOP(baseSubtotal + cost);
                    }
                    
                    noRateAlert.classList.add('d-none');
                    btnConfirm.disabled = false;
                    btnDisabledMsg.classList.add('d-none');
                } else {
                    // Sin tarifa en servidor
                    shippingCostEl.innerText = 'No disponible';
                    shippingCostEl.className = 'text-danger fw-bold';
                    finalTotalEl.innerText = formatCOP(baseSubtotal);
                    noRateText.innerText = data.message || 'El domicilio para ' + selectedMun + ' aún no está habilitado.';
                    noRateAlert.classList.remove('d-none');
                    btnConfirm.disabled = true;
                    btnDisabledMsg.classList.remove('d-none');
                }
            })
            .catch(() => {
                // Fallback seguro usando el data-cost del select
                const cost = parseInt(selectedOpt.getAttribute('data-cost'), 10);
                if (cost > 0) {
                    shippingCostEl.innerText = formatCOP(cost);
                    shippingCostEl.className = 'text-dark fw-bold';
                    finalTotalEl.innerText = formatCOP(baseSubtotal + cost);
                    btnConfirm.disabled = false;
                    btnDisabledMsg.classList.add('d-none');
                }
            });
        }

        typeDomicilio.addEventListener('change', toggleDeliveryFields);
        typeRecoger.addEventListener('change', toggleDeliveryFields);
        munSelect.addEventListener('change', calculateShippingAuto);

        // Inicializar al cargar
        toggleDeliveryFields();
    });
</script>
<?= $this->endSection() ?>
