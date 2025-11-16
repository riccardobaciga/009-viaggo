<?php
namespace App\Controllers;

use App\Models\TripTrackLinkModel;
use App\Models\TripUserLinkModel;

class LinkController extends BaseController
{
    protected $trackModel;
    protected $userModel;

    public function __construct()
    {
        $this->TripTrackLinkModel = new TripTrackLinkModel();
        $this->TripUserLinkModel  = new TripUserLinkModel();
        helper(['form', 'url', 'session']);
    }

    public function index($tipdId = null)
    {
        $userId = auth()->id();
        $data   = [
            'breadcrumb'   => [
                [
                    'label' => 'Gite',
                    'url'   => base_url('trips'),
                    'icon'  => '<i class="fa-solid fa-suitcase-rolling"></i>',
                ],
                [
                    'label' => 'Collegamenti',
                    'icon'  => '<i class="fa-solid fa-link"></i>',
                ],
            ],
            'tripId'       => $tipdId,
            'tracks'       => $this->TripTrackLinkModel->findAllTrackLinked($tipdId),        // Placeholder: da popolare con le tracce attive
            'users'        => $this->TripUserLinkModel->findAllUserLinked($userId, $tipdId), // Placeholder: da popolare con i link attivi
            'is_list_view' => true,                                                          // Flag per la vista
        ];

        return view('dashboard/links_view', $data);
    }

    // 👥 Collega utenti alla gita
    public function addUser($idTrip, $idUser, $role = 'participant')
    {
        $this->TripUserLinkModel->linkUserToTrip($idTrip, $idUser, $role);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'linked', 'role' => $role]);
        }

        return redirect()->to(base_url('links/trip/' . $idTrip));
    }

    public function removeUser($idTrip, $idUser)
    {
        $this->TripUserLinkModel->unlinkUserFromTrip($idTrip, $idUser);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'linked', 'role' => $role]);
        }

        return redirect()->to(base_url('links/trip/' . $idTrip));
    }

    // 🗺️ Collega tracce alla gita
    public function addTrack($idTrip, $idTrack)
    {
        $this->TripTrackLinkModel->linkTrackToTrip($idTrip, $idTrack);
        return redirect()->to(base_url('links/trip/' . $idTrip));

    }

    public function removeTrack($idTrip, $idTrack)
    {
        $this->TripTrackLinkModel->unlinkTrackFromTrip($idTrip, $idTrack);
        return redirect()->to(base_url('links/trip/' . $idTrip));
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
