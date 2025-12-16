@include('layouts.head')

<body class="@auth @else login-container @endauth">
    @auth
    <div id="app" class="page-wrapper">

        <div id="loadingImage" style="display: none;">
            <img src="{{ asset('loading.gif') }}" alt="Loading">
        </div>

        @include('layouts.sidebar')


        <main class="main-container">

            @include('layouts.header')


            @yield('content')

            @include('layouts.footer')


        </main>
    </div>
    @else

    @yield('content')

    @endauth
    
    

    <!-- Required jQuery first, then Bootstrap Bundle JS -->
    <script src="{{ asset('assets/user/js/jquery.min.js') }}"></script>
  

    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="{{ asset('assets/user/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/user/js/modernizr.js') }}"></script>
    <script src="{{ asset('assets/user/js/moment.js') }}"></script>
    
    <!-- Overlay Scroll JS -->
    <script src="{{ asset('assets/user/vendor/overlay-scroll/jquery.overlayScrollbars.min.js') }}"></script>
    <script src="{{ asset('assets/user/vendor/overlay-scroll/custom-scrollbar.js') }}"></script>

    <!-- Main Js Required -->
    <script src="{{ asset('assets/user/js/main.js') }}"></script>
    
    

    @include('layouts.alert')
    
    @stack('scripts')
    
    @auth
    @if(Auth::user()->application_status == null)
    <script>
        $(document).ready(function () {

            $('#applcation').modal({
                backdrop: 'static',
                keyboard: false
            });

            $('#application').modal('show');
        });
    </script>
    @else
    <script>
        $(document).ready(function () {
            $('#application').modal('hide');
        });
    </script>
    @endif
    @endauth


@error('payment_type')
    <script>
        $(document).ready(function () {
           $('#paynow_modal').modal('show');
        });
    </script>
 @enderror

 @error('amount_pay')
        <script>
        $(document).ready(function () {
           $('#paynow_modal').modal('show');
        });
    </script>                    
 @enderror

 @error('proof_payment')
      <script>
        $(document).ready(function () {
           $('#paynow_modal').modal('show');
        });
    </script>                    
 @enderror



    <script>
        $('#saveApplication').on('submit', function (event) {
            event.preventDefault();

        var formData = {
            'name': $('#name').val(),
        'messenger': $('#messenger').val(),
        'address': $('#address').val(),
        'plan': $('#plan').val(),
        'phone': $('#phone').val(),
            };

        $.ajax({
            type: 'POST',
        url: '/save-application',
        data: formData,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
        dataType: 'json',
        success: function (data) {

            $('#loadingImage').show();

        $('#application').modal('hide');

        setTimeout(function () {
            $('#loadingImage').hide();

            const Toast = Swal.mixin({
                toast: true,
                position: 'center',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                        },
                onClose: () => {
                    window.location.reload();
                }
            });

            Toast.fire({
                icon: 'success',
            title: '"' + data.message + '"', });
            }, 4000);
    
            },
            error: function (data) {
                if (data.status === 422) {
                
                    var errors = data.responseJSON.errors;
                        $.each(errors, function (key, value) {
                        $('#' + key).removeClass('border-1');
                        $('#' + key).addClass('border-danger');
                        $('#' + key).addClass('is-invalid');
                        $('#' + key).css('border', '1px solid red');
                        $('#' + key + '_error').html('<strong>' + value[0] + '</strong>');
                    });
                    
                        
                    } else {
                    console.log(data);
                    }
                }
            });
        });

        $(document).ready(function () {

        $('.client-form').on('submit', function (e) {
            e.preventDefault();

            $('.submit-btn').prop('disabled', true);
            $('.waiting-msg').show();
            $('.front-text').hide();

            setTimeout(function () {
                $('.client-form').off('submit').submit(); // submit after
            }, 3000);
        });

        $("#pay_now").click(function () {

            $('#paynow_modal').modal('show');
    
            var cbid = $(this).data("cbid");
            var billNo = $(this).data("billno");
            var billDue = $(this).data("due");
            var billAmt = $(this).data("billamt");
            var billActNo = $(this).data("billactno");
            $("#cbid").val(cbid);
            $("#bill_no").val(billNo);
            $("#bill_due").val(billDue);
            $("#bill_actno").val(billActNo);
            $("#bill_amount").val(billAmt.toFixed(2));
    
            sendClientPayment(billNo, billActNo)
        
        });

        $("#amount_pay").on('input', function () {
            
            let amtpayval = $(this).val().trim();
            
            let billAmount = parseFloat($("#bill_amount").val()) || 0;

            if (parseFloat(amtpayval) < billAmount) {
                $('#showremarks').removeClass('d-none');
            } else if (amtpayval === '') {
                $('#showremarks').addClass('d-none');
            } else {
                $('#showremarks').addClass('d-none');
            }
        });

        $("#amount_pay").trigger('input');

        $('#paynow_modal').on('hidden.bs.modal', function () {
            clearAll();
            clearVal();
        });

        $('#manageInfo').on('hidden.bs.modal', function () {
            clearAll();
            clearVal();
        });

        $("#firstname").on('input', function () {
            $('#firstname').removeClass('is-invalid');
        });

        $("#lastname").on('input', function () {
            $('#lastname').removeClass('is-invalid');
        });

        $("#messenger").on('input', function () {
            $('#messenger').removeClass('is-invalid');
        });

        $("#address").on('input', function () {
            $('#address').removeClass('is-invalid');
        });

        $("#phone").on('input', function () {
            $('#phone').removeClass('is-invalid');
        });


        // Function to show payment details based on selected bank type
        $('#payment_type').change(function() {
            
            // Get the selected bank type
            var selectedBankType = $(this).find(':selected').data('type');

            // Hide all payment containers initially
            $('.payment-container').addClass('d-none');

            // Show the payment container corresponding to the selected bank type
            $('#payment_container_' + selectedBankType).removeClass('d-none');

            // Update QR image and account number based on the selected bank
            var qrImage = $(this).find(':selected').data('qrimage');
            var accountNumber = $(this).find(':selected').data('accountnumber');
            $('#qr_image').attr('src', qrImage);
            $('#account_number').val(accountNumber);
        });
        
    
        });

        var tbl = $('#paymenthistory_table').DataTable({
            ajax: {
            url: '/payment-history-api',
                dataSrc: 'getPaymentHistory'
                    },
                columns: [
                // {
                //     data: "account_number",
                // },
                // {
                //     data: "bank_type",
                // },
                {
                    data: "bill_no",
                    render: function (data) {
                      return data == null ? '--' : data;
                    }
                },
                {
                    data: "bill_due",
                    render: function (data) {
                      return data == null ? '--' : data;
                    }
                },
                {
                    data: "amount_pay"
                },
                // {
                //     data: "ph_created_at",
                //     render: function (data) {
                //       return data == null ? '--' : data;
                //     }
                // }
                ],
                paging: true,
                lengthChange: false,
                searching: true,
                autoWidth: false,
                responsive: true,
                processing: true,
                pageLength: 10,
                ordering: true,
        });
        
        
        function sendClientPayment(billNo, billActNo) {

            var formData = new FormData($('#sendPayment')[0]);

            // Append additional data to the formData
            formData.append('billno', billNo);
            formData.append('billacc', billActNo);
            formData.append('amount_pay', $('#amount_pay').val());
            formData.append('remarks', $('#remarks').val());
            formData.append('proof_payment', $('#proofpayment').val());

        $.ajax({
            type: 'POST',
            url: '/send-payment',
            data: formData,
            contentType: false,
            processData: false,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
            dataType: 'json',
            success: function (data) {
    
                clearAll();
            clearVal();

        //$('#paynow_modal').modal('hide');

            const Toast = Swal.mixin({
                toast: true,
                position: 'center',
                showConfirmButton: false,
                timer: 4000,
                timerProgressBar: true,
                                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                                }
                            });
        
                Toast.fire({
                    icon: 'success',
                title: '' + data.message + '',
            });

        },
        error: function (data) {

        $('#paynow_modal').modal('show');

        if (data.status === 422) {
                        var errors = data.responseJSON.errors;
        $.each(errors, function (key, value) {
            $('#' + key).removeClass('border-1');
        $('#' + key).addClass('border-danger');
        $('#' + key).addClass('is-invalid');
        $('#' + key).css('border', '1px solid red');
        $('#' + key + '_error').html('<strong>' + value[0] + '</strong>');
                        });
                    } else {
            console.log(data);
                    }
                }
            });
        }

        function clearAll() {
            $('#amount_pay').val('');
            $('#remarks').val('');
            $('#proof_payment').val('');
    
            $('#firstname').val('');
            $('#lastname').val('');
            $('#messenger').val('');
            $('#address').val('');
            $('#phone').val('');
        }

        function clearVal() {
            $('.form-control').removeClass('is-invalid');
        }

        const INPUT_FILE = document.querySelector('#upload-files');
        const INPUT_CONTAINER = document.querySelector('#upload-container');
        const FILES_LIST_CONTAINER = document.querySelector('#files-list-container');
        let UPLOADED_FILE;

        const multipleEvents = (element, eventNames, listener) => {
            const events = eventNames.split(' ');
    
            events.forEach(event => {
                element.addEventListener(event, listener, false);
             });
        };

        const previewImage = (file) => {
                    FILES_LIST_CONTAINER.innerHTML = '';
        
                if (file) {
                const content = `
                <div class="formprofile__image-container js-remove-image">
                    <img class="formprofile__image" src="${file.url}" alt="${file.name}">
                </div>
                `;
        
                FILES_LIST_CONTAINER.insertAdjacentHTML('beforeEnd', content);
            }
        };

        const fileUpload = () => {
            if (FILES_LIST_CONTAINER) {
                    multipleEvents(INPUT_FILE, 'click dragstart dragover', () => {
                        INPUT_CONTAINER.classList.add('active');
                    });
        
                multipleEvents(INPUT_FILE, 'dragleave dragend drop change blur', () => {
                    INPUT_CONTAINER.classList.remove('active');
                });
        
                INPUT_FILE.addEventListener('change', () => {
                    const file = INPUT_FILE.files[0]; // Only consider the first file if multiple are selected
        
                if (file) {
                        const fileURL = URL.createObjectURL(file);
                const fileName = file.name;
        
                if (!file.type.match('image/')) {
                    alert(`${fileName} is not an image`);
                console.log(file.type);
                        } else {
                    UPLOADED_FILE = {
                        name: fileName,
                        url: fileURL,
                    };
        
                console.log(UPLOADED_FILE); // Final uploaded file
                previewImage(UPLOADED_FILE);
                removeFile();
                        }
                    }
                });
            }
        };

        const removeFile = () => {
            const removeImageButton = document.querySelector('.js-remove-image');
        
                if (removeImageButton) {
                    removeImageButton.addEventListener('click', function () {
                        UPLOADED_FILE = null;
                        previewImage(null);
                        removeFile();
                    });
            }
        };

        fileUpload();
        removeFile();


        document.addEventListener('DOMContentLoaded', function () {
            $('#plan_get').hide();
            // Get the plan ID from the URL parameters
            const urlParams = new URLSearchParams(window.location.search);
            const planId = urlParams.get('plan');
    
            // Check if planId is not null and fill in the element with id "plan_get"
            if (planId) {
                document.getElementById('plan_get').value = planId;
            }
        });

    </script>
     
    
    
</body>
</html >
