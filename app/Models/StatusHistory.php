<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusHistory extends Model
{
    use HasFactory;
    protected $fillable=['group_id','company_id','entity_type','entity_id','from_status','to_status','reason','changed_by'];
}
