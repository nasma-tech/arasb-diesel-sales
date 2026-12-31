<?php
namespace App\Controllers\Parkings;
use App\Controllers\scheme\ControllerScheme;
use App\Models\ParkingsModel\ParkingsModel;

class Parkings extends ControllerScheme{
        const string singleName = 'پارکینگ';
        const string pluralName = 'پارکینگ ها';
        protected string $defaultModel = ParkingsModel::class;
        
        public function main(){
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
            //'js/Parkings/Parkings'
        ],
            ['vendors/css/tables/datatable/datatables.min'],
            [
                'parkings' => ParkingsModel::all(),
                ])->display('Parkings/Parkings.tpl');
    }
    
        public function addIndex(){
                view->setPageTitle(self::pluralName);
                view->setSingleName(self::singleName);
                view->setPluralName(self::pluralName);
                view->ui([
                    //'js/Parkings/add-Parkings.tpl'
                ], [],
                    [//vars
                    ]
                )->display('Parkings/add-Parkings.tpl');
            }
            
        public function editIndex($id){
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        //name this model
        view->setModel(ParkingsModel::query()->findOrFail($id));
        view->ui([
            //'js/Parkings/edit-Parkings'
        ],[], [
        //var
        ])->display('Parkings/edit-Parkings.tpl');
    }
}
