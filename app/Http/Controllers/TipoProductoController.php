<?php
namespace App\Http\Controllers;
use App\Models\TipoProducto;
use Illuminate\Http\Request;
use App\Models\AuditLog;
class TipoProductoController extends Controller {
 public function index(){ $categorias=TipoProducto::withCount('productos')->orderBy('descripcion')->paginate(15);return view('empleado.categorias.index',compact('categorias')); }
 public function store(Request $request){$data=$request->validate(['descripcion'=>['required','string','max:100','unique:tipo_productos,descripcion']]);$cat=TipoProducto::create($data);AuditLog::create(['table_name'=>'tipo_productos','action_type'=>'INSERT','new_data'=>$cat->toArray(),'executed_by'=>auth()->id()]);return back()->with('success','Categoría creada.');}
 public function update(Request $request,TipoProducto $categoria){$data=$request->validate(['descripcion'=>['required','string','max:100','unique:tipo_productos,descripcion,'.$categoria->id],'activo'=>['required','boolean']]);$old=$categoria->toArray();$categoria->update($data);AuditLog::create(['table_name'=>'tipo_productos','action_type'=>'UPDATE','old_data'=>$old,'new_data'=>$categoria->toArray(),'executed_by'=>auth()->id()]);return back()->with('success','Categoría actualizada.');}
}
