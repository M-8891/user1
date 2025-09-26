 @extends('layouts.admin')
 @section('content')
     <!-- partial -->
     <div class="content-wrapper">
         <div class="row">
             <div class="col-lg-12 grid-margin stretch-card">
                 <div class="card">
                     <div class="card-body">
                         <h4 class="card-title">Country</h4>
                         <a href="{{ route('create-countries') }}" class="btn btn-gradient-primary me-2">Create</a>
                         <table class=" table">
                             <thead>
                                 <tr>
                                     <th>Country_name</th>
                                    <th>Country_code</th>
                                     <th>Action</th>
                                 </tr>

                                 </thead>
                                 <tbody>
                                     @foreach( $country as $country)
                                         <tr>

                                             <td>{{ $country->country_name }}</td>
                                             <td>{{ $country->country_code }}</td>
                                             <td>
                                                 {{-- <a href="{{ route('teacher-edit', ['id' => $teach->id]) }}">
                                                    <i
                                                         class="fa fa-edit"></i>
                                                         </a> --}}
                                                 {{-- <a href="{{ route('delete-teachers', ['id' => $teach->id]) }}"
                                                     onclick="return confirm('Are you sure')">
                                                     <i class="fa fa-trash-o"></i>
                                                        </a> --}}
                                             </td>
                                         </tr>
                                     @endforeach
                                 </tbody>
                         </table>

                     </div>
                 </div>
             </div>
         </div>
     </div>
     <!-- content-wrapper ends -->
 @endsection('content')
