@extends('layouts.app')

@section('content')
<div class="content-wrapper-scroll">
    <div class="content-wrapper">
        <!-- Row start -->
        <div class="row">
            <div class="col-sm-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Statement of Account</div>
                    </div>
                    <div class="card-body">
                        
                     

                        <div class="invoice-container">
                
                            <div class="invoice-header">
                                <!-- Row start -->
                                <div class="row justify-content-between">
                                    <div class="col-xl-5 col-lg-5 col-md-5 col-sm-5 col-12">
                                        <a href="index.html" class="invoice-logo">
                                            <img src="{{ asset('rgptech.png') }}" alt="rgptech">
                                        </a>
                                    </div>
                                    <div class="col-xl-5 col-lg-5 col-md-5 col-sm-5 col-12">
                                        <address class="text-right">
                                            {{ $address->barangay }}, <br>
                                            {{ $address->city }}, <br>
                                            {{ $address->province }}, {{ $address->zipcode }}
                                        </address>
                                    </div>
                                </div>
                                <!-- Row end -->
                            </div>

                            <!-- Row start -->
                            <div class="row">
                                <div class="col-sm-12 col-12">
                                    <div class="invoice-details">
                                        <address class="m-0">
                                            <b>{{ $clientData->name }}</b>,<br>
                                            {{ $clientData->address }}<br>
                                            {{ $clientData->cp_number }}
                                        </address>

                                        <div class="invoice-num">
                                            <div>Invoice Bill No. - {{ $billno }}</div>
                                            <div>{{ $formattedDate }}</div>

                                            
                                            @forelse($client_bills as $client_bill)
                                            
                                         
                                            @if($client_bill->due_date === $nextDueDate || $nextDueDate > $client_bill->due_date)
                                               
                                               @if($client_bill->balance != null && $client_bill->payment_status == 2) 
                                                  @php
                                                    $getPh = DB::table('payment_history')->where('client_bill_id', $client_bill->id)->where('bill_due', $nextDueDate)->where('bill_no', $billno)->first();  
                                                  @endphp
                                                  
                                                  @if($getPh)
                                                    <div>Account No. - {{  $getPh->account_number }}</div>
                                                  @else
                                                    <div>Account No. - {{ $accountNumber }}</div>
                                                  @endif
                                               @else
                                                 <div>Account No. - {{ $accountNumber }}</div>
                                               @endif
                                               
                                            @endif
                                                
                                            @empty
                                            <div>Account No. - {{ $accountNumber }}</div>
                                            @endforelse
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Row end -->

                            <!-- Row start -->
                            <div class="row">
                                <div class="col-12">

                                    <div class="table-responsive">
                                        <table class="table table-bordered invoice-table">
                                            <tbody>
                                                @php
                                                $totalsum = 0;
                                                $totalremainingbal = 0;
                                                $totalsumservice = 0;
                                                $totalbillpay = 0;
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <h6>Current Charges</h6>
                                                        <p>Monthly Service Fee</p>
                                                    </td>
                                                
                                                    <td>
                                                        
                                                      
                                                        
                                                        
                                                        @forelse($client_bills as $client_bill)
                                                       

                                                        @if($client_bill->isManual == 1)
                                                        
                                                         @php
                                                          $totalbillpay = $client_bill->isManualAmount;
                                                         @endphp
                                                         
                                                        @else
                                                        
                                                          @php
                                                        
                                                            $totalbillpay = $client_bill->amount_pay;
                                                          @endphp
                                                         
                                                        @endif
                                                        
                                                        <h6>Php {{ number_format($totalbillpay, 2) }}</h6>
                                                     
                                                        
                                                    
                                                       
                                                        @empty
                                                        <p>--</p>
                                                        @endforelse
                                                        
                                                     
                                                     
                                                        
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <h6>Other Charges</h6>
                                                        @forelse($client_bills as $client_bill)

                                                        @if($client_bill->due_date === $nextDueDate || $nextDueDate > $client_bill->due_date  || $nextDueDate < $client_bill->due_date)


                                                        @php
                                                        // Check if the property exists
                                                        $serviceChargeArray = property_exists($client_bill,
                                                        'service_charge') ? explode(', ', $client_bill->service_charge)
                                                        : [];
                                                        @endphp

                                                        @if(count($serviceChargeArray) === 1)
                                                        <p>-&nbsp;{{ $serviceChargeArray[0] }}</p>
                                                        @else
                                                        @foreach ($serviceChargeArray as $service)
                                                        <p>-&nbsp;{{ $service }}</p>
                                                        @endforeach
                                                        @endif

                                                        @else
                                                        <p>--</p>
                                                        @endif

                                                        @empty
                                                        <p>--</p>
                                                        @endforelse
                                                    </td>

                                                    <!-- Services -->
                                                    <td>
                                                        @forelse($client_bills as $client_bill)
                                                        @if($client_bill->due_date === $nextDueDate || $nextDueDate > $client_bill->due_date  || $nextDueDate < $client_bill->due_date)

                                                        <h6> {{ $client_bill->service_pay ? 'Php'.' '.$client_bill->service_pay : '--' }}</h6>
                                                        
                                                        @if($client_bill->service_pay)
                                                          @php $totalsumservice = $client_bill->service_pay; @endphp
                                                        @else
                                                          @php $totalsumservice = 0; @endphp
                                                        @endif
                                                        
                                                        @endif
                                                        @empty
                                                        <p>--</p>
                                                        @endforelse
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <!--<td colspan="2">&nbsp;</td>-->

                                                    @forelse($client_bills as $client_bill)
                                                        @if($client_bill->due_date === $nextDueDate || $nextDueDate > $client_bill->due_date  || $nextDueDate < $client_bill->due_date)
    
                                                        @if($client_bill->balance != null && $client_bill->payment_status == 2)
    
                                                        <td colspan="2" align="right">@php
                                                            $totalsum = $totalbillpay + $totalsumservice;
                                                            $totalremainingbal = $totalsum - $client_bill->balance;
                                                            @endphp
                                                            <p>Due Date: {{ date('F j, Y', strtotime($client_bill->due_date)) }}</p>
                                                            <h5 class="mt-4 text-blue">Total Amount: Php {{
                                                                number_format($totalsum, 2) }}</h5>
    
                                                            <h5 class="mt-4 text-blue">Amount Pay: Php {{
                                                                number_format($totalremainingbal, 2) }}</h5>
    
                                                            <h5 class="mt-4 text-blue">Remaining Balance: Php {{
                                                                number_format($client_bill->balance, 2) }}</h5>
                                                        </td>
    
                                                        @else
                                                        <td colspan="2" align="right">@php
                                                            $totalsum = $totalbillpay + $totalsumservice;
                                                            @endphp
                                                            <p>Due Date: {{ date('F j, Y', strtotime($client_bill->due_date)) }}</p>
                                                            <h5 class="mt-4 text-blue">Total Amount: Php {{
                                                                number_format($totalsum, 2) }}</h5>
                                                        </td>
                                                        @endif
    
                                                        @endif
                                                    @empty

                                                    <td colspan="2" align="right">
                                                        @php
                                                            $totalsum = $totalbillpay + $totalsumservice;
                                                        @endphp
                                                    
                                                        <p>Due Date: 
                                                            {{ isset($client_bill->due_date) && !empty($client_bill->due_date) 
                                                                ? date('F j, Y', strtotime($client_bill->due_date)) 
                                                                : 'Not Available' }}
                                                        </p>
                                                    
                                                        <h5 class="mt-4 text-blue">Total Amount: Php {{
                                                            number_format($totalsum, 2) }}
                                                        </h5>
                                                    </td>


                                                    @endforelse
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                            <!-- Row end -->

                            <!-- Row start -->
                            <div class="row">

                                <div class="col-sm-12 col-12">
                                    <div class="invoice-footer">
                                        <div class="text-end">

                                            @forelse($client_bills as $client_bill)
                                            
                                         
                                            
                                            @if($client_bill->due_date === $nextDueDate || $nextDueDate < $client_bill->due_date  || $nextDueDate > $client_bill->due_date)
                                            
                                                @if($client_bill->payment_status == 3)
                                                <a href="{{ route('home') }}" class="btn btn-success">Back</a> <br>
                                                <i>Bill already paid for this month.</i>
                                                @elseif($client_bill->payment_status == 2)
                                                <button class="btn btn-success" id="pay_now" data-billno="{{ $billno }}" data-cbid="{{  encrypt($client_bill->id) }}"
                                                    data-billamt="{{ $totalsum - $totalremainingbal }}" data-billactNo="{{  $accountNumber }}"
                                                    data-due="{{ $nextDueDate }}">Pay Now</button>
                                                    
                                                <a href="{{ route('home') }}" class="btn btn-dark ms-1">Pay Later</a>
                                                @else
                                                <button class="btn btn-success" id="pay_now" data-billno="{{ $billno }}" data-cbid="{{  encrypt($client_bill->id) }}"
                                                    data-billamt="{{ $totalsum != 0 ? $totalsum : $totalbillpay  }}" data-billactNo="{{ $accountNumber }}"
                                                    data-due="{{ $nextDueDate }}">Pay Now</button>
                                                    
                                                <a href="{{ route('home') }}" class="btn btn-dark ms-1">Pay Later</a>
                                                @endif
                                
                                            @endif
                                            @empty
                                            <button class="btn btn-success" id="pay_now" data-billno="{{ $billno }}" data-cbid="{{ encrypt($client_bill->id ?? 'Not Available') }}"
                                                data-billamt=""{{ $totalsum != 0 ? $totalsum : $totalbillpay  }}" data-billactNo="{{ $accountNumber }}"
                                                data-due="{{ $nextDueDate }}">Pay Now</button>
                                            <a href="{{ route('home') }}" class="btn btn-dark ms-1">Pay Later</a>
                                            @endforelse
                                            
                                                                                         
                                        </div>
                                    </div>
                                </div>

                            </div>
                            <!-- Row end -->

                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- Row end -->

    </div>
</div>

<div class="modals-placeholder">

    <div class="modal fade" id="paynow_modal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel2"
        tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalToggleLabel2">Send Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" action="{{ route('send.payment') }}" enctype="multipart/form-data" class="client-form">
                        @csrf
                        
                        <input type="" name="cbid" id="cbid" class="d-none" value="{{ old('cbid') }}"> 
                                    
                        <div class="form-group mb-3">
                            <label class="form-label mb-0">{{ __('Payment Type:') }}</label>
                            <select class="form-control @error('payment_type') is-invalid @enderror" name="payment_type" id="payment_type" value="{{ old('payment_type') }}">
                                <option selected disabled value="">-- Choose Payment Type --</option>
                                @forelse($banks as $bank)
                                <option value="{{ $bank->id }}" data-type="{{ $bank->bank_type }}" data-accountnumber="{{ $bank->account_number }}" data-qrimage="{{ $bank->qr_link }}">{{ $bank->bank_type }}</option>
                                @empty
                                <option selected disabled value="">No data found</option>
                                @endforelse
                            </select>
                            @error('payment_type')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        
                        @forelse($banks as $bank)
                        <div class="form-group mb-3 d-none payment-container" id="payment_container_{{ $bank->bank_type }}">
                            <label class="form-label mb-2">{{ $bank->bank_type  }} Details Receiver:</label>
                            <div class="row mb-1">
                                <div class="col-6 text-center"><img src="{{ $bank->qr_link }}"></div>
                                <div class="col-6"><input type="number" class="form-control" id="account_number" value="{{ $bank->account_number }}" disabled>
                                    <div class="form-text">Account Number. </div>
                                </div>
                            </div>
                        
                            <div class="form-text mt-2">You can scan the QR or sending direct to the account number. </div>
                        </div>
                        @empty
                        <div class="form-group mb-3 d-none payment-container" id="no_data_found">
                            <label class="form-label mb-2">{{ __('No Data Found') }}</label>
                        </div>
                        @endforelse

                        <div class="row mb-2">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="form-label mb-0">{{ __('Bill No:') }}</label>
                                    <input type="text" class="form-control" name="bill_no" id="bill_no" readonly value="{{ old('bill_no') }}">
                                    <input type="hidden" class="form-control" name="bill_due" id="bill_due" readonly value="{{ old('bill_due') }}">
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="form-label mb-0">{{ __('Bill Amount:') }}</label>
                                    <input type="text" class="form-control" name="bill_amount" id="bill_amount"
                                        readonly value="{{ old('bill_amount') }}">
                                    <input type="hidden" class="form-control" name="bill_actno" id="bill_actno"
                                        readonly value="{{ old('bill_actno') }}">
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label class="form-label mb-0">{{ __('Amount to Pay:') }}</label>
                            <input type="text" class="form-control @error('amount_pay') is-invalid @enderror"
                                name="amount_pay" id="amount_pay" value="{{ old('amount_pay') }}">
                            @error('amount_pay')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="form-group mb-2 d-none" id="showremarks">
                            <label class="form-label mb-0">{{ __('Remarks:') }}</label>
                            <textarea class="form-control" name="remarks" id="remarks"></textarea>
                            <span class="invalid-feedback d-block" role="alert" id="remarks_error"></span>
                        </div>

                        <div class="form-group mb-0">
                            <label class="form-label mb-0">{{ __('Upload Proof of Payment:') }}</label>
                            <input type="file" class="form-control @error('proof_payment') is-invalid @enderror"
                                name="proof_payment" id="proof_payment">
                            @error('proof_payment')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary submit-btn">
                        <span class="waiting-msg" style="display:none;">Please wait...</span>
                        <span class="front-text">Send</span>
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>

</div>


@endsection


