<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Periop Ortho - Update Password</title> 
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/styles/css/themes/lite-purple.min.css') }}">

</head>

<body>
    <div class="auth-layout-wrap" style="background:#55b6d2;">
        <div class="auth-content">
            <div class="card o-hidden">
                <div class="row">
                    <div class="col-md-12">
                        <div class="mt-4">
                            <div class="auth-logo text-center mb-4">
                                <img src="{{ asset('assets/images/logo.png') }}" alt="">
                            </div>
                            <div class="text-center text-18">{{ __('Reset Password') }}</div> 

                            <p class="alert alert-success" id="success" style="display:none;">
                                <span id="success-msg"></span>
                            </p>   
                            <p class="alert alert-danger" id="danger" style="display:none;">
                                <span id="danger-msg"></span>
                            </p>   

                            <div class="card-body">
                                <form id="password-update" name="password_update" method="POST" action="{{ route('password.change') }}">
                                    @csrf
                                    <input type="hidden" name="token" value="{{ $token }}">
                                    <input type="hidden" name="email" value="{{ request()->get('email') }}">

                                    <div class="form-group row">
                                        <label for="email" class="col-md-4 col-form-label text-md-right">{{ __('Email') }}</label>
                                        <div class="col-md-6">
                                            <input id="email" type="email" class="form-control" name="email"
                                                   value="{{ $email }}" readonly>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('New Password') }}</label>
                                        <div class="col-md-6" style="position:relative;">
                                            <input id="password" type="password" class="form-control" name="password" required autocomplete="new-password" style="padding-right: 45px;">
                                            <button type="button" class="togglePassword btn btn-light" data-target="#password"
                                            style="
                                                    position: absolute;
                                                    top: 0px;           /* FIXED top instead of 50% */
                                                    right: 9px;
                                                    border: none;
                                                    padding: 0;
                                                    cursor: pointer;
                                                    width: 40px;
                                                    height: 34px;
                                                ">
                                                <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('Confirm New Password') }}</label>
                                        <div class="col-md-6" style="position: relative;">
                                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required style="padding-right: 45px;">
                                            <button type="button" class="togglePassword btn btn-light" data-target="#password-confirm"
                                            style="
                                                    position: absolute;
                                                    top: 0px;           /* FIXED top instead of 50% */
                                                    right: 9px;
                                                    border: none;
                                                    padding: 0;
                                                    cursor: pointer;
                                                    width: 40px;
                                                    height: 34px;
                                                ">
                                                <i class="text-20 i-Eye" style="color: #2196F3;"></i>
                                            </button>
                                            
                                        </div>
                                    </div>

                                    <div class="form-group row mb-0">
                                        <div class="col-md-6 offset-md-4">
                                            <button type="submit" class="btn btn-primary" id="update-password">
                                                {{ __('Reset Password') }}
                                            </button>

                                             <!-- Cancel Button -->
                                            <a href="{{ url('login') }}" class="btn btn-outline-secondary" style="margin-left: 10px;">
                                                {{ __('Cancel') }}
                                            </a>

                                        </div>
                                    </div>       
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script src="{{ asset('assets/js/common-bundle-script.js') }}"></script>
        <script src="{{ asset('assets/js/script.js') }}"></script>
        <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>

        <script type="text/javascript">
            $(function () {
                $("form[name='password_update']").validate({
                    rules: {
                        email: {
                            required: true,
                            email: true
                        },
                        password: {
                            required: true,
                            minlength: 8,
                            pwcheck: true
                        },
                        password_confirmation: {
                            required: true,
                            equalTo: "#password"
                        }
                    },
                    messages: {
                        email: {
                            required: "Please enter your email address",
                            email: "Please enter a valid email address, e.g., name@domain.com"
                        },
                        password: {
                            required: "Please enter your new password",
                            minlength: "Password must be at least 8 characters",
                            pwcheck: "Password must contain uppercase, lowercase, and a symbol"
                        },
                        password_confirmation: {
                            required: "Please confirm your password",
                            equalTo: "Password confirmation does not match"
                        }
                    }
                });

                // Custom password complexity check
                $.validator.addMethod("pwcheck", function(value) {
                    return /[A-Z]/.test(value) &&
                           /[a-z]/.test(value) &&
                           /[\W]/.test(value);
                });

                $(document).on('click', '.togglePassword', function () {
    let target = $($(this).data('target'));
    let inputType = target.attr('type') === 'password' ? 'text' : 'password';
    target.attr('type', inputType);

    // Toggle the icon (Eye ↔ Close)
    $(this).find('i').toggleClass('i-Eye i-Close');
});

                // AJAX submit
              //  $("#update-password").click(function(event){
              $("#password-update").on("submit", function (event) {
                    event.preventDefault();
                    if($("form[name='password_update']").valid()){
                        var base_url = "{{ url('') }}/";
                        $.ajax({
                            type: "POST",
                            url: "{{ route('password.change') }}",
                            //url: "{{ url('/updated-password') }}",
                            dataType:"json",
                            data: $('#password-update').serialize(),
                            success: function(response) {
                                var success = response.success;
                                var url = response.url;
                                var error = response.error;

                                if(success === 'y'){
                                    // $("#success").show().delay(5000).hide();
                                    $("#success-msg").html(error);
                                    $("#success").fadeIn();
                                    setTimeout(function(){
                                        window.location.href = base_url + url;
                                    }, 2000);
                                } else { 
                                   // $("#danger").show().delay(4000).hide();
                                    $("#danger-msg").html(error);
                                    $("#danger").fadeIn().delay(4000).fadeOut();
                                }
                            }
                        });
                    }
                });
            });
        </script>
    </div>
</body>
</html>
 