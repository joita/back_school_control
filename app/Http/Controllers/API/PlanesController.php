<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PlanEstudio as Plan;

class PlanesController extends Controller
{
    public function index()
    {
        return Plan::all();
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['empresa_id'] = 1; // Ejemplo estático, ajustar según sea necesario
        $data['id_plan_estudio'] = 1; // Ejemplo estático, ajustar según sea necesario
        $data['fecha_inicio'] = now(); // Ejemplo estático, ajustar según sea necesario
        $data['fecha_fin'] = now()->addYears(4); // Ejemplo está, ajustar según sea necesario
        return Plan::create($data);
    }

    public function update(Request $request, Plan $plan)
    {
        $data = $request->all();
        $plan = Plan::find($data['id']);
        $plan->update($data);
        return $plan;
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return response()->noContent();
    }
}
