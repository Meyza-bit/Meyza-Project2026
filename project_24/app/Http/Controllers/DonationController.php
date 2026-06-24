<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Campaign;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::with('campaign')->get();
        return view('donation.index', compact('donations'));
    }

    public function create()
    {
        $campaigns = Campaign::all();
        return view('donation.create', compact('campaigns'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'campaign_id' => 'required',
            'donor_name'  => 'required|string',
            'donor_email' => 'required|email',
            'amount'      => 'required|numeric',
            'message'     => 'nullable|string',
        ]);

        Donation::create($request->all());

        return redirect('/donation')->with('success', 'Donasi berhasil ditambahkan!');
    }
}