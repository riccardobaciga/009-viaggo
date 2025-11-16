<?php

namespace App\Models;

use CodeIgniter\Model;

class TripUserLinkModel extends Model
{
    protected $table = 'viaggo_trip_members';
    protected $primaryKey = 'id';
    protected $allowedFields = ['trip_id', 'user_id', 'role', 'joined_at'];
    protected $useTimestamps = false;

    /**
     * Restituisce tutti gli utenti diversi da $userId
     * e aggiunge:
     * - 'linked' => true/false se sono già collegati alla gita $tripId
     * - 'role' => ruolo associato se collegato
     */
    public function findAllUserLinked($userId, $tripId)
    {
        $db = \Config\Database::connect();

        // Tutti gli utenti tranne quello passato
        $users = $db->table('users')
            ->select('id, username')
        //     ->where('id !=', $userId)
            ->get()
            ->getResultArray();

        // Recupera i collegamenti alla gita
        $linkedRows = $db->table($this->table)
            ->select('user_id, role')
            ->where('trip_id', $tripId)
            ->get()
            ->getResultArray();

        // Mappa user_id → role
        $linkedMap = [];
        foreach ($linkedRows as $row) {
            $linkedMap[$row['user_id']] = $row['role'];
        }

        // Aggiunge 'linked' e 'role'
        foreach ($users as &$user) {
            $userId = $user['id'];
            $user['linked'] = array_key_exists($userId, $linkedMap);
            $user['role'] = $user['linked'] ? $linkedMap[$userId] : null;
        }

        return $users;
    }

    /**
     * Inserisce un collegamento trip-user
     */
    public function linkUserToTrip($tripId, $userId, $role = 'partecipant')
    {
        return $this->insert([
            'trip_id' => $tripId,
            'user_id' => $userId,
            'role'    => $role
        ]);
    }

    /**
     * Rimuove un collegamento trip-user
     */
    public function unlinkUserFromTrip($tripId, $userId)
    {
        return $this->where('trip_id', $tripId)
                    ->where('user_id', $userId)
                    ->delete();
    }
}
