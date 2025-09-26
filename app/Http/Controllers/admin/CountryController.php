<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\Cntry;
use Illuminate\Http\Request;

class CountryController extends Controller
{
    public function index()
    {
        $country = Country::all();
        return view('admin/country/index', compact('country'));
    }


    public function add(Request $request)
    {
           if ($request->input()) {
            $validated = $request->validate([
                'country_name' => 'required|string|max:255',
            ]);
            $country          = new Country();
            $country->country_name = $request->country;
            $country->country_code = $request->country_code;
            $country->save();
            return redirect()->route('countries-view')->with('success', 'Country created successfully!');
        }
        return view('admin/country/add');
    }
}
// public function add(Request $request)
//     {
//         $country = Country::all();
//         $states = State::all();
//         $cities = Citie::all();


//         if ($request->input()) {
//             $validated = $request->validate([
//                 'name'      => 'required|string|max:255',
//                'mobile'    => 'required',
//                 'gender'    => 'required|in:Male,Female',
//                 'country'   => 'required|string|max:255',
//                 'state'     => 'required|string|max:255',
//                 'city'      => 'required|string|max:255',

//             ]);

//             $artist          = new Artist();
//             $artist->name     = $request->name;
//             $artist->mobile   = $request->mobile;
//             $artist->gender   = $request->gender;
//             $artist->country  = $request->country;
//             $artist->state    = $request->state;
//             $artist->city     = $request->city;


//             $artist->save();

//             //multiple image saved

//            return redirect()->route('artist-view')->with('success', 'Artist created successfully!');
//         }

//         return view('admin/artists/add', compact('states', 'cities' ,'country'));
//     }




