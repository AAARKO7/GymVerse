<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ServiceController extends Controller
{
    // List all services in admin panel
    public function viewServiceList()
    {
        $data = Service::all();
        return view('pages.admin-panel.service.list', compact('data'));
    }

    // Show the add service form
    public function viewServiceAddForm()
    {
        return view('pages.admin-panel.service.add');
    }

    // Save a new service
    public function storeService(Request $request)
    {
        $request->validate([
            'title'             => ['required', 'string', 'max:255'],
            'image_url'         => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string'],
            'price'             => ['required', 'numeric', 'min:0'],
        ]);

        Service::create([
            'title'       => $request->title,
            'image_url'   => $request->image_url,
            'description' => $request->short_description,
            'price'       => $request->price,
            'isActive'    => true, // defaults to active
        ]);

        Alert::success('Service Added', 'The gym service has been successfully created.');
        return redirect()->route('viewServiceList');
    }

    // Show edit form for a service
    public function viewServiceEditForm($id)
    {
        $service = Service::findOrFail($id);
        return view('pages.admin-panel.service.edit', compact('service'));
    }

    // Update service details
    public function editService(Request $request)
    {
        $request->validate([
            'id'                => ['required', 'exists:services,id'],
            'title'             => ['required', 'string', 'max:255'],
            'image_url'         => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string'],
            'price'             => ['required', 'numeric', 'min:0'],
        ]);

        $service = Service::findOrFail($request->id);
        $service->update([
            'title'       => $request->title,
            'image_url'   => $request->image_url,
            'description' => $request->short_description,
            'price'       => $request->price,
            'isActive'    => $request->has('isActive'),
        ]);

        Alert::success('Service Updated', 'The service details have been updated.');
        return redirect()->route('viewServiceList');
    }

    // Delete a service
    public function deleteService($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        Alert::success('Service Deleted', 'The service was successfully deleted.');
        return redirect()->route('viewServiceList');
    }
}
