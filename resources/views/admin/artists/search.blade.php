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
                                     @foreach($artists as $art)
                                         <tr>
                                             <td>{{ $art->name }}</td>

                                             <td>{{ $art->mobile }}</td>
                                             <td>{{ $art->gender }}</td>
                                             <td>{{ $art->country}}</td>
                                             <td>{{ $art->states->state_name ?? '' }}</td>
                                             <td>{{ $art->cities->city_name ?? '' }}</td>
                                              <td><img src="{{ url('artist_images/' . $art->image) }}" alt="artist">
                                             </td>
                                             <td>
                                                 <a href="{{ route('artistgallary-view', ['id' => $art->id]) }}">
                                                    <i class="fa fa-eye"></i>
                                                </a>
                                                 <a href="{{ route('artist-edit', ['id' => $art->id]) }}">
                                                    <i
                                                         class="fa fa-edit"></i>
                                                         </a>
                                                 <a href="{{ route('delete-artist', ['id' => $art->id]) }}"
                                                     onclick="return confirm('Are you sure')">
                                                     <i class="fa fa-trash-o"></i>
                                                        </a>
                                             </td>
                                         </tr>
                                     @endforeach
                                 </tbody>
