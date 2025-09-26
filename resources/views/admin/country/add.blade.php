  @extends('layouts.admin')
  @section('content')
      <div class="content-wrapper">
          <div class="page-header">
              <h3 class="page-title"> country</h3>
          </div>
          <div class="row">
              <div class="col-12 grid-margin stretch-card">
                  <div class="card">
                      <div class="card-body">
                          <h4 class="card-title">Country Profile</h4>
                          <form class="forms-sample" action="{{ route('create-countries') }}" method="post"
                              enctype="multipart/form-data">
                              @csrf
                              <div class="row">
                                  <div class="col-md-6">
                                      <div class="form-group">
                                          <label>Country</label>
                                          <input type="text" class="form-control" name="country"
                                              value="{{ old('country_name') }}" id="country_name" placeholder="Country Name">
                                          @if ($errors->has('country_name'))
                                              <div class="error">{{ $errors->first('country_name') }}</div>
                                          @endif
                                      </div>
                                  </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Country Code</label>
                                            <input type="text" class="form-control" name="country_code"
                                                value="{{ old('country_code') }}" id="country_code" placeholder="Country Code">
                                            @if ($errors->has('country_code'))
                                                <div class="error">{{ $errors->first('country_code') }}</div>
                                            @endif
                                        </div>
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
@endsection
