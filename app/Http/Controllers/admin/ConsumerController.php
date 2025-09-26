<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Citie;
use App\Models\Consumers;
use App\Models\ConsumersGallary;
use App\Models\Country;
use App\Models\State;
use Illuminate\Http\Request;

class ConsumerController extends Controller
{

    public function index()
    {
        $consumer = Consumers::with('states', 'cities')->get();
        // dd($consumers);
        return view('admin/consumers/index', compact('consumer'));
    }
       public function view($id)
    {
        // dd($id);
        $consumer = Consumers::with('consumer_gallary')->findOrFail($id);
        return view('admin/consumers/consumergallary', compact('consumer'));
    }

    public function changestatus($id, $status)
    {
        $check_status = Consumers::find($id);
        if ($check_status->status == 'N') {
            $check_status->status = $status;
        } else {
            $check_status->status = $status;
        }
        $check_status->save();
        return redirect()->route('consumers-view');
    }


    public function add(Request $request)
    {
        $country = Country::all();
        $states  = State::all();
        $cities  = Citie::all();

        if ($request->input()) {
            $validated = $request->validate([
                'name'     => 'required|string|max:255',
                'dob'      => 'required|date',
                'gender'   => 'required|in:Male,Female',
                'email'    => 'required|email|unique:consumers,email',
                'password' => 'required|string|min:8',
                'country'  => 'required|string|max:255',
                'city'     => 'required|string|max:255',
                'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5000',
                'state'    => 'required|string|max:255',
            ]);

            $consumer             = new Consumers();
            $consumer->name       = $request->name;
            $consumer->dob        = $request->dob;
            $consumer->gender     = $request->gender;
            $consumer->email      = $request->email;
            $consumer->password   = bcrypt($request->password);
            $consumer->country_id = $request->country;
            $consumer->state      = $request->state;
            $consumer->city       = $request->city;

            if ($request->hasFile('image')) {
                $image     = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('consumers_images'), $imageName);
                $consumer->image = $imageName;
            }

            $consumer->save();

            // multiple image saved
            if ($request->hasFile('images')) {
                $images = $request->file('images');
                foreach ($images as $image) {
                    $consumergallary = new ConsumersGallary();
                    $imageName      = rand(1000, 9999999) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('consumers_images'), $imageName);
                    $consumergallary->other_image = $imageName;
                    $consumergallary->consumer_id  = $consumer->id;
                    $consumergallary->save();
                }
            }
            return redirect()->route('consumers-view')->with('success', 'Consumer created successfully!');
        }

        return view('admin/consumers/add', compact('states', 'cities', 'country'));
    }

    // consumer profile edit
    public function edit(Request $request, $id)
    {

        $consumer = Consumers::find($id);
        $oldImage = $consumer->image;



        $country = Country::all();
        $states  = State::all();
        $cities  = Citie::all();

        if ($request->input()) {
            $validated = $request->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:consumers,email,' . $consumer->id,
                'password' => 'nullable|string|min:8',
                'gender'   => 'required|in:Male,Female',
                'dob'      => 'required|date',
                'country'  => 'required|string|max:255',
                'state'    => 'required|string|max:255',
                'city'     => 'required|string|max:255',
                'image'    => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5000',
            ]);

            $consumer->name   = $request->name;
            $consumer->dob    = $request->dob;
            $consumer->gender = $request->gender;
            $consumer->email  = $request->email;
            if ($request->filled('password')) {
                $consumer->password = bcrypt($request->password);
            }
            $consumer->country_id = $request->country;
            $consumer->state      = $request->state;
            $consumer->city       = $request->city;

            if ($request->hasFile('image')) {
                // upload new image
                $image     = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('consumers_images'), $imageName);
                $consumer->image = $imageName;

                if (! empty($oldImage)) {
                    $ImagePath = public_path('consumers_images/' . $oldImage);
                    if (file_exists($ImagePath)) {
                        unlink($ImagePath);
                    }
                }
            }
            $consumer->save();

            if ($request->hasFile('images')) {
                $images = $request->file('images');
                foreach ($images as $image) {
                    $consumergallary = new ConsumersGallary();
                    $imageName      = rand(1000, 9999999) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('consumers_images'), $imageName);
                    $consumergallary->other_image = $imageName;
                    $consumergallary->consumer_id  = $consumer->id;
                    $consumergallary->save();
                }
            }

            return redirect()->route('consumers-view')->with('success', 'Consumer updated successfully!');
        }

         return view('admin/consumers/edit', compact('consumer', 'id', 'states', 'cities', 'country'));
    }


    public function delete($id)
    {
        $consumer = Consumers::find($id);
        if ($consumer) {

            $consumer->delete();
            // delete consumer gallery images
            $gallaryImages = ConsumersGallary::where('consumer_id', $id)->get();
            foreach ($gallaryImages as $image) {
                $imagePath = public_path('consumers_images/' . $image->other_image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
                $image->delete();
            }
            // delete consumer profile image
            $profileImagePath = public_path('consumers_images/' . $consumer->image);
            if (file_exists($profileImagePath)) {
                unlink($profileImagePath);
            }

            return redirect()->route('consumers-view')->with('success', 'consumer deleted successfully!');
        }
        return redirect()->route('consumers-view')->with('error', 'consumer not found.');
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




    public function deleteGallary($id)
    {
        $imagesdelete = ConsumersGallary::find($id);


          $imagePath = public_path('consumers_images/' . $imagesdelete->other_image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
            $imagesdelete->delete();
         return response()->json(['success' => 'Consumer gallery deleted successfully!']);
    }


     public function search(Request $request)
    {
        $query = Consumers::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', 'like', '%' . $request->status . '%');
        }
        if ($request->filled('from_date')) {
            $query->where('created_at', '>=', date('Y-m-d 00:00:00', strtotime($request->from_date)));
        }
        if ($request->filled('to_date')) {
            $query->where('created_at', '<=', date('Y-m-d 23:59:59', strtotime($request->to_date)));
        }


        $consumer = $query->with('states', 'cities')->get();

        return view('admin.consumers.search', compact('consumer'));
    }
}
