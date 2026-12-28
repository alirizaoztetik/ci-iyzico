<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table         = 'products';
    protected $primaryKey    = 'product_id';
    protected $returnType    = 'object';
    protected $allowedFields = ['product_code', 'product_name', 'product_amount', 'product_description'];
}
