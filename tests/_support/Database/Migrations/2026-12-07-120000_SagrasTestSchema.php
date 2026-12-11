<?php

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Esquema aislado para las pruebas automatizadas de SAGRAS.
 * No modifica la base de datos de producción.
 */
class SagrasTestSchema extends Migration
{
    protected $DBGroup = 'tests';

    public function up(): void
    {
        $this->forge->addField([
            'id_usuario' => [
                'type'           => 'INTEGER',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nombre' => ['type' => 'VARCHAR', 'constraint' => 100],
            'email' => ['type' => 'VARCHAR', 'constraint' => 100],
            'password' => ['type' => 'VARCHAR', 'constraint' => 255],
            'rol' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'mozo'],
            'estado' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'activo'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_usuario', true);
        $this->forge->addKey('email', false, true);
        $this->forge->createTable('usuario');

        $this->forge->addField([
            'id_mesa' => [
                'type'           => 'INTEGER',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'numero' => ['type' => 'INTEGER'],
            'capacidad' => ['type' => 'INTEGER', 'default' => 4],
            'estado' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'libre'],
            'nivel' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'primer_nivel'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_mesa', true);
        $this->forge->addKey('numero', false, true);
        $this->forge->createTable('mesa');

        $this->forge->addField([
            'id_categoria' => [
                'type'           => 'INTEGER',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nombre' => ['type' => 'VARCHAR', 'constraint' => 50],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_categoria', true);
        $this->forge->addKey('nombre', false, true);
        $this->forge->createTable('categoria');

        $this->forge->addField([
            'id_producto' => [
                'type'           => 'INTEGER',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nombre' => ['type' => 'VARCHAR', 'constraint' => 100],
            'precio' => ['type' => 'NUMERIC', 'constraint' => '10,2'],
            'id_categoria' => ['type' => 'INTEGER'],
            'disponible' => ['type' => 'INTEGER', 'default' => 1],
            'imagen' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_producto', true);
        $this->forge->createTable('producto');

        $this->forge->addField([
            'id_pedido' => [
                'type'           => 'INTEGER',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_mesa' => ['type' => 'INTEGER'],
            'id_usuario' => ['type' => 'INTEGER'],
            'fecha' => ['type' => 'DATETIME'],
            'estado' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'pendiente'],
            'total' => ['type' => 'NUMERIC', 'constraint' => '10,2', 'default' => 0],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_pedido', true);
        $this->forge->createTable('pedido');

        $this->forge->addField([
            'id_detalle' => [
                'type'           => 'INTEGER',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_pedido' => ['type' => 'INTEGER'],
            'id_producto' => ['type' => 'INTEGER'],
            'cantidad' => ['type' => 'INTEGER', 'default' => 1],
            'precio_unitario' => ['type' => 'NUMERIC', 'constraint' => '10,2'],
            'subtotal' => ['type' => 'NUMERIC', 'constraint' => '10,2'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_detalle', true);
        $this->forge->createTable('detalle_pedido');

        $this->forge->addField([
            'id_pago' => [
                'type'           => 'INTEGER',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_pedido' => ['type' => 'INTEGER'],
            'metodo' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'efectivo'],
            'monto' => ['type' => 'NUMERIC', 'constraint' => '10,2'],
            'fecha_pago' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_pago', true);
        $this->forge->addKey('id_pedido', false, true);
        $this->forge->createTable('pago');

        $this->forge->addField([
            'id_preparacion' => [
                'type'           => 'INTEGER',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_pedido' => ['type' => 'INTEGER'],
            'estado' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pendiente'],
            'hora_inicio' => ['type' => 'DATETIME', 'null' => true],
            'hora_fin' => ['type' => 'DATETIME', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id_preparacion', true);
        $this->forge->addKey('id_pedido', false, true);
        $this->forge->createTable('preparacion');
    }

    public function down(): void
    {
        foreach ([
            'preparacion',
            'pago',
            'detalle_pedido',
            'pedido',
            'producto',
            'categoria',
            'mesa',
            'usuario',
        ] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
