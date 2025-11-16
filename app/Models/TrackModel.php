<?php

namespace App\Models;

use CodeIgniter\Model;

class TrackModel extends Model
{
    protected $table      = 'viaggo_tracks';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'track_name',
        'gpx_link',
        'created_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    protected $validationRules = [
        'track_name' => 'required|string|max_length[255]',
        'gpx_link'   => 'permit_empty|valid_url',
    ];

    protected $validationMessages = [
        'track_name' => [
            'required'   => 'Il nome della traccia è obbligatorio.',
            'max_length' => 'Il nome della traccia non può superare i 255 caratteri.',
        ],
        'gpx_link' => [
            'valid_url'  => 'Il link GPX non è un URL valido.',
        ],
    ];

    /**
     * Restituisce un array vuoto con le chiavi del modello.
     */
    public function getEmptyTrack()
    {
        $emptyTrack = [];

        foreach ($this->allowedFields as $field) {
            $emptyTrack[$field] = null;
        }

        $emptyTrack['id'] = null;

        return $emptyTrack;
    }
}