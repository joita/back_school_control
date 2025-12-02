<?php
namespace app\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Grado;
use Illuminate\Http\Request;

class GradosController extends Controller
{
    public function index()
    {
        return Grado::all();
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['empresa_id'] = 1; // Ejemplo estático, ajustar según sea necesario
        $data['id_grado'] = 1; // Ejemplo estático, ajustar según sea necesario
        return Grado::create($data);
    }

    public function update(Request $request, Grado $grado)
    {
        $grado->update($request->all());
        return $grado;
    }

    public function destroy(Grado $grado)
    {
        $grado->delete();
        return response()->noContent();
    }
}
