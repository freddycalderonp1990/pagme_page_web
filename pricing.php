<?php
$pagmePlanLink = static function (string $plan): string {
  $message = sprintf(
    'Hola, me interesa el %s de PagMe. ¿Me pueden ayudar con la activación?',
    $plan
  );

  return 'https://wa.me/593988500896?text=' . rawurlencode($message);
};
?>

<section id="pricing" class="pricing section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Planes PagMe</h2>
        <p>Elige el plan que te interesa y consulta por WhatsApp cómo activarlo.</p>
      </div>

      <div class="container">
        <div class="row justify-content-center gy-4">

          <!-- Plan Gratis -->
          <div class="col-lg-3 d-flex align-items-stretch">
            <div class="promo-card h-100" style="background: linear-gradient(135deg, #6c757d, #adb5bd);">
              <h3>Plan Gratis</h3>


              <h4 class="precio-ahora">
                <span class="monto">$0</span>
                <span class="detalle">/ mes</span>
              </h4>
              <p class="msj">✨ Empieza sin riesgo y prueba todas las funciones durante <strong>30 días</strong>.</p>
              <a href="https://play.google.com/store/apps/details?id=underpro.ecuador.pagme_underpro"
                class="buy-btn" target="_blank" rel="noopener noreferrer">Descargar gratis</a>
            </div>
          </div>

          <!-- Plan Normal -->
          <div class="col-lg-3 d-flex align-items-stretch">
            <div class="promo-card h-100" style="background: linear-gradient(135deg, #195ba6, #437357);">
              <h3>Plan Normal</h3>



              <h4 class="precio-ahora">
                <span class="monto">$8</span>
                <span class="detalle">/ mes</span>
              </h4>
              <p class="msj">🗓️ Este plan añade <strong>30 días</strong> a los que aún tengas disponibles.</p>
              <a href="<?= htmlspecialchars($pagmePlanLink('Plan Normal de $8 al mes'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                class="buy-btn" target="_blank" rel="noopener noreferrer">Consultar este plan</a>
            </div>
          </div>

          <!-- Plan Trimestral -->
<div class="col-lg-3 d-flex align-items-stretch">
  <div class="promo-card h-100" style="background: linear-gradient(135deg, #6A11CB, #2575FC);">
    <h3>Plan Trimestral</h3>
    <p class="precio-antes">Precio Normal: $24.00</p>

    <h4 class="precio-ahora">
      <span class="monto">$21.60</span>
      <span class="detalle">/ 3 meses</span>
    </h4>

    <p class="ahorro">🎉 Ahorras $2.40 (10%)</p>
    <p class="msj">🗓️ Este plan añade <strong>90 días</strong> a los que aún tengas disponibles.</p>

    <a href="<?= htmlspecialchars($pagmePlanLink('Plan Trimestral de $21.60 por 3 meses'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
      class="buy-btn" target="_blank" rel="noopener noreferrer">Consultar promoción</a>
  </div>
</div>

<!-- Plan Semestral -->
<div class="col-lg-3 d-flex align-items-stretch">
  <div class="promo-card h-100" style="background: linear-gradient(135deg, #FF512F, #F09819);">
    <h3>Plan Semestral</h3>
    <p class="precio-antes">Precio Normal: $48.00</p>

    <h4 class="precio-ahora">
      <span class="monto">$38.40</span>
      <span class="detalle">/ 6 meses</span>
    </h4>

    <p class="ahorro">🎉 Ahorras $9.60 (20%)</p>
    <p class="msj">🗓️ Este plan añade <strong>180 días</strong> a los que aún tengas disponibles.</p>

    <a href="<?= htmlspecialchars($pagmePlanLink('Plan Semestral de $38.40 por 6 meses'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
      class="buy-btn" target="_blank" rel="noopener noreferrer">Consultar promoción</a>
  </div>
</div>

<!-- Plan Anual -->
<div class="col-lg-3 d-flex align-items-stretch">
  <div class="promo-card h-100" style="background: linear-gradient(135deg, #11998E, #38EF7D);">
    <h3>Plan Anual</h3>
    <p class="precio-antes">Precio Normal: $96.00</p>

    <h4 class="precio-ahora">
      <span class="monto">$67.20</span>
      <span class="detalle">/ año</span>
    </h4>

    <p class="ahorro">🎉 Ahorras $28.80 (30%)</p>
    <p class="msj">🗓️ Este plan añade <strong>365 días</strong> a los que aún tengas disponibles.</p>

    <a href="<?= htmlspecialchars($pagmePlanLink('Plan Anual de $67.20'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
      class="buy-btn" target="_blank" rel="noopener noreferrer">Consultar promoción</a>
  </div>
</div>



        </div>
      </div>
    </section>
