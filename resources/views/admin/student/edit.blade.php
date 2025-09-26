  @extends('layouts.admin')
  @section('content')
  <div class="content-wrapper">
      <div class="page-header">
          <h3 class="page-title"> Update Student </h3>
      </div>
      <div class="row">
          <div class="col-12 grid-margin stretch-card">
              <div class="card">
                  <div class="card-body">
                      <h4 class="card-title">Update Student</h4>
                      <form class="forms-sample" action="{{ route('update-student-post', ['id' => $student->id]) }}" method="post" enctype="multipart/form-data">
                          @csrf
                          <div class="form-group">
                              <label>Name</label>
                              <input type="text" class="form-control" name="name" placeholder="Name" value="{{$student->name}}">
                              @if($errors->has('name'))
                              <div class="error">{{ $errors->first('name') }}</div>
                              @endif
                          </div>
                          <div class="form-group">
                              <label>Email address</label>
                              <input type="email" class="form-control" name="email" placeholder="Email" value="{{$student->email}}">
                              @if($errors->has('email'))
                              <div class="error">{{ $errors->first('email') }}</div>
                              @endif
                          </div>
                          <div class="form-group">
                              <label>Mobile</label>
                              <input type="text" class="form-control" name="mobile" value="{{$student->mobile}}" placeholder="Mobile">
                              @if($errors->has('mobile'))
                              <div class="error">{{ $errors->first('mobile') }}</div>
                              @endif
                          </div>
                          <div class="form-group">
                              <label>Gender</label>
                              <select class="form-select" name="gender">
                                  <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                  <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                  @if($errors->has('gender'))
                                  <div class="error">{{ $errors->first('gender') }}</div>
                                  @endif
                              </select>
                          </div>
                          <div class="form-group">
                              <label>File upload</label>
                              <input type="file" name="image" class="file-upload-default">
                              <div class="input-group col-xs-12">
                                  <input type="text" name="image" class="form-control file-upload-info" disabled placeholder="Upload Image">
                                  <span class="input-group-append">
                                      <button class="file-upload-browse btn btn-gradient-primary py-3" type="button">Upload</button>
                                  </span>
                              </div>
                              @if($errors->has('image'))
                              <div class="error">{{ $errors->first('image') }}</div>
                              @endif
                          </div>
                          <div class="form-group">
                              <label>Hobbies</label><br>
                              <input type="checkbox" name="hobbies[]" id="play" value="Play" {{ in_array('Play', explode(',',$student->hobbies)) ? 'checked' : '' }}>
                              <label for="play">Play</label><br>

                              <input type="checkbox" name="hobbies[]" id="read" value="Read" {{ in_array('Read', explode(',',$student->hobbies)) ? 'checked' : '' }}>
                              <label for="read">Read</label><br>

                              <input type="checkbox" name="hobbies[]" id="travel" value="Travel" {{ in_array('Travel', explode(',',$student->hobbies)) ? 'checked' : '' }}>
                              <label for="travel">Travel</label><br>

                              <input type="checkbox" name="hobbies[]" id="cook" value="Cook" {{ in_array('Cook', explode(',',$student->hobbies)) ? 'checked' : '' }}>
                              <label for="cook">Cook</label><br>
                              @if($errors->has('hobbies'))
                              <div class="error">{{ $errors->first('hobbies') }}</div>
                              @endif
                          </div>
                          <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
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