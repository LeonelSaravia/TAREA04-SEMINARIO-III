<?= $header; ?>
<style>
    .form-control:focus, .form-select:focus {
        background-color: aliceblue;
    }
</style>

<div class="container mt-2">
    <div class="my-2">
        <h4>Registro de Recursos</h4>
        <a href="<?= base_url("recursos"); ?>">Volver</a>
    </div>

    <form action="<?= base_url('recursos/guardar'); ?>" method="POST" enctype="multipart/form-data" id="formRecurso">
        <div class="card">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-6 mb-2">
                        <label for="categoria">Categoría *</label>
                        <select name="categoria" id="categoria" class="form-select" required>
                            <option value="">Seleccione una categoría</option>
                            <?php foreach($categorias as $cat): ?>
                                <option value="<?= $cat['idcategoria']; ?>"><?= $cat['categoria']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="subcategoria">Subcategoría *</label>
                        <select name="subcategoria" id="subcategoria" class="form-select" required>
                            <option value="">Primero seleccione una categoría</option>
                        </select>
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-md-6 mb-2">
                        <label for="editorial">Editorial *</label>
                        <select name="editorial" id="editorial" class="form-select" required>
                            <option value="">Seleccione una editorial</option>
                            <?php foreach($editoriales as $ed): ?>
                                <option value="<?= $ed['ideditorial']; ?>"><?= $ed['editorial']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="tipo">Tipo de Recurso *</label>
                        <select name="tipo" id="tipo" class="form-select" required>
                            <option value="">Seleccione el tipo</option>
                            <option value="Físico">Físico</option>
                            <option value="Digital">Digital</option>
                        </select>
                    </div>
                </div>

                <div class="mb-2">
                    <label for="titulo">Título del Recurso *</label>
                    <input type="text" class="form-control" id="titulo" name="titulo" placeholder="Título del recurso" required>
                </div>

                <div class="row g-2">
                    <div class="col-md-4 mb-2">
                        <label for="apublicacion">Año de Publicación *</label>
                        <input type="number" class="form-control" id="apublicacion" name="apublicacion" 
                               min="1900" max="<?= date('Y'); ?>" placeholder="Ej: 2020" required>
                    </div>
                    <div class="col-md-4 mb-2">
                        <label for="isbn">ISBN</label>
                        <input type="text" class="form-control" id="isbn" name="isbn" placeholder="ISBN (opcional)">
                    </div>
                    <div class="col-md-4 mb-2">
                        <label for="numpaginas">Número de Páginas</label>
                        <input type="number" class="form-control" id="numpaginas" name="numpaginas" 
                               min="1" placeholder="Número de páginas (opcional)">
                    </div>
                </div>

                <div class="row g-2">
                    <div class="col-md-6 mb-2">
                        <label for="estado">Estado *</label>
                        <select name="estado" id="estado" class="form-select" required>
                            <option value="">Seleccione el estado</option>
                            <option value="Bueno">Bueno</option>
                            <option value="Regular">Regular</option>
                            <option value="Malo">Malo</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="portada">Portada *</label>
                        <input type="file" class="form-control" id="portada" name="portada" accept="image/*" required>
                        <small class="form-text text-muted">Formatos: JPG, PNG. Tamaño máximo: 1MB</small>
                    </div>
                </div>

                <div class="mb-2" id="archivo-container" style="display: none;">
                    <label for="archivo">Archivo Digital *</label>
                    <input type="file" class="form-control" id="archivo" name="archivo" accept=".pdf">
                    <small class="form-text text-muted">Solo archivos PDF. Tamaño máximo: 5MB</small>
                </div>
            </div>

            <div class="card-footer text-end">
                <button class="btn btn-sm btn-outline-secondary" type="button" onclick="window.location.href='<?= base_url('recursos'); ?>'">Cancelar</button>
                <button type="submit" class="btn btn-sm btn-primary">Guardar</button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const categoria = document.querySelector("#categoria");
    const subcategoria = document.querySelector("#subcategoria");
    const tipo = document.querySelector("#tipo");
    const archivoContainer = document.querySelector("#archivo-container");
    const archivo = document.querySelector("#archivo");
    const formRecurso = document.querySelector("#formRecurso");

    // Cargar subcategorías cuando cambia la categoría
    categoria.addEventListener('change', async () => {
        const idcategoria = categoria.value;
        
        if(!idcategoria){
            subcategoria.innerHTML = '<option value="">Primero seleccione una categoría</option>';
            return;
        }
        
        try{
            const response = await fetch(`<?= base_url('recursos/obtenerSubcategorias/') ?>${idcategoria}`, {
                method: 'GET',
                headers: { 'Content-Type': 'application/json' }
            });

            if (!response.ok) {
                throw new Error('Error en la solicitud: ' + response.status);
            }

            const data = await response.json();
            if(data.length){
                subcategoria.innerHTML = '<option value="">Seleccione una subcategoría</option>';
                data.forEach(subcat => {
                    subcategoria.innerHTML += `<option value="${subcat.idsubcategoria}">${subcat.subcategoria}</option>`;
                });
            }
        }
        catch(error){
            console.error('Error al cargar las subcategorías:', error);
        }
    });

    // Mostrar/ocultar campo de archivo según el tipo
    tipo.addEventListener('change', () => {
        if(tipo.value === 'Digital'){
            archivoContainer.style.display = 'block';
            archivo.setAttribute('required', 'required');
        } else {
            archivoContainer.style.display = 'none';
            archivo.removeAttribute('required');
        }
    });

    // Validación del formulario
    formRecurso.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Validación básica
        if(!categoria.value || !subcategoria.value || !editorial.value || !tipo.value || 
           !titulo.value || !apublicacion.value || !estado.value || !portada.value) {
            Swal.fire({
                title: 'Error',
                text: 'Por favor, complete todos los campos requeridos',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Validación específica para recursos digitales
        if(tipo.value === 'Digital' && !archivo.value) {
            Swal.fire({
                title: 'Error',
                text: 'Para recursos digitales debe subir un archivo',
                icon: 'error',
                confirmButtonText: 'OK'
            });
            return;
        }

        // Confirmación
        Swal.fire({
            title: '¿Confirmar registro?',
            text: "¿Está seguro de registrar este recurso?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, registrar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Mostrar loading
                Swal.fire({
                    title: 'Guardando...',
                    text: 'Por favor espere',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading()
                    }
                });
                
                // Enviar formulario
                formRecurso.submit();
            }
        });
    });
});
</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?= $footer; ?>