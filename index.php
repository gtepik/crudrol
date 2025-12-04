<!DOCTYPE html>
<html>
<title>Crud stores</title>
<head>
  <?php require_once "dependencias.php"; ?>

  <style>
    body {
        background: linear-gradient(135deg, #1f1c2c, #928dab);
        min-height: 100vh;
        color: #fff;
        font-family: 'Poppins', sans-serif;
    }

    h1 {
        text-align: center;
        font-weight: 700;
        color: #ffffff;
        text-shadow: 0px 2px 8px rgba(0,0,0,0.5);
        background: rgba(255,255,255,0.1);
        padding: 15px;
        border-radius: 12px;
        backdrop-filter: blur(8px);
    }

    .container {
        margin-top: 40px;
        padding: 25px;
        background: rgba(255,255,255,0.08);
        border-radius: 16px;
        backdrop-filter: blur(12px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    }

    .modal-content {
        background: rgba(255,255,255,0.15) !important;
        color: #fff;
        border-radius: 16px !important;
        backdrop-filter: blur(10px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.4);
        border: 1px solid rgba(255,255,255,0.2);
    }

    label {
        color: #fff;
        font-weight: 600;
    }

    .form-control {
        background: rgba(255,255,255,0.15);
        border: none;
        color: white;
        border-radius: 12px;
    }

    .form-control:focus {
        background: rgba(255,255,255,0.25);
        color: #fff;
        box-shadow: 0 0 10px rgba(255,255,255,0.4);
    }

    .btn-primary, .btn-warning, .btn-secondary {
        border-radius: 12px !important;
        padding: 8px 16px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-primary {
        background: #4facfe;
    }
    .btn-primary:hover {
        background: #00c6ff;
        transform: translateY(-2px);
    }

    .btn-warning {
        background: #f8b739;
        color: black !important;
    }
    .btn-warning:hover {
        background: #ffdd57;
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: #444;
    }
    .btn-secondary:hover {
        background: #666;
        transform: translateY(-2px);
    }

    #tablastores {
        margin-top: 25px;
        background: rgba(255,255,255,0.1);
        padding: 20px;
        border-radius: 16px;
        backdrop-filter: blur(8px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.25);
    }
  </style>

</head>
<body>
	<div class="container">
		<br>
		<h1>CRUD con Store Procedures </h1>
		<hr>
		<div class="row">
			<div class="col-sm-12">
				<div id="tablastores"></div>
			</div>
		</div>
	</div>

  <!--************************************************* agregar datosmodal ***********************************************-->
  <div class="modal fade" id="addmodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Agregar nuevo juego</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
        	<form id="frmAgrega">
        		<label>Nombre</label>
        		<input type="text" class="form-control form-control-sm" name="nombrej" id="nombrej">
        		<label>Año</label>
        		<input type="text" class="form-control form-control-sm" name="anioj" id="anioj">
        		<label>Empresa</label>
        		<input type="text" class="form-control form-control-sm" name="empresaj" id="empresaj">
        	</form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
          <button type="button" class="btn btn-raised btn-primary" id="btnAgregarJuego">Agregar</button>
        </div>
      </div>
    </div>
  </div>
  <!--************************************************* agregar datosmodal ***********************************************-->

  <!--************************************************* updatemodal ***********************************************-->
  <div class="modal fade" id="updatemodal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Actualiza Juego</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
        	<form id="frmactualiza">
            <input type="text" hidden="" name="id_juego" id="id_juego">
            <label>Nombre</label>
            <input type="text" class="form-control form-control-sm" name="nombrejU" id="nombrejU">
            <label>Año</label>
            <input type="text" class="form-control form-control-sm" name="aniojU" id="aniojU">
            <label>Empresa</label>
            <input type="text" class="form-control form-control-sm" name="empresajU" id="empresajU">
          </form>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
          <button type="button" class="btn btn-raised btn-warning" id="btnactualizar">Actualizar</button>
        </div>
      </div>
    </div>
  </div>
  <!--************************************************* updatemodal ***********************************************-->
</body>
</html>


<script type="text/javascript">
	$(document).ready(function(){
		$('#tablastores').load('tabla.php');

    $('#btnAgregarJuego').click(function(){
      if(validarFormVacio('frmAgrega') > 0){
        alertify.alert("Debes llenar todos los campos por favor!");
        return false;
      }

      datos=$('#frmAgrega').serialize();

      $.ajax({
        type:"POST",
        data:datos,
        url:"php/insertar.php",
        success:function(r){
          if(r==1){
           $('#frmAgrega')[0].reset();
           $('#tablastores').load('tabla.php');
           alertify.success("Agregado con exito :)");
         }else{
          alertify.error("No se pudo agregar :(");
        }
      }
    });
    });
  });
</script>

<script type="text/javascript">
  $(document).ready(function(){
    $('#btnactualizar').click(function(){

      datos=$('#frmactualiza').serialize();
        $.ajax({
          type:"POST",
          data:datos,
          url:"php/actualizar.php",
          success:function(r){
            if(r==1){
             $('#tablastores').load('tabla.php');
               alertify.success("Actualizado con exito :)");
            }else{
               alertify.error("No se pudo actualizar :(");
            }
           }
        });
    });
  });
</script>

<script type="text/javascript">

  function obtenDatos(idjuego){
    $.ajax({
      type:"POST",
      data:"idjuego=" + idjuego,
      url:"php/obtenerRegistro.php",
      success:function(r){
        datos=jQuery.parseJSON(r);

        $('#id_juego').val(datos['id_juego']);
        $('#nombrejU').val(datos['nombrejU']);
        $('#aniojU').val(datos['aniojU']);
        $('#empresajU').val(datos['empresajU']);
      }
    });
  }

  function validarFormVacio(formulario){
    datos=$('#' + formulario).serialize();
    d=datos.split('&');
    vacios=0;
    for(i=0;i< d.length;i++){
      controles=d[i].split("=");
      if(controles[1]=="A" || controles[1]==""){
        vacios++;
      }
    }
    return vacios;
  }

  function elimina(idjuego){
      alertify.confirm('Eliminar juego', '¿Desea eliminar este registro?', 
              function(){ 
                  $.ajax({
                     type:"POST",
                      data:"idjuego=" + idjuego,
                      url:"php/eliminar.php",
                      success:function(r){
                          if(r==1){     
                              $('#tablastores').load('tabla.php');
                              alertify.success("Eliminado con exito :)");
                          }else{
                               alertify.error("No se pudo eliminar :(");
                          }
                      }
                  });
              }
              ,function(){ 
                alertify.error('Cancelo')
              });
  }

</script>
