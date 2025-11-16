<?php

namespace App\Models;

use CodeIgniter\Model;

class TripTrackLinkModel extends Model
{
    protected $table = 'viaggo_trip_track_links';
    protected $primaryKey = false; // composite key
    protected $allowedFields = ['trip_id', 'track_id'];
    protected $useTimestamps = false;

    /**
     * Restituisce tutte le tracce diverse da quella passata
     * e aggiunge 'linked' => true/false se sono già collegate alla gita
     */
    public function findAllTrackLinked($tripId)
    {
        $db = \Config\Database::connect();

        // Tutte le tracce disponibili
        $tracks = $db->table('viaggo_tracks')
            ->select('id, track_name, gpx_link')
            ->get()
            ->getResultArray();

        // Tracce già collegate alla gita
        $linked = $db->table($this->table)
            ->select('track_id')
            ->where('trip_id', $tripId)
            ->get()
            ->getResultArray();

        $linkedMap = array_column($linked, 'track_id');

        // Aggiunge la colonna 'linked'
        foreach ($tracks as &$track) {
            $track['linked'] = in_array($track['id'], $linkedMap);
        }

        return $tracks;
    }

    /**
     * Collega una traccia a una gita
     */
    public function linkTrackToTrip($tripId, $trackId)
    {
        return $this->insert([
            'trip_id' => $tripId,
            'track_id' => $trackId
        ]);
    }

    /**
     * Rimuove il collegamento tra traccia e gita
     */
    public function unlinkTrackFromTrip($tripId, $trackId)
    {
        return $this->where('trip_id', $tripId)
                    ->where('track_id', $trackId)
                    ->delete();
    }
}
