
  @extends('layouts.admin')
  @section('content')
      <div class="content-wrapper">
          <div class="page-header">
              <h3 class="page-title"> Update Teacher profile </h3>
          </div>
          <div class="row">
              <div class="col-12 grid-margin stretch-card">
                  <div class="card">
                      <div class="card-body">
                          <h4 class="card-title">Teacher Profile</h4>


                           <form class="forms-sample" action="{{ route('teacher-update', ['id' => $teacher->id]) }}" method="post"
                              enctype="multipart/form-data">
                              @csrf
                              <div class="row">
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>Name</label>
                                          <input type="text" class="form-control" name="name" placeholder="Name"
                                              value="{{ $teacher->name }}" id="name1" onchange="Validname()">
                                          <span id="nameError" style="color:red; font-size:10px;"></span>
                                          @if ($errors->has('name'))
                                              <div class="error">{{ $errors->first('name') }}</div>
                                          @endif
                                      </div>
                                  </div>
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>Email address</label>
                                          <input type="email" class="form-control" name="email"
                                              value="{{ $teacher->email }}" id="email_id" placeholder="Email"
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
                                              value="{{ $teacher->password }}" id="password" placeholder="Password">
                                          <span id=" passError" style="color:red; font-size:10px;"></span>
                                          @if ($errors->has('password'))
                                              <div class="error">{{ $errors->first('password') }}</div>
                                          @endif
                                      </div>
                                  </div>
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>Mobile</label>
                                          <input type="text" class="form-control" name="mobile"
                                              value="{{ $teacher->mobile }}" id="mobile_no" placeholder="Mobile"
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
                                              <option value="Male" {{ $teacher->gender == 'Male' ? 'selected' : '' }}>
                                                  Male
                                              </option>
                                              <option value="Female" {{ $teacher->gender == 'Female' ? 'selected' : '' }}>
                                                  Female</option>
                                          </select>
                                          @if ($errors->has('gender'))
                                              <div class="error">{{ $errors->first('gender') }}</div>
                                          @endif

                                      </div>
                                  </div>
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label for="Birthdate" class="form-label lable1">Date of Birth</label>
                                          <input type="Date" class="form-control date1" name="dob"
                                              id="Birthdate" value="{{ $teacher->dob }}">
                                      </div>
                                  </div>
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>Country</label>
                                          <input type="text" class="form-control" name="country"
                                              value="{{ $teacher->country }}" placeholder="Country">
                                          @if ($errors->has('country'))
                                              <div class="error">{{ $errors->first('country') }}</div>
                                          @endif
                                      </div>
                                  </div>

                                  <div class="col-md-6">
                                      <div class="form-group">

                                          <label>State</label>
                                          <input type="text" class="form-control" name="state"
                                              value="{{ $teacher->state }}" placeholder="State">
                                          @if ($errors->has('state'))
                                              <div class="error">{{ $errors->first('state') }}</div>
                                          @endif
                                      </div>
                                  </div>
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>City</label>
                                          <input type="text" class="form-control" name="city"
                                              value="{{ $teacher->city }}" placeholder="City">
                                          @if ($errors->has('city'))
                                              <div class="error">{{ $errors->first('city') }}</div>
                                          @endif
                                      </div>
                                  </div>

                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>Pincode</label>
                                          <input type="text" class="form-control" name="pincode"
                                              value="{{ $teacher->pincode }}" placeholder="Pincode">
                                          @if ($errors->has('pincode'))
                                              <div class="error">{{ $errors->first('pincode') }}</div>
                                          @endif
                                      </div>
                                  </div>
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>Website URL</label>
                                          <input type="text" class="form-control" name="url"
                                              value="{{ $teacher->url }}" placeholder="https//example.com">
                                          @if ($errors->has('url'))
                                              <div class="error">{{ $errors->first('url') }}</div>
                                          @endif
                                      </div>
                                  </div>

                                  <div class="col-md-6">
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
                                      <div class="form-group">
                                          <label>Hobbies</label><br>
                                          <input type="checkbox" name="hobbies[]" id="play" value="Play"
                                              {{ in_array('Play', explode(',', $teacher->hobbies)) ? 'checked' : '' }}>
                                          <label for="play">Play</label><br>

                                          <input type="checkbox" name="hobbies[]" id="read" value="Read"
                                              {{ in_array('Read', explode(',', $teacher->hobbies)) ? 'checked' : '' }}>
                                          <label for="read">Read</label><br>

                                          <input type="checkbox" name="hobbies[]" id="travel" value="Travel"
                                              {{ in_array('Travel', explode(',', $teacher->hobbies)) ? 'checked' : '' }}>
                                          <label for="travel">Travel</label><br>

                                          <input type="checkbox" name="hobbies[]" id="cook" value="Cook"
                                              {{ in_array('Cook', explode(',', $teacher->hobbies)) ? 'checked' : '' }}>
                                          <label for="cook">Cook</label><br>
                                          @if ($errors->has('hobbies'))
                                              <div class="error">{{ $errors->first('hobbies') }}</div>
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
  </script>
