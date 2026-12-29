<?php

namespace App\Http\Controllers\Example;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\Example\ExampleMany;
use Yajra\DataTables\Facades\DataTables;

// this is not real controller, just a template for dynamic CRUD operations
class ExampleManyController extends Controller
{
    protected ExampleMany $model;


    public function __construct()
    {
        $this->model = new ExampleMany();
    }


    public function index()
    {
        $structure = (new ExampleMany())->structure();
        return view('dynamiccrud.index', $structure);
    }

    public function indexTable(Request $request)
    {
        if (request()->ajax()) {

            $objects = ExampleMany::query();
            
            return DataTables::of($objects)
                ->addIndexColumn()
                
                ->addColumn('actions', function ($row) {
                    $actions = '';
                    
                    if (auth()->user()->hasPermission('show-example-many')) {
                        $actions .= '<a href="' . route('example-many.show', $row) . '" class="text-green-600 dark:text-green-400 hover:underline mr-3">View</a>';
                    }
                    
                    if (auth()->user()->hasPermission('edit-example-many')) {
                        $actions .= '<a href="' . route('example-many.edit', $row) . '" class="text-blue-600 dark:text-blue-400 hover:underline mr-3">Edit</a>';
                    }
                    
                    if (auth()->user()->hasPermission('delete-example-many')) {
                        $actions .= '<form action="' . route('example-many.destroy', $row) . '" method="POST" class="inline" onsubmit="return confirm(\'Are you sure?\')">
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

    public function show(ExampleMany $object)
    {
        $structure = $object->structure();
        $data = $object;
        return view('dynamiccrud.show', array_merge($structure, ['data' => $data]));
    }

    public function create()
    {
        $structure = (new ExampleMany())->structure();
        // dd($structure);
        return view('dynamiccrud.create', $structure);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            ...$this->model->getValidationRules()
        ]);

        $object = ExampleMany::create($validatedData);

        return redirect()->route('example-many.index')->with('success', 'ExampleMany created successfully.');
    }

    public function edit(ExampleMany $object)
    {
        $structure = $object->structure();
        $data = $object;
        return view('dynamiccrud.edit', array_merge($structure, ['data' => $data]));
    }

    public function update(Request $request, ExampleMany $object)
    {
        $validatedData = $request->validate([
            ...$this->model->getValidationRules()
        ]);

        $object->update($validatedData);

        return redirect()->route('example-many.index')->with('success', 'ExampleMany updated successfully.');
    }
    public function destroy(ExampleMany $object)
    {
        $object->delete();
        return redirect()->route('example-many.index')->with('success', 'ExampleMany deleted successfully.');
    }
}
