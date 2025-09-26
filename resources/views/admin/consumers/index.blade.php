 @extends('layouts.admin')
 @section('content')
     <!-- partial -->
     <link rel="stylesheet" href="">
     <div class="content-wrapper">
         <!-- Search Section -->
         <div class="row mb-4">
             <div class="col-lg-12 grid-margin stretch-card">
                 <div class="card">
                     <div class="card-body">
                         <h4 class="card-title">Search Consumer</h4>
                         <form id="searchdata" method="GET" class="row g-3">
                             @csrf
                             <!-- Name -->
                             <div class="col-md-3">
                                 <label for="name" class="form-label">Name</label>
                                 <input type="text" class="form-control" id="name" name="name"
                                     value="{{ request('name') }}" placeholder="Enter consumer name">
                             </div>

                             <!-- Status -->
                             <div class="col-md-3">
                                 <label for="status" class="form-label">Status</label>
                                 <select class="form-select" id="status" name="status">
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
                                 <a href="{{ route('consumers-view') }}" class="btn btn-light">Reset</a>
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
                         <h4 class="card-title">Consumers</h4>
                         <a href="{{ route('create-consumers') }}" class="btn btn-gradient-primary me-2">Create</a>
                         <div style="overflow-x:auto;">
                             <table class=" table"id="myTable">
                                 <thead>
                                     <tr>
                                         <th>Name</th>
                                         <th>Dob</th>
                                         <th>Email</th>
                                         <th>Country</th>
                                         <th>State</th>
                                         <th>City</th>
                                         <th>Img</th>

                                         <th>Action</th>
                                     </tr>

                                 </thead>
                                 <tbody>
                                     @foreach ($consumer as $consumers)
                                         <tr>
                                             <td>{{ $consumers->name }}</td>
                                             <td>{{ $consumers->dob }}</td>
                                             <td>{{ $consumers->email }}</td>
                                             <td>{{ $consumers->country_id }}</td>
                                             <td>{{ $consumers->states->state_name ?? '' }}</td>
                                             <td>{{ $consumers->cities->city_name ?? '' }}</td>
                                             <td><img src="{{ url('consumers_images/' . $consumers->image) }}"
                                                     alt="consumers">
                                             </td>
                                             <td>
                                                 <a href="{{ route('consumergallary-view', ['id' => $consumers->id]) }}">
                                                     <i class="fa fa-eye"></i>
                                                 </a>
                                                 <a href="{{ route('consumers-edit', ['id' => $consumers->id]) }}">
                                                     <i class="fa fa-edit"></i>
                                                 </a>
                                                 <a href="{{ route('delete-consumers', ['id' => $consumers->id]) }}"
                                                     onclick="return confirm('Are you sure')">
                                                     <i class="fa fa-trash-o"></i>
                                                 </a>


                                                 @if ($consumers->status == 'Y')
                                                     <a
                                                         href="{{ route('update-consumers-status', ['id' => $consumers->id, 'status' => 'N']) }}">
                                                         <i class="fa fa-toggle-on "></i>
                                                     </a>
                                                 @else
                                                     <a
                                                         href="{{ route('update-consumers-status', ['id' => $consumers->id, 'status' => 'Y']) }}">
                                                         <i class="fa fa-toggle-off "></i>
                                                     </a>
                                                 @endif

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






<script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>

 <script>
     //ajex based search
     $(document).ready(function() {
         $('#searchdata').on('submit', function() {
             var name = $('#name').val();
             var status = $('#status').val();

              var from_date = $('#fromdate').val();
              var to_date = $('#todate').val();
             $.ajax({
                 url: "{{ route('consumers-search') }}",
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











     </script>

     <script>

 $(function() {
$j("#fromdate").datepicker({
      dateFormat: 'yy-mm-dd',
      maxDate: $j("#todate").val(),
      onSelect: function(){
        $j("#todate").datepicker( "refresh" );
      }
  });

  $j("#todate").datepicker({
      dateFormat: 'yy-mm-dd',
      minDate: $j("#fromdate").val(),
      onSelect: function(){
        $j("#fromdate").datepicker( "refresh" );
      }
  });
});
    //  $(function() {
    //      $("#fromdate").datepicker( {
    //          dateFormat: 'yy-mm-dd'
    //      });

    //      $("#todate").datepicker({
    //          dateFormat: 'yy-mm-dd'
    //      });
    //  });

     //date picker








     function customRange(input)
{
return {
        minDate: (input.id == "todate" ? $("#fromdate").datepicker("getDate") : new Date())
      };
}

// To set maxdate in startdate
function customRangeStart(input)
{
return {
        maxDate:(input.id == "fromdate" ? $("#todate").datepicker("getDate") : null)
      };
}

$(document).ready(function() {

   $('#fromdate').datepicker(
   {
       beforeShow: customRangeStart,
       maxDate: null,
       dateFormat: "yy-mm-dd",
       changeYear: true
   });

   $('#todate').datepicker(
   {
       beforeShow: customRange,
       dateFormat: "yy-mm-dd",
       changeYear: true
   });
});
 </script>

