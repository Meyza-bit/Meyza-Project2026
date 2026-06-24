<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Campaign;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::with('categories')->get();
        return view('campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('Campaign.create');
    }

    public function store(Request $request)
    {
        $campaign = Campaign::create($request->all());

        $campaign->account()->create([
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'account_holder' => $request->account_holder,
        ]);

        $campaign->categories()->attach($request->categories);

        return redirect('/campaign')->with('success', 'Data berhasil ditambahkan');
    }
}