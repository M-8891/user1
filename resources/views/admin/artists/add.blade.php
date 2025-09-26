  @extends('layouts.admin')
  @section('content')
      <div class="content-wrapper">
          <div class="page-header">
              <h3 class="page-title"> Create Artist id</h3>
          </div>
          <div class="row">
              <div class="col-12 grid-margin stretch-card">
                  <div class="card">
                      <div class="card-body">
                          <h4 class="card-title">Artist Profile</h4>
                          <form class="forms-sample" action="{{ route('create-artist-post') }}" method="post"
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
                                          <label>Mobile</label>
                                          <input type="text" class="form-control" name="mobile"
                                              value="{{ old('mobile') }}" id="mobile_no" placeholder="Mobile"
                                              onchange="Validemobileno()">
                                          <span id="mobileError" style="color:red; font-size:10px;"></span>
                                          @if ($errors->has('mobile'))
                                              <div class="error">{{ $errors->first('mobile') }}</div>
                                          @endif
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

                                  <div class="col-md-6">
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







