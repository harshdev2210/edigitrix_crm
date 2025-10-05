<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Illuminate\Database\Eloquent\Model;

use Laravel\Sanctum\HasApiTokens;
use MongoDB\Laravel\Eloquent\Model;

class Backupdispatch extends Model
{
    use HasApiTokens;

    protected $collection = 'backup_dispatch';
    protected $primaryKey = '_id';
    protected $connection = 'mongodb';
}
