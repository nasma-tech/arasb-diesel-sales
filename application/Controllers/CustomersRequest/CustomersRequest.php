<?php

namespace App\Controllers\CustomersRequest;

use App\Controllers\scheme\ControllerScheme;
use App\Models\CustomersRequestDocumentsModel\CustomersRequestDocumentsModel;
use App\Models\CustomersRequestModel\CustomersRequestModel;
use Packages\Helpers\FileHelper;

class CustomersRequest extends ControllerScheme
{
    const string singleName = 'درخواست مشتری';
    const string pluralName = 'درخواست های مشتریان';
    protected string $defaultModel = CustomersRequestModel::class;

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
            //'js/CustomersRequest/CustomersRequest'
        ],
            ['vendors/css/tables/datatable/datatables.min'],
            [
                'customersRequestsData' => CustomersRequestModel::all(),
            ])->display('CustomersRequest/CustomersRequest.tpl');
    }

    public function addIndex()
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->ui([
            'js/CustomersRequest/add-CustomersRequest'
        ], [],
            [

            ]
        )->display('CustomersRequest/add-CustomersRequest.tpl');
    }

    public function add()
    {
        $data = $this->requestArray();
        $add = CustomersRequestModel::query()->create([
            'request_type' => $data['request_type'],
            'customer_fullname' =>  $data['customer_fullname'],
            'customer_number' =>  $data['customer_number'],
            'customer_product' =>  $data['customer_product'],
            'customer_address' =>  $data['customer_address'],
            'requester' =>  $data['requester'],
            'chassis_number' =>  $data['chassis_number'],
            'request_basin' =>  $data['request_basin'],
            'request_description' => $data['request_description'] ,
            'user_id' =>  userObject()->userId,
        ]);
        if ($add) {
            $upload = fileHelper->uploadMultipleFiles('CustomersRequest',fileHelper->normalizeUploadedFiles('complaint_document'),$add->id);
            $success = true;
            foreach ($upload as $file) {
                $uploadFiles = CustomersRequestDocumentsModel::query()->create([
                    'customer_request_id' => $add->id,
                    'document_name' => $file['name']
                ]);
                if (!$uploadFiles) {
                    $success = false;
                }
            }
            if ($success) {
                $this->successCallBack('/CustomersRequest/main');
            }else{
                $this->failedCallBack('/CustomersRequest/main');
            }
        }
    }

    public function editIndex($id)
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        //name this model
        view->setModel(CustomersRequestModel::query()->find($id));
        view->ui([
            'js/CustomersRequest/edit-CustomersRequest'
        ], [], [
            //var
        ])->display('CustomersRequest/edit-CustomersRequest.tpl');
    }
}
