<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table = 'reviews';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'mobile',
        'rating',
        'comment'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;
}