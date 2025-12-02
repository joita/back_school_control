<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\Models\Docente;
use Illuminate\Http\Request;

class DocentesController extends Controller
{
    public function index()
    {
        return Docente::all();
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['id_docente'] = auth()->user()->id;
        $data['empresa_id'] = 1;
        $data['segundo_nombre'] = '';
        return Docente::create($data);
    }

    public function update(Request $request, Docente $docente)
    {
        $docente->update($request->all());
        return $docente;
    }

    public function destroy(Docente $docente)
    {
        $docente->delete();
        return response()->noContent();
    }
}
