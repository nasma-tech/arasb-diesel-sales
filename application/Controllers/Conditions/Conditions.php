<?php

namespace App\Controllers\Conditions;

use App\Controllers\scheme\ControllerScheme;
use App\Models\ConditionsModel\ConditionsModel;

class Conditions extends ControllerScheme
{
    const string singleName = 'وضعیت';
    const string pluralName = 'وضعیت‌ها';
    protected string $defaultModel = ConditionsModel::class;

    public function main()
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->ui([
            'vendors/js/tables/datatable/datatables.min',
            'vendors/js/tables/datatable/dataTables.bootstrap4.min',
            'vendors/js/tables/datatable/dataTables.buttons.min',
            'vendors/js/tables/datatable/buttons.html5.min',
            'vendors/js/tables/datatable/buttons.print.min',
            'vendors/js/tables/datatable/buttons.bootstrap.min',
            'vendors/js/tables/datatable/jszip.min',
            'vendors/js/tables/datatable/pdfmake.min',
            'vendors/js/tables/datatable/vfs_fonts',
            'vendors/js/tables/datatable/buttons.colVis.min',
            //'js/Conditions/Conditions'
        ],
            ['vendors/css/tables/datatable/datatables.min'],
            [
                'conditions' => ConditionsModel::all(),
            ])->display('Conditions/Conditions.tpl');
    }

    public function addIndex()
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->ui([
            //'js/Conditions/add-Conditions'
        ], [],
            [//vars
            ]
        )->display('Conditions/add-Conditions.tpl');
    }

    public function editIndex($id)
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        //name this model
        view->setModel(ConditionsModel::query()->findOrFail($id));
        view->ui([
            //'js/Conditions/edit-Conditions'
        ], [], [
            //var
        ])->display('Conditions/edit-Conditions.tpl');
    }
}
