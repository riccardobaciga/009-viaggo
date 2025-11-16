<?php
namespace App\Controllers;
use App\Models\TripModel;

class Home extends BaseController
{    
    protected $trackModel;
    protected $userModel;

    public function __construct()
    {
        $this->TripModel = new TripModel();
    }
    public function index()
    {
        $userId = auth()->id();
        $trips  = $this->TripModel->getTripsForUser($userId);
        return view('landing', ['trips' => $trips]);
    }

}
