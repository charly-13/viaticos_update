<!-- Modal -->
<div class="modal fade" id="modalFormCargaMasiva" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl-custom">
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">Nueva </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

        <form id="formComprobacion" name="formComprobacion">
          <input type="hidden" id="idviatico" name="idviatico" value="">
          <input type="hidden" id="usuarioid" name="usuarioid" value="<?= $_SESSION['userData']['id_usuario'] ?>">

          <input type="hidden" class="form-control" id="idcc_area_inicial" readonly name="idcc_area_inicial" value="<?= $_SESSION['userData']['id_ccarea'] ?>">
          <input type="hidden" class="form-control" id="idcc_direccion_final" readonly name="idcc_direccion_final" value="<?= $_SESSION['userData']['id_ccarea'] ?>">



          <input type="hidden" id="" name="" value="">
          <input type="hidden" id="idjefedirecto" name="idjefedirecto">
          <input type="hidden" id="idjefedirectosuperior" name="idjefedirectosuperior">
          <input type="hidden" id="id_colaborador" name="id_colaborador">
          <input type="hidden" id="email_jefe_directo" name="email_jefe_directo" value="<?= $_SESSION['userData']['email_jefe'] ?>">
          <input class="form-control" id="fechacreacion" name="fechacreacion" type="datetime-local" readonly style="display: none;">


<!-- Sección Carga Masiva (oculta por defecto) -->
<div id="seccionCargaMasiva" class="mt-3"
     style="background:#f7f9fc; padding:0; border-radius:0;">
  <div class="alert alert-warning mb-3"
       style="margin:0 0 16px 0; border-radius:12px; border:1px solid rgba(247,181,0,.35); background:linear-gradient(135deg, rgba(247,181,0,.12), rgba(247,181,0,.08)); color:#6d5200;">
    <strong><i class="fa-solid fa-circle-info" style="margin-right:6px;"></i>Nota:</strong>
    Para <u>Vuelos</u> y <u>Hospedaje</u> usa el layout correspondiente.
    Puedes descargar un ejemplo con los botones de abajo.
  </div>

  <div class="card"
       style="border:0; border-radius:16px; box-shadow:0 6px 20px rgba(15,76,129,.12); overflow:hidden;">
    <div class="card-body"
         style="background:#fff; border-radius:16px; padding:24px;">

      <!-- Radios Vuelos / Hospedaje -->
      <div class="mb-3" style="margin-bottom:16px;">
        <label class="form-label d-block"
               style="display:flex; align-items:center; gap:.5rem; font-weight:700; color:#0b355a; margin-bottom:8px;">
          <i class="fa-solid fa-cloud-arrow-up" style="opacity:.9;"></i> Vuelos y Hospedaje
        </label>

        <div class="d-flex flex-wrap align-items-center" style="gap:8px;">
          <div class="form-check form-check-inline" style="margin-right:8px;">
            <input class="form-check-input" type="radio" name="tipoCarga" id="radioVuelos" value="vuelos"
                   aria-controls="bloqueVuelos"
                   style="width:1.05rem; height:1.05rem; cursor:pointer;">
            <label class="form-check-label" for="radioVuelos"
                   style="margin-left:6px; padding:.25rem .6rem; border:1px solid #e5e9f2; border-radius:999px; background:#fff; color:#0b355a; font-weight:500; user-select:none;">
              <i class="fa-solid fa-plane-up" style="width:1.15rem; display:inline-flex; justify-content:center; margin-right:.35rem;"></i>
              Vuelos
            </label>
          </div>

          <div class="form-check form-check-inline" style="margin-right:8px;">
            <input class="form-check-input" type="radio" name="tipoCarga" id="radioHospedaje" value="hospedaje"
                   aria-controls="bloqueHospedaje"
                   style="width:1.05rem; height:1.05rem; cursor:pointer;">
            <label class="form-check-label" for="radioHospedaje"
                   style="margin-left:6px; padding:.25rem .6rem; border:1px solid #e5e9f2; border-radius:999px; background:#fff; color:#0b355a; font-weight:500; user-select:none;">
              <i class="fa-solid fa-hotel" style="width:1.15rem; display:inline-flex; justify-content:center; margin-right:.35rem;"></i>
              Hospedaje
            </label>
          </div>
        </div>
      </div>

      <!-- BLOQUE VUELOS -->
      <div id="bloqueVuelos" class="mb-3" style="display:none; margin-bottom:16px;" aria-live="polite">
        <div class="d-flex flex-wrap gap-2 mb-2" style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
          <button type="button" id="btnLayoutVuelos" class="btn btn-sm btn-secondary"
                  style="border:1px solid #dfe6ee; background:linear-gradient(180deg, #f9fafb, #f3f5f8); color:#0b355a; font-weight:600; border-radius:10px; padding:.35rem .7rem;">
            <i class="fa-regular fa-file-excel" style="margin-right:.45rem; opacity:.9;"></i>
            Descargar layout de Vuelos
          </button>
        </div>

        <label class="form-label"
               style="font-weight:600; color:#0b355a; margin-bottom:6px;">
          <i class="fa-solid fa-upload" style="color:#0f4c81; margin-right:6px;"></i>
          Cargar XLSX de Vuelos
        </label>
        <input type="file" id="fileVuelos" class="form-control" accept=".xlsx,.xls"
               style="border-radius:10px; padding:.6rem .75rem; border:1px solid #e0e6ef; margin-bottom:6px;">
        <small class="text-muted" style="color:#6c757d;">
          <i class="fa-regular fa-circle-question" style="margin-right:6px;"></i>
          Formato aceptado: .xlsx / .xls
        </small>

        <div class="table-responsive mt-3" style="margin-top:12px;">
          <table class="table table-bordered table-striped" id="tablaVuelos" style="display:none; margin:0; border-radius:12px; overflow:hidden;">
            <thead style="background:linear-gradient(180deg, #0f4c81, #0b3d66); color:#fff;">
              <tr>
                <th style="font-weight:600; letter-spacing:.2px; border:0;">Columna</th>
                <th style="font-weight:600; letter-spacing:.2px; border:0;">Ejemplo</th>
              </tr>
            </thead>
            <tbody>
              <tr style="transition:background .15s ease;">
                <td>—</td><td>—</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- BLOQUE HOSPEDAJE -->
      <div id="bloqueHospedaje" class="mb-3" style="display:none; margin-bottom:16px;" aria-live="polite">
        <div class="d-flex flex-wrap gap-2 mb-2" style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
          <button type="button" id="btnLayoutHospedaje" class="btn btn-sm btn-secondary"
                  style="border:1px solid #dfe6ee; background:linear-gradient(180deg, #f9fafb, #f3f5f8); color:#0b355a; font-weight:600; border-radius:10px; padding:.35rem .7rem;">
            <i class="fa fa-file-excel-o" style="margin-right:.45rem; opacity:.9;"></i>
            Descargar layout de Hospedaje
          </button>
        </div>

        <label class="form-label"
               style="font-weight:600; color:#0b355a; margin-bottom:6px;">
          <i class="fa-solid fa-upload" style="color:#0f4c81; margin-right:6px;"></i>
          Cargar XLSX de Hospedaje
        </label>
        <input type="file" id="fileHospedaje" class="form-control" accept=".xlsx,.xls"
               style="border-radius:10px; padding:.6rem .75rem; border:1px solid #e0e6ef; margin-bottom:6px;">
        <small class="text-muted" style="color:#6c757d;">
          <i class="fa-regular fa-circle-question" style="margin-right:6px;"></i>
          Formato aceptado: .xlsx / .xls
        </small>

        <div class="table-responsive mt-3" style="margin-top:12px;">
          <table class="table table-bordered table-striped" id="tablaHospedaje" style="display:none; margin:0; border-radius:12px; overflow:hidden;">
            <thead style="background:linear-gradient(180deg, #0f4c81, #0b3d66); color:#fff;">
              <tr>
                <th style="font-weight:600; letter-spacing:.2px; border:0;">Columna</th>
                <th style="font-weight:600; letter-spacing:.2px; border:0;">Ejemplo</th>
              </tr>
            </thead>
            <tbody>
              <tr style="transition:background .15s ease;">
                <td>—</td><td>—</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- Acciones al pie -->
      <!-- <div class="d-flex justify-content-end" style="display:flex; gap:8px; justify-content:flex-end;">
        <button class="btn" type="button" id="btnAyuda"
                style="border:1px solid #e4e8ef; background:#fff; color:#0b355a; font-weight:600; border-radius:10px; padding:.4rem .8rem;">
          <i class="fa-regular fa-life-ring" style="margin-right:.45rem;"></i> Ayuda
        </button>
        <button class="btn" type="button" id="btnPoliticas"
                style="border:1px solid #e4e8ef; background:#fff; color:#0b355a; font-weight:600; border-radius:10px; padding:.4rem .8rem;">
          <i class="fa-regular fa-file-lines" style="margin-right:.45rem;"></i> Políticas
        </button>
      </div> -->

    </div>
  </div>
</div>



        </form>
      </div>
    </div>
  </div>
</div>






