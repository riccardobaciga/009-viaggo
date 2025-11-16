<?php

namespace App\Models;

use CodeIgniter\Model;

class GuestModel extends Model
{
    protected $table            = 'viaggo_guest';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['trip_id', 'name', 'token', 'created_at'];
    protected $useTimestamps    = false;

    /**
     * Trova un ospite per nome (case-insensitive) e trip_id
     */
    public function findByNameUpper($tripId, string $name)
    {
        return $this->where('trip_id', $tripId)
                    ->where('name_upper', mb_strtoupper($name))
                    ->first();
    }

    /**
     * Crea un ospite con token univoco
     */
    public function createWithToken($tripId, string $name): int
    {
        $token = 'g' . $tripId . '-' . url_title($name, '-', true) . '-' . bin2hex(random_bytes(3));

        return $this->insert([
            'trip_id' => $tripId,
            'name'    => $name,
            'token'   => $token,
        ]);
    }

    /**
     * Trova ospite via token (es. da QR)
     */
    public function findByToken(string $token)
    {
        return $this->where('token', $token)->first();
    }
}
