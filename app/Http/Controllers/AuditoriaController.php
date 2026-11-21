<?php
namespace App\Http\Controllers;
use App\Models\AuditLog;
use Illuminate\Http\Request;
class AuditoriaController extends Controller {
 public function index(Request $request){
  $q=AuditLog::with('usuario')->latest();
  if($request->filled('tabla'))$q->where('table_name',$request->tabla);
  if($request->filled('accion'))$q->where('action_type',$request->accion);
  if($request->filled('desde'))$q->whereDate('created_at','>=',$request->desde);
  if($request->filled('hasta'))$q->whereDate('created_at','<=',$request->hasta);
  $logs=$q->paginate(25)->withQueryString();
  $tablas=AuditLog::select('table_name')->distinct()->pluck('table_name');
  return view('empleado.auditoria.index',compact('logs','tablas'));
 }
}
