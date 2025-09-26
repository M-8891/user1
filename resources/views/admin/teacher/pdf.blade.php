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




                                     @foreach($data as $teach)
                                         <tr>
                                             <td>{{ $teach->name }}</td>

                                             <td>{{ $teach->mobile }}</td>
                                             <td>{{ $teach->gender }}</td>
                                             <td>{{ $teach->country}}</td>
                                             <td>{{ $teach->states->state_name ?? '' }}</td>
                                             <td>{{ $teach->cities->city_name ?? '' }}</td>
                                              <td><img src="{{ url('teachers_images/' . $teach->image) }}" alt="teacher">
                                             </td>
                                         </tr>
                                     @endforeach
                                 </tbody>
                         </table>
