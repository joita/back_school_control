<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Materia;


class MateriasController extends Controller
{
    public function index()
    {
        return Materia::all();
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['empresa_id'] = 1; // Ejemplo estático, ajustar según sea necesario
        $data['id_materia'] = 1; // Ejemplo estático, ajustar según sea necesario
        return Materia::create($data);
    }

    public function update(Request $request, Materia $materia)
    {
        $materia->update($request->all());
        return $materia;
    }

    public function destroy(Materia $materia)
    {
        $materia->delete();
        return response()->noContent();
    }
}
