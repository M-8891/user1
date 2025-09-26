 @extends('layouts.admin')
 @section('content')
     <!-- partial -->
     <div class="content-wrapper">
         <!-- Search Section -->
         <div class="row mb-4">
             <div class="col-lg-12 grid-margin stretch-card">
                 <div class="card">
                     <div class="card-body">
                         <h4 class="card-title">Search Artist</h4>
                         <form id="searchdata" method="GET" class="row g-3">
                             @csrf
                             <!-- Name -->
                             <div class="col-md-3">
                                 <label for="name" class="form-label">Name</label>
                                 <input type="text" class="form-control" id="name" name="name"
                                     value="{{ request('name') }}" placeholder="Enter artist name">
                             </div>



                             <!-- Status -->
                             <div class="col-md-3">
                                 <label for="gender" class="form-label">Gender</label>
                                 <select class="form-select" id="gender" name="gender">
                                     <option value="">-- Select Gender --</option>
                                     <option value="Male" {{ request('gender') == 'Male' ? 'selected' : '' }}>Male
                                     </option>
                                     <option value="Female" {{ request('gender') == 'Female' ? 'selected' : '' }}>
                                         Females</option>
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
                                 <a href="{{ route('artist-view') }}" class="btn btn-light">Reset</a>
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
                         <h4 class="card-title">Artists</h4>
                         <a href="{{ route('create-artist-post') }}" class="btn btn-gradient-primary me-2">Create</a>
                         <div style="overflow-x:auto;">
                             <table class=" table" id = "myTable">
                                 <thead>
                                     <tr>
                                         <th>Name</th>
                                         <th>Mobile</th>
                                         <th>Gender</th>
                                         <th>Country</th>
                                         <th>State</th>
                                         <th>City</th>
                                         <th>Image</th>


                                         <th>Action</th>
                                     </tr>
                                 </thead>
                                 <tbody>




                                     @foreach ($artists as $art)
                                         <tr>
                                             <td>{{ $art->name }}</td>

                                             <td>{{ $art->mobile }}</td>
                                             <td>{{ $art->gender }}</td>
                                             <td>{{ $art->country }}</td>
                                             <td>{{ $art->states->state_name ?? '' }}</td>
                                             <td>{{ $art->cities->city_name ?? '' }}</td>
                                             <td><img src="{{ url('artist_images/' . $art->image) }}" alt="artist">
                                             </td>
                                             <td>
                                                 <a href="{{ route('artistgallary-view', ['id' => $art->id]) }}">
                                                     <i class="fa fa-eye"></i>
                                                 </a>
                                                 <a href="{{ route('artist-edit', ['id' => $art->id]) }}">
                                                     <i class="fa fa-edit"></i>
                                                 </a>
                                                 <a href="{{ route('delete-artist', ['id' => $art->id]) }}"
                                                     onclick="return confirm('Are you sure')">
                                                     <i class="fa fa-trash-o"></i>
                                                 </a>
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
     </div>
     <!-- content-wrapper ends -->
 @endsection('content')



 <script src="https://code.jquery.com/jquery-3.6.0.min.js"
     integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

 <script>
     //ajex based search
     $(document).ready(function() {
         $('#searchdata').on('submit', function() {
             var name = $('#name').val();
             var gender = $('#gender').val();

             var from_date = $('#fromdate').val();
             var to_date = $('#todate').val();
             $.ajax({
                 url: "{{ route('artist-search') }}",
                 type: 'GET',
                 data: {
                     name: name,
                     gender: gender,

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

     //date picker
 </script>





 <script>
     $(document).ready(function() {
         var dateFormat = "dd-mm-yy";

         var from = $("#fdatefrom")
             .datepicker({
                 dateFormat: dateFormat,
                 yearRange: '2018:2030',
                 changeMonth: true,
                 changeYear: true,
             })
             .on("change", function() {
                 to.datepicker("option", "minDate", getDate(this));
             });

         var to = $("#fdateto")
             .datepicker({
                 dateFormat: dateFormat,
                 yearRange: '2018:2030',
                 changeMonth: true,
                 changeYear: true,
             })
             .on("change", function() {
                 from.datepicker("option", "maxDate", getDate(this));
             });
         // Due From / Due To Date Pickers
         var dueFrom = $("#fduefrom").datepicker({
             dateFormat: dateFormat,
             yearRange: '2018:2030',
             changeMonth: true,
             changeYear: true,
         }).on("change", function() {
             dueTo.datepicker("option", "minDate", getDate(this));
         });

         var dueTo = $("#fdueto").datepicker({
             dateFormat: dateFormat,
             yearRange: '2018:2030',
             changeMonth: true,
             changeYear: true,
         }).on("change", function() {
             dueFrom.datepicker("option", "maxDate", getDate(this));
         });

         function getDate(element) {
             var date;
             try {
                 date = $.datepicker.parseDate(dateFormat, element.value);
             } catch (error) {
                 date = null;
             }
             return date;
         }
     });
 </script>
