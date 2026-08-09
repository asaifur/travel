<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Migration_Add_tour_packages extends CI_Migration
{

    public function up()
    {
        $this->dbforge->add_field(array(
            'id' => array(
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => TRUE,
                'auto_increment' => TRUE
            ),
            'title' => array(
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ),
            'price' => array(
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
            ),
            'rating' => array(
                'type'       => 'INT',
                'constraint' => 5,
                'default'    => 5,
            ),
            'description' => array(
                'type' => 'TEXT',
                'null' => TRUE,
            ),
            'image' => array(
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ),
            'location' => array(
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ),
            'created_at DATETIME DEFAULT CURRENT_TIMESTAMP',
        ));

        $this->dbforge->add_key('id', TRUE);
        $this->dbforge->create_table('tour_packages', TRUE);
    }

    public function down()
    {
        $this->dbforge->drop_table('tour_packages', TRUE);
    }
}
