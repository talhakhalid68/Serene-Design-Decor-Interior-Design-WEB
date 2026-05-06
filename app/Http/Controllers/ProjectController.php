<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProjectCategory;
use App\Models\Project;

class ProjectController extends Controller
{

    public function index()
    {
        $data=Project::get();
        return view('admin.project.index',compact('data'));
    }

     public function create()
    {
        $categories  = ProjectCategory::where('is_delete',0)->get();

        return view('admin.project.create', compact('categories'));
    }


     public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug',
            'category_id' => 'required|exists:project_categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'status' => 'required|in:1,0',
            'content' => 'nullable|string',
        ]);

        $service = new Project();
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
            $image->move(public_path('uploads/Project'), $imageName);
            $service->image = 'uploads/Project/' . $imageName;
        }

        $service->save();

     

        return redirect()->route('project')->with('success', 'Project created successfully.');
    }


     public function edit($id)
    {
        $service = Project::findOrFail($id);
        $categories = ProjectCategory::where('is_delete',0)->get();
        return view('admin.project.edit', compact('service', 'categories'));
    }


            public function update(Request $request, $id)
    {
        $service = Project::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:projects,slug,' . $service->id,
            'category_id' => 'required|exists:project_categories,id',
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
            $image->move(public_path('uploads/Project'), $imageName);
            $service->image = 'uploads/Project/' . $imageName;
        }

        $service->save();

        return redirect()->route('project')->with('success', 'Project updated successfully.');
    }

     public function destroy($id)
    {
        $service = Project::findOrFail($id);

        // Delete image if exists
        if ($service->image && file_exists(public_path($service->image))) {
            unlink(public_path($service->image));
        }

        $service->delete();

        return response()->json(['success' => true]);
    }



       public function catagoryindex()
    {
        $data=ProjectCategory::where('is_delete',0)->get();
        return view('admin.project.category',compact('data'));
    }

      public function catagorystore(Request $request)
    {
    
        $request->validate([
            'name'       => 'required|string|max:255',
        ]);

        
        ProjectCategory::create([
            'name'       => $request->name,
        ]);

    
        return redirect()->back()->with('success', 'Project Category added successfully.');
    }


      public function catagoryupdate(Request $request)
        {
        
            $request->validate([
                'name'       => 'required|string|max:255',
            ]);

     
            $category = ProjectCategory::findOrFail($request->id);
            $category->update([
                'name'       => $request->name,
            ]);

            return redirect()->back()->with('success', 'Project Category updated successfully.');
        }

          public function categorydestroy($id) {
            $program = ProjectCategory::findOrFail($id); 
        
            $program->is_delete = 1;
        
            $program->save(); 
        
            return response()->json(['success' => true]);
        }
}
