<?php

namespace App\Http\Controllers\Example;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\Example\ExampleModel;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

// this is not real controller, just a template for dynamic CRUD operations
class ExampleController extends Controller
{
    protected ExampleModel $model;


    public function __construct()
    {
        $this->model = new ExampleModel();
    }


    public function index()
    {
        $structure = (new ExampleModel())->structure();
        return view('dynamiccrud.index', $structure);
    }

    public function indexTable(Request $request)
    {
        if (request()->ajax()) {

            $objects = ExampleModel::query();
            
            return DataTables::of($objects)
                ->addIndexColumn()
                
                ->addColumn('actions', function ($row) {
                    $actions = '';
                    
                    if (auth()->user()->hasPermission('show-example_models')) {
                        $actions .= '<a href="' . route('example_models.show', $row) . '" class="text-green-600 dark:text-green-400 hover:underline mr-3">View</a>';
                    }
                    
                    if (auth()->user()->hasPermission('edit-example_models')) {
                        $actions .= '<a href="' . route('example_models.edit', $row) . '" class="text-blue-600 dark:text-blue-400 hover:underline mr-3">Edit</a>';
                    }
                    
                    if (auth()->user()->hasPermission('delete-example_models')) {
                        $actions .= '<form action="' . route('example_models.destroy', $row) . '" method="POST" class="inline" onsubmit="return confirm(\'Are you sure?\')">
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

    public function show(ExampleModel $object)
    {
        $structure = $object->structure();
        $data = $object;
        return view('dynamiccrud.show', array_merge($structure, ['data' => $data]));
    }

    public function create()
    {
        $structure = (new ExampleModel())->structure();
        // dd($structure);
        return view('dynamiccrud.create', $structure);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            ...$this->model->getValidationRules()
        ]);

        DB::transaction(function () use ($validatedData, $request, &$object) {
            //unset hasmany
            unset($validatedData['hasmany']);
            $object = ExampleModel::create($validatedData);

            // Attach related many-to-many relationships if provided
            if ($request->has('hasmany')) {
                $object->manys()->sync($request->input('hasmany'));
            }
        });

        return redirect()->route('example_models.index')->with('success', 'Example created successfully.');
    }

    public function edit(ExampleModel $object)
    {
        $structure = $object->structure();
        $data = $object;
        return view('dynamiccrud.edit', array_merge($structure, ['data' => $data]));
    }

    public function update(Request $request, ExampleModel $object)
    {
        $validatedData = $request->validate([
            ...$this->model->getValidationRules()
        ]);

        DB::transaction(function () use ($object, $validatedData, $request) {

            //unset hasmany
            unset($validatedData['hasmany']);
            $object->update($validatedData);

            // Sync related many-to-many relationships if provided
            if ($request->has('hasmany')) {
                $object->manys()->sync($request->input('hasmany'));
            }
        });

        

        return redirect()->route('example_models.index')->with('success', 'Example updated successfully.');
    }
    public function destroy(ExampleModel $object)
    {
        $object->delete();
        return redirect()->route('example_models.index')->with('success', 'Example deleted successfully.');
    }
}
