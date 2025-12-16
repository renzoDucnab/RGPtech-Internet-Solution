<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class HomeController extends Controller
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
    public function index()
    {
        $page = 'Billing';
        $client_id = Crypt::encrypt(Auth::user()->id);
        $maxLength = 16;
        $cid = substr($client_id, 0, $maxLength);
        $plans = DB::table('plan')->select('id', 'plan')->where('visible', 1)->get();
        $clients = DB::table('clients')->get();
        $client_application = DB::table('clients')->where('user_id', Auth::user()->id)->first();

        // $client_bills = DB::table('client_bill')
        //     ->select('payment_history.amount_pay as amount_bill_payment', 'client_bill.invoice_number', 'client_bill.client_id as client_id', 'client_bill.due_date', 'client_bill.gen_before_due', 'client_bill.disconnect_after_due', 'client_bill.amount_pay', 'client_bill.balance', 'client_bill.payment_status as bill_status', DB::raw('GROUP_CONCAT(services.name) as service_charge'), DB::raw('SUM(services.price) AS service_pay'),  DB::raw('(client_bill.amount_pay + client_bill.balance + SUM(services.price)) AS total_pay'))
        //     ->leftJoin('clients', 'client_bill.client_id', '=', 'clients.id')
        //     ->leftJoin('service_charges', function ($join) {
        //           $join->on('client_bill.client_id', '=', 'service_charges.client_id')
        //               ->on('client_bill.due_date', '=', 'service_charges.bill_due');
        //     })
        //     ->leftJoin('services', 'service_charges.service_id', '=', 'services.id')
        //     ->leftJoin('payment_history', 'client_bill.id', '=', 'payment_history.client_bill_id')
        //     ->groupBy(
        //         'payment_history.amount_pay',
        //         'client_bill.invoice_number',
        //         'client_bill.client_id',
        //         'client_bill.due_date',
        //         'client_bill.gen_before_due',
        //         'client_bill.disconnect_after_due',
        //         'client_bill.amount_pay',
        //         'client_bill.balance',
        //         'client_bill.payment_status'
        //     )
        //     ->where('clients.user_id', Auth::user()->id)
        //     ->get();
        
        $client_bills = DB::table('client_bill')
    ->select(
        DB::raw('SUM(DISTINCT payment_history.amount_pay) AS amount_bill_payment'),
        'client_bill.invoice_number',
        'client_bill.client_id',
        'client_bill.due_date',
        'client_bill.gen_before_due',
        'client_bill.disconnect_after_due',
        'client_bill.amount_pay',
        'client_bill.balance',
        'client_bill.remarks',
        'client_bill.payment_status AS bill_status',
        DB::raw('GROUP_CONCAT(DISTINCT services.name ORDER BY services.name SEPARATOR ", ") AS service_charge'),
        DB::raw('(SELECT COALESCE(SUM(services.price), 0) 
                  FROM service_charges 
                  LEFT JOIN services ON service_charges.service_id = services.id
                  WHERE service_charges.client_id = client_bill.client_id 
                    AND service_charges.bill_due = client_bill.due_date
                 ) AS service_pay'),
        DB::raw('(COALESCE(client_bill.amount_pay, 0) + COALESCE(client_bill.balance, 0) + 
                  (SELECT COALESCE(SUM(services.price), 0) 
                   FROM service_charges 
                   LEFT JOIN services ON service_charges.service_id = services.id
                   WHERE service_charges.client_id = client_bill.client_id 
                     AND service_charges.bill_due = client_bill.due_date)
                 ) AS total_pay')
    )
    ->leftJoin('clients', 'client_bill.client_id', '=', 'clients.id')
    ->leftJoin('service_charges', function ($join) {
        $join->on('client_bill.client_id', '=', 'service_charges.client_id')
             ->on('client_bill.due_date', '=', 'service_charges.bill_due');
    })
    ->leftJoin('services', 'service_charges.service_id', '=', 'services.id')
    ->leftJoin('payment_history', 'client_bill.id', '=', 'payment_history.client_bill_id')
    ->where('clients.user_id', Auth::user()->id)
    ->groupBy(
        'client_bill.id',
        'client_bill.invoice_number',
        'client_bill.client_id',
        'client_bill.due_date',
        'client_bill.gen_before_due',
        'client_bill.disconnect_after_due',
        'client_bill.amount_pay',
        'client_bill.balance',
        'client_bill.remarks',
        'client_bill.payment_status'
    )
    ->orderBy('client_bill.due_date', 'DESC')
    ->get();



        // $client_payment_history = DB::table('payment_history')->where('client_id', $clientData->client_id)->get();

       //dd($client_bills);

        return view('home', compact('page', 'plans', 'clients', 'client_application', 'client_bills'));
    }

    public function save_application(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'messenger' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => ['required', 'numeric', 'regex:/^09\d{9}$/'],
            'plan' => 'required',
        ], [
            'phone.regex' => 'Phone # must start with 09 and be 11 digits long.',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Get the authenticated user
        $user = Auth::user();


        $save = DB::table('clients')->insert([
            'user_id' => $user->id,
            'name' => $request->input('name'),
            'fb_messenger' => $request->input('messenger'),
            'address' => $request->input('address'),
            'email_address' => $user->email,
            'cp_number' => $request->input('phone'),
            'plan' => $request->input('plan'),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

       
            
        DB::table('users')->where('id', $user->id)->update(['application_status' => 1]);
        
        
        
        // Return a response
        return response()->json(['message' => 'Success! Await approval for plan activation.'], 200);
    }

    public function show_bill_statement($billno, $nextDueDate)
    {
        $page = 'Billing Statement';
        $formattedDate = '0000-00-00';
        $clientData = DB::table('clients')->where('user_id', Auth::user()->id)
            ->select('clients.id as client_id', 'clients.name', 'clients.address', 'clients.cp_number', 'plan.price', 'plan.plan', 'client_bill.isManual', 'client_bill.amount_pay')
            ->leftJoin('plan', 'clients.plan', 'plan.plan')
            ->leftJoin('client_bill', 'clients.id', 'client_bill.client_id')
            ->first();
            
         //dd($clientData);

        $banks = DB::table('banks')->where('status', 1)->get();

        if ($clientData) {
            // $client_bills = DB::table('client_bill')->where('client_id', $clientData->client_id)->get();

            $client_bills = DB::table('client_bill')
                ->select('client_bill.id', 'client_bill.invoice_number', 'client_bill.client_id as client_id', 'client_bill.due_date', 'client_bill.gen_before_due', 'client_bill.disconnect_after_due',  'client_bill.isManual', 'client_bill.isManualAmount', 'client_bill.amount_pay', 'client_bill.balance', 'client_bill.payment_status', DB::raw('GROUP_CONCAT(services.name) as service_charge'), DB::raw('SUM(services.price) AS service_pay'),  DB::raw('(client_bill.amount_pay + client_bill.balance + SUM(services.price)) AS total_pay'))
                ->leftJoin('service_charges', function ($join) {
                  $join->on('client_bill.client_id', '=', 'service_charges.client_id')
                       ->on('client_bill.due_date', '=', 'service_charges.bill_due');
                 })
                ->leftJoin('services', 'service_charges.service_id', '=', 'services.id')
                ->groupBy(
                    'client_bill.id',
                    'client_bill.invoice_number',
                    'client_bill.client_id',
                    'client_bill.due_date',
                    'client_bill.gen_before_due',
                    'client_bill.disconnect_after_due',
                    'client_bill.amount_pay',
                    'client_bill.balance',
                    'client_bill.isManual',
                      'client_bill.isManualAmount',
                    'client_bill.payment_status'
                )
                ->where('client_bill.client_id', $clientData->client_id)
                ->where('client_bill.gen_before_due', $nextDueDate)
                ->get();
                
                
                //dd($client_bills);


            foreach ($client_bills as $client_bill) {
                $formattedDate = Carbon::parse($client_bill->gen_before_due)->format('F jS, Y');
                // Use $formattedDate as needed
            }
        } else {
            // No client data found
            return back();
        }

        $services = DB::table('services')->get();

        $address = DB::table('company')->first();

        $clientNamePrefix = strtoupper(substr($clientData->name, 0, 3));
        $lastThreeDigits = substr($clientData->cp_number, -3);

        $accountNumber = 'AC' . $clientNamePrefix . Auth::user()->id . $lastThreeDigits . date('YmdH');

        $currentDate = Carbon::today();

        //$formattedDate = $currentDate->format('F jS, Y');

        return view('billingStatement', compact('page', 'clientData', 'client_bills', 'services', 'address', 'billno', 'nextDueDate', 'formattedDate', 'accountNumber', 'banks'));
    }

    public function sent_payment(Request $request)
    {

        $totalservicecharge = 0;
        $totalcharge = 0;
        $total_pay = 0;


        $validator = Validator::make($request->all(), [
            'payment_type' => 'required',
            'bill_no' => 'required',
            'bill_actno' => 'required',
            'bill_due' => 'required',
            'amount_pay' => 'required',
            'proof_payment' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            $paymentModalData = [
                'showPaymentModal' => true,
                'billNo' => $request->bill_no,
                'billDue' => $request->bill_due,
                'billAccNo' => $request->bill_actno,
                'billAmt' => $request->bill_amount,
            ];
            
            //dd( $paymentModalData);
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with(compact('paymentModalData'));
        }

        if ($request->hasFile('proof_payment')) {
            $image_path = public_path('assets/user/uploads') . '/' . $request->proof_payment;
            if (file_exists($image_path)) {
                File::delete($image_path);
            }

            $picture = $request->file('proof_payment');

            $filename = uniqid() . '.' . $request->file('proof_payment')->getClientOriginalExtension();

            $picture->move(public_path('assets/user/uploads'), $filename);
            // Save the new filename in the database
            $paymentProofPath = 'https://rgptechsolution.net/assets/user/uploads/' . $filename;
        } else {
            $paymentProofPath = null;
        }

        // Use a transaction for multiple database operations
        // DB::beginTransaction();

        $cbid = decrypt($request->cbid);
        $client_bill = DB::table('client_bill')
            ->select(
                 'client_bill.id',
                'client_bill.client_id',
                'client_bill.due_date',
                'client_bill.gen_before_due',
                'client_bill.disconnect_after_due',
                'client_bill.amount_pay',
                'client_bill.balance',
                'client_bill.payment_status',
                DB::raw('GROUP_CONCAT(services.name) as service_charge'),
                DB::raw('SUM(services.price) AS service_pay'),
            )
            ->leftJoin('service_charges', function ($join) {
                  $join->on('client_bill.client_id', '=', 'service_charges.client_id')
                       ->on('client_bill.due_date', '=', 'service_charges.bill_due');
            })
            ->leftJoin('services', 'service_charges.service_id', '=', 'services.id')
            ->where('client_bill.id', $cbid)
            ->groupBy(
                'client_bill.id',
                'client_bill.client_id',
                'client_bill.due_date',
                'client_bill.gen_before_due',
                'client_bill.disconnect_after_due',
                'client_bill.amount_pay',
                'client_bill.balance',
                'client_bill.payment_status'
            )->first();

          
           // dd( $client_bill);

        if ($client_bill) {

            if ($client_bill->payment_status == 2) {


                $capturePayment = DB::table('payment_history')
                    ->where('client_bill_id',  $client_bill->id)
                    // ->where('bill_due', $request->bill_due)
                    // ->where('account_number', $request->bill_actno)
                    // ->where('bill_no', $request->bill_no)
                    ->first();
                    
                     //dd( $capturePayment);

                if ($client_bill && isset($client_bill->service_charge)) {
                    $totalservicecharge = $client_bill->service_pay;
                }

                $total_pay = $client_bill->balance;
                $total_pay = number_format($total_pay, 2, '.', ''); 
                
                
              

                if ($capturePayment) {
                    $totalpayment = $capturePayment->amount_pay + $request->amount_pay;
      
                    if ( $request->amount_pay == $total_pay){
                        DB::table('payment_history')->update(
                            [
                                'amount_pay' => $totalpayment,
                                'payment_type' => $request->payment_type,
                                'client_remarks' => $request->remarks,
                                'proof_payment' => $paymentProofPath,
                                'updated_at' => Carbon::now(),
                                'payment_status' => 3
                            ]
                        );

                        DB::table('client_bill')->where('id', $cbid)->update(['amount_pay' => $totalpayment ,'balance' => null, 'payment_status' => 3]);

                    } elseif ($request->amount_pay <  $client_bill->balance){
                        
                        DB::table('payment_history')->update(
                            [
                                'amount_pay' => $totalpayment,
                                'payment_type' => $request->payment_type,
                                'client_remarks' => $request->remarks,
                                'proof_payment' => $paymentProofPath,
                                'updated_at' => Carbon::now(),
                                'payment_status' => 2
                            ]
                        );
                        
                        $totalClientBal = 0;
                        $totalClientBal = $client_bill->balance - $request->amount_pay;
                        
                        DB::table('client_bill')->where('id', $cbid)->update(['balance' => $totalClientBal, 'payment_status' => 2]);

                    }
                }

                //$totalpaymentbill = $client_bill->amount_pay + $client_bill->balance + $request->amount_pay;  // get the amount in the table and add the request amount
            } else {
                // Fetch client and related billing data
                $userclientData = DB::table('clients')
                    ->where('user_id', Auth::user()->id)
                    ->where('client_bill.id', $cbid)
                    ->select(
                        'clients.id', 
                        'plan.price', 
                        'client_bill.amount_pay', 
                        'client_bill.isManual', 
                        'client_bill.isManualAmount'
                    )
                    ->leftJoin('plan', 'clients.plan', '=', 'plan.plan')
                    ->leftJoin('client_bill', 'clients.id', '=', 'client_bill.client_id')
                    ->first();
                    
                // Check for existing payment history
                $existingPayment = DB::table('payment_history')
                    ->where('client_id', $userclientData->id)
                    ->where('client_bill_id', $cbid)
                    ->where('account_number', $request->bill_actno)
                    ->where('bill_no', $request->bill_no)
                    ->where('bill_due', $request->bill_due)
                    ->first();
                
                // Update if exists, else insert
                if ($existingPayment) {
                    // If record exists, update it
                    $store_payment_id = DB::table('payment_history')
                        ->where('id', $existingPayment->id) // Use the existing record's ID
                        ->update([
                            'payment_type' => $request->payment_type,
                            'amount_pay' => $request->amount_pay,
                            'client_remarks' => $request->remarks,
                            'proof_payment' => $paymentProofPath,
                            'updated_at' => Carbon::now(),
                        ]);
            
                    // Retain existing payment ID
                    $store_payment_id = $existingPayment->id;
                } else {
                    // Insert new payment history record
                    $store_payment_id = DB::table('payment_history')->insertGetId([
                        'client_id' => $userclientData->id,
                        'client_bill_id' => $cbid,
                        'account_number' => $request->bill_actno,
                        'bill_no' => $request->bill_no,
                        'bill_due' => $request->bill_due,
                        'payment_type' => $request->payment_type,
                        'amount_pay' => $request->amount_pay,
                        'client_remarks' => $request->remarks,
                        'proof_payment' => $paymentProofPath,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }
            
                // Proceed only if payment history is successfully stored
                if ($store_payment_id) {
                    // Fetch total service charge if available
                    $totalservicecharge = isset($userclientData->service_charge) ? $userclientData->service_charge : 0;
            
                    // Calculate total charge based on manual flag
                    $totalcharge = (int) $userclientData->isManual == 1 
                        ? (int) $userclientData->isManualAmount 
                        : (int) $userclientData->amount_pay + (int) $totalservicecharge;
            
                    $remaining_bal = 0;
            
                    // Debug output for checking store_payment_id
                    //dd($store_payment_id);
            
                    // If paid amount is less than total charge, calculate remaining balance
                    if ($request->amount_pay < $totalcharge) {
                        $remaining_bal = $totalcharge - $request->amount_pay;
            
                        // Update client bill with remaining balance and payment status
                        DB::table('client_bill')
                            ->where('client_id', $userclientData->id)
                            ->where('gen_before_due', $request->bill_due)
                            ->update(['balance' => $remaining_bal, 'payment_status' => 2]); // balance pending
            
                        // Update payment history to reflect pending balance
                        DB::table('payment_history')
                            ->where('id', $store_payment_id)
                            ->update(['payment_status' => 2, 'updated_at' => Carbon::now()]); // balance pending
                    } else {
                        // Mark payment as complete
                        DB::table('client_bill')
                            ->where('client_id', $userclientData->id)
                            ->where('gen_before_due', $request->bill_due)
                            ->update(['payment_status' => 1]); // fully paid
            
                        // Update payment history as fully paid
                        DB::table('payment_history')
                            ->where('id', $store_payment_id)
                            ->update(['payment_status' => 1, 'updated_at' => Carbon::now()]); // fully paid
                    }
                }
            }


            session()->flash('success', 'Payment submitted successfully!');


            return redirect()->route('home');
        } else {

            session()->flash('error', 'Bill not found. Please try again.');

            return redirect()->back();
        }


        session()->flash('success', 'Payment submitted successfully!');


        return redirect()->route('home');
    }
}
