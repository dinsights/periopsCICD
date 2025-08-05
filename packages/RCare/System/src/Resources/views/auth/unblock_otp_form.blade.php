<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>PeriOp Ortho - Unblock Account</title>
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/styles/css/themes/lite-purple.min.css') }}" />
     <style>
        .fixed-margin {
            margin-right: 103px;
        }

         #error-message, #success-message {
        font-weight: 700;
        font-size: 16px;
        /* font-size: 1.2rem; */
        }

        @media (max-width: 768px) {
            .fixed-margin {
                margin-right: 0;
            }
        }

       /* #resendBtn.btn.btn-secondary {
    background-color: rgba(255, 255, 255, 1) !important;
    color: #fff !important;
    cursor: pointer;
} */

#resendBtn.btn.btn-secondary:hover {
    background-color: #061746ff !important;
    color: #fff !important;
}


    </style>
</head>
<body>
    <div class="auth-layout-wrap" style="background:#55b6d2;">
        <div class="auth-content">
            <div class="card o-hidden" style="max-width: 600px; margin: 40px auto; padding: 20px;">
                <div class="row">
                    <div class="col-md-12"> 
                        <div class="mt-4">
                            <div class="auth-logo text-center mb-4">
                                <img src="{{ asset('assets/images/logo.png') }}" alt="PeriOp Ortho Logo" />
                            </div>
                            <div class="text-center text-18 mb-4">Enter OTP to Unblock Your Account</div>

                            <!-- @if (session('success'))
                                <p class="alert alert-success text-center">{{ session('success') }}</p>
                            @endif -->

                            <!-- @if ($errors->has('otp'))
                                <small class="text-danger">{{ $errors->first('otp') }}</small>
                            @endif -->



                            <!-- @if ($errors->any())
                                <p class="alert alert-danger text-center">{{ $errors->first() }}</p>
                            @endif -->

                            <form id="unblockOtpForm" method="POST" action="{{ route('unblock.verify') }}">
                                @csrf
                                <input type="hidden" name="userid" value="{{ $userid }}">

                                <div class="form-group row justify-content-center fixed-margin">
                                    <label for="otp" class="col-md-3 col-form-label text-md-right" style="font-size: 15px;">OTP:</label>
                                    <div class="col-md-5">
                                        <input type="hidden" name="userid" value="{{ $userid }}">
                                        <input id="otp" type="text" class="form-control" name="otp" value="{{ old('otp') }}" required autofocus onkeypress="return isNumber(event);">
                                        <div id="error-message" class="text-danger mt-2"></div>
                                        <div id="success-message" class="text-success mt-2"></div>
                                        <!-- @error('otp')
                                             <strong class="text-danger">{{ $message }}</strong>
                                        @enderror -->
                                    </div>
                                </div>

                                <div class="form-group row justify-content-center mt-4">
                                    <div class="col-md-8 text-center">
                                        <button type="submit" class="btn btn-primary px-5">
                                            Submit
                                        </button>

                                         <button type="button" id="resendBtn" class="btn btn-secondary px-4 ml-2">
                                            Resend OTP
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <!-- <div id="error-message" class="text-danger mt-2"></div>
                            <div id="success-message" class="text-success mt-2"></div> -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     <script src="{{asset('assets/js/common-bundle-script.js')}}"></script>
    <script src="{{asset('assets/js/script.js')}}"></script>
    <script src="{{asset('assets/js/jquery.validate.min.js')}}"></script>
    <script src="{{asset('assets/js/moment.min.js')}}"></script> 
    <script type="text/javascript"> 

        $(document).ready(function(){
            var timezone = moment.tz.guess();
            // alert(timezone);
            $('.timezone').val(timezone);
        });

        $(document).keypress(
          function(event){
            if (event.which == '13') {
              event.preventDefault();
            }
        });

        $(document).ready(function() {
        $('#unblockOtpForm').on('submit', function(e) {
    e.preventDefault();

    $('#error-message').text('');
    $('#success-message').text('');

    let form = $(this);
    let url = form.attr('action');
    let data = form.serialize();

    $.ajax({
        url: url,
        type: 'POST',
        data: data,
        success: function(response) {
            $('#success-message').text(response.message || 'Account unblocked successfully!');
            $('#otp').val(''); // clear OTP input
            if (response.redirect_url) {
                setTimeout(function() {
                    window.location.href = response.redirect_url;
                }, 1500);
            }
        },
        error: function(xhr) {
            let response = xhr.responseJSON;
            $('#otp').val(''); // always clear OTP on error

            if (xhr.status === 422) {
                if (response.status === 'expired') {
                    $('#error-message').text(response.message || 'OTP expired.');
                } else if (response.status === 'invalid') {
                    $('#error-message').text(response.message || 'Invalid OTP.');
                } else if (response.message) {
                    $('#error-message').text(response.message);
                } else {
                    $('#error-message').text('Invalid input.');
                }
            } else {
                $('#error-message').text('Something went wrong, please try again.');
            }
        }
    });
});

});

$('#resendBtn').on('click', function() {
    $('#error-message').text('');
    $('#success-message').text('');

    $.ajax({
        url: "{{ route('unblock.resend') }}",
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            userid: '{{ $userid }}'
        },
        success: function(response) {
            if (response.success === 'y') {
                $('#success-message').text(response.msg || 'OTP resent to your email.');
                $('#otp').val(''); // clear OTP input on successful resend
            } else {
                $('#error-message').text(response.msg || 'Failed to resend OTP.');
                $('#otp').val(''); // also clear OTP on failure if needed
            }
        },
        error: function(xhr) {
            if (xhr.responseJSON && xhr.responseJSON.msg) {
                $('#error-message').text(xhr.responseJSON.msg);
            } else {
                $('#error-message').text('Failed to resend OTP. Please try again.');
            }
        }
    });
});


// $('#resendBtn').on('click', function() {
//     $('#error-message').text('');
//     $('#success-message').text('');

//     $.ajax({
//         url: "{{ route('unblock.resend') }}",
//         type: 'POST',
//         data: {
//             _token: '{{ csrf_token() }}',
//             userid: '{{ $userid }}'
//         },
//         success: function(response) {
//             $('#success-message').text(response.msg || 'OTP resent to your email.');
//              $('#otp').val(''); // clear OTP field after resend
//         },
//         error: function(xhr) {
//             if (xhr.responseJSON && xhr.responseJSON.msg) {
//                 $('#error-message').text(xhr.responseJSON.msg);
//             } else {
//                 $('#error-message').text('Failed to resend OTP. Please try again.');
//             }
//         }
//     });
// });


        

        function isNumber(evt) {
            evt = (evt) ? evt : window.event;
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
        }

        


    </script>
</body>
</html>










<!-- <!DOCTYPE html>
<html>
<head>
    <title>Unblock Account</title>
</head>
<body>
    <h2>Enter OTP to Unblock Your Account</h2>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('unblock.verify') }}">
        @csrf
        <input type="hidden" name="userid" value="{{ $userid }}">
        <label>OTP:</label>
        <input type="text" name="otp" required>
        <button type="submit">Submit</button>
    </form>
</body>
</html> -->



 