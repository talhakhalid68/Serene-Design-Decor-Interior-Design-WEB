<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogCategory;
use App\Models\Blog;

class BlogController extends Controller
{


    public function HeroSection()
    {
        $data=Blog::get();
        return view('admin.blog.index',compact('data'));
    }

    public function create()
    {
        $categories  = BlogCategory::where('is_delete',0)->get();

        return view('admin.blog.create', compact('categories'));
    }


     public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug',
            'category_id' => 'required|exists:blog_categories,id',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'status' => 'required|in:1,0',
            'content' => 'nullable|string',
        ]);

        $service = new Blog();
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
            $image->move(public_path('uploads/Blog'), $imageName);
            $service->image = 'uploads/Blog/' . $imageName;
        }

        $service->save();

     

        return redirect()->route('blogs')->with('success', 'Blog created successfully.');
    }


    public function edit($id)
    {
        $service = Blog::findOrFail($id);
        $categories = BlogCategory::where('is_delete',0)->get();
        return view('admin.blog.edit', compact('service', 'categories'));
    }


        public function update(Request $request, $id)
    {
        $service = Blog::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blogs,slug,' . $service->id,
            'category_id' => 'required|exists:blog_categories,id',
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
            $image->move(public_path('uploads/Blog'), $imageName);
            $service->image = 'uploads/Blog/' . $imageName;
        }

        $service->save();

        return redirect()->route('blogs')->with('success', 'Blog updated successfully.');
    }


       public function destroy($id)
         {
            $service = Blog::findOrFail($id);

            // Delete image if exists
            if ($service->image && file_exists(public_path($service->image))) {
                unlink(public_path($service->image));
            }

            $service->delete();

            return response()->json(['success' => true]);
        }

    
      public function catagoryindex()
    {
        $data=BlogCategory::where('is_delete',0)->get();
        return view('admin.blog.category',compact('data'));
    }


     public function catagorystore(Request $request)
    {
    
        $request->validate([
            'name'       => 'required|string|max:255',
        ]);

        
        BlogCategory::create([
            'name'       => $request->name,
        ]);

    
        return redirect()->back()->with('success', 'Blog Category added successfully.');
    }


     public function catagoryupdate(Request $request)
        {
        
            $request->validate([
                'name'       => 'required|string|max:255',
            ]);

     
            $category = BlogCategory::findOrFail($request->id);
            $category->update([
                'name'       => $request->name,
            ]);

            return redirect()->back()->with('success', 'Blog Category updated successfully.');
        }


        public function categorydestroy($id) {
            $program = BlogCategory::findOrFail($id); 
        
            $program->is_delete = 1;
        
            $program->save(); 
        
            return response()->json(['success' => true]);
        }
}
