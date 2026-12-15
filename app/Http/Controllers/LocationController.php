<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;
use App\Models\Vehicule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class LocationController extends Controller
{
    // --- 1. REDIRECTION VERS LE DASHBOARD UNIFIÉ ---
    // Cette fonction ne sert plus à afficher la vue, mais à rediriger
    // vers le nouveau controller principal (ClientController@showProfile)
    public function mesLocations()
    {
        // Vérification de connexion
        if (!Auth::guard('client')->check()) {
            return redirect()->route('client.login.form');
        }

        // On redirige vers la route qui affiche le nouveau dashboard unifié
        // Assure-toi que la route s'appelle bien 'client.profile' dans web.php
        return redirect()->route('client.profile'); 
    }

    // --- 2. TERMINER UN VOYAGE (STOP) ---
    // Cette fonction reste utile pour l'action du bouton "Restituer"
    public function stop($id)
    {
        $location = Location::findOrFail($id);

        if ($location->client_id != Auth::guard('client')->id()) {
            return back()->with('error', 'Action non autorisée.');
        }

        $location->update([
            'dateheurefinreel' => now(),
            'nbkmfin' => 0 
        ]);

        // Le 'back()' renverra l'utilisateur sur le dashboard
        return back()->with('success', 'Véhicule restitué avec succès.');
    }

    // --- 3. ANNULER UNE RÉSERVATION ---
    // Cette fonction reste utile pour l'action du bouton "Annuler"
    public function destroy($id)
    {
        $location = Location::findOrFail($id);

        if ($location->client_id != Auth::guard('client')->id()) {
            return back()->with('error', 'Action non autorisée.');
        }

        $location->delete();

        return back()->with('success', 'Réservation annulée.');
    }

    public function create(Request $request, $id)
    {
        if (!Auth::guard('client')->check()) {
             session(['url.intended' => url()->full()]);
             return redirect()->route('client.login.form')->with('error', 'Veuillez vous connecter pour réserver.');
        }
        
        $vehicule = Vehicule::with('agence', 'category')->findOrFail($id);
        
        $date_debut = $request->query('date_debut');
        $date_fin   = $request->query('date_fin');
        
        $prixTotal = 0;
        $nbJours = 0;
        if ($date_debut && $date_fin) {
            $start = \Carbon\Carbon::parse($date_debut);
            $end = \Carbon\Carbon::parse($date_fin);
            $nbJours = $start->diffInDays($end) ?: 1;
            $prixTotal = ($vehicule->category->tarifjournee ?? 50) * $nbJours;
        }

        return view('bookings.create', compact('vehicule', 'date_debut', 'date_fin', 'prixTotal', 'nbJours'));
    }

    public function reserver(Request $request, $vehicule_id)
    {
        if (!Auth::guard('client')->check()) {
            return redirect()->route('client.login.form');
        }

        $request->validate([
            'date_debut' => 'required|date_format:Y-m-d H:i',
            'date_fin' => 'required|date_format:Y-m-d H:i|after:date_debut',
        ]);

        $vehicule = Vehicule::with('category')->findOrFail($vehicule_id);
        
        $start = \Carbon\Carbon::parse($request->date_debut);
        $end = \Carbon\Carbon::parse($request->date_fin);
        $jours = $start->diffInDays($end) ?: 1;
        $montantFinal = ($vehicule->category->tarifjournee ?? 50) * $jours;

        Location::create([
            'datesignature'  => now(),
            'dateheuredebut' => $request->date_debut,
            'dateheurefin'   => $request->date_fin,
            'montantfacture' => $montantFinal,
            'vehicule_id'    => $vehicule->id,
            'client_id'      => Auth::guard('client')->id(),
            'agence_id'      => $vehicule->agence_id,
            'nbkmdebut'      => 0,
        ]);

        return redirect()->route('client.locations')->with('success', 'Félicitations ! Votre réservation est confirmée.');
    }
}
