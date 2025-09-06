<?= $header; ?>

<div class="container mt-2">
    <div class="my-2">
        <h4>Lista de Recursos</h4>
        <a href="<?= base_url("recursos/crear"); ?>" class="btn btn-sm btn-info">Registrar Nuevo Recurso</a>
    </div>

    <div class="table-responsive">
        <table class="table table-sm table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Portada</th>
                    <th>Título</th>
                    <th>Categoría</th>
                    <th>Subcategoría</th>
                    <th>Editorial</th>
                    <th>Año</th>
                    <th>Tipo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($recursos as $recurso) { ?>
                    <tr>
                        <td><?= $recurso['idrecurso']; ?></td>
                        <td>
                            <?php if($recurso['rutaportada']): ?>
                                <img src="<?= base_url("uploads/portadas/") ?><?= $recurso['rutaportada']; ?>" 
                                     alt="Portada" class="img-thumbnail" style="width: 60px">
                            <?php else: ?>
                                <span class="text-muted">Sin portada</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $recurso['titulo']; ?></td>
                        <td><?= $recurso['categoria']; ?></td>
                        <td><?= $recurso['subcategoria']; ?></td>
                        <td><?= $recurso['editorial']; ?></td>
                        <td><?= $recurso['apublicacion']; ?></td>
                        <td>
                            <span class="badge bg-<?= $recurso['tipo'] === 'Digital' ? 'info' : 'primary'; ?>">
                                <?= $recurso['tipo']; ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-<?= 
                                $recurso['estado'] === 'Bueno' ? 'success' : 
                                ($recurso['estado'] === 'Regular' ? 'warning' : 'danger'); ?>">
                                <?= $recurso['estado']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if($recurso['tipo'] === 'Digital' && $recurso['rutarecurso']): ?>
                                <a href="<?= base_url("uploads/recursos/") ?><?= $recurso['rutarecurso']; ?>" 
                                   class="btn btn-sm btn-success mb-1" target="_blank">Descargar</a>
                            <?php endif; ?>
                            <a href="<?= base_url('recursos/editar/'.$recurso['idrecurso']); ?>" class="btn btn-sm btn-warning mb-1">Editar</a>
                            <button onclick="confirmarEliminacion(<?= $recurso['idrecurso']; ?>, '<?= $recurso['titulo']; ?>')" class="btn btn-sm btn-danger mb-1">Eliminar</button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function confirmarEliminacion(idrecurso, titulo) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: `¿Deseas eliminar el recurso "${titulo}"? Esta acción no se puede deshacer.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Mostrar loading
            Swal.fire({
                title: 'Eliminando...',
                text: 'Por favor espere',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading()
                }
            });
            
            // Redirigir a la URL de eliminación
            window.location.href = '<?= base_url('recursos/eliminar/') ?>' + idrecurso;
        }
    });
}

<?php if(session()->getFlashdata('success')): ?>
    Swal.fire({
        title: '¡Éxito!',
        text: '<?= session()->getFlashdata('success') ?>',
        icon: 'success',
        confirmButtonText: 'OK'
    });
<?php endif; ?>

<?php if(session()->getFlashdata('error')): ?>
    Swal.fire({
        title: '¡Error!',
        text: '<?= session()->getFlashdata('error') ?>',
        icon: 'error',
        confirmButtonText: 'OK'
    });
<?php endif; ?>
</script>

<?= $footer; ?>