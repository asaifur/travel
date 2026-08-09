<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Package_seeder extends CI_Model
{

    public function run()
    {
        // Kosongkan tabel sebelum melakukan seeding (opsional)
        $this->db->truncate('tour_packages');

        $data = array(
            array(
                'title'       => 'Maldives Deluxe Tour',
                'price'       => 670.00,
                'rating'      => 5,
                'description' => 'Nikmati keindahan pantai Maldives dengan fasilitas resort berbintang.',
                'image'       => 'assets/images/pack_1.jpg',
                'location'    => 'Maldives'
            ),
            array(
                'title'       => 'Bali Beach Paradise',
                'price'       => 450.00,
                'rating'      => 5,
                'description' => 'Jelajahi keindahan budaya dan pantai eksotis di Bali.',
                'image'       => 'assets/images/pack_2.jpg',
                'location'    => 'Indonesia'
            ),
            array(
                'title'       => 'Explore Santorini',
                'price'       => 890.00,
                'rating'      => 4,
                'description' => 'Pemandangan pulau klasik Yunani dengan pemandangan laut Aegea.',
                'image'       => 'assets/images/pack_3.jpg',
                'location'    => 'Greece'
            )
        );

        return $this->db->insert_batch('tour_packages', $data);
    }
}
