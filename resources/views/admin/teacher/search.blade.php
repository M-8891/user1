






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
