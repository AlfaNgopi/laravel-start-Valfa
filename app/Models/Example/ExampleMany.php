<?php

namespace App\Models\Example;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Example\ExampleModel;


// this is not real Model, just a template structure for copy paste purposes

class ExampleMany extends Model
{
    // use SoftDeletes;
    protected $table = 'example_many';
    protected $fillable = [
        'example_model_id',
        'name',
    ];

    public function structure()
    {
        return [
            'parent' => null,
            'table' => 'example_many',
            'title' => 'Example Many',
            'table_has_actions' => true,
            'table_has_timestamps' => true,

            'columns' => [
                [
                    'name' => 'example_model_id',
                    'data' => 'exampleModel.name',
                    'display_value' => 'exampleModels.name',
                    'type' => 'select',
                    'validation' => 'required|exists:example_models,id',
                    'label' => 'Example Model',
                    'options' => ExampleModel::all()->pluck('name', 'id')->toArray(),
                    'required' => true,
                    'inTable' => true,
                    'inCreateForm' => true,
                    'inEditForm' => true,
                    'inShowPage' => true,
                ],
                [
                    'name' => 'name',
                    'data' => 'name',
                    'display_value' => 'name',
                    'type' => 'string',
                    'validation' => 'required|string|max:255',
                    'label' => 'Name',
                    'required' => true,
                    'inTable' => true,
                    'inCreateForm' => true,
                    'inEditForm' => true,
                    'inShowPage' => true,
                ],
                
                
                

                
            ]
        ];
    }

    //untuk keluaran api
    public function transformed()
    {
        
        return [
            'id' => $this->id,
            // etc
        ];
    }

    public function getValidationRules(): array
    {
        $structure = $this->structure();

        $rules = [];

        foreach ($structure['columns'] as $column) {
            if (!empty($column['validation'])) {
                $rules[$column['name']] = $column['validation'];
            }
        }

        return $rules;
    }
}
