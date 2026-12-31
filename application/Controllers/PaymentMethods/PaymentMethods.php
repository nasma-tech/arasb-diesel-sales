<?php
namespace App\Controllers\PaymentMethods;
use App\Controllers\scheme\ControllerScheme;
use App\Models\PaymentMethodsModel\PaymentMethodsModel;

class PaymentMethods extends ControllerScheme{
        const string singleName = 'روش پرداخت';
        const string pluralName = 'روش های پرداخت';
        protected string $defaultModel = PaymentMethodsModel::class;
        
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
            //'js/PaymentMethods/PaymentMethods'
        ],
            ['vendors/css/tables/datatable/datatables.min'],
            [
            'methods' => PaymentMethodsModel::all(),
                ])->display('PaymentMethods/PaymentMethods.tpl');
    }
    
        public function addIndex(){
                view->setPageTitle(self::pluralName);
                view->setSingleName(self::singleName);
                view->setPluralName(self::pluralName);
                view->ui([
                    //'js/PaymentMethods/add-PaymentMethods'
                ], [],
                    [//vars
                    ]
                )->display('PaymentMethods/add-PaymentMethods.tpl');
            }
            
        public function editIndex($id){
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        //name this model
        view->setModel($this->defaultModel::find($id));
        view->ui([
            //'js/PaymentMethods/edit-PaymentMethods'
        ],[], [
        //var
        ])->display('PaymentMethods/edit-PaymentMethods.tpl');
    }
}
