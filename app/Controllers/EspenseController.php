<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class EspenseController extends BaseController
{

    public function index($id = null)
    {
        $data = [
            'breadcrumb' => [
                    [
                        'label' => 'Gite',
                        'url'   => base_url('trips'),
                        'icon'  => '<i class="fa-solid fa-suitcase-rolling"></i>'
                    ],
                    [
                        'label' => 'Spese',
                        'icon'  => '<i class="fa-solid fa-cash-register"></i>'
                    ]
                ],
            'espenses' => [],           // Placeholder: da popolare con i link attivi
            'is_list_view' => true   // Flag per la vista
        ];
        return view('dashboard/espenses_view', $data);
    }

    // 👥 Collega utenti alla gita
    public function addUser($idTrip, $idUser)
    {
        return $this->renderView();
    }

    public function removeUser($idTrip, $idUser)
    {
        return $this->renderView();
    }

    // 🗺️ Collega tracce alla gita
    public function addTrack($idTrip, $idUser)
    {
        return $this->renderView();
    }

    public function removeTrack($idTrip, $idUser)
    {
        return $this->renderView();
    }

    // 💰 Collega spese alla gita
    public function addEspence($idTrip, $idUser)
    {
        return $this->renderView();
    }

    public function updateEspence($idTrip, $idUser)
    {
        return $this->renderView();
    }

    public function removeEspence($idTrip, $idUser)
    {
        return $this->renderView();
    }
}
