<?php
namespace app\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\NivelesEducativos as Nivel;
use Illuminate\Http\Request;

class NivelesController extends Controller
{
    public function index()
    {
        return Nivel::all();
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['empresa_id'] = 1; // Ejemplo estático, ajustar según sea necesario
        $data['id_nivel_educativo'] = 1; // Ejemplo estático, ajustar según sea necesario
        return Nivel::create($data);
    }

    public function update(Request $request, Nivel $nivel)
    {
        $nivel->update($request->all());
        return $nivel;
    }

    public function destroy(Nivel $nivel)
    {
        $nivel->delete();
        return response()->noContent();
    }
}
