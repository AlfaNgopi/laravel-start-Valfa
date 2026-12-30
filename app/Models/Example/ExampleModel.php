<?php

namespace App\Models\Example;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


// this is not real Model, just a template structure for copy paste purposes
class ExampleModel extends Model
{
    // use SoftDeletes;
    protected $table = 'example_models';
    protected $fillable = [
        'name',
        'description',
        'date',
        'number',
        'enum',
        'foreign_id',
        'hasmany',
    ];

    public function structure()
    {
        return [
            'parent' => null,
            'table' => 'example_models',
            'title' => 'Example Model',
            'table_has_actions' => true,
            'table_has_timestamps' => true,
            'canCreate' => true,

            'columns' => [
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
                [
                    'name' => 'description',
                    'data' => 'description',
                    'display_value' => 'description',
                    'type' => 'text',
                    'validation' => 'required|string|max:255',
                    'label' => 'Description',
                    'required' => true,
                    'inTable' => true,
                    'inCreateForm' => true,
                    'inEditForm' => true,
                    'inShowPage' => true,
                ],
                [
                    'name' => 'date',
                    'data' => 'date',
                    'display_value' => 'date',
                    'type' => 'date',
                    'validation' => 'required|date',
                    'label' => 'Date',
                    'required' => false,
                    'inTable' => true,
                    'inCreateForm' => true,
                    'inEditForm' => true,
                    'inShowPage' => true,
                ],
                [
                    'name' => 'number',
                    'data' => 'number',
                    'display_value' => 'number',
                    'type' => 'number',
                    'validation' => 'required|integer|min:0',
                    'label' => 'Number',
                    'required' => false,
                    'inTable' => false,
                    'inCreateForm' => true,
                    'inEditForm' => true,
                    'inShowPage' => true,
                ],
                [
                    'name' => 'enum',
                    'data' => 'enum',
                    'display_value' => 'enum',
                    'type' => 'enum',
                    'validation' => 'nullable|in:option1,option2,option3',
                    'label' => 'Enum',
                    'options' => ['option1', 'option2', 'option3'],
                    'required' => false,
                    'inTable' => true,
                    'inCreateForm' => true,
                    'inEditForm' => true,
                    'inShowPage' => true,
                ],
                [
                    'name' => 'checkbox',
                    'data' => 'checkbox',
                    'display_value' => 'checkbox',
                    'type' => 'checkbox',
                    'validation' => 'nullable|boolean',
                    'label' => 'checkbox',
                    'required' => false,
                    'inTable' => true,
                    'inCreateForm' => true,
                    'inEditForm' => true,
                    'inShowPage' => true,
                ],
                // [
                //     'name' => 'example_model_id',
                //     'data' => 'exampleModel.name',
                //     'display_value' => 'exampleModels.name',
                //     'type' => 'select',
                //     'validation' => 'nullable|exists:example_models,id',
                //     'label' => 'Example Model',
                //     'options' => ExampleModel::all()->pluck('name', 'id')->toArray(),
                //     'required' => false,
                //     'inTable' => true,
                //     'inCreateForm' => true,
                //     'inEditForm' => true,
                //     'inShowPage' => true,
                // ],

                [
                    'name' => 'hasmany',
                    'data' => 'hasmany',
                    'display_value' => 'hasmany',
                    'type' => 'many-to-many',
                    'validation' => 'nullable|array',
                    'label' => 'Has Many',
                    'options' => Many::all()->pluck('name', 'id')->toArray(),
                    'option_value' => 'id',
                    'option_label' => 'name',
                    'required' => false,
                    'inTable' => false,
                    'inCreateForm' => true,
                    'inEditForm' => true,
                    'inShowPage' => true,
                ],
            ]
        ];
    }

    //relasi
    public function exampleModel()
    {
        return $this->belongsTo(ExampleModel::class, 'example_model_id');
    }
    
    public function manys()
    {
        return $this->belongsToMany(Many::class, 'example_manys', 'example_model_id', 'many_id');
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
