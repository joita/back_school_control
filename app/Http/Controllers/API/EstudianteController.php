<?php 
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Estudiante;
use Illuminate\Http\Request;

class EstudianteController extends Controller
{
    public function index()
    {
        return Estudiante::all();
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['id_estudiante'] = auth()->user()->id;
        $data['empresa_id'] = 1; // Ejemplo estático, ajustar según sea necesario
        return Estudiante::create($data);
    }

    public function update(Request $request, Estudiante $estudiante)
    {
        $estudiante->update($request->all());
        return $estudiante;
    }

    public function destroy(Estudiante $estudiante)
    {
        $estudiante->delete();
        return response()->noContent();
    }

    public function show(){
        return Estudiante::count();
    }
}
