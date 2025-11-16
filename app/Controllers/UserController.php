<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Models\UserModel;
use CodeIgniter\Shield\Entities\User;

/**
 * Controller per l'amministrazione CRUD degli utenti.
 * Interagisce con il modello utenti di CodeIgniter Shield.
 */
class UserController extends BaseController
{
    /**
     * @var UserModel Il modello utente di Shield.
     */
    protected $userModel;

    public function __construct()
    {
        // Inizializza il modello utente di Shield per la gestione del database.
        $this->userModel = model(UserModel::class);
    }

    /**
     * GET /users
     * Mostra l'elenco di tutti gli utenti.
     */
    public function index(): string
    {
        $data = [
            'breadcrumb' => [
                    [
                        'label' => 'Utenti',
                        'icon'  => '<i class="fa-solid fa-users"></i>'
                    ],
            ],
            'users' => $this->userModel->findAll(), // Recupera tutti gli utenti
            'title' => 'Gestione Utenti',
            'is_list_view'=> true,
        ];

        // NOTA: Assumiamo che esista una vista in app/Views/users/index.php
        return view('dashboard/users_view', $data);
    }

    /**
     * GET /users/create
     * Mostra il form per la creazione di un nuovo utente.
     */
    public function create(): string
    {
        // NOTA: Assumiamo che esista una vista in app/Views/users/create.php
        return view('users/create', [
            'title' => 'Crea Nuovo Utente',
        ]);
    }

    /**
     * POST /users/store
     * Gestisce la sottomissione del form e salva il nuovo utente.
     */
    public function store(): RedirectResponse
    {
        // 1. Definisce le regole di validazione
        $rules = [
            'username' => 'required|max_length[30]|is_unique[users.username]',
            'email'    => 'required|max_length[255]|valid_email|is_unique[auth_identities.secret]',
            'password' => 'required|min_length[8]',
        ];

        if (! $this->validate($rules)) {
            // Reindirizza al form con gli errori di validazione e i dati inseriti
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Prepara i dati e crea l'entità Utente
        $userData = [
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
        ];
        
        $user = new User($userData);

        // 3. Salva l'utente (Shield si occupa dell'hashing della password e dell'identità)
        $this->userModel->save($user);

        // 4. Reindirizza con messaggio di successo
        return redirect()->to('/users')->with('message', 'Utente creato con successo!');
    }

    /**
     * GET /users/edit/(:num)
     * Mostra il form per la modifica di un utente esistente.
     * * @param int $id L'ID dell'utente da modificare.
     */
    public function edit(int $id): RedirectResponse|string
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')->with('error', 'Utente non trovato.');
        }

        // NOTA: Assumiamo che esista una vista in app/Views/users/edit.php
        return view('users/edit', [
            'title' => 'Modifica Utente ' . $user->username,
            'user'  => $user,
        ]);
    }

    /**
     * POST /users/update/(:num)
     * Gestisce la sottomissione del form e aggiorna l'utente.
     * * @param int $id L'ID dell'utente da aggiornare.
     */
    public function update(int $id): RedirectResponse
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')->with('error', 'Utente non trovato.');
        }

        // 1. Definisce le regole di validazione (ignorando l'ID corrente per i controlli di unicità)
        $rules = [
            'username' => "required|max_length[30]|is_unique[users.username,id,{$id}]",
            // La validazione dell'email deve ignorare l'identità esistente dell'utente
            'email'    => "required|max_length[255]|valid_email|is_unique[auth_identities.secret,user_id,{$id}]",
            'password' => 'permit_empty|min_length[8]', // Password è opzionale in fase di modifica
        ];
        
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // 2. Aggiorna l'entità Utente
        $data = $this->request->getPost();
        
        // Rimuove la password se non è stata fornita (per non sovrascrivere l'hash)
        if (empty($data['password'])) {
            unset($data['password']);
        }
        
        $user->fill($data);

        // 3. Salva solo se l'entità ha subito modifiche
        if ($user->hasChanged()) {
            $this->userModel->save($user);
            $message = 'Utente aggiornato con successo!';
        } else {
            $message = 'Nessuna modifica da salvare.';
        }

        return redirect()->to('/users')->with('message', $message);
    }

    /**
     * POST /users/delete/(:num)
     * Elimina l'utente specificato.
     * * @param int $id L'ID dell'utente da eliminare.
     */
    public function delete(int $id): RedirectResponse
    {
        $user = $this->userModel->find($id);

        if (!$user) {
            return redirect()->to('/users')->with('error', 'Utente non trovato.');
        }

        // Controllo di sicurezza: impedisce l'eliminazione dell'utente attualmente loggato
        if (auth()->loggedIn() && auth()->user()->id === $id) {
            return redirect()->back()->with('error', 'Non puoi eliminare l\'utente attualmente loggato.');
        }

        // Elimina l'utente e i suoi dati correlati (purge = true è importante con Shield)
        $this->userModel->delete($id, true);

        return redirect()->to('/users')->with('message', 'Utente eliminato con successo!');
    }
}