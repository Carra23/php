<?php
/*
 * VISTA: administración (una sola vista para las tres secciones). Controlador: AdminController::catalogo()
 * Variables: $seccion, $titulo, $secciones, $registros.
 * Campos de cada sección (el nombre del campo es el nombre de la columna):
 *   categorias  → nombre_categoria
 *   ubicaciones → descripcion_ubicacion
 *   usuarios    → nombre_usuario, email, password (obligatoria al crear; vacía al editar = no cambiarla), rol
 * Imagen de ejemplo: docs/pantallas/administracion.png (cada número rojo es el del hueco: TODO N).
 */
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
  <h1 class="h3 mb-0"><?php /* TODO 89: título de la sección */ ?></h1>
  <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#ventana-formulario"><i class="bi bi-plus-lg"></i> Añadir</button>
</div>

<ul class="nav nav-pills mb-3">
  <?php /* TODO 90: una pestaña por sección:  <li class="nav-item"><a class="nav-link active" href="...&amp;seccion=categorias">Categorías</a></li> */ ?>
</ul>

<div class="table-responsive card">
  <table class="table table-hover align-middle mb-0">
    <thead><tr>
      <?php /* TODO 91: un <th> por campo (sin la contraseña) y, en usuarios, <th>Estado</th>. */ ?>
      <th></th>
    </tr></thead>
    <tbody>

      <?php /*
        TODO 92: una fila por registro. El botón «Editar» lleva data-id-registro y un data-<campo> por cada campo (sin la contraseña);
        js/admin.js los copia a la ventana. La segunda acción es un formulario POST: «borrar» en categorías y
        ubicaciones; «activar» (icono bi-toggle-on o bi-toggle-off) en usuarios.

            <tr>
              <td>NOMBRE</td>
              <td class="text-end text-nowrap">
                <button class="btn btn-sm btn-outline-primary" title="Editar" data-bs-toggle="modal" data-bs-target="#ventana-formulario" data-id-registro="ID" data-nombre_categoria="NOMBRE"><i class="bi bi-pencil"></i></button>
                <form method="post" action="index.php?controlador=admin&amp;accion=borrar" class="d-inline" data-confirmar="¿Borrar este registro?">
                  <input type="hidden" name="csrf_token" value="TOKEN">
                  <input type="hidden" name="seccion" value="categorias">
                  <input type="hidden" name="id_registro" value="ID">
                  <button class="btn btn-sm btn-outline-danger" title="Borrar"><i class="bi bi-trash"></i></button>
                </form>
              </td>
            </tr>
      */ ?>

    </tbody>
  </table>
</div>

<!-- Una sola ventana para añadir y editar: js/admin.js la rellena al pulsar «Editar» -->
<?php /* TODO 93: en data-nombre-registro, el nombre en singular: categoría, ubicación o usuario. */ ?>
<div class="modal fade" id="ventana-formulario" tabindex="-1" data-nombre-registro=""><div class="modal-dialog"><form class="modal-content needs-validation" method="post" action="index.php?controlador=admin&amp;accion=guardar" novalidate>
  <div class="modal-header"><h2 class="modal-title h5" id="titulo-ventana"></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button></div>
  <div class="modal-body">
    <?php /* TODO 94: rellenar el token CSRF y la sección. El id_registro lo escribe js/admin.js. */ ?>
    <input type="hidden" name="csrf_token" value="">
    <input type="hidden" name="seccion" value="">
    <input type="hidden" name="id_registro" value="">

    <?php /*
      TODO 95: los campos de la sección actual.

          <div class="mb-2"><label class="form-label" for="campo-nombre">Nombre</label>
            <input id="campo-nombre" name="nombre_categoria" type="text" class="form-control" maxlength="100" required></div>
    */ ?>

  </div>
  <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button><button class="btn btn-primary">Guardar</button></div>
</form></div></div>

<script src="js/admin.js" defer></script>
