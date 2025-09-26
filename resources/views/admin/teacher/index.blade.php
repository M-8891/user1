 @extends('layouts.admin')
 @section('content')
     <!-- partial -->
     <div class="content-wrapper">

         <div class="row mb-4">
             <div class="col-lg-12 grid-margin stretch-card">
                 <div class="card">
                     <div class="card-body">
                         <h4 class="card-title">Searchssss Teachers</h4>
                         <form id="searchdata" method="GET" class="row g-3">
                             @csrf
                             <!-- Name -->
                             <div class="col-md-3">
                                 <label for="name" class="form-label">Name</label>
                                 <input type="text" class="form-control" id="name1" name="name"
                                     value="{{ request('name') }}" placeholder="Enter teacher name">
                             </div>

                             <!-- Status -->
                             <div class="col-md-3">
                                 <label for="status" class="form-label">Status</label>
                                 <select class="form-select" id="status1" name="status">
                                     <option value="">-- Select Status --</option>
                                     <option value="Y" {{ request('status') == 'Y' ? 'selected' : '' }}>Active
                                     </option>
                                     <option value="N" {{ request('status') == 'N' ? 'selected' : '' }}>
                                         Inactive</option>
                                 </select>
                             </div>


                             <div class="col-md-3">
                                 <label for="from_date" class="form-label">From Date</label>
                                 <input type="text" class="form-control" id="fromdate" name="from_date"
                                     value="{{ request('from_date') }}" placeholder="Select from date">

                             </div>

                             <div class="col-md-3">
                                 <label for="to_date" class="form-label">To Date</label>
                                 <input class="form-control" type="text" id="todate" name="to_date"
                                     value="{{ request('to_date') }}" placeholder="Select to date">
                             </div>

                             <!-- Buttons -->
                             <div class="col-md-4 d-flex align-items-end">
                                 <button type="submit" class="btn btn-gradient-primary me-2">Search</button>
                                 <a href="{{ route('teachers-view') }}" class="btn btn-light">Reset</a>
                             </div>
                         </form>
                     </div>
                 </div>
             </div>
         </div>
         <!-- End Search Section -->

         <div class="row">
             <div class="col-lg-12 grid-margin stretch-card">
                 <div class="card">
                     <div class="card-body">
                         <h4 class="card-title">Teachers</h4>
                         <a href="{{ route('create-teachers') }}" class="btn btn-gradient-primary me-2">Create</a> &nbsp;

                         <a href="{{ route('teacher-pdf', ['name' => request('name')]) }}" class="fa fa-file-pdf-o"
                             style="font-size: 24px; color: red;"></a>


                         <a href="{{ route('teacher-excel') }}" class="fa fa-file-excel-o"
                             style="font-size: 24px; color: green;"></a>


                         <div style="overflow-x:auto;">
                             <table class="table" id="myTable">
                                 <thead>
                                     <tr>
                                         <th>Name</th>
                                         <th>Email</th>
                                         <th>Mobile</th>
                                         <th>Gender</th>
                                         <th>Dob</th>
                                         <th>Country</th>
                                         <th>State</th>
                                         <th>City</th>
                                         <th>Pin</th>
                                         <th>URL</th>
                                         <th>Img</th>
                                         <th>Hob</th>
                                         <th>Action</th>
                                     </tr>
                                 </thead>
                                 <tbody>


                                     {{-- asasdsdasdasdasdgit --}}
                                     @foreach ($teachers as $teach)
                                         <tr>
                                             <td>{{ $teach->name }}</td>
                                             <td>{{ $teach->email }}</td>
                                             <td>{{ $teach->mobile }}</td>
                                             <td>{{ $teach->gender }}</td>
                                             <td>{{ $teach->dob }}</td>
                                             <td>{{ $teach->country }}</td>
                                             <td>{{ $teach->states->state_name ?? '' }}</td>
                                             <td>{{ $teach->cities->city_name ?? '' }}</td>
                                             <td>{{ $teach->pin }}</td>
                                             <td>{{ $teach->url }}</td>
                                             <td>
                                                <img src="{{ url('teachers_images/' . $teach->image) }}" alt="teacher">
                                             </td>
                                             <td>{{ $teach->hobbies }}</td>
                                             <td>
                                                 <a href="{{ route('teachergallary-view', ['id' => $teach->id]) }}">
                                                     <i class="fa fa-eye"></i>
                                                 </a>
                                                 <a href="{{ route('teacher-edit', ['id' => $teach->id]) }}">
                                                     <i class="fa fa-edit"></i>
                                                 </a>
                                                 <a href="{{ route('delete-teachers', ['id' => $teach->id]) }}"
                                                     onclick="return confirm('Are you sure')">
                                                     <i class="fa fa-trash-o"></i>
                                                 </a>
                                             </td>
                                         </tr>
                                     @endforeach
                                 </tbody>

                             </table>


<div class="d-flex justify-content-end mt-3">
    {{-- Use Bootstrap 5 styled pagination --}}
    {{ $teachers->links('pagination::bootstrap-5') }}
</div>

                         </div>

                     </div>


                 </div>
             </div>
         </div>
     </div>

     <!-- content-wrapper ends -->
 @endsection('content')


 <script src="https://code.jquery.com/jquery-3.6.0.min.js"
     integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

 <script>
     //ajex based search
     $(document).ready(function() {
         $('#searchdata').on('submit', function() {
             var name = $('#name1').val();
             var status = $('#status1').val();
             var from_date = $('#fromdate').val();
             var to_date = $('#todate').val();
             $.ajax({
                 url: "{{ route('teachers-search') }}",
                 type: 'GET',
                 data: {
                     name: name,
                     status: status,
                     from_date: from_date,
                     to_date: to_date,
                 },
                 success: function(data) {
                     $('#myTable').html(data);
                 }
             });
             return false; //stop the actual form post !important!
         });
     });


     //date picker
 </script>

 <script>
     $(function() {
         $("#fromdate").datepicker({
             dateFormat: 'yy-mm-dd'
         });

         $("#todate").datepicker({
             dateFormat: 'yy-mm-dd'
         });
     });
 </script>
