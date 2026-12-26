<?php

namespace App\Controllers\SalesContracts;

use App\Controllers\scheme\ControllerScheme;
use App\Models\ContactProjectsModel\ContactProjectsModel;
use App\Models\CustomerContactInformationModel\CustomerContactInformationModel;
use App\Models\SalesContractsModel\SalesContractsModel;

class SalesContracts extends ControllerScheme
{
    const string singleName = 'قرارداد فروش';
    const string pluralName = 'قرارداد های فروش';
    protected string $defaultModel = SalesContractsModel::class;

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
            //'js/SalesContracts/SalesContracts'
        ],
            ['vendors/css/tables/datatable/datatables.min'],
            [
                'list' => SalesContractsModel::query()->with(['project'])->get()
            ])->display('SalesContracts/SalesContracts.tpl');
    }

    public function addIndex()
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->ui([
            //'js/SalesContracts/add-SalesContracts'
        ], [],
            [
                'projectCodes' => ContactProjectsModel::query()->where('user_id', userObject()->userId)->get(),
            ]
        )->display('SalesContracts/add-SalesContracts.tpl');
    }

    public function editIndex($id)
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        //name this model
        view->setModel();
        view->ui([
            //'js/SalesContracts/edit-SalesContracts'
        ], [], [
            //var
        ])->display('SalesContracts/edit-SalesContracts.tpl');
    }

    public function SalesProcess($id)
    {
        $saleData = $this->defaultModel::query()->findOrFail($id);
        $projectData = ContactProjectsModel::query()->find($saleData->contact_projects);
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->setModel($this->defaultModel::query()->findOrFail($id));
        view->ui([
            'js/SalesContracts/process-SalesContracts'
        ], [
            'css/SalesContracts/process-SalesContracts'
        ], [
            'projectData' => $projectData,
            'contactData' => CustomerContactInformationModel::query()->find($projectData->contact_id)
        ])->display('SalesContracts/process-SalesContracts.tpl');
    }

    public function convertToContract()
    {
        $id = $this->requestArray()['id'];
        $contactId = $this->requestArray()['contact'];

        $add = SalesContractsModel::query()->create([
            'contact_projects' => $id,
            'user_id' => userObject()->userId
        ]);
        if ($add) {
            $this->successCallBack('/CustomerContactInformation/contactDetail/' . $contactId, 'پروژه با موفقیت به قرارداد تبدیل شد');
        } else {
            $this->failedCallBack('/CustomerContactInformation/contactDetail/' . $contactId, 'تبدیل به قرارداد با شکست مواجه شد');
        }
    }
}
