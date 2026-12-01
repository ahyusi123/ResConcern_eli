<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Concern;
class DashboardController extends Controller {
 public function index(){
  return response()->json([
   'total'=>Concern::count(),'pending'=>Concern::where('status','Pending')->count(),
   'review'=>Concern::where('status','In Review')->count(),'resolved'=>Concern::where('status','Resolved')->count(),
   'urgent'=>Concern::where('priority','Urgent')->count(),
   'byCategory'=>Concern::selectRaw('category as label, count(*) as value')->groupBy('category')->orderByDesc('value')->get(),
   'byStatus'=>Concern::selectRaw('status as label, count(*) as value')->groupBy('status')->get(),
   'recent'=>Concern::latest()->take(6)->get()
  ]);
 }
}
