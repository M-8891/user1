<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\StaticPage;
use Illuminate\Http\Request;

class StaticPagesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $datas = StaticPage::all();

        return view('admin/staticpages/index',compact('datas'));
    }

    public function add(Request $request)
    {
        if ($request->input()) {

            $request->validate([
                'title'   => 'required|string|max:255',
                'slug'    => 'required|string|max:255|unique:static_pages,slug',
                'content' => 'required|string',
            ]);

            StaticPage::create($request->only('title', 'slug', 'content'));
            return redirect()->route('static-view')->with('success', 'Country created successfully!');
        }
        return view('admin/staticpages/add');
    }

}
