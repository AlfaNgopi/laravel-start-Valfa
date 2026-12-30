<?php

namespace App\Http\Controllers\Example;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\Example\Many;
use Yajra\DataTables\Facades\DataTables;

// this is not real controller, just a template for dynamic CRUD operations
class ManyController extends Controller
{
    protected Many $model;


    public function __construct()
    {
        $this->model = new Many();
    }


    public function index()
    {
        $structure = (new Many())->structure();
        return view('dynamiccrud.index', $structure);
    }

    public function indexTable(Request $request)
    {
        if (request()->ajax()) {

            $objects = Many::query();
            
            return DataTables::of($objects)
                ->addIndexColumn()
                
                ->addColumn('actions', function ($row) {
                    $actions = '';
                    
                    if (auth()->user()->hasPermission('show-manys')) {
                        $actions .= '<a href="' . route('manys.show', $row) . '" class="text-green-600 dark:text-green-400 hover:underline mr-3">View</a>';
                    }
                    
                    if (auth()->user()->hasPermission('edit-manys')) {
                        $actions .= '<a href="' . route('manys.edit', $row) . '" class="text-blue-600 dark:text-blue-400 hover:underline mr-3">Edit</a>';
                    }
                    
                    if (auth()->user()->hasPermission('delete-manys')) {
                        $actions .= '<form action="' . route('manys.destroy', $row) . '" method="POST" class="inline" onsubmit="return confirm(\'Are you sure?\')">
                            ' . csrf_field() . method_field('DELETE') . '
                            <button type="submit" class="text-red-600 dark:text-red-400 hover:underline">Delete</button>
                        </form>';
                    }
                    
                    return $actions;
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('Y-m-d H:i:s') : '';
                })
                ->rawColumns(['actions',])
                ->make(true);
        }
    }

    public function show(Many $object)
    {
        $structure = $object->structure();
        $data = $object;
        return view('dynamiccrud.show', array_merge($structure, ['data' => $data]));
    }

    public function create()
    {
        $structure = (new Many())->structure();
        // dd($structure);
        return view('dynamiccrud.create', $structure);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            ...$this->model->getValidationRules()
        ]);

        $object = Many::create($validatedData);

        return redirect()->route('manys.index')->with('success', 'Many created successfully.');
    }

    public function edit(Many $object)
    {
        $structure = $object->structure();
        $data = $object;
        return view('dynamiccrud.edit', array_merge($structure, ['data' => $data]));
    }

    public function update(Request $request, Many $object)
    {
        $validatedData = $request->validate([
            ...$this->model->getValidationRules()
        ]);

        $object->update($validatedData);

        return redirect()->route('manys.index')->with('success', 'Many updated successfully.');
    }
    public function destroy(Many $object)
    {
        // dd($object);
        $object->delete();
        return redirect()->route('manys.index')->with('success', 'Many deleted successfully.');
    }
}
