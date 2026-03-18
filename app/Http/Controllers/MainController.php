<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Paypack\Paypack;
use Carbon\Carbon;

class MainController extends Controller
{
    public function index()
    {
        $power = DB::table('meter_status')->where('user_id', Auth::user()->id)->first();
        $recent_payment = DB::table('bills')->where('user_id', Auth::user()->id)->orderBy('created_at', 'desc')->first();
        $bills = DB::table('bills')->where('user_id', Auth::user()->id)->get();
        $data = [
            'meter' => $power,
            'recent_payment' => $recent_payment->amount,
            'bills' => $bills
        ];
        return view('dashboard', $data);
    }   

    public function bill()
    {
        $bills = DB::table('bills')->where('user_id', Auth::user()->id)->get();
        $data = [
            'bills' => $bills
        ];
        return view('bill', $data);
    }

    public function usage() {
        $buble = DB::table('usage')->where('device', 'buble')->whereDate('created_at', '=', now()->toDateString())->sum('kwh');
        $socket = DB::table('usage')->where('device', 'socket')->whereDate('created_at', '=', now()->toDateString())->sum('kwh');
        $data = [
            'buble' => $buble,
           'socket' => $socket
        ];
        return view('usage', $data);
    }
}
