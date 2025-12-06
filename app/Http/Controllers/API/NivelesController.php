<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\NivelesEducativos;
use Illuminate\Http\Request;

class NivelesController extends Controller
{
    public function index()
    {
        return NivelesEducativos::all();
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['id_nivel_educativo'] = 1; // Ejemplo estático, ajustar según sea necesario
        return NivelesEducativos::create($data);
    }

    public function update(Request $request, NivelesEducativos $nivel)
    {
        $data = $request->all();
        $nivel = NivelesEducativos::find($data['id']);
        $nivel->update($data);
        return $nivel;
    }

    public function destroy(NivelesEducativos $nivel)
    {
        $nivel->delete();
        return response()->noContent();
    }
}
