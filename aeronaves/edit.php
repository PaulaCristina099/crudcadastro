<?php 
  require_once('functions.php'); 
  edit();
 include(HEADER_TEMPLATE); 
?>

<h2>Atualizar Aeronave</h2>

<form action="edit.php?id=<?php echo $aeronave['id']; ?>" method="post">
  <hr />
  <div class="row">
    <div class="form-group col-md-4">
      <label for="prefixo">Prefixo</label>
      <input type="text" id="prefixo" class="form-control" name="aeronave['prefixo']" required maxlength="10"
        value="<?php echo $aeronave['prefixo']; ?>"> 
    </div>

    <div class="form-group col-md-5">
      <label for="modelo">Modelo</label>
      <input type="text" id="modelo" class="form-control" name="aeronave['modelo']" required maxlength="100" 
        value="<?php echo $aeronave['modelo']; ?>">
    </div>

    <div class="form-group col-md-3">
      <label for="tripulacao">Tripulação</label>
      <input type="number" id="tripulacao" class="form-control" name="aeronave['tripulacao']" required 
        value="<?php echo $aeronave['tripulacao']; ?>"> 
    </div>
  </div>
  
  <div class="row">
    <div class="form-group col-md-6">
      <label for="data_fab">Data de Fabricação</label>
      <input type="date" id="data_fab" class="form-control" name="aeronave['data_fab']" required 
        value="<?php echo $aeronave['data_fab']; ?>">
    </div>

    <div class="form-group col-md-6">
      <label for="foto">Foto</label>
      <input type="text" id="foto" class="form-control" name="aeronave['foto']" maxlength="255" 
        value="<?php echo $aeronave['foto']; ?>">
    </div>
  </div>
  
  <div id="actions" class="row">
    <div class="col-md-12 mt-2">
      <button type="submit" class="btn btn-secondary"><i class="fa-solid fa-sd-card"></i> Salvar</button>
      <a href="index.php" class="btn btn-light"><i class="fa-solid fa-arrow-rotate-left"></i> Cancelar</a>
    </div>
  </div>
</form>

<?php include(FOOTER_TEMPLATE); ?>