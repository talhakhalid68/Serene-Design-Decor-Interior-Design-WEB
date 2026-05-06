<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\Programs;
use App\Models\CourseStructure;
use Illuminate\Support\Str;
use App\Models\ContentMeta;
use App\Models\Payment;
use App\Models\PaymentMeta;
use App\Models\Service;
use App\Models\ServiceCategory;

class ServiceController extends Controller
{
     public function index()
    {
        $data=Service::get();
        return view('admin.service.index',compact('data'));
    }

     public function create()
    {
        $categories  = ServiceCategory::where('is_delete',0)->get();

        return view('admin.service.create', compact('categories'));
    }



     public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:services,slug',
            'category_id' => 'required|exists:service_categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'status' => 'required|in:1,0',
            'content' => 'nullable|string',
        ]);

        $service = new Service();
        $service->title = $request->title;
        $service->slug = $request->slug ?: Str::slug($request->title);
        $service->category_id = $request->category_id;
        $service->description = $request->description;
        $service->meta_title = $request->meta_title;
        $service->meta_description = $request->meta_description;
        $service->meta_keywords = $request->meta_keywords;
        $service->status = $request->status;
        $service->content = $request->content;

        // Upload featured image
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/services'), $imageName);
            $service->image = 'uploads/services/' . $imageName;
        }

        $service->save();

     

        return redirect()->route('service')->with('success', 'service created successfully.');
    }

        public function edit($id)
    {
        $service = Service::findOrFail($id);
        $categories = ServiceCategory::where('is_delete',0)->get();
        return view('admin.service.edit', compact('service', 'categories'));
    }

    public function update(Request $request, $id)
{
    $service = Service::findOrFail($id);

    $request->validate([
        'title' => 'required|string|max:255',
        'slug' => 'nullable|string|max:255|unique:services,slug,' . $service->id,
        'category_id' => 'required|exists:service_categories,id',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'meta_title' => 'nullable|string|max:255',
        'meta_description' => 'nullable|string',
        'meta_keywords' => 'nullable|string',
        'status' => 'required|in:1,0',
        'content' => 'nullable|string',
    ]);

    $service->title = $request->title;
    $service->slug = $request->slug ?: Str::slug($request->title);
    $service->category_id = $request->category_id;
    $service->description = $request->description;
    $service->meta_title = $request->meta_title;
    $service->meta_description = $request->meta_description;
    $service->meta_keywords = $request->meta_keywords;
    $service->status = $request->status;
    $service->content = $request->content;

    // Handle image update
    if ($request->hasFile('image')) {
        if ($service->image && file_exists(public_path($service->image))) {
            unlink(public_path($service->image));
        }

        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/services'), $imageName);
        $service->image = 'uploads/services/' . $imageName;
    }

    $service->save();

    return redirect()->route('service')->with('success', 'Service updated successfully.');
}

      public function catagoryindex()
    {
        $data=ServiceCategory::where('is_delete',0)->get();
        return view('admin.service.category',compact('data'));
    }

     public function catagorystore(Request $request)
        {
       
            $request->validate([
                'name'       => 'required|string|max:255',
            ]);

         
            ServiceCategory::create([
                'name'       => $request->name,
            ]);

     
            return redirect()->back()->with('success', 'Service Category added successfully.');
        }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        // Delete image if exists
        if ($service->image && file_exists(public_path($service->image))) {
            unlink(public_path($service->image));
        }

        $service->delete();

        return response()->json(['success' => true]);
    }




         public function catagoryupdate(Request $request)
        {
        
            $request->validate([
                'name'       => 'required|string|max:255',
            ]);

     
            $category = ServiceCategory::findOrFail($request->id);
            $category->update([
                'name'       => $request->name,
            ]);

            return redirect()->back()->with('success', 'Program Category updated successfully.');
        }


          public function categorydestroy($id) {
            $program = ServiceCategory::findOrFail($id); 
        
            $program->is_delete = 1;
        
            $program->save(); 
        
            return response()->json(['success' => true]);
        }


          public function upload(Request $request)
    {
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/ckeditor'), $filename);

            $url = asset('uploads/ckeditor/' . $filename);

            return response()->json([
                'uploaded' => true,
                'url' => $url
            ]);
        }

        return response()->json([
            'uploaded' => false,
            'error' => [
                'message' => 'No file uploaded.'
            ]
        ]);
    }


}
