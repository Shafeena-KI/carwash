<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewOtpModel extends Model
{
    protected $table = 'review_otp';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'mobile',
        'otp',
        'is_verified'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;
}