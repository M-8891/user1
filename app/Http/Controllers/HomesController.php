<?php
namespace App\Http\Controllers;

use App\Models\Inqueries;
use Illuminate\Http\Request;
use App\Models\StaticPage;


class HomesController extends Controller
{

    public function index()
    {

        return view('frontend/index');
    }

    public function contactus(Request $request)
    {
// add function

        if ($request->input()) {
            $validated = $request->validate([
                'name'    => 'required|string|max:255',
                'email'   => 'required|email|max:255',
                'message' => 'required|string',
            ]);

            // Create a new inquiry record in the database
            $inquiry          = new Inqueries();
            $inquiry->name    = $request->name;
            $inquiry->email   = $request->email;
            $inquiry->message = $request->message;
            $inquiry->save();

            return redirect()->back()->with('success', 'Your message has been sent successfully.');

        }
        return view('frontend/contactus');
    }

    public function abouts()
    {
         $abouts_data = StaticPage::where('slug','about-us')->get();
        return view('frontend/abouts',compact('abouts_data'));
    }

}
