<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SeoSetting;

class SeoController extends Controller
{
  public function index()
{
    $seoRecords = SeoSetting::all()->keyBy('page_name');

    return view('admin.settings.seo', [
        'seo' => $seoRecords
    ]);
}

public function update(Request $request)
{
    $request->validate([
        'page_name' => 'required|string',
        'title' => 'nullable|string|max:255',
        'description' => 'nullable|string',
        'meta_keywords' => 'nullable|string',
        'canonical_url' => 'nullable|string',
        'meta_robots' => 'nullable|string',
        'og_title' => 'nullable|string',
        'og_description' => 'nullable|string',
        'og_type' => 'nullable|string',
        'twitter_title' => 'nullable|string',
        'twitter_description' => 'nullable|string',
        'structured_data' => 'nullable|string',
        'extra_meta' => 'nullable|string',
        'og_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        'twitter_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    // find or create record
    $seo = SeoSetting::firstOrNew(['page_name' => $request->page_name]);

    // ✅ Fill text fields first
    $seo->fill($request->only([
        'title',
        'description',
        'meta_keywords',
        'canonical_url',
        'meta_robots',
        'og_title',
        'og_description',
        'og_type',
        'twitter_title',
        'twitter_description',
        'structured_data',
        'extra_meta',
    ]));

    // ✅ Explicitly reassign page_name (important for new record)
    $seo->page_name = $request->page_name;

    // ✅ Handle OG image upload
    if ($request->hasFile('og_image')) {
        if ($seo->og_image && file_exists(public_path($seo->og_image))) {
            @unlink(public_path($seo->og_image));
        }

        $image = $request->file('og_image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/Seo/OG'), $imageName);
        $seo->og_image = 'uploads/Seo/OG/' . $imageName;
    }

    // ✅ Handle Twitter image upload
    if ($request->hasFile('twitter_image')) {
        if ($seo->twitter_image && file_exists(public_path($seo->twitter_image))) {
            @unlink(public_path($seo->twitter_image));
        }

        $image = $request->file('twitter_image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads/Seo/Twitter'), $imageName);
        $seo->twitter_image = 'uploads/Seo/Twitter/' . $imageName;
    }

    // ✅ Save the record
    $seo->save();

    return response()->json(['success' => true, 'message' => 'SEO updated successfully!']);
}


}
