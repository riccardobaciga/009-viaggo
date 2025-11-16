<?php
namespace App\Models;

use CodeIgniter\Model;

class TripModel extends Model
{
    protected $table      = 'viaggo_trips';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'trip_name',
        'description',
        'start_date',
        'end_date',
        'status',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'trip_name'  => 'required|string|max_length[255]',
        'start_date' => 'permit_empty|valid_date',
        'end_date'   => 'permit_empty|valid_date',
        'status'     => 'permit_empty|string|max_length[50]',
    ];

    protected $validationMessages = [
        'trip_name'  => [
            'required'   => 'Il nome della trip è obbligatorio.',
            'max_length' => 'Il nome della trip non può superare i 255 caratteri.',
        ],
        'start_date' => [
            'valid_date' => 'La data di inizio non è valida.',
        ],
        'end_date'   => [
            'valid_date' => 'La data di fine non è valida.',
        ],
    ];

    /**
     * Restituisce un array vuoto con le chiavi del modello.
     */
    public function getEmptyTrip()
    {
        $emptyTrip = [];

        // Inizializza i campi permessi con valori null/vuoti
        foreach ($this->allowedFields as $field) {
            $emptyTrip[$field] = null;
        }

        // Aggiunge l'ID fittizio
        $emptyTrip['id'] = null;

        return $emptyTrip;
    }

    public function getTripsForUser($userId)
    {
        return $this->select('viaggo_trips.*')
            ->join('viaggo_trip_members', 'viaggo_trip_members.trip_id = viaggo_trips.id')
            ->where('viaggo_trip_members.user_id', $userId)
            ->groupBy('viaggo_trips.id')
            ->orderBy('viaggo_trips.created_at', 'DESC')
            ->findAll();
    }


}
