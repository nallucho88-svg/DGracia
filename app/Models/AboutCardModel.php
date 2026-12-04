<?php

namespace App\Models;

use CodeIgniter\Model;

class AboutCardModel extends Model
{
    protected $table            = 'about_cards';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'title',
        'description',
        'icon',
        'image_path',
        'sort_order',
        'status'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Obtener tarjetas activas ordenadas para la página pública
     *
     * @return array
     */
    public function getActiveCards(): array
    {
        return $this->where('status', 1)
                    ->orderBy('sort_order', 'ASC')
                    ->orderBy('id', 'ASC')
                    ->findAll();
    }
}
