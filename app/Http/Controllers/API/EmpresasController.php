<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Empresa;

class EmpresasController extends Controller
{
    public function index()
    {
        return Empresa::all();
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['empresa_id'] = 1;
        return Empresa::create($data);
    }

    public function update(Request $request, Empresa $empresa)
    {
        $empresa->update($request->all());
        return $empresa;
    }

    public function destroy(Empresa $empresa)
    {
        $empresa->delete();
        return response()->noContent();
    }
}
