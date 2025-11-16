<?php namespace App\Controllers;

use App\Models\TrackModel;

use CodeIgniter\Controller;

class TrackController extends Controller
{
    protected $trackModel;

    public function __construct()
    {
        $this->trackModel = new TrackModel();
        helper(['form', 'url', 'session']);
    }

    // GET /tracks - Mostra la lista delle tracce
    public function index()
    {
        $data = [
            'breadcrumb' => [
                    [
                        'label' => 'Tracce',
                        'icon'  => '<i class="fa-solid fa-route"></i>'
                    ],
            ],
            'tracks'      => $this->trackModel->findAll(),
            'track'       => $this->trackModel->getEmptyTrack(),
            'title'       => 'Lista Tracce e Gestione',
            'success'     => session()->getFlashdata('success'),
            'error'       => session()->getFlashdata('error'),
            'is_list_view'=> true,
        ];

        return view('dashboard/track_view', $data);
    }

    // GET /tracks/view/{id} - Mostra dettaglio singola traccia o form vuoto
    public function show($id = null)
    {
        $track = null;
        $message = null;

        if ($id !== null) {
            $track = $this->trackModel->find($id);

            if (! $track) {
                $track = $this->trackModel->getEmptyTrack();
                $message = 'Traccia non trovata. Puoi inserire una nuova traccia.';
            }
        } else {
            $track = $this->trackModel->getEmptyTrack();
        }

        $data = [
            'track'   => $track,
            'title'   => 'Dettagli Traccia',
            'message' => $message,
        ];

        return view('dashboard/track_view', $data);
    }

    // POST /tracks/create - Crea nuova traccia
    public function create()
    {
        $data = $this->request->getPost();

        if ($this->trackModel->insert($data) === false) {
            session()->setFlashdata('error', '⚠️ Errore di validazione durante la creazione.');
            return redirect()->back()->withInput()->with('errors', $this->trackModel->errors());
        }

        $newId = $this->trackModel->getInsertID();
        session()->setFlashdata('success', '✅ Traccia creata con successo! ID: ' . $newId);
        return redirect()->to(base_url('tracks'));
    }

    // POST /tracks/update/{id} - Aggiorna traccia
    public function update($id = null)
    {
        $data = $this->request->getPost();

        if ($this->trackModel->update($id, $data) === false) {
            session()->setFlashdata('error', '⚠️ Errore di validazione durante la modifica.');
            return redirect()->back()->withInput()->with('errors', $this->trackModel->errors());
        }

        session()->setFlashdata('success', '✅ Traccia aggiornata con successo!');
        return redirect()->to(base_url('tracks'));
    }

    // GET /tracks/delete/{id} - Elimina traccia
    public function delete($id = null)
    {
        $track = $this->trackModel->find($id);

        if (! $track) {
            session()->setFlashdata('error', '❌ Traccia non trovata con ID: ' . $id . '. Nessuna cancellazione effettuata.');
            return redirect()->to(base_url('tracks'));
        }

        if ($this->trackModel->delete($id)) {
            session()->setFlashdata('success', '✅ Traccia cancellata con successo!');
            return redirect()->to(base_url('tracks'));
        } else {
            session()->setFlashdata('error', '⚠️ Errore durante la cancellazione della traccia.');
            return redirect()->to(base_url('tracks'));
        }
    }

    // GET /tracks/gpx/{id} - Mostra la visualizzazione GPX per una traccia
    public function showGpx($id = null)
    {
        $track = $this->trackModel->find($id);

        if (! $track) {
            return redirect()->to(base_url('tracks'))->with('error', 'Traccia non trovata');
        }
        
        $data = [
            'breadcrumb' => [
                    [
                        'label' => 'Tracce',
                        'url'   => base_url('tracks'),
                        'icon'  => '<i class="fa-solid fa-route"></i>'
                    ],
                    [
                        'label' => $track['track_name'],
                        'icon'  => '<i class="fa-solid fa-map-location"></i>'
                    ]
                ],
            'track' => $track,
            'title' => $track['track_name'],
        ];

        return view('dashboard/track_gpx_view', $data);
    }
}