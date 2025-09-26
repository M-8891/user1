 @extends('layouts.admin')
 @section('content')
     <!-- partial -->
     <div class="content-wrapper">
         <div class="row">
             <div class="col-lg-12 grid-margin stretch-card">
                 <div class="card">
                     <div class="card-body">
                         <h4 class="card-title">Gallary ({{ $artists->artist_gallary->count() }}) - {{ $artists->name }}</h4>

                         @foreach ($artists->artist_gallary as $key => $image)
                             <span id="removeimagesection">
                                 <img src="{{ url('artist_images/' . $image->other_image) }}" alt="artistgallery"
                                     height="50px;" width="50px;"></td>
                                 <a class="deleteimage" data-id="{{ $image->id }}"><i class="fa fa-trash-o"></i></a>
                             </span>
                         @endforeach
                         <br><br> <a href={{ route('artist-view') }} class="btn btn-primary btn-sm">Back to Artist List</a>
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
     $(document).ready(function() {

         $('.deleteimage').click(function() {
             if (confirm("Are you sure want to delete this image?")) {
                 var image_id = $(this).data('id');
                 $.ajax({
                     url: '{{ route('delete-artist-image', ':id') }}'.replace(':id', image_id),
                     type: 'GET',
                     success: function(data) {
                         $('#removeimagesection').remove();
                     }
                 });
             }
             return false;
         });
     });
 </script>
