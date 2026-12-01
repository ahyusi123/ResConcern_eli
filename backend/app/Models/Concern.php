<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Concern extends Model {
    protected $fillable = ['reference_no','resident_name','contact_number','barangay','category','description','location','priority','status','assigned_to','remarks'];
}
