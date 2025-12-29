<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WalletController extends Controller
{
    /**
     * Display the user's wallet.
     */
    public function index()
    {
        $wallet = auth()->user()->wallet()->with([
            'ledgers' => function ($query) {
                $query->latest();
            }
        ])->firstOrCreate(['balance' => 0]);

        return view('wallet.index', compact('wallet'));
    }
}
