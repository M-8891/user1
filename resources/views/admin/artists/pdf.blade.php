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


                                 </tr>
                                 </thead>
                                  <tbody>




                                     @foreach($data as $art)
                                         <tr>
                                             <td>{{ $art->name }}</td>

                                             <td>{{ $art->mobile }}</td>
                                             <td>{{ $art->gender }}</td>
                                             <td>{{ $art->country}}</td>
                                             <td>{{ $art->states->state_name ?? '' }}</td>
                                             <td>{{ $art->cities->city_name ?? '' }}</td>
                                              <td><img src="{{ url('artist_images/' . $art->image) }}" alt="artist">
                                             </td>

                                         </tr>
                                     @endforeach
                                 </tbody>
                         </table>
