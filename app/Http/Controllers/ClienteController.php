<?php
namespace App\Http\Controllers;
use App\Models\Persona;
use Illuminate\Http\Request;
class ClienteController extends Controller {
 public function index(Request $request){
  $q=Persona::where('es_cliente',true)->withCount('reservaciones')->with('user');
  if($request->filled('buscar')){$s=trim($request->buscar);$q->where(function($x)use($s){$x->where('primer_nombre','like',"%$s%")->orWhere('primer_apellido','like',"%$s%")->orWhere('segundo_apellido','like',"%$s%")->orWhere('correo','like',"%$s%")->orWhere('telefono','like',"%$s%");});}
  if($request->filled('estado'))$q->where('activo',$request->estado==='activo');
  $clientes=$q->latest()->paginate(15)->withQueryString();
  return view('empleado.clientes.index',compact('clientes'));
 }
 public function show(Persona $cliente){
  abort_unless($cliente->es_cliente,404);
  $cliente->load(['reservaciones.detalleReservaciones.producto','reservaciones.pagos']);
  $reservaciones=$cliente->reservaciones()->with(['detalleReservaciones.producto','pagos'])->latest()->paginate(10);
  $totalReservaciones=$cliente->reservaciones()->count();
  $totalPagado=$cliente->pagos()->where('pagos.estado','completado')->sum('pagos.total');
  return view('empleado.clientes.show',compact('cliente','reservaciones','totalReservaciones','totalPagado'));
 }
 public function update(Request $request, Persona $cliente){
  abort_unless($cliente->es_cliente,404);
  $data=$request->validate(['telefono'=>['nullable','string','max:30'],'ciudad'=>['nullable','string','max:100'],'departamento'=>['nullable','string','max:100'],'direccion'=>['nullable','string','max:255'],'activo'=>['required','boolean']]);
  $cliente->update($data);
  \App\Models\AuditLog::create(['table_name'=>'personas','action_type'=>'UPDATE','old_data'=>['id'=>$cliente->id],'new_data'=>$data,'executed_by'=>auth()->id()]);
  return back()->with('success','Cliente actualizado.');
 }
}
