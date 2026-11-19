<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ApiDocsController extends Controller
{
    /**
     * Display the interactive API Documentation & Explorer page.
     */
    public function index()
    {
        $sampleShipments = Shipment::latest()->limit(5)->get(['id', 'shipment_number', 'current_status', 'cargo_type']);
        $sampleLocations = Location::limit(5)->get(['id', 'name', 'code', 'city', 'country']);
        $sampleCarriers = Carrier::limit(5)->get(['id', 'name', 'code']);

        return view('api_docs.index', compact('sampleShipments', 'sampleLocations', 'sampleCarriers'));
    }

    /**
     * Download the Postman Collection v2.1 file.
     */
    public function downloadPostman(): BinaryFileResponse
    {
        $filePath = base_path('postman_collection.json');

        if (!file_exists($filePath)) {
            abort(404, 'Postman collection file not found.');
        }

        return response()->download($filePath, 'CargoTrace_Postman_Collection.json', [
            'Content-Type' => 'application/json',
        ]);
    }
}
