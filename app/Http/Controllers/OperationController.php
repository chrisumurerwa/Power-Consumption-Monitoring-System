<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Paypack\Paypack;
use Carbon\Carbon;

class OperationController extends Controller
{
    public function payment(Request $request)
    {
        $credentials = $request->validate([
            'phone' => ['required'],
            'amount' => ['required'],
        ]);

        $paypack = new  Paypack();

        $paypack->config([
          'client_id' => env('PAYPACK_CLIENT_ID'),
          'client_secret' => env('PAYPACK_CLIENT_SECRET'),
        ]);

        $cashin = $paypack->Cashin([
            'phone' => $request->phone,
            'amount' => $request->amount
        ]);

        $data_bill = [
            'user_id' => Auth::user()->id,
            'amount' => $request->amount,
            'transaction_id' => $cashin['ref'],
            'transaction_status' => $cashin['status'],
            'unit' => $request->amount*0.01
        ];

        DB::table('bills')->insert($data_bill);

        return back()->withErrors([
            'message_er' => 'Continue payment and check after.',
        ]);
    }

    public function paymentConfirm(){

        $paypack = new  Paypack();

        $paypack->config([
          'client_id' => env('PAYPACK_CLIENT_ID'),
          'client_secret' => env('PAYPACK_CLIENT_SECRET'),
        ]);
        
        $results = DB::table('bills')
            ->where('user_id', Auth::user()->id)
            ->where('transaction_status', 'pending')
            ->get();
        $transaction = [];

        $unit = $result = DB::table('meter_status')->first()->unit;

        if ($unit<=3 && $unit >=2.5) {
            $this->sms(); 
        }
        
        foreach ($results as $row) {
            $transaction = $paypack->Transaction($row->transaction_id);

            $createdAt = Carbon::parse($row->created_at);
            $now = Carbon::now()->addHours(2);
            $diffInMinutes = $createdAt->diffInMinutes($now);
            if (isset($transaction['ref'])) {
                $data_meter = [
                    'user_id' => Auth::user()->id,
                ];
                
                $current_meter = DB::table('meter_status')
                    ->where('user_id', Auth::user()->id)
                    ->first();
                
                if ($current_meter) {
                    $new_unit = $current_meter->unit + ($row->amount * 0.01);
                    
                    DB::table('meter_status')
                        ->where('user_id', Auth::user()->id)
                        ->update(['unit' => $new_unit]);
                } else {
                    $data_meter['unit'] = $row->amount * 0.01;
                    
                    DB::table('meter_status')->insert($data_meter);
                } 

                DB::table('bills')
                    ->where('transaction_id', $row->transaction_id)
                    ->update(['transaction_status' => 'success']);
            }else {
                if ($diffInMinutes>15) {
                    DB::table('bills')
                        ->where('transaction_id', $row->transaction_id)
                        ->update(['transaction_status' => 'fail']);
                }
            }   
            $transaction[]=$transaction;
        }
        return response()->json([
            'message' => 'Task run successfully!',
            'data' => $results
        ]);
    }

    function testPayment() {
        $paypack = new  Paypack();

        $paypack->config([
          'client_id' => env('PAYPACK_CLIENT_ID'),
          'client_secret' => env('PAYPACK_CLIENT_SECRET'),
        ]);
        
        $transaction_id = "dbdb25c4-a068-4f7a-b7e2-64ac264d718e";
        $transaction = $paypack->Transaction($transaction_id);

        return $transaction;
    }

    public function checkBalance(){
        $result = DB::table('meter_status')->first()->unit;
        return $result;
    }

    public function operation($id){
        $result = DB::table('meter_status')->update([
            'unit' => DB::raw('GREATEST(unit - 0.5, 0)')
        ]);
        if($result){
            DB::table('usage')->insert([
                'device' => $id==1?'buble':'socket',
                'kwh' => 0.5
            ]);
            return "success";
        }else {
            return "fail";
        }
    }

    public function sms(){

        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://api.mista.io/sms',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => array('to' => '250780551851','from' => 'E-Notifier','unicode' => '0','sms' => 'Hello, you remain 3 kwh only, try to fill','action' => 'send-sms'),
        CURLOPT_HTTPHEADER => array(
            'x-api-key: 596|ytiiNvtEma7SUNEbVoJhHHzMqXrTjvOuQkY8JHvX'
        ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
    }
}
