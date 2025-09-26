<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Artist;
use App\Models\ArtistGallary;
use App\Models\Citie;
use App\Models\Country;
use App\Models\State;
use Barryvdh\DomPDF\Facade\Pdf;

use Illuminate\Http\Request;

class ArtistsController extends Controller
{
    public function index()
    {
        $artists = Artist::with('states', 'cities', 'countries')->get();
        // dd ($artist);
        return view('admin.artists.index', compact('artists'));
    }

    public function view($id)
    {
        $artists = Artist::with('artist_gallary')->findOrFail($id);
        return view('admin/artists/artistgallary', compact('artists'));
    }

    public function add(Request $request)
    {
        $country = Country::all();
        $states  = State::all();
        $cities  = Citie::all();

        if ($request->input()) {
            $validated = $request->validate([
                'name'    => 'required|string|max:255',
                'mobile'  => 'required',
                'gender'  => 'required|in:Male,Female',
                'country' => 'required|string|max:255',
                'state'   => 'required|string|max:255',
                'city'    => 'required|string|max:255',
                'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5000',
            ]);

            $artist          = new Artist();
            $artist->name    = $request->name;
            $artist->mobile  = $request->mobile;
            $artist->gender =  $request->gender;
            $artist->country = $request->country;
            $artist->state   = $request->state;
            $artist->city    = $request->city;

            if ($request->hasFile('image')) {
                $image     = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('artist_images'), $imageName);
                $artist->image = $imageName;
            }

            $artist->save();

            //multiple image saved
            if ($request->hasFile('images')) {
                $images = $request->file('images');
                foreach ($images as $image) {
                    $artistgallary = new ArtistGallary();
                    $imageName     = rand(1000, 9999999) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('artist_images'), $imageName);
                    $artistgallary->other_image = $imageName;
                    $artistgallary->artist_id   = $artist->id;
                    $artistgallary->save();
                }
            }
            return redirect()->route('artist-view')->with('success', 'Teacher created successfully!');
        }

        return view('admin/artists/add', compact('states', 'cities', 'country'));
    }

    public function edit(Request $request, $id)
    {
        $country = Country::all();
        $states  = State::all();
        $cities  = Citie::all();

        $artist   = Artist::find($id);
        $oldImage = $artist->image;
        if ($request->input()) {
            $validated = $request->validate([
                'name'    => 'required|string|max:255',
                'mobile'  => 'required',
                'gender'  => 'required|in:Male,Female',
                'country' => 'required|string|max:255',
                'state'   => 'required|string|max:255',
                'city'    => 'required|string|max:255',
                'image'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:5000',
            ]);

            $artist->name = $request->name;

            $artist->mobile = $request->mobile;
            $artist->gender = $request->gender;
            $artist->country = $request->country;
            $artist->state   = $request->state;
            $artist->city    = $request->city;


            if ($request->hasFile('image')) {
                // upload new image
                $image     = $request->file('image');
                $imageName = time() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('artist_images'), $imageName);
                 $artist->image = $imageName;

                if (! empty($oldImage)) {
                    $ImagePath = public_path('artist_images/' . $oldImage);
                    if (file_exists($ImagePath)) {
                        unlink($ImagePath);
                    }
                }


            }

            $artist->save();

            if ($request->hasFile('images')) {
                $images = $request->file('images');
                foreach ($images as $image) {
                    $artistGallary = new ArtistGallary();
                    $imageName     = rand(1000, 9999999) . '.' . $image->getClientOriginalExtension();
                    $image->move(public_path('artist_images'), $imageName);
                    $artistGallary->other_image = $imageName;
                    $artistGallary->artist_id   = $artist->id;
                    $artistGallary->save();
                }
            }

            return redirect()->route('artist-view')->with('success', 'Artist updated successfully!');
        }

        return view('admin/artists/edit', compact('artist', 'id', 'states', 'cities', 'country'));
    }

    public function delete($id)
    {
        $artist = Artist::find($id);

        if ($artist) {
            $artist->delete();
            //delete artist gallary images
            $gallaryImages = ArtistGallary::where('artist_id', $id)->get();
            foreach ($gallaryImages as $image) {
                $imagePath = public_path('artist_images/' . $image->other_image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
                $image->delete();
            }
            // delete consumer profile image
            $profileImagePath = public_path('artist_images/' . $artist->image);
            if (file_exists($profileImagePath)) {
                unlink($profileImagePath);
            }



            return redirect()->route('artist-view')->with('success', 'Artist deleted successfully!');
        }
        return redirect()->route('artist-view')->with('error', 'Artist not found.');
    }

    public function deleteGallary($id)
    {
        $imagesdelete = ArtistGallary::find($id);


          $imagePath = public_path('artist_images/' . $imagesdelete->other_image);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
            $imagesdelete->delete();
         return response()->json(['success' => 'Artist gallery deleted successfully!']);
    }

    //  public function deleteGallary($id)
    // {
    //     // dd($id);
    //     $imagesdelete = ArtistGallary::find($id);

    //     $imagePath = public_path('artist_images/' . $imagesdelete->other_image);
    //     if (file_exists($imagePath)) {
    //         unlink($imagePath);
    //     }
    //     $imagesdelete->delete();

    //     return response()->json(['success' => 'Artist gallery deleted successfully!']);
    // }


    public function getCities($id)
    {

        $cities = Citie::where('state_id', $id)->get();

        return response()->json($cities);
    }

    public function getStates($id)
    {

        $states = State::where('country_id', $id)->get();
        return response()->json($states);
    }


  public function search(Request $request)
    {
        $query = Artist::query();

        if ($request->filled('name')) {
            $query->where('name', 'like', '%' . $request->name . '%');
        }


            if ($request->filled('gender')) {
        $query->where('gender', $request->gender);
    }

       if ($request->filled('from_date')) {
            $query->where('created_at', '>=', date('Y-m-d 00:00:00', strtotime($request->from_date)));
        }
        if ($request->filled('to_date')) {
            $query->where('created_at', '<=', date('Y-m-d 23:59:59', strtotime($request->to_date)));
        }


        $artists = $query->with('states', 'cities')->get();

        return view('admin.artists.search', compact('artists'));
    }
    public function downloadPdf()
    {
        $data = Artist::with('states', 'cities')->get();
        $pdf = Pdf::loadView('admin.artists.pdf', ['data' => $data]);
        return $pdf->download('invoice(' . date('Y-m-d') . ').pdf');
    }
}
