<?php

namespace App\Controllers\SalesContracts;

use App\Controllers\scheme\ControllerScheme;
use App\Models\AllocationsModel\AllocationsModel;
use App\Models\ContactProjectsModel\ContactProjectsModel;
use App\Models\CustomerContactInformationModel\CustomerContactInformationModel;
use App\Models\ParkingInventoryModel\ParkingInventoryModel;
use App\Models\PaymentMethodsModel\PaymentMethodsModel;
use App\Models\PaymentsModel\PaymentsModel;
use App\Models\SalesContractsModel\SalesContractsModel;
use App\Models\SalesplansModel\SalesplansModel;
use App\Models\SalesPlansProductsModel\SalesPlansProductsModel;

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
        // Parking Inventory

        $parkingInventory = ParkingInventoryModel::query()
            ->with(['parkingInventoryFile', 'plateInfo'])
            ->leftJoin('CarsBrand', 'CarsBrand.id', '=', 'ParkingInventory.car_brand_id')
            ->leftJoin('CarsGroup', 'CarsGroup.id', '=', 'ParkingInventory.car_group_id')
            ->leftJoin('CarsModel', 'CarsModel.id', '=', 'ParkingInventory.car_model_id')
            ->leftJoin('CarsTip', 'CarsTip.id', '=', 'ParkingInventory.car_tip_id')
            ->leftJoin('Conditions', 'Conditions.id', '=', 'ParkingInventory.condition_id')
            ->leftJoin('Parkings', 'Parkings.id', '=', 'ParkingInventory.parking_id')
            ->select(
                'ParkingInventory.*',
                'CarsBrand.title as brand_title',
                'CarsGroup.title as group_title',
                'CarsModel.title as model_title',
                'CarsTip.title as tip_title',
                'Conditions.condition_title',
                'Parkings.parking_title'
            )
            ->get();

        $parkingList = $parkingInventory
            ->unique('parking_id')
            ->values();


        // Sales Plans

        $salesPlans = SalesplansModel::query()
            ->where('status', 0)
            ->whereNull('deleted_at')
            ->where(function ($query) {

                $query->where(function ($q) {
                    $q->where('expire_type', 1)
                        ->where('expire_date', '>=', time())
                        ->where('available_quantity', '>', 0);

                })->orWhere(function ($q) {
                    $q->where('expire_type', 2)
                        ->where('expire_date', '>=', time());

                })->orWhere(function ($q) {
                    $q->where('expire_type', 3)
                        ->where('available_quantity', '>', 0);
                });

            })
            ->get();


        // Sales Plan Products

        $salesPlanProducts = SalesPlansProductsModel::query()
            ->leftJoin('SalesPlans', 'SalesPlans.id', '=', 'SalesPlansProducts.sales_plan_id')
            ->leftJoin('CarsBrand', 'CarsBrand.id', '=', 'SalesPlansProducts.car_brand_id')
            ->leftJoin('CarsGroup', 'CarsGroup.id', '=', 'SalesPlansProducts.car_group_id')
            ->leftJoin('CarsModel', 'CarsModel.id', '=', 'SalesPlansProducts.car_model_id')
            ->leftJoin('CarsTip', 'CarsTip.id', '=', 'SalesPlansProducts.car_tip_id')
            ->whereNull('SalesPlansProducts.deleted_at')
            ->whereNull('SalesPlans.deleted_at')
            ->whereIn('SalesPlansProducts.sales_plan_id', $salesPlans->pluck('id'))
            ->select(
                'SalesPlansProducts.*',
                'SalesPlans.sales_plan_title',
                'SalesPlans.sales_plan_serial_number',
                'CarsBrand.title as brand_title',
                'CarsGroup.title as group_title',
                'CarsModel.title as model_title',
                'CarsTip.title as tip_title'
            )
            ->get();


        // Contract Data

        $saleData = $this->defaultModel::query()->findOrFail($id);

        $projectData = ContactProjectsModel::query()
            ->find($saleData->contact_projects);


        // Customer Data

        $contactData = null;

        if ($projectData) {
            $contactData = CustomerContactInformationModel::query()
                ->with([
                    'ContactNumbers.phoneLabelData',
                    'companies'
                ])
                ->find($projectData->contact_id);
        }


        // Allocation Data

        $allocationData = AllocationsModel::query()
            ->where('sale_contract_id', $id)
            ->whereNull('deleted_at')
            ->first();

        if ($allocationData) {

            if ($allocationData->allocation_type == 2) {

                $allocationData->product = $parkingInventory->firstWhere(
                    'id',
                    $allocationData->allocation_reference_id
                );

            } elseif ($allocationData->allocation_type == 1) {

                $allocationData->product = $salesPlanProducts->firstWhere(
                    'id',
                    $allocationData->allocation_reference_id
                );

            }
        }


        // View

        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->setModel($saleData);

        view->ui([
            'js/SalesContracts/process-SalesContracts'
        ], [
            'css/SalesContracts/process-SalesContracts'
        ], [
            'projectData' => $projectData,
            'contactData' => $contactData,

            'paymentMethods' => PaymentMethodsModel::all(),

            'payments' => PaymentsModel::query()
                ->with(['paymentMethod'])
                ->where('sale_contract_id', $id)
                ->whereNull('deleted_at')
                ->get(),

            'totalApprovedPayment' => PaymentsModel::query()
                ->with(['paymentMethod'])
                ->where([
                    'sale_contract_id' => $id,
                    'payment_status' => 1
                ])
                ->whereNull('deleted_at')
                ->sum('payment_amount'),

            'parkingInventory' => $parkingInventory,
            'parkingList' => $parkingList,
            'salesPlans' => $salesPlans,
            'salesPlanProducts' => $salesPlanProducts,
            'allocationData' => $allocationData,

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


    public function addPayments()
    {
        try {
            $file = fileHelper->normalizeUploadedFiles('payments');
            $data = $this->requestArray();

            foreach ($data['payments'] as $key => $payment) {

                $add = PaymentsModel::query()->create([
                    'sale_contract_id' => $data['sale_contract_id'],
                    'payment_amount' => str_replace(',', '', $payment['payment_amount']),
                    'payment_date' => dateTimeHelper->convertDateToTimestamp($payment['payment_date']),
                    'payment_method_id' => $payment['payment_method_id'],
                    'payment_tracking_code' => $payment['payment_tracking_code'],
                    'payment_description' => $payment['payment_description'],
                    'user_id' => userObject()->userId,
                ]);

                if ($add && isset($file[$key])) {
                    $upload = fileHelper->uploadFileCustom('Payments', $file[$key], $add->id);
                    if ($upload) {
                        $add->payment_document = $upload;
                        $add->save();
                    }
                }
            }
            echo 'addPaymentsSuccessfully';

        } catch (\Throwable $e) {
            echo $e->getMessage();
        }
    }


    public function deleteOldPayments()
    {
        $id = $this->requestArray()['id'];
        $delete = PaymentsModel::query()->find($id);
        $delete->deleted_at = time();
        $delete->user_id = userObject()->userId;
        if ($delete->save()) {
            echo 'deleteOldPaymentsSuccessfully';
        } else {
            echo 'deleteOldPaymentsFailed';
        }
    }

    public function addAllocation()
    {
        $data = $this->requestArray();

        $oldAllocation = AllocationsModel::query()->where('sale_contract_id', $data['sale_contract_id'])->whereNull('deleted_at')->first();

        if ($oldAllocation) {
            echo 'addAllocationFailed';
            return;
        }

        $add = AllocationsModel::query()->create([
            'sale_contract_id' => $data['sale_contract_id'],
            'user_id' => userObject()->userId,
            'allocation_type' => $data['allocation_type'],
            'allocation_reference_id' => $data['allocation_reference_id'],
        ]);

        if ($add) {
            echo 'addAllocationSuccessfully';
        } else {
            echo 'addAllocationFailed';
        }
    }
    public function deleteOldAllocation()
    {
        $id = $this->requestArray()['id'];
        $delete = AllocationsModel::query()->find($id);
        $delete->deleted_at = time();
        $delete->user_id = userObject()->userId;

        if ($delete->save()) {
            echo 'deleteOldAllocationSuccessfully';
        } else {
            echo 'deleteOldAllocationFailed';
        }
    }
}
