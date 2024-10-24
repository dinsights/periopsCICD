<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Periop Ortho</title> 
    <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,400i,600,700,800,900" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('assets/styles/css/themes/lite-purple.min.css')}}">
</head>
<body>
    <div class="auth-layout-wrap" style="background:#55b6d2;">
        <div class="auth-content" id="hd_login">
            <div class="card o-hidden">
                <div class="row">
                    <div class="col-md-12"> 
                        <div class="mt-4">
                            <div class="auth-logo text-center mb-4">
                                <img src="{{asset('assets/images/logo.png')}}" alt="">
                            </div>
                            <div class="text-center text-18">{{ __('Reset Password') }}</div> 
                            <form name="forget_pass" id="forget_pass" method="POST">
                            <div class="card-body">
                                <p class="alert alert-success" id="success" style= "display:none"; >
                                    <span id="success"></span>                                 </p>   
                                <p class="alert alert-danger" id="danger" style= "display:none"; >
                                    <span id= "danger"></span>.
                                </p> 
                                    @csrf
                                    <div class="form-group row">
                                        <label for="email" class="col-md-4 col-form-label text-md-right" style="font-size: 15px">{{ __('E-Mail Address') }}</label>
                                        <div class="col-md-6" id="resetpwd_input">
                                            <span id="otp_via"></span>
                                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                                            @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span> 
                                            @enderror
                                        </div>
                                        <span id="otp_via"></span>
                                    </div>
                                    </div>
                                    <div class="card-footer"> 
                                        <div class="mc-footer">
                                            <div class="row">
                                                <div class="col-lg-12 text-center">
                                                    <a class=" btn btn-primary" id="back" href="{{ route('login') }}">Back</a>
                                                    <button type="btn" class="btn btn-primary" id="password_forget">
                                                     {{ __('Send Password Reset Link') }}
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>        
                                </form>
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
        

        function isNumber(evt) {
            evt = (evt) ? evt : window.event;
            var charCode = (evt.which) ? evt.which : evt.keyCode;
            if (charCode > 31 && (charCode < 48 || charCode > 57)) {
                return false;
            }
            return true;
        }

        $("#password_forget").click(function(event){
            event.preventDefault();
            // $('#code').val('');
            $("#password_forget").prop('disabled',true); 
            if($("form[name='forget_pass']").valid()){
            var base_url = "<?php echo url('').'/'; ?>";
                $.ajax({
                    type: "POST",
                    url: "password_mail",//"resetpassword_otp",
                    dataType:"json",
                    data: $('#forget_pass').serialize(),
                    success: function(response) {
                        success = response.data[0].success;
                        url = response.data[0].url;
                        error = response.data[0].error; 
                        if(success=='y'){
                            $("#success").show(0).delay(5000).hide(0);
                            $("#success").html(error);
                            $("#forget_pass")[0].reset();
                            $("#password_forget").prop('disabled',false); 
                            if(url==""){ 
                            var mob=response.data[0].mob;
                            var otp_verify=response.data[0].userid_otp;
                            var timezone=response.data[0].timezone;
                            var role=response.data[0].role;
                            var mob=response.data[0].mob;
                            var myArray = mob.split("/");
                            var s1= myArray[1].substr(0, myArray[1].indexOf('@'));
                            if(myArray[1]!=''){
                                var email_res = s1.substring(0, 2)+"****"+String(myArray[1]).slice(10);
                            }else{ 
                                email_res='';
                            }

                            var res_send = email_res;
                            // window.location.href=base_url+''+url;
                            $('#otp_via').html(res_send);    
                            $("#password_forget").prop('disabled',false);       
                           }else{
                                $("#password_forget").prop('disabled',false);
                                window.location.href=base_url+'password_requestform';
                           }
                        } else{
                            $("#password_forget").prop('disabled',false); 
                            $("#danger").show(0).delay(4000).hide(0);
                            $("#danger").html(error);
                        }
                    }
                });
            }
        });
    </script>
</body>
</html>
