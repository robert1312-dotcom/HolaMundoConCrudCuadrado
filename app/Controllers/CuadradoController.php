<?php
// app/Controllers/CuadradoController.php
class CuadradoController extends Controller {
    public function index() {
        $cuadrados = Cuadrado::all();
        $this->view('cuadrados/index', compact('cuadrados'));
    }

    public function create() { 
        $this->view('cuadrados/create'); 
    }

    public function store() {
        try {
            $lado = floatval($_POST['lado'] ?? 0);
            $detalle = trim($_POST['detalle'] ?? '');
            $fecha = trim($_POST['fecha'] ?? '');

            if ($lado <= 0 || $fecha === '') {
                throw new RuntimeException('El lado debe ser mayor que 0 y la fecha es obligatoria.');
            }

            $id = Cuadrado::create([
                'lado' => $lado,
                'detalle' => $detalle,
                'fecha' => $fecha
            ]);

            $this->redirect('/cuadrados/show?id=' . $id);
        } catch (Throwable $e) {
            $error = $e->getMessage();
            $this->view('cuadrados/create', compact('error'));
        }
    }

    public function show() {
        $id = (int)($_GET['id'] ?? 0);
        $cuadrado = $id ? Cuadrado::find($id) : null;
        if (!$cuadrado) { 
            http_response_code(404); 
            echo 'Cuadrado no encontrado'; 
            return; 
        }
        $this->view('cuadrados/show', compact('cuadrado'));
    }

    public function edit() {
        $id = (int)($_GET['id'] ?? 0);
        $cuadrado = $id ? Cuadrado::find($id) : null;
        if (!$cuadrado) { 
            http_response_code(404); 
            echo 'Cuadrado no encontrado'; 
            return; 
        }
        $this->view('cuadrados/edit', compact('cuadrado'));
    }

    public function update() {
        $id = (int)($_POST['id'] ?? 0);
        try {
            $cuadrado = $id ? Cuadrado::find($id) : null;
            if (!$cuadrado) throw new RuntimeException('Cuadrado no encontrado');

            $lado = floatval($_POST['lado'] ?? 0);
            $detalle = trim($_POST['detalle'] ?? '');
            $fecha = trim($_POST['fecha'] ?? '');

            if ($lado <= 0 || $fecha === '') {
                throw new RuntimeException('El lado debe ser mayor que 0 y la fecha es obligatoria.');
            }

            Cuadrado::updateById($id, [
                'lado' => $lado,
                'detalle' => $detalle,
                'fecha' => $fecha
            ]);

            $this->redirect('/cuadrados/show?id=' . $id);
        } catch (Throwable $e) {
            $error = $e->getMessage();
            $this->view('cuadrados/edit', compact('error', 'cuadrado'));
        }
    }

    public function delete() {
        $id = (int)($_POST['id'] ?? 0);
        try {
            $cuadrado = $id ? Cuadrado::find($id) : null;
            if (!$cuadrado) throw new RuntimeException('Cuadrado no encontrado');
            Cuadrado::deleteById($id);
            $this->redirect('/cuadrados');
        } catch (Throwable $e) {
            $error = $e->getMessage();
            $this->view('cuadrados/show', compact('error', 'cuadrado'));
        }
    }
}