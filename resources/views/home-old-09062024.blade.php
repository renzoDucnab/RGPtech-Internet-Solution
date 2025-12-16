@extends('layouts.app')

@section('content')
<div class="content-wrapper-scroll">
    <div class="content-wrapper">
        <!-- Row start -->
        <div class="row">
            <div class="col-sm-12 col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">Billing</div>
                        <small>Available Unpaid Bill(s)</small>
                    </div>
                    <div class="card-body">
                        @if($client_application)

                        @if($client_application->status == 0)
                        Application is pending, awaiting admin approval. Please wait <img src="{{ asset('waiting.gif') }}" width="30">
                        @else

                        <div class="table-responsive">

                            <table class="table v-middle">
                                <thead>
                                    <tr>
                                        <th style="max-width:10px;"></th>
                                        <th>Invoice</th>
                                        <th>Amount</th>
                                        <th>Other Charges</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @php
                                    $manualCurrentDate = \Carbon\Carbon::create(2024, 6, 13);
                                    $manualCurrentDateMonth = \Carbon\Carbon::create(2024, 6, 13);
                                    $currentDate = \Carbon\Carbon::today();
                                    $billNumber = 1; // Initialize Bill No
                                    @endphp

                                    @if (count($client_bills) > 0)
                                    @foreach ($client_bills as $clientData)
                                    
                              
                                
                                    @php
                                    $monthpay = \Carbon\Carbon::parse($clientData->gen_before_due)->format('Y-m-d');
                                    $status = $clientData->bill_status;
                                    $dueDate = $clientData->due_date;
                                    $daysDisconnect = $clientData->disconnect_after_due;
                                    $disconnectNotice = \Carbon\Carbon::parse($clientData->disconnect_after_due);
                                    $formattedBillNo = \Carbon\Carbon::parse($monthpay)->format('M-Y') . '-' . str_pad($billNumber, 3, '0', STR_PAD_LEFT);
                                    @endphp
                                    @if ($monthpay == $currentDate || $currentDate->gt($monthpay) || $currentDate->lt($monthpay))
                                    <tr>
                                        <td>
                                            @if ($status == 3)
                                            <i class='bi bi-check2'></i>
                                            @else
                                            <i class='bi bi-hourglass-split'></i>
                                            @endif
                                        </td>
                                        <td>{{  $clientData->invoice_number }}</td>
                                        <td> 
                                        @if($clientData->bill_status == 2)
                                          Balance:  Php {{ $clientData->balance }}
                                        @elseif($clientData->bill_status == 3)
                                          Php {{ $clientData->amount_bill_payment }}
                                        @else
                                          Php {{ $clientData->total_pay ?? $clientData->amount_pay }} 
                                        @endif
                                        </td>
                                       
                                        <td><ul>
                                            @foreach(explode(',', $clientData->service_charge) as $value)
                                                <li>{{ $value != '' ? $value : '--' }}</li>
                                            @endforeach
                                        </ul>
                                        </td>
                                        <td>
                                           {{ $clientData->due_date }}
                                        </td>
                                        <td>
                                            @if ($status == 1)
                                            For Collection
                                            @elseif ($status == 2)
                                            Balance
                                            @elseif ($status == 3)
                                            Paid
                                            @elseif ($status == 0)
                                            Pending
                                            @else
                                            Pending
                                            @endif
                                        </td>
                                        
                                        <td>
                                            @if ($status == 3 || $status == 2)
                                            <a href="{{ route('bill.statement', [$formattedBillNo, $monthpay]) }}" class='btn btn-dark'>
                                                <i class="bi bi-eye"></i> View Statement
                                            </a>
                                            @elseif($status == 1)
                                            <img src="{{ asset('waiting.gif') }}" height="50" width="50">
                                            @else
                                            <a href="{{ route('bill.statement', [$formattedBillNo, $monthpay]) }}" class='btn btn-dark'>
                                                <i class="bi bi-cash"></i> Pay
                                            </a>
                                            
                                            @endif
                                        </td>
                                    </tr>

                                    @elseif ($status == 3)
                                    <tr>
                                        <td>
                                            @if ($status == 3)
                                            <i class='bi bi-check2'></i>
                                            @else
                                            <i class='bi bi-hourglass-split'></i>
                                            @endif
                                        </td>
                                        <td>{{  $clientData->invoice_number }}</td>
                                        <td> 
                                        @if($clientData->bill_status == 2)
                                          Balance:  Php {{ $clientData->balance }}
                                        @elseif($clientData->bill_status == 3)
                                          Php {{ $clientData->amount_bill_payment }}
                                        @else
                                          Php {{ $clientData->total_pay ?? $clientData->amount_pay }} 
                                        @endif
                                        </td>
                                        <td><ul>
                                            @foreach(explode(',', $clientData->service_charge) as $value)
                                                <li>{{ $value }}</li>
                                            @endforeach
                                        </ul>
                                        </td>
                                        <td>{{ $clientData->due_date }}</td>
                                        <td>
                                            @if ($status == 1)
                                            For Collection
                                            @elseif ($status == 2)
                                            Balance
                                            @elseif ($status == 3)
                                            Paid
                                            @elseif ($status == 0)
                                            Pending
                                            @else
                                            Pending
                                            @endif
                                        </td>
                                        <td>
                                            @if ($status == 3 || $status == 2)
                                            <a href="{{ route('bill.statement', [$formattedBillNo, $monthpay]) }}" class='btn btn-dark'>
                                                <i class="bi bi-eye"></i> View Statement
                                            </a>
                                            @elseif($status == 1)
                                            <img src="{{ asset('waiting.gif') }}" height="50" width="50">
                                            @else
                                            <a href="{{ route('bill.statement', [$formattedBillNo, $monthpay]) }}" class='btn btn-dark'>
                                                <i class="bi bi-cash"></i> Pay
                                            </a>
                                            
                                            @endif
                                        </td>
                                    </tr>
                                  
                                    @endif
                                    @endforeach
                                    @else
                                     <tr class="text-center">
                                        <td colspan="7">No data found.</td>
                                    </tr>
                                    @endif
                                </tbody>

                            </table>
                        </div>



                    </div>
                    @endif

                    @else
                    <p>No application data found. <button type="button" class="btn btn-primary p-2" data-bs-toggle="modal" data-bs-target="#application">Apply</button></p>
                    @endif

                </div>
            </div>
        </div>
    </div>
    <!-- Row end -->

</div>
</div>

<div class="modals-placeholder">

    <div class="modal fade" id="application" aria-hidden="true" aria-labelledby="exampleModalToggleLabel2" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalToggleLabel2">Application Form</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="saveApplication" class="client-form">
                        <div class="form-group mb-2">
                            <label class="form-label mb-0">{{ __('Name:') }}</label>
                            <input type="text" class="form-control" name="name" id="name">
                            <div class="form-text">First Name and Last Name. </div>
                            <span class="invalid-feedback d-block" role="alert" id="name_error"></span>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label mb-0">{{ __('Fb Messenger:') }}</label>
                            <input type="text" class="form-control" name="messenger" id="messenger">
                            <div class="form-text">Facebook Messenger Name.</div>
                            <span class="invalid-feedback d-block" role="alert" id="messenger_error"></span>
                        </div>

                        <div class="form-group mb-3">
                            <label class="form-label mb-0">{{ __('Address:') }}</label>
                            <input type="text" class="form-control" name="address" id="address">
                            <div class="form-text">Your place needs to have an internet connection.</div>
                            <span class="invalid-feedback d-block" role="alert" id="address_error"></span>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <label class="form-label mb-0">{{ __('Plan:') }}</label>
                                @auth
                                @if(Auth::user()->plan_get == null)
                                <select class="form-control" name="plan" id="plan">
                                    <option value="" selected disabled>-- Choose Plan --</option>
                                    @forelse($plans as $plan)
                                    @php
                                    $planInteger = is_numeric($plan->plan);
                                    @endphp
                                    <option value="{{ $plan->plan }}">{{ $planInteger ? $plan->plan.'Mbps' : $plan->plan  }}</option>
                                    @empty
                                    <option>No data found!</option>
                                    @endforelse
                                </select>
                                @else
                                <select class="form-control" name="plan" id="plan" readonly>
                                    @forelse($plans as $plan)
                                    @php
                                    $planInteger = is_numeric($plan->plan);
                                    @endphp
                                    @if( $plan->plan == Auth::user()->plan_get)
                                    <option value="{{ Auth::user()->plan_get }}" selected>{{ $planInteger ? $plan->plan.'Mbps' : $plan->plan  }}</option>
                                    @endif
                                    @empty
                                    <option>No data found!</option>
                                    @endforelse
                                </select>
                                @endif
                                @endauth
                                <div class="form-text">Your {{ Auth::user()->plan_get == null ? '' : 'selected'}} internet plan.</div>
                                <span class="invalid-feedback d-block" role="alert" id="plan_error"></span>
                            </div>

                            <div class="col-sm-6">
                                <label class="form-label mb-0">{{ __('Phone Number:') }}</label>
                                <input type="number" class="form-control" name="phone" id="phone">
                                <div class="form-text">Your contact number.</div>
                                <span class="invalid-feedback d-block" role="alert" id="phone_error"></span>
                            </div>
                        </div>


                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <button type="submit" class="btn btn-primary submit-btn">
                        <span class="waiting-msg" style="display:none;">Please wait...</span>
                        <span class="front-text">Submit</span>
                    </button>
                </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection