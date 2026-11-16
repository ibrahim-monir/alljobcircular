<?php

namespace App\Http\Controllers;

use App\Models\Advertisement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class AdminAdvertisementController extends Controller
{
    public function index()
    {
        $advertisements = Advertisement::latest()->paginate(20);

        return view('dashboard.advertisements.index', compact('advertisements'));
    }

    public function create()
    {
        return view('dashboard.advertisements.form', [
            'advertisement' => new Advertisement(),
            'placements' => Advertisement::PLACEMENTS,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request, false);
        $imagePath = $request->file('image')->store('advertisements', 'local');
        if ($imagePath === false) {
            throw new RuntimeException('The advertisement image could not be stored.');
        }
        $data['image_path'] = $imagePath;
        unset($data['image']);
        $data['is_active'] = $request->boolean('is_active');

        Advertisement::create($data);

        return redirect()->route('admin.advertisements.index')->with('success', __('Advertisement created.'));
    }

    public function edit(Advertisement $advertisement)
    {
        return view('dashboard.advertisements.form', [
            'advertisement' => $advertisement,
            'placements' => Advertisement::PLACEMENTS,
        ]);
    }

    public function update(Request $request, Advertisement $advertisement)
    {
        $data = $this->validatedData($request, true);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('advertisements', 'local');
            if ($imagePath === false) {
                throw new RuntimeException('The advertisement image could not be stored.');
            }
            $data['image_path'] = $imagePath;
            unset($data['image']);
        }

        $oldImage = $request->hasFile('image') ? $advertisement->image_path : null;
        $advertisement->update($data);

        if ($oldImage) {
            Storage::disk('local')->delete($oldImage);
        }

        return redirect()->route('admin.advertisements.index')->with('success', __('Advertisement updated.'));
    }

    public function destroy(Advertisement $advertisement)
    {
        $imagePath = $advertisement->image_path;
        $advertisement->delete();
        Storage::disk('local')->delete($imagePath);

        return back()->with('success', __('Advertisement deleted.'));
    }

    public function image(Advertisement $advertisement)
    {
        abort_unless(Storage::disk('local')->exists($advertisement->image_path), 404);

        return Storage::disk('local')->response($advertisement->image_path);
    }

    private function validatedData(Request $request, bool $isUpdate): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:160',
            'target_url' => 'required|url:http,https|max:2048',
            'alt_text' => 'required|string|max:180',
            'placement' => 'required|in:'.implode(',', array_keys(Advertisement::PLACEMENTS)),
            'is_active' => 'nullable|boolean',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'image' => ($isUpdate ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if (! empty($data['starts_at']) && ! empty($data['ends_at'])) {
            $request->validate(['ends_at' => 'after_or_equal:starts_at']);
        }

        return $data;
    }
}
