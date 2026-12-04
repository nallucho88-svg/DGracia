<?php

namespace App\Models;

use CodeIgniter\Model;

class DeliveryRateModel extends Model
{
    protected $table            = 'delivery_rates';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'department',
        'municipality',
        'cost',
        'is_active'
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Obtener los municipios de un departamento
     *
     * @param string $department
     * @return array
     */
    public function getByDepartment(string $department = 'Antioquia'): array
    {
        return $this->where('department', $department)
                    ->where('is_active', 1)
                    ->orderBy('municipality', 'ASC')
                    ->findAll();
    }

    /**
     * Obtener tarifa por departamento y municipio exacto (case insensitive / accent safe)
     *
     * @param string $department
     * @param string $municipality
     * @return object|null
     */
    public function findRate(string $department, string $municipality): ?object
    {
        return $this->where('department', trim($department))
                    ->where('municipality', trim($municipality))
                    ->where('is_active', 1)
                    ->first();
    }
}
