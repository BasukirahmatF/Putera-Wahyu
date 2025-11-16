<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = File::query();

        if ($request->has('q')) {
            $query->where('path','like', "%{$request->q}%");
        }

        return inertia('Gallery/Index', [
            'query' => $query->orderBy('created_at', 'desc')->paginate(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'show_on' => 'required|numeric',
            'image' => 'required|image',
        ]);

        $file = $request->file('image');
        $file->store('uploads', 'public');

        if ($request->show_on != 0) {
            $showOn = File::where('show_on', $request->show_on);
            if ($showOn->count() >= 1) {
                $showOn->update(['show_on' => 0]);
            }
        }

        File::create([
            'show_on' => $request->show_on,
            'path' => $file->hashName('uploads'),
        ]);

        session()->flash('message', ['type' => 'success', 'message' => 'Item Tersimpan']);
    }

    public function update(Request $request, File $file)
    {
        $request->validate([
            'show_on' => 'required|numeric',
            'image' => 'nullable|image',
        ]);

        if ($request->show_on != 0) { //2
            $showOn = File::where('show_on', $request->show_on)->where('id', '<>', $file->id); //
            if ($showOn->count() >= 1) {
                $showOn->update(['show_on' => 0]); //
            }
        }

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $image->store('uploads', 'public');
            $file->path = $image->hashName('uploads');
        }

        $file->show_on = $request->show_on;
        $file->save();

        session()->flash('message', ['type' => 'success', 'message' => 'Item Terupdate']);
    }

    public function destroy(File $file)
    {
        $file->delete();

        session()->flash('message', ['type' => 'success', 'message' => 'Item Dihapus']);
    }
}
