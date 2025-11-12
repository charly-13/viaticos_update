<!-- Modal -->
<div class="modal fade" id="modalGestionConciliacionVuelos" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header headerRegister">
        <h5 class="modal-title" id="titleModal">GESTIÓN DE CONCIILIACIÓN VUELOS MÁS HOTEL</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">

 <!-- Selector -->
<div class="mb-4 text-center">
  <!-- <label class="form-label form-title d-block mb-3">
    <i class="fas fa-list"></i> Selecciona una acción:
  </label> -->
  <div class="d-flex justify-content-center gap-4 flex-wrap">


    <!-- Card: Conciliar -->
   <div class="card shadow-sm text-center" id="card-conciliar" style="width: 12rem;">
      <div class="card-body">
        <input class="form-check-input d-none" type="radio" name="accion" id="conciliar">
        <label class="form-check-label d-block cursor-pointer" for="conciliar">
          <i class="fas fa-balance-scale fa-2x mb-2 text-primary"></i><br>
          <strong>Conciliar</strong>
        </label>
      </div>
    </div>

  </div>
</div>



          <!-- FORM CONCILIAR -->
       <form id="form-conciliar-vuelos" class="form-section-conciliacion-vuelos border rounded p-3 mb-3 bg-white">
  <input type="hidden" class="form-control" value="" name="idviaticovuelo" id="idviaticovuelo" readonly>
  
  <h6 class="form-title mb-3">
    <i class="fas fa-balance-scale me-1"></i> Conciliar Solicitud
  </h6>

  <!-- Nota visible -->
  <div class="alert alert-warning small d-flex align-items-start" role="alert">
    <i class="fas fa-exclamation-circle me-2 mt-1"></i>
    <div>
      <span style="font-size: 14px!important;"> Al conciliar esta solicitud, manifiestas tu conformidad con los montos comprobados y registrados.</span>
    </div>
  </div>

  <button type="submit" class="btn btn-primary w-100 mt-2">
    <i class="fas fa-check-circle me-1"></i> Conciliar
  </button>
</form>

     
      </div>
    </div>
  </div>
</div>

