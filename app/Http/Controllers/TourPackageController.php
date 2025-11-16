<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\TourPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TourPackageController extends Controller
{
    public function index(Request $request)
    {
        $query = TourPackage::query();

        if ($request->has('q')) {
            $query->where('name', 'like', "%{$request->q}%");
        }

        return inertia('TourPackage/Index', [
            'query' => $query->orderBy('created_at', 'desc')->paginate(),
        ]);
    }
   
    public function create()
    {
        return inertia('TourPackage/Form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location_package' => 'required|string|max:255',
            'day' => 'required|numeric',
            'body' => 'nullable|string',
            'price' => 'required|numeric',
            'diskon' => 'required|numeric',
            'image' => 'required|image',
            'is_publish' => 'required|in:0,1',
            'images' => 'nullable|array',
            'images.*.file_id' => 'required|exists:files,id',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file->store('uploads', 'public');

            File::create([
                'name' => $request->name,
                'path' => $file->hashName('uploads'),
            ]);
        }

        $package = TourPackage::create([
            'slug' => Str::slug($request->name.Str::random(4)),
            'name' => $request->name,
            'location_package' => $request->location_package,
            'day' => $request->day,
            'body' => $request->body,
            'price' => $request->price,
            'diskon' => $request->diskon,
            'total_harga' => $request->price - ($request->diskon/100*$request->price),
            'cover_image' => $file->hashName('uploads'),
            'is_publish' => $request->is_publish,
        ]);

        collect($request->images)->map(function ($img) use ($package) {
            $package->images()->create(['file_id' => $img['file_id']]);
        });

        collect($request->prices)->map(function ($price) use ($package) {
            $package->prices()->create([
                'quantity' => $price['quantity'],
                'price' => $price['price'],
            ]);
        });

        return redirect()->route('packages.index')
            ->with('message', ['type' => 'success', 'message' => 'Item Tersimpan']);
    }

    public function edit(TourPackage $package)
    {
        return inertia('TourPackage/Form', [
            'packages' => $package->load(['images']),
        ]);
    }

    public function update(Request $request, TourPackage $package)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location_package' => 'required|string|max:255',
            'day' => 'required|numeric',
            'body' => 'nullable|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image',
            'is_publish' => 'required|in:0,1',
            'images' => 'nullable|array',
            'images.*.file_id' => 'required|exists:files,id',
            'prices' => 'nullable|array',
            'prices.*.quantity' => 'required|numeric',
            'prices.*.price' => 'required|numeric',
        ]);
 
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $file->store('uploads', 'public');

            File::create([
                'name' => $request->name,
                'path' => $file->hashName('uploads'),
            ]);

            $package->cover_image = $file->hashName('uploads');
        }

        $package->fill([
            'slug' => Str::slug($request->name),
            'name' => $request->name,
            'day' => $request->day,
            'location_package' => $request->location_package,
            'body' => $request->body,
            'price' => $request->price,
            'diskon' => $request->diskon,
            'total_harga' => $request->price - ($request->diskon/100*$request->price),
            'is_publish' => $request->is_publish,
        ]);

        $package->save();

        $package->images()->delete();
        collect($request->images)->map(function ($img) use ($package) {
            $package->images()->create(['file_id' => $img['file_id']]);
        });

        return redirect()->route('packages.index')
            ->with('message', ['type' => 'success', 'message' => 'Item Terupdate']);
    }

    public function destroy(TourPackage $package)
    {
        $package->delete();

        session()->flash('message', ['type' => 'success', 'message' => 'Item Dihapus']);
    }
}
