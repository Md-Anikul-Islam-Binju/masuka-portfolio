<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('admin.pages.service.index' , compact('services'));
    }

    public function store(Request $request)
    {
        
        try {
          $validated = $request->validate([
            'title' => 'required|max:255',
            'details' => 'required|max:5000',
            'image'=> 'required|mimes:jpeg,png,jpg,webp',
           ]);

           $service = new Service();
           $service->title = $request->title;
           $service->details = $request->details;
          if ($request->image) {
                $file = time() . '.' . $request->image->extension();
                $request->image->move(public_path('images/service'), $file);
                $service->image = $file;
            }
        
           $service->save();

           return redirect()->route('service.index')->with('success','');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
            'title' => 'required|max:255',
            'details' => 'required|max:255',
            
        ]);

            $service = Service::find($id);
            $service->title = $request->title;
            $service->details = $request->details;
            $service->status = $request->status;
            if ($request->image) {
                $file = time() . '.' . $request->image->extension();
                $request->image->move(public_path('images/service'), $file);
                $service->image = $file;
            }
            $service->save();
 
          return redirect()->route('service.index')->with('success','');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }
    }

    public function delete($id) 
    {
         try {
            $service = Service::find($id);
            $filePath = public_path('images/service/' . $service->image);
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $service->delete();
            // Toastr::success('service Deleted Successfully', 'Success');
           return redirect()->route('service.index')->with('success','');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }

    }

}
