<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Example\ExampleModel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// this is not real API controller, just a template for copy paste purposes
class ExampleApi extends Controller
{
    protected ExampleModel $model;

    public function __construct()
    {
        $this->model = new ExampleModel();
    }

    public function index(Request $request): JsonResponse
    {
        $per_page = $request->integer('per_page', 10);
        $page = $request->integer('page', 1);

        $query = ExampleModel::query();

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $items = $query->paginate($per_page, ['*'], 'page', $page);

        $data = $items->getCollection()
            ->map(fn (ExampleModel $item) => $item->transformed());

        $output = $items->toArray();
        $output['data'] = $data;

        return $this->apiResponseOk(
            data: $output,
            message: 'Examples retrieved successfully.'
        );
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            ...$this->model->getValidationRules(),
        ]);

        $item = ExampleModel::create($validated);

        return $this->apiResponseOk(
            data: $item->transformed(),
            message: 'Example created successfully.',
            status: 201
        );
    }

    public function show(string|int $id): JsonResponse
    {
        $item = ExampleModel::find($id);

        if (! $item) {
            return $this->apiResponseNotFound('Example not found.');
        }

        return $this->apiResponseOk(
            data: $item->transformed(),
            message: 'Example retrieved successfully.'
        );
    }

    public function update(Request $request, string|int $id): JsonResponse
    {
        $item = ExampleModel::find($id);

        if (! $item) {
            return $this->apiResponseNotFound('Example not found.');
        }

        $validated = $request->validate([
            ...$this->model->getValidationRules(),
        ]);

        $item->update($validated);

        return $this->apiResponseOk(
            data: $item->transformed(),
            message: 'Example updated successfully.'
        );
    }

    public function destroy(string|int $id): JsonResponse
    {
        $item = ExampleModel::find($id);

        if (! $item) {
            return $this->apiResponseNotFound('Example not found.');
        }

        $item->delete();

        return $this->apiResponseOk(
            data: null,
            message: 'Example deleted successfully.'
        );
    }
}
