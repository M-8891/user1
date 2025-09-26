@extends('layouts.admin')
@section('content')
    <div class="content-wrapper">
        <div class="page-header">
            <h3 class="page-title"> Update Consumer profile </h3>
        </div>
        <div class="row">
            <div class="col-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Consumer Profile</h4>


                        <form class="forms-sample" action="{{ route('consumers-update', ['id' => $consumer->id]) }}"
                            method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" class="form-control" name="name" placeholder="Name"
                                            value="{{ $consumer->name }}" id="name1" onchange="Validname()">
                                        <span id="nameError" style="color:red; font-size:10px;"></span>
                                        @if ($errors->has('name'))
                                            <div class="error">{{ $errors->first('name') }}</div>
                                        @endif
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="Birthdate" class="form-label lable1">Date of Birth</label>
                                        <input type="Date" class="form-control date1" name="dob" id="Birthdate"
                                            value="{{ $consumer->dob }}">
                                    </div>
                                </div>



                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="exampleSelectGender">Gender</label>
                                        <select class="form-select" name="gender" id="exampleSelectGender">
                                            <option value="Male" {{ $consumer->gender == 'Male' ? 'selected' : '' }}>
                                                Male
                                            </option>
                                            <option value="Female" {{ $consumer->gender == 'Female' ? 'selected' : '' }}>
                                                Female</option>
                                        </select>
                                        @if ($errors->has('gender'))
                                            <div class="error">{{ $errors->first('gender') }}</div>
                                        @endif

                                    </div>
                                </div>





                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Email address</label>
                                        <input type="email" class="form-control" name="email"
                                            value="{{ $consumer->email }}" id="email_id" placeholder="Email"
                                            onchange="Validemail()">
                                        <span id="emailError" style="color:red; font-size:10px;"></span>
                                        @if ($errors->has('email'))
                                            <div class="error">{{ $errors->first('email') }}</div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" class="form-control" name="password"
                                            value="{{ $consumer->password }}" id="password" placeholder="Password">
                                        <span id=" passError" style="color:red; font-size:10px;"></span>
                                        @if ($errors->has('password'))
                                            <div class="error">{{ $errors->first('password') }}</div>
                                        @endif
                                    </div>
                                </div>




                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Country</label>
                                        <input type="text" class="form-control" name="country"
                                            value="{{ $consumer->country_id }}" id="country" placeholder="Country"
                                            onchange="Validcountry()">
                                        <span id="countryError" style="color:red; font-size:10px;"></span>
                                        @if ($errors->has('country'))
                                            <div class="error">{{ $errors->first('country') }}</div>
                                        @endif
                                    </div>
                                </div>



                                <div class="col-md-6">
                                    <div class="form-group">

                                        <label>State</label>
                                         <select class="form-select  state_data" name="state" id="getcitiesname">
                                            <option value="">--Select State--</option>

                                            @foreach ($states as $state)
                                                <option value="{{ $state->id }}"
                                                    {{ old('state', $consumer->state ?? '') == $state->id ? 'selected' : '' }}>
                                                    {{ $state->state_name }}
                                                </option>
                                            @endforeach
                                        </select>


                                        @if ($errors->has('state'))
                                            <div class="error">{{ $errors->first('state') }}</div>
                                        @endif
                                    </div>
                                </div>







                               <div class="col-md-6">
                                    <div class="form-group">
                                        <label>City</label>




                                        <select class="form-select" name="city" id="city">
                                              {{-- <option value="">--Select City--</option> --}}
                                         @foreach ($cities as $city)
                                           <option value="{{ $city->id }}"
                                                    {{ old('city', $consumer->city ?? '') == $city->id ? 'selected' : '' }}>
                                                    {{ $city->city_name }}
                                                </option>
                                        @endforeach
                                     </select>
                                        @if ($errors->has('city'))
                                            <div class="error">{{ $errors->first('city') }}</div>
                                        @endif
                                    </div>
                                </div>



                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>File upload</label>
                                        <input type="file" name="image" class="file-upload-default">
                                        <div class="input-group col-xs-12">
                                            <input type="text" name="image" class="form-control file-upload-info"
                                                disabled placeholder="Upload Image">
                                            <span class="input-group-append">
                                                <button class="file-upload-browse btn btn-gradient-primary py-3"
                                                    type="button">Upload</button>
                                            </span>
                                        </div>
                                        @if ($errors->has('image'))
                                            <div class="error">{{ $errors->first('image') }}</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <input type="file" name="images[]" id="file" multiple
                                        onchange="CheckImage()">
                                </div>
                                <div class="col-md-6">

                                    <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                                    <button type="reset" class="btn btn-gradient-primary me-2">Cancle</button>
                                </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection('content')

<style>
    .error {
        color: red;
    }
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script>
    function Validname() {
        var newname = /^[a-zA-Z][a-zA-Z ]*$/;
        var nameField = document.getElementById('name1');
        var nameError = document.getElementById("nameError");

        if (!newname.test(nameField.value)) {
            nameError.textContent = "Invalid name";
            nameField.value = "";
            nameField.focus();
        } else {
            nameError.textContent = "";
        }
    }

    function Validemail() {
        var regemail = /^[a-zA-Z0-9+_.-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        var emailField = document.getElementById("email_id");
        var emailError = document.getElementById("emailError");

        if (!regemail.test(emailField.value)) {
            emailError.textContent = "Invalid email address";
            emailField.value = "";
            emailField.focus();
        } else {
            emailError.textContent = "";
        }
    }

    function Validemobileno() {
        const regpattern = /^[7-9][0-9]{9}$/;
        var mobileField = document.getElementById("mobile_no");
        var mobileError = document.getElementById("mobileError");

        if (!regpattern.test(mobileField.value)) {
            mobileError.textContent = "Invalid contact no";
            mobileField.value = "";
            mobileField.focus();
        } else {
            mobileError.textContent = "";
        }
    }

    function CheckImage() {

        var fileInput = document.getElementById('file');
        var filePath = fileInput.value;
        var allowedExtensions = /(\.jpg|\.jpeg|\.png|\.gif)$/i;
        var imageError = document.getElementById("imageError");

        if (!allowedExtensions.exec(filePath)) {
            imageError.textContent = "Invalid image file type";
            fileInput.value = '';
            return false;
        }
    }

    function Validpassword() {
        let passwordRegex = /^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z])(?=.*\W)(?!.* ).{8,16}$/;
        let passwrd2 = document.getElementById('password');
        let passError = document.getElementById('passwordError');
        if (!passwordRegex.test(passwrd2)) {

            passError.textContent = "Invalid password";
            passwrd2.value = "";
            passwrd2.focus();
        } else {
            passError.textContent = ""
        }
    }


    $(document).ready(function() {
          $('#getcitiesname').change(function() {
              var stateId = $(this).val();
              $.ajax({
                  url: '{{ route('get-cities', ':id') }}'.replace(':id', stateId),
                  type: 'GET',
                  success: function(data) {
                      var citySelect = $('#city');
                      citySelect.empty();
                      $.each(data, function(key, value) {
                          citySelect.append('<option value="' + value.id + '">' +
                              value.city_name + '</option>');
                      });
                  }
              });
          });
        });
 </script>
