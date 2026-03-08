<?php
namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index()
    {
        $albums = Gallery::select('album')->distinct()->pluck('album');
        $photos = Gallery::latest()->paginate(24);
        return view('admin.gallery.index', compact('photos', 'albums'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|max:5120',
        ]);

        $path = $request->file('image')->store('gallery', 'public');

        Gallery::create([
            'title' => $request->title,
            'album' => $request->album ?? 'general',
            'image' => $path,
            'description' => $request->description,
            'is_public' => $request->has('is_public'),
        ]);

        return redirect()->back()->with('success', 'ছবি আপলোড হয়েছে।');
    }

    public function destroy($id)
    {
        $photo = Gallery::findOrFail($id);
        \Storage::disk('public')->delete($photo->image);
        $photo->delete();
        return redirect()->back()->with('success', 'ছবি মুছে ফেলা হয়েছে।');
    }
}
