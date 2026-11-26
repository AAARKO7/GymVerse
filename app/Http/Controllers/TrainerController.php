<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class TrainerController extends Controller
{
    // List all trainers in admin panel
    public function viewTrainerList()
    {
        $data = Trainer::all();
        return view('pages.admin-panel.trainers.list', compact('data'));
    }

    // Show the add trainer form
    public function viewTrainerAddForm()
    {
        return view('pages.admin-panel.trainers.add');
    }

    // Save a new trainer
    public function storeTrainer(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'image_url'   => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        Trainer::create([
            'name'        => $request->name,
            'image_url'   => $request->image_url,
            'description' => $request->description,
        ]);

        Alert::success('Trainer Added', 'The trainer has been successfully created.');
        return redirect()->route('viewTrainerList');
    }

    // Show edit form for a trainer
    public function viewTrainerEditForm($id)
    {
        $trainer = Trainer::findOrFail($id);
        return view('pages.admin-panel.trainers.edit', compact('trainer'));
    }

    // Update trainer details
    public function editTrainer(Request $request)
    {
        $request->validate([
            'id'          => ['required', 'exists:trainers,id'],
            'name'        => ['required', 'string', 'max:255'],
            'image_url'   => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        $trainer = Trainer::findOrFail($request->id);
        $trainer->update([
            'name'        => $request->name,
            'image_url'   => $request->image_url,
            'description' => $request->description,
        ]);

        Alert::success('Trainer Updated', 'The trainer details have been updated.');
        return redirect()->route('viewTrainerList');
    }

    // Delete a trainer
    public function deleteTrainer($id)
    {
        $trainer = Trainer::findOrFail($id);
        $trainer->delete();

        Alert::success('Trainer Deleted', 'The trainer was successfully deleted.');
        return redirect()->route('viewTrainerList');
    }
}
