<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

/**
 * Class DashboardController
 * Serves the primary data-pipelines bridging SQL to Alpine/Blade GUI templates.
 */
class DashboardController extends Controller
{
    /**
     * Boot Construct
     * Locks all endpoints behind an Auth Wall natively.
     */
    public function __construct() {
        $this->middleware('auth')->except('trackPackage');
    }

    /**
     * Admin Dashboard Route
     * Loads total System Users list.
     */
    public function admin() {
        if (Auth::user()->role !== 'admin') return redirect('/');
        $users = User::all();
        $branches = \DB::table('branches')->get();
        $shipments = Shipment::orderBy('created_at', 'desc')->get();
        return view('dashboards.admin', compact('users', 'branches', 'shipments'));
    }

    /**
     * Manager Dashboard Route
     * Loads live SQL Shipments query arrays for grid rendering.
     */
    public function manager() {
        if (Auth::user()->role !== 'manager' && Auth::user()->role !== 'admin') return redirect('/');
        
        $shipments = Shipment::orderBy('created_at', 'desc')->get();
        return view('dashboards.manager', compact('shipments'));
    }

    /**
     * Staff Dashboard Route
     */
    public function staff() {
        $shipments = Shipment::orderBy('created_at', 'desc')->get();
        return view('dashboards.staff', compact('shipments'));
    }

    /**
     * Algorithm: Add DB Shipment (CRUD Store)
     */
    public function storeShipment(Request $request) {
        $request->validate([
            'tracking_code' => 'required|unique:shipments',
            'destination' => 'required',
            'weight' => 'required|numeric',
        ]);

        $shipment = new Shipment();
        $shipment->tracking_code = $request->tracking_code;
        $shipment->sender_id = Auth::id() ?? 1;
        $shipment->branch_id = 1;
        $shipment->weight = $request->weight;
        // Algorithm calculates cost (weight * 12.5 fallback modifier)
        $shipment->cost = $request->weight * 12.5; // SRS Cost formula
        $shipment->current_status = 'Intake'; // SRS Initial State
        $shipment->save();

        return redirect()->back()->with('success', 'Transmission logged successfully.');
    }

    /**
     * Algorithm: Delete DB Shipment (CRUD Destroy)
     */
    public function destroyShipment($id) {
        Shipment::destroy($id);
        return redirect()->back()->with('success', 'Tracker terminated permanently.');
    }

    /**
     * Algorithm: Manage System Users (CRUD Store)
     */
    public function storeUser(Request $request) {
        $request->validate(['email' => 'required|email|unique:users', 'role' => 'required']);
        $user = new User();
        $user->name = 'System Generated';
        $user->email = $request->email;
        $user->password = \Illuminate\Support\Facades\Hash::make('password123'); // Default Handshake
        $user->role = $request->role;
        $user->save();
        return redirect()->back()->with('success', 'Node Authenticated & Live.');
    }

    /**
     * Algorithm: Terminate System User (CRUD Destroy)
     */
    public function destroyUser($id) {
        if ($id == Auth::id()) return redirect()->back(); // Prevent self-wipe
        User::destroy($id);
        return redirect()->back()->with('success', 'User node purged from Database.');
    }

    /**
     * Algorithm: Public Tracking ID Ping
     */
    public function trackPackage(Request $request) {
        $package = Shipment::where('tracking_code', $request->tracking_code)->first();
        if ($package) {
            return redirect('/')->with('status', 'FOUND')->with('shipment', $package);
        }
        return redirect('/')->with('status', 'ERROR 404: Tracker Node Could Not Secure Data.');
    }
}
