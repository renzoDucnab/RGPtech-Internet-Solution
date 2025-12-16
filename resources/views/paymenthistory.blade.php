@extends('layouts.app')

@section('content')
<div class="content-wrapper-scroll">
<div class="content-wrapper">
    <!-- Row start -->
    <div class="row">
        <div class="col-sm-12 col-12">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">{{ $page }}</div>
                </div>
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table v-middle" id="paymenthistory_table">
                            <thead>
                                <tr>
                                    <!--<th>Account Number</th>-->
                                    <!--<th>Payment Method</th>-->
                                    <th>Bill No.</th>
                                    <th>Bill Due</th>
                                    <th>Amount Pay</th>
                                    <!--<th>Created At</th>-->

                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>


                </div>
            </div>
        </div>
    </div>
    <!-- Row end -->

</div>
</div>

@endsection
