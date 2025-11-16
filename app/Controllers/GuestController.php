<?php

namespace App\Controllers;

use App\Models\GuestModel;
use App\Models\TripUserLinkModel;

class GuestController extends BaseController
{
    protected $guestModel;
    protected $tripUserLinkModel;

    public function __construct()
    {
        $this->guestModel = new GuestModel();
        $this->tripUserLinkModel = new TripUserLinkModel();
    }

    // Mostra form di accesso ospite
    public function showForm($tripId)
    {
        return view('guest_form', ['tripId' => $tripId]);
    }

    // Gestisce accesso come ospite (solo nome)
    public function entra($tripId)
    {
        $name = trim($this->request->getPost('guest_name'));
        $upper = mb_strtoupper($name);

        $existing = $this->guestModel->findByNameUpper($tripId, $name);

        if ($existing) {
            $guestId = $existing['id'];
        } else {
            $guestId = $this->guestModel->createWithToken($tripId, $name);
        }

        session()->set('guest_id', $guestId);
        return redirect()->to("/guest/dashboard/$tripId");
    }

    // Mostra dashboard ospite
    public function dashboard($tripId)
    {
        $guestId = session()->get('guest_id');
        $guest = $this->guestModel->find($guestId);

        if (! $guest || $guest['trip_id'] != $tripId) {
            return redirect()->to("/guest/entra/$tripId")->with('error', 'Accesso non valido');
        }

        return view('guest_dashboard', ['guest' => $guest, 'tripId' => $tripId]);
    }

    // Mostra form di registrazione partendo da ospite
    public function registratiForm()
    {
        $guestId = session()->get('guest_id');
        $guest = $this->guestModel->find($guestId);

        if (! $guest) {
            return redirect()->to('/')->with('error', 'Ospite non trovato');
        }

        return view('guest_registrati', ['guest' => $guest]);
    }

    // Gestisce registrazione completa
    public function registrati()
    {
        $guestId  = $this->request->getPost('guest_id');
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $guest = $this->guestModel->find($guestId);

        if (! $guest) {
            return redirect()->to('/')->with('error', 'Ospite non valido');
        }

        // Crea utente Shield
        $user = auth()->getProvider()->create([
            'username' => $guest['name'],
            'email'    => $email,
            'password' => $password,
            'active'   => true,
        ]);

        service('authorization')->assignRole($user->id, 'partecipante');

        // Collega alla gita
        $this->tripUserLinkModel->linkUserToTrip($guest['trip_id'], $user->id, 'partecipante');

        // Elimina ospite
        $this->guestModel->delete($guestId);
        session()->remove('guest_id');

        return redirect()->to('/dashboard')->with('success', 'Registrazione completata');
    }
}
