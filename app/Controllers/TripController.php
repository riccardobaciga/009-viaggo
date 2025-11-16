<?php
namespace App\Controllers;

use App\Models\TripModel;
use CodeIgniter\Controller;

class TripController extends Controller
{
    protected $tripModel;

    public function __construct()
    {
        $this->tripModel = new TripModel();
        helper(['form', 'url', 'session']);
    }
    public function show($id = null)
    {
        $data = [
            'breadcrumb' => [
                    [
                        'label' => 'Gite',
                        'icon'  => '<i class="fa-solid fa-suitcase-rolling"></i>'
                    ],
            ],
            'trips'        => $this->tripModel->findAll(),      // Tutte le gite per la lista
            'trip'         => $this->tripModel->getEmptyTrip(), // Una gita vuota per la modale iniziale
            'title'        => 'Lista Gite e Gestione',
            'success'      => session()->getFlashdata('success'),
            'error'        => session()->getFlashdata('error'),
            'is_list_view' => true, // Flag per indicare alla vista che deve mostrare la lista
        ];

        // Usiamo 'dashboard/trip_view' per mostrare la lista
        return view('dashboard/trip_view', $data);
    }

    // GET /trips (Mostra la lista principale)
    public function index()
    {
        $data = [
            'breadcrumb' => [
                    [
                        'label' => 'Gite',
                        'icon'  => '<i class="fa-solid fa-suitcase-rolling"></i>'
                    ],
            ],
            'trips'        => $this->tripModel->findAll(),      // Tutte le gite per la lista
            'trip'         => $this->tripModel->getEmptyTrip(), // Una gita vuota per la modale iniziale
            'title'        => 'Lista Gite e Gestione',
            'success'      => session()->getFlashdata('success'),
            'error'        => session()->getFlashdata('error'),
            'is_list_view' => true, // Flag per indicare alla vista che deve mostrare la lista
        ];

        // Usiamo 'dashboard/trip_view' per mostrare la lista
        return view('dashboard/trip_view', $data);
    }

    // POST /trips/create (Elabora il form di creazione)
    public function create()
    {
        $data = $this->request->getPost();

        if ($this->tripModel->insert($data) === false) {
            // Se fallisce, memorizza l'errore e reindirizza all'ultima pagina
            session()->setFlashdata('error', '⚠️ Errore di validazione durante la creazione.');
            return redirect()->back()->withInput()->with('errors', $this->tripModel->errors());
        }

        // Successo: reindirizza ai dettagli con messaggio flash
        $newId = $this->tripModel->getInsertID();
        session()->setFlashdata('success', '✅ Gita creata con successo! ID: ' . $newId);
        return redirect()->to(base_url('trips'));
    }

    // POST /trips/update/{id} (Elabora il form di modifica)
    public function update($id = null)
    {
        $data = $this->request->getPost();

        if ($this->tripModel->update($id, $data) === false) {
            session()->setFlashdata('error', '⚠️ Errore di validazione durante la modifica.');
            return redirect()->back()->withInput()->with('errors', $this->tripModel->errors());
        }

        // Successo: reindirizza ai dettagli
        session()->setFlashdata('success', '✅ Gita aggiornata con successo!');
        return redirect()->to(base_url('trips'));
    }

    // GET /trips/delete/{id} (Elimina la gita e reindirizza)
    public function delete($id = null)
    {
        $trip = $this->tripModel->find($id);

        if (! $trip) {
            session()->setFlashdata('error', '❌ Trip non trovata con ID: ' . $id . '. Nessuna cancellazione effettuata.');
            return redirect()->to(base_url('trips')); // Reindirizza alla lista principale
        }

        if ($this->tripModel->delete($id)) {
            session()->setFlashdata('success', '✅ Trip cancellata con successo!');
            return redirect()->to(base_url('trips')); // Reindirizza alla lista principale
        } else {
            session()->setFlashdata('error', '⚠️ Errore durante la cancellazione della Trip.');
            return redirect()->to(base_url('trips')); // Reindirizza ai dettagli
        }
    }

}
