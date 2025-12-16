<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PaymentHistoryController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(){
        $page = 'Payment History';
        return view('paymenthistory', compact('page'));
    }

    public function index_api(){

        // $getPaymentHistory = DB::table('payment_history')
        //  ->select('payment_history.*','banks.bank_type')
        // ->leftjoin('banks','payment_history.payment_type', 'banks.id')
        // ->leftjoin('clients','payment_history.client_id', 'clients.id')
        // ->where('clients.user_id', Auth::user()->id)->get();
        
        
             $getPaymentHistory = DB::table('client_bill')
            ->select('payment_history.created_at as ph_created_at','payment_history.bill_no','payment_history.bill_due','payment_history.amount_pay as amount_bill_payment', 'client_bill.invoice_number', 'client_bill.client_id as client_id', 'client_bill.due_date', 'client_bill.gen_before_due', 'client_bill.disconnect_after_due', 'client_bill.amount_pay', 'client_bill.balance', 'client_bill.payment_status as bill_status', DB::raw('GROUP_CONCAT(services.name) as service_charge'), DB::raw('SUM(services.price) AS service_pay'),  DB::raw('(client_bill.amount_pay + client_bill.balance + SUM(services.price)) AS total_pay'))
            ->leftJoin('clients', 'client_bill.client_id', '=', 'clients.id')
            ->leftJoin('service_charges', function ($join) {
                  $join->on('client_bill.client_id', '=', 'service_charges.client_id')
                       ->on('client_bill.due_date', '=', 'service_charges.bill_due');
            })
            ->leftJoin('services', 'service_charges.service_id', '=', 'services.id')
            ->leftJoin('payment_history', 'client_bill.id', '=', 'payment_history.client_bill_id')
            ->groupBy(
                'payment_history.amount_pay',
                'payment_history.bill_no',
                'payment_history.bill_due',
                'payment_history.created_at',
                'client_bill.invoice_number',
                'client_bill.client_id',
                'client_bill.due_date',
                'client_bill.gen_before_due',
                'client_bill.disconnect_after_due',
                'client_bill.amount_pay',
                'client_bill.balance',
                'client_bill.payment_status'
            )
            ->where('clients.user_id', Auth::user()->id)
            ->get();
        
        
        return response()->json(['getPaymentHistory' => $getPaymentHistory ]);
        
      
    }

}
