<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateCheckoutAndAboutUs extends Migration
{
    public function up()
    {
        // 1. Agregar columna 'department' a la tabla 'orders' si no existe
        if ($this->db->tableExists('orders')) {
            $fields = $this->db->getFieldNames('orders');
            if (!in_array('department', $fields)) {
                $this->forge->addColumn('orders', [
                    'department' => [
                        'type'       => 'VARCHAR',
                        'constraint' => '100',
                        'default'    => 'Antioquia',
                        'null'       => true,
                        'after'      => 'address'
                    ]
                ]);
            }
        }

        // 2. Crear tabla delivery_rates para municipios y tarifas dinámicas
        if (!$this->db->tableExists('delivery_rates')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'department'   => ['type' => 'VARCHAR', 'constraint' => '100', 'default' => 'Antioquia'],
                'municipality' => ['type' => 'VARCHAR', 'constraint' => '100'],
                'cost'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true], // NULL = sin tarifa configurada
                'is_active'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at'   => ['type' => 'DATETIME', 'null' => true],
                'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['department', 'municipality']);
            $this->forge->createTable('delivery_rates', true);

            // Poblar municipios y tarifas requeridas
            $now = date('Y-m-d H:i:s');
            $rates = [
                ['department' => 'Antioquia', 'municipality' => 'Medellín', 'cost' => 7000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Bello', 'cost' => 12000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Envigado', 'cost' => 12000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Itagüí', 'cost' => 12000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Sabaneta', 'cost' => 12000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'La Estrella', 'cost' => 12000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Caldas', 'cost' => 15000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Barbosa', 'cost' => 20000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Girardota', 'cost' => 15000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Copacabana', 'cost' => 15000, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                // Municipios de Antioquia adicionales sin tarifa asignada (regla 1.6)
                ['department' => 'Antioquia', 'municipality' => 'Rionegro', 'cost' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Guarne', 'cost' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Marinilla', 'cost' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'La Ceja', 'cost' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'El Retiro', 'cost' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Apartadó', 'cost' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Caucasia', 'cost' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
                ['department' => 'Antioquia', 'municipality' => 'Santa Fe de Antioquia', 'cost' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ];
            $this->db->table('delivery_rates')->insertBatch($rates);
        }

        // 3. Crear tabla about_cards para las tarjetas institucionales de Nosotros
        if (!$this->db->tableExists('about_cards')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'title'       => ['type' => 'VARCHAR', 'constraint' => '150'],
                'description' => ['type' => 'TEXT'],
                'icon'        => ['type' => 'VARCHAR', 'constraint' => '100', 'default' => 'fas fa-heart'],
                'image_path'  => ['type' => 'VARCHAR', 'constraint' => '255', 'null' => true],
                'sort_order'  => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                'status'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
                'created_at'  => ['type' => 'DATETIME', 'null' => true],
                'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('about_cards', true);

            // Migrar contenido actual de tarjetas
            $now = date('Y-m-d H:i:s');
            $initialCards = [
                [
                    'title'       => 'Hecho con Amor',
                    'description' => 'Cada postre es preparado con cariño y atención al detalle.',
                    'icon'        => 'fas fa-heart',
                    'sort_order'  => 1,
                    'status'      => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now
                ],
                [
                    'title'       => 'Ingredientes Frescos',
                    'description' => 'Usamos solo los mejores ingredientes, frescos y naturales.',
                    'icon'        => 'fas fa-leaf',
                    'sort_order'  => 2,
                    'status'      => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now
                ],
                [
                    'title'       => 'Calidad Garantizada',
                    'description' => 'Tu satisfacción es nuestra mayor recompensa.',
                    'icon'        => 'fas fa-star',
                    'sort_order'  => 3,
                    'status'      => 1,
                    'created_at'  => $now,
                    'updated_at'  => $now
                ]
            ];
            $this->db->table('about_cards')->insertBatch($initialCards);
        }

        // 4. Inicializar settings para Nosotros si no existen
        $settingsTable = $this->db->table('settings');
        $defaultSettings = [
            'about_title' => [
                'value'       => '¿Quiénes somos?',
                'description' => 'Título de la sección Nosotros'
            ],
            'about_subtitle' => [
                'value'       => 'Nuestra Historia',
                'description' => 'Subtítulo o encabezado de la sección Nosotros'
            ],
            'about_description' => [
                'value'       => '<p class="text-muted lh-lg">Somos una pastelería artesanal con más de 10 años de experiencia creando postres únicos. Cada producto que sale de nuestras manos está hecho con ingredientes frescos y mucho amor.</p><p class="text-muted lh-lg">Desde nuestras tortas personalizadas para bodas y cumpleaños, hasta nuestros deliciosos postres del día, todo en <strong>Dulce Gracia</strong> está pensado para hacerte sonreír.</p>',
                'description' => 'Descripción enriquecida de Nosotros'
            ],
            'about_image' => [
                'value'       => 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?q=80&w=900&auto=format&fit=crop',
                'description' => 'Fotografía principal de la sección Nosotros'
            ]
        ];

        foreach ($defaultSettings as $key => $data) {
            $exists = $settingsTable->where('key', $key)->countAllResults();
            if ($exists === 0) {
                $settingsTable->insert([
                    'key'         => $key,
                    'value'       => $data['value'],
                    'description' => $data['description']
                ]);
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('about_cards', true);
        $this->forge->dropTable('delivery_rates', true);
        if ($this->db->tableExists('orders')) {
            $fields = $this->db->getFieldNames('orders');
            if (in_array('department', $fields)) {
                $this->forge->dropColumn('orders', 'department');
            }
        }
    }
}
