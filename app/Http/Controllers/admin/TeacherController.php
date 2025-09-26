<?php
namespace App\Http\Controllers\admin;

use App\Exports\TeacherExport;
use App\Http\Controllers\Controller;
use App\Models\Citie;
use App\Models\Country;
use App\Models\State;
use App\Models\Teacher;
use App\Models\TeachersGallary;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class TeacherController extends Controller
{
    public function index()
    {
        // $teachers = Teacher::all();
        session()->forget('alldata');
        $teachers = Teacher::with('states', 'cities')->paginate(10);

            // $users = User::paginate(15);
        // dd($teachers);
        return view('admin/teacher/index', compact('teachers'));

    }

    public function view($id)
    {
        $teachers = Teacher::with('teacher_gallery')->findOrFail($id);
        return view('admin/teacher/teachergalary', compact('teachers'));
    }

    public function add(Request $request)
    {
        $country = Country::all();
        $states  = State::all();
        $cities  = Citie::all();

        if ($request->input()) {
            $validated = $request->validate([
                'name'      => 'required|string|max:255',
                'email'     => 'required|email|unique:teachers,email',
                'password'  => 'required|string|min:8',
                'mobile'    => 'required',
                'gender'    => 'required|in:Male,Female',
                'dob'       => 'required|date',
                'country'   => 'required|string|max:255',
                'state'     => 'required|string|max:255',
                'city'      => 'required|string|max:255',
                'pincode'   => 'required|string|max:10',
                'url'       => 'nullable|url',
                'hobbies'   => 'nullable|array',
                'hobbies.*' => 'string',
                'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5000',
            ]);

            $teacher           = new Teacher();
            $teacher->name     = $request->name;
            $teacher->email    = $request->email;
            $teacher->password = bcrypt($request->password);
            $teacher->mobile   = $request->mobile;
            $teacher->gender   = $request->gender;
            $teacher->dob      = $request->dob;
            $teacher->country  = $request->country;
            $teacher->state    = $request->state;
            $teacher->city     = $request->city;
            $teacher->pin      = $request->pincode;
            $teacher->url      = $request->url;
            $teacher->hobbies  = implode(',', $request->hobbies ?? []);

            if ($request->hasFile('image')) {
                $image     = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('teachers_images'), $imageName);
                $teacher->image = $imageName;
            }

            $teacher->save();

            //multiple image saved
            if ($request->hasFile('images')) {
                $images = $request->file('images');
                foreach ($images as $image) {
                    $teachergallary = new Teachersgallary();
                    $imageName      = rand(1000, 9999999) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('teachers_images'), $imageName);
                    $teachergallary->other_image = $imageName;
                    $teachergallary->teacher_id  = $teacher->id;
                    $teachergallary->save();
                }
            }
            return redirect()->route('teachers-view')->with('success', 'Teacher created successfully!');
        }

        return view('admin/teacher/add', compact('states', 'cities', 'country'));
    }

    public function edit(Request $request, $id)
    {

        $teacher  = Teacher::find($id);
        $oldImage = $teacher->image;
        if ($request->input()) {
            $validated = $request->validate([
                'name'      => 'required|string|max:255',
                'email'     => 'required|email|unique:teachers,email,' . $teacher->id,
                'password'  => 'nullable|string|min:8',
                'mobile'    => 'required',
                'gender'    => 'required|in:Male,Female',
                'dob'       => 'required|date',
                'country'   => 'required|string|max:255',
                'state'     => 'required|string|max:255',
                'city'      => 'required|string|max:255',
                'pincode'   => 'required|string|max:10',
                'url'       => 'nullable|url',
                'hobbies'   => 'nullable|array',
                'hobbies.*' => 'string',
                'image'     => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5000',
            ]);

            $teacher->name  = $request->name;
            $teacher->email = $request->email;
            if ($request->filled('password')) {
                $teacher->password = bcrypt($request->password);
            }
            $teacher->mobile  = $request->mobile;
            $teacher->gender  = $request->gender;
            $teacher->dob     = $request->dob;
            $teacher->country = $request->country;
            $teacher->state   = $request->state;
            $teacher->city    = $request->city;
            $teacher->pin     = $request->pincode;
            $teacher->url     = $request->url;
            $teacher->hobbies = implode(',', $request->hobbies ?? []);

            if ($request->hasFile('image')) {
                $image     = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('teachers_images'), $imageName);
                $teacher->image = $imageName;
            }
            if (! empty($oldImage)) {
                $ImagePath = public_path('teachers_images/' . $oldImage);
                unlink($ImagePath);
                $teacher->save();
            }
            if ($request->hasFile('images')) {
                $images = $request->file('images');
                foreach ($images as $image) {
                    $teachergallary = new TeachersGallary();
                    $imageName      = rand(1000, 9999999) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('teachers_images'), $imageName);
                    $teachergallary->other_image = $imageName;
                    $teachergallary->teacher_id  = $teacher->id;
                    $teachergallary->save();
                }

                return redirect()->route('teachers-view')->with('success', 'Teacher updated successfully!');
            }

            return view('admin/teacher/edit', compact('teacher', 'id'));
        }
    }

    public function deleteGallary($id)
    {
        // dd($id);
        $imagesdelete = TeachersGallary::find($id);

        $imagePath = public_path('teachers_images/' . $imagesdelete->other_image);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        $imagesdelete->delete();

        return response()->json(['success' => 'Teacher gallery deleted successfully!']);
    }

    public function delete($id)
    {
        $teacher = Teacher::find($id);
        if ($teacher) {
            $teacher->delete();
            return redirect()->route('teachers-view')->with('success', 'Teacher deleted successfully!');
        }
        return redirect()->route('teachers-view')->with('error', 'Teacher not found.');
    }

    public function getCities($id)
    {

        $cities = Citie::where('state_id', $id)->get();

        return response()->json($cities);
    }

    public function getstates($id)
    {

        $states = State::where('country_id', $id)->get();

        return response()->json($states);
    }

    public function search(Request $request)
    {
        $query = Teacher::query();

        ($request->all());

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('mobile')) {
            $query->where('mobile', 'like', '%' . $request->mobile . '%');
        }

        if ($request->filled('from_date')) {
            $query->where('created_at', '>=', date('Y-m-d 00:00:00', strtotime($request->from_date)));
        }
        if ($request->filled('to_date')) {
            $query->where('created_at', '<=', date('Y-m-d 23:59:59', strtotime($request->to_date)));
        }

        // dd($query->toSql(), $query->getBindings());

        //set session for from and to date

        $teachers = $query->with('states', 'cities')->get();
        // dd($teachers);
        $request->session()->put('alldata', $teachers);

        return view('admin.teacher.search', compact('teachers'));
    }

    public function addCountry(Request $request)
    {
        $request->validate([
            'country_name' => 'required|string|max:255|unique:countries,country_name',
        ]);

        $country               = new Country();
        $country->country_name = $request->country_name;
        $country->country_code = chr(rand(65, 90)) . chr(rand(65, 90));

        $country->save();

        return response()->json(['success' => 'Country added successfully!', 'country' => $country]);
    }

    public function addState(Request $request)
    {
        $request->validate([
            'state_name' => 'required|string|max:255|unique:states,state_name',
        ]);

        $states             = new State();
        $states->state_name = $request->state_name;
        $states->country_id = rand(1, 100);
        $states->save();

        return response()->json(['success' => 'State added successfully!', 'state' => $states]);
    }

    public function downloadPdf(Request $request)
    {

        // Store the data in the session
        $datas = session('alldata');
        if (! empty($datas)) {
            $data = $datas;
        } else {
            $data = Teacher::with('states', 'cities')->get();
        }

        $pdf = Pdf::loadView('admin.teacher.pdf', compact('data'));
        return $pdf->download('teachers_' . now()->format('Y-m-d') . '.pdf');
    }

    //download excel
    public function downloadExcel()
    {
        $fileName = 'teachers_' . date('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(new TeacherExport, $fileName);

    }

}
