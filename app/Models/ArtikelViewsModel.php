<?php 

namespace App\Models;

use CodeIgniter\Model;

class ArtikelViewsModel extends Model
{
    protected $table            = 'artikel_views';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['artikel_id', 'ip_address', 'user_agent', 'visited_at'];
}