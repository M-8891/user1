  @extends('layouts.admin')
  @section('content')
      <div class="content-wrapper">
          <div class="page-header">
              <h3 class="page-title"> Create Consumer id</h3>
          </div>
          <div class="row">
              <div class="col-12 grid-margin stretch-card">
                  <div class="card">
                      <div class="card-body">
                          <h4 class="card-title">Consumer Profile</h4>
                          <form class="forms-sample" action="{{ route('create-consumers-post') }}" method="post"
                              enctype="multipart/form-data">
                                 @csrf
                              <div class="row">
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>Name</label>
                                          <input type="text" class="form-control" name="name" placeholder="Name"
                                              value="{{ old('name') }}" id="name1" onchange="Validname()">
                                          <span id="nameError" style="color:red; font-size:10px;"></span>
                                          @if ($errors->has('name'))
                                              <div class="error">{{ $errors->first('name') }}</div>
                                          @endif
                                      </div>
                                  </div>

                                   <div class="col-md-6">
                                      <div class="form-group">
                                          <label for="Birthdate" class="form-label lable1">Date of Birth</label>
                                          <input type="Date" class="form-control date1" name="dob" id="Birthdate">
                                      </div>
                                  </div>
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label for="exampleSelectGender">Gender</label>
                                          <select class="form-select" name="gender" id="exampleSelectGender">
                                              <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male
                                              </option>
                                              <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>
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
                                              value="{{ old('email') }}" id="email_id" placeholder="Email"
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
                                              value="{{ old('password') }}" id="password" placeholder="Password"
                                              onkeyup="Validpassword()">
                                          <span id="passwordError" style="color:red; font-size:10px;"></span>
                                          @if ($errors->has('password'))
                                              <div class="error">{{ $errors->first('password') }}</div>
                                          @endif
                                      </div>
                                  </div>


                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>Country</label>
                                          <input type="text" class="form-control" name="country"
                                              value="{{ old('country') }}" id="country" placeholder="Country"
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
                                              {{-- <option value="">--Select State--</option> --}}
                                              @foreach ($states as $state)
                                                  <option value="{{ $state->id }}"
                                                      {{ old('state') == $state->id ? 'selected' : '' }}>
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
                                                      {{ old('city') == $city->id ? 'selected' : '' }}>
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
                                          <input type="file" name="image" class="file-upload-default"
                                              id="file" onchange="CheckImage()">
                                          <div class="input-group col-xs-12">
                                              <input type="text" name="image" class="form-control file-upload-info"
                                                  disabled placeholder="Upload Image" id="file"
                                                  onchange="CheckImage()">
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


      function Validpassword() {
          let passwordRegex = /^[a-zA-Z][a-zA-Z ]*$/;
          let passwrd2 = document.getElementById('password');
          let passError = document.getElementById('passwordError');
          if (!passwordRegex.test(passwrd2.value)) {

              passError.textContent = "Invalid password";
              passwrd2.value = "";
              passwrd2.focus();
          } else {
              passError.textContent = "";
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




      //ajax based function for show states based cities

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
          // Get states based on country
        //   $('#getcountryname').change(function() {
        //       var countryId = $(this).val();
        //       $.ajax({
        //           url: '{{ route('get-states', ':id') }}'.replace(':id', countryId),
        //           type: 'GET',
        //           success: function(data) {
        //               var stateSelect = $('.state_data');
        //               stateSelect.empty();
        //               $.each(data, function(key, value) {

        //                   stateSelect.append('<option value="' + value.id + '">' +
        //                       value.state_name + '</option>');
        //               });
        //           }
        //       });
        //   });
      });
  </script>







