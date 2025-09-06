<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RecursoModel;
use App\Models\EditorialModel;
use App\Models\CategoriaModel;
use App\Models\SubcategoriaModel;

class RecursoController extends BaseController
{
    public function index(): string
    {
        $recursoModel = new RecursoModel();

        // Obtener recursos con información relacionada
        $datos['recursos'] = $recursoModel->select('recursos.*, 
                                                    editoriales.editorial, 
                                                    categorias.categoria, 
                                                    subcategorias.subcategoria')
            ->join('editoriales', 'editoriales.ideditorial = recursos.ideditorial')
            ->join('subcategorias', 'subcategorias.idsubcategoria = recursos.idsubcategoria')
            ->join('categorias', 'categorias.idcategoria = subcategorias.idcategoria')
            ->orderBy('recursos.idrecurso', 'ASC')
            ->findAll();

        $datos['header'] = view('Layouts/header');
        $datos['footer'] = view('Layouts/footer');

        return view('recursos/listar', $datos);
    }

    public function crear(): string
    {
        $editorialModel = new EditorialModel();
        $categoriaModel = new CategoriaModel();
        $subcategoriaModel = new SubcategoriaModel();

        $datos['editoriales'] = $editorialModel->orderBy('editorial', 'ASC')->findAll();
        $datos['categorias'] = $categoriaModel->orderBy('categoria', 'ASC')->findAll();
        // No cargamos todas las subcategorías aquí, se cargarán via AJAX

        $datos['header'] = view('Layouts/header');
        $datos['footer'] = view('Layouts/footer');

        return view('recursos/crear', $datos);
    }

    public function guardar()
    {
        $recursoModel = new RecursoModel();

        // Reglas de validación básicas
        $reglasValidacion = [
            'titulo' => 'required|min_length[3]',
            'apublicacion' => 'required|numeric|exact_length[4]',
            'isbn' => 'permit_empty|min_length[10]',
            'numpaginas' => 'permit_empty|numeric',
            'portada' => 'uploaded[portada]|max_size[portada,1024]|is_image[portada]',
            'subcategoria' => 'required',
            'editorial' => 'required',
            'tipo' => 'required',
            'estado' => 'required'
        ];

        // Si es digital, el archivo es obligatorio
        if ($this->request->getVar('tipo') === 'Digital') {
            $reglasValidacion['archivo'] = 'uploaded[archivo]|max_size[archivo,5120]|ext_in[archivo,pdf]';
        }

        // Validar datos
        $validacion = $this->validate($reglasValidacion);

        if (!$validacion) {
            $errores = $this->validator->getErrors();
            session()->setFlashdata('error', 'Por favor, complete todos los campos requeridos correctamente. Errores: ' . implode(', ', $errores));
            return redirect()->back()->withInput();
        }

        // Subir portada
        $portada = $this->request->getFile('portada');
        $nombrePortada = $portada->getRandomName();
        $portada->move('../public/uploads/portadas/', $nombrePortada);

        // Subir archivo (si es digital)
        $tipo = $this->request->getVar('tipo');
        $nombreArchivo = null;

        if ($tipo === 'Digital') {
            $archivo = $this->request->getFile('archivo');
            $nombreArchivo = $archivo->getRandomName();
            $archivo->move('../public/uploads/recursos/', $nombreArchivo);
        }

        // Preparar datos
        $datos = [
            'idsubcategoria' => $this->request->getVar('subcategoria'),
            'ideditorial' => $this->request->getVar('editorial'),
            'tipo' => $tipo,
            'titulo' => $this->request->getVar('titulo'),
            'apublicacion' => $this->request->getVar('apublicacion'),
            'isbn' => $this->request->getVar('isbn'),
            'numpaginas' => $this->request->getVar('numpaginas'),
            'rutaportada' => $nombrePortada,
            'rutarecurso' => $nombreArchivo,
            'estado' => $this->request->getVar('estado')
        ];

        // Guardar en base de datos
        try {
            $recursoModel->insert($datos);
            session()->setFlashdata('success', 'Recurso registrado exitosamente');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Error al registrar el recurso: ' . $e->getMessage());
        }

        return redirect()->to(base_url('recursos'));
    }

    public function obtenerSubcategorias($idcategoria)
    {
        $this->response->setContentType('application/json');

        $subcategoriaModel = new SubcategoriaModel();
        $subcategorias = $subcategoriaModel->where('idcategoria', $idcategoria)
            ->orderBy('subcategoria', 'ASC')
            ->findAll();

        return $this->response->setJSON($subcategorias);
    }

    // Método temporal para testing
    public function test()
    {
        // Test de modelos
        $editorialModel = new EditorialModel();
        $categoriaModel = new CategoriaModel();
        $subcategoriaModel = new SubcategoriaModel();

        echo "<h1>Test de Base de Datos</h1>";

        echo "<h2>Editoriales:</h2>";
        print_r($editorialModel->findAll());

        echo "<h2>Categorías:</h2>";
        print_r($categoriaModel->findAll());

        echo "<h2>Subcategorías:</h2>";
        print_r($subcategoriaModel->findAll());

        echo "<h2>Subcategorías por categoría (Matemáticas - ID 1):</h2>";
        print_r($subcategoriaModel->where('idcategoria', 1)->findAll());
    }

    public function editar($idrecurso = null)
    {
        $recursoModel = new RecursoModel();
        $editorialModel = new EditorialModel();
        $categoriaModel = new CategoriaModel();
        $subcategoriaModel = new SubcategoriaModel();

        // Obtener el recurso con información de categoría y subcategoría
        $datos['recurso'] = $recursoModel->select('recursos.*, 
                                                   subcategorias.idcategoria, 
                                                   categorias.categoria, 
                                                   subcategorias.subcategoria')
            ->join('subcategorias', 'subcategorias.idsubcategoria = recursos.idsubcategoria')
            ->join('categorias', 'categorias.idcategoria = subcategorias.idcategoria')
            ->where('recursos.idrecurso', $idrecurso)
            ->first();

        if (!$datos['recurso']) {
            session()->setFlashdata('error', 'Recurso no encontrado');
            return redirect()->to(base_url('recursos'));
        }

        $datos['editoriales'] = $editorialModel->orderBy('editorial', 'ASC')->findAll();
        $datos['categorias'] = $categoriaModel->orderBy('categoria', 'ASC')->findAll();

        // Obtener subcategorías de la categoría actual
        $datos['subcategorias'] = $subcategoriaModel->where('idcategoria', $datos['recurso']['idcategoria'])
            ->orderBy('subcategoria', 'ASC')
            ->findAll();

        $datos['header'] = view('Layouts/header');
        $datos['footer'] = view('Layouts/footer');

        return view('recursos/editar', $datos);
    }

    public function actualizar($idrecurso = null)
    {
        $recursoModel = new RecursoModel();

        // Verificar si el recurso existe
        $recurso = $recursoModel->find($idrecurso);
        if (!$recurso) {
            session()->setFlashdata('error', 'Recurso no encontrado');
            return redirect()->to(base_url('recursos'));
        }

        // Reglas de validación básicas
        $reglasValidacion = [
            'titulo' => 'required|min_length[3]',
            'apublicacion' => 'required|numeric|exact_length[4]',
            'isbn' => 'permit_empty|min_length[10]',
            'numpaginas' => 'permit_empty|numeric',
            'subcategoria' => 'required',
            'editorial' => 'required',
            'tipo' => 'required',
            'estado' => 'required'
        ];

        // Validar datos
        $validacion = $this->validate($reglasValidacion);

        if (!$validacion) {
            $errores = $this->validator->getErrors();
            session()->setFlashdata('error', 'Por favor, complete todos los campos requeridos correctamente. Errores: ' . implode(', ', $errores));
            return redirect()->back()->withInput();
        }

        // Preparar datos
        $datos = [
            'idsubcategoria' => $this->request->getVar('subcategoria'),
            'ideditorial' => $this->request->getVar('editorial'),
            'tipo' => $this->request->getVar('tipo'),
            'titulo' => $this->request->getVar('titulo'),
            'apublicacion' => $this->request->getVar('apublicacion'),
            'isbn' => $this->request->getVar('isbn'),
            'numpaginas' => $this->request->getVar('numpaginas'),
            'estado' => $this->request->getVar('estado'),
            'modificado' => date('Y-m-d H:i:s')
        ];

        // Manejar la portada si se subió una nueva
        $portada = $this->request->getFile('portada');
        if ($portada && $portada->isValid() && !$portada->hasMoved()) {
            // Eliminar la portada anterior
            if ($recurso['rutaportada'] && file_exists('../public/uploads/portadas/' . $recurso['rutaportada'])) {
                unlink('../public/uploads/portadas/' . $recurso['rutaportada']);
            }

            // Subir la nueva portada
            $nombrePortada = $portada->getRandomName();
            $portada->move('../public/uploads/portadas/', $nombrePortada);
            $datos['rutaportada'] = $nombrePortada;
        }

        // Manejar el archivo si es digital y se subió uno nuevo
        $tipo = $this->request->getVar('tipo');
        if ($tipo === 'Digital') {
            $archivo = $this->request->getFile('archivo');
            if ($archivo && $archivo->isValid() && !$archivo->hasMoved()) {
                // Eliminar el archivo anterior
                if ($recurso['rutarecurso'] && file_exists('../public/uploads/recursos/' . $recurso['rutarecurso'])) {
                    unlink('../public/uploads/recursos/' . $recurso['rutarecurso']);
                }

                // Subir el nuevo archivo
                $nombreArchivo = $archivo->getRandomName();
                $archivo->move('../public/uploads/recursos/', $nombreArchivo);
                $datos['rutarecurso'] = $nombreArchivo;
            }
        } else {
            // Si cambió de Digital a Físico, eliminar el archivo
            if ($recurso['rutarecurso'] && file_exists('../public/uploads/recursos/' . $recurso['rutarecurso'])) {
                unlink('../public/uploads/recursos/' . $recurso['rutarecurso']);
            }
            $datos['rutarecurso'] = null;
        }

        // Actualizar en base de datos
        try {
            $recursoModel->update($idrecurso, $datos);
            session()->setFlashdata('success', 'Recurso actualizado exitosamente');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Error al actualizar el recurso: ' . $e->getMessage());
        }

        return redirect()->to(base_url('recursos'));
    }

    public function eliminar($idrecurso = null)
    {
        $recursoModel = new RecursoModel();

        // Verificar si el recurso existe
        $recurso = $recursoModel->find($idrecurso);
        if (!$recurso) {
            session()->setFlashdata('error', 'Recurso no encontrado');
            return redirect()->to(base_url('recursos'));
        }

        try {
            // Eliminar archivos físicos
            if ($recurso['rutaportada'] && file_exists('../public/uploads/portadas/' . $recurso['rutaportada'])) {
                unlink('../public/uploads/portadas/' . $recurso['rutaportada']);
            }

            if ($recurso['rutarecurso'] && file_exists('../public/uploads/recursos/' . $recurso['rutarecurso'])) {
                unlink('../public/uploads/recursos/' . $recurso['rutarecurso']);
            }

            // Eliminar el registro de la base de datos
            $recursoModel->delete($idrecurso);
            session()->setFlashdata('success', 'Recurso eliminado exitosamente');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Error al eliminar el recurso: ' . $e->getMessage());
        }

        return redirect()->to(base_url('recursos'));
    }
}
