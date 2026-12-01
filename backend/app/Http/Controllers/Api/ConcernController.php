<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Concern;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class ConcernController extends Controller {
    public function index(Request $request){
        $q=Concern::query();
        if($request->filled('search')) $q->where(function($x)use($request){$x->where('reference_no','like','%'.$request->search.'%')->orWhere('resident_name','like','%'.$request->search.'%')->orWhere('description','like','%'.$request->search.'%');});
        if($request->filled('status')) $q->where('status',$request->status);
        return $q->latest()->paginate(10);
    }
    public function store(Request $request){
        $data=$request->validate(['resident_name'=>'required|string|max:120','contact_number'=>'nullable|string|max:30','barangay'=>'required|string|max:120','category'=>'required|string|max:80','description'=>'required|string','location'=>'nullable|string|max:255','priority'=>'required|in:Low,Medium,High,Urgent','assigned_to'=>'nullable|string|max:120','remarks'=>'nullable|string']);
        $data['reference_no']='RC-'.now()->format('ymd').'-'.strtoupper(Str::random(5));
        return response()->json(Concern::create($data),201);
    }
    public function show(Concern $concern){return $concern;}
    public function update(Request $request,Concern $concern){
        $data=$request->validate(['resident_name'=>'sometimes|required|string|max:120','contact_number'=>'nullable|string|max:30','barangay'=>'sometimes|required|string|max:120','category'=>'sometimes|required|string|max:80','description'=>'sometimes|required|string','location'=>'nullable|string|max:255','priority'=>'sometimes|required|in:Low,Medium,High,Urgent','status'=>'sometimes|required|in:Pending,In Review,Resolved,Rejected','assigned_to'=>'nullable|string|max:120','remarks'=>'nullable|string']);
        $concern->update($data);return $concern;
    }
    public function updateStatus(Request $request,Concern $concern){
        $data=$request->validate(['status'=>'required|in:Pending,In Review,Resolved,Rejected','remarks'=>'nullable|string']);
        $concern->update($data);return $concern;
    }
    public function destroy(Concern $concern){$concern->delete();return response()->json(['message'=>'Concern deleted']);}
}
