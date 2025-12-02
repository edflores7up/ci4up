<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactModel extends Model
{
    protected $table      = 'contacts';
    protected $primaryKey = 'id';

    protected $allowedFields = ['name', 'email', 'phone', 'address'];

    // Optional: If you want auto timestamps (created_at, updated_at), 
    // you can add those columns and set:
    // protected $useTimestamps = true;
}
