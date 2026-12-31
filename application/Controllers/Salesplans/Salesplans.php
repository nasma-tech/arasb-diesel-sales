<?php

namespace App\Controllers\Salesplans;

use App\Controllers\scheme\ControllerScheme;
use App\Models\CarsBrandModel\CarsBrandModel;
use App\Models\CarsGroupModel\CarsGroupModel;
use App\Models\CarsModelModel\CarsModelModel;
use App\Models\CarsTipModel\CarsTipModel;
use App\Models\SalesplansModel\SalesplansModel;
use App\Models\SalesPlansProductsModel\SalesPlansProductsModel;
use App\Models\SupplierCompaniesModel\SupplierCompaniesModel;

class Salesplans extends ControllerScheme
{
    const string singleName = 'طرح فروش';
    const string pluralName = 'طرح های فروش';
    protected string $defaultModel = SalesplansModel::class;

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
            'js/Salesplans/Salesplans'
        ],
            ['vendors/css/tables/datatable/datatables.min'],
            [
                'salesPlans' => SalesplansModel::all()
            ])->display('Salesplans/Salesplans.tpl');
    }

    public function addIndex()
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->ui([
            'js/Salesplans/add-Salesplans'
        ], [],
            [
                'carGroups' => CarsGroupModel::all(),
                'supplierCompanies' => SupplierCompaniesModel::all()
            ]
        )->display('Salesplans/add-Salesplans.tpl');
    }

    public function add()
    {
        $this->validateCSRF();
        $data = $this->requestArray();
        $add = SalesplansModel::query()->create([
            'supplier_company_id' => $data['supplier_company_id'],
            'sales_plan_title' => $data['sales_plan_title'],
            'expire_date' => (($data['expire_date']) ? dateTimeHelper->convertDateToTimestamp($data['expire_date']) : null),
            'available_quantity' => (($data['available_quantity']) ? $data['available_quantity'] : null),
            'payment_method' => $data['payment_method'],
            'expire_type' => $data['expire_type'],
            'status' => $data['status'],
            'user_id' => userObject()->userId
        ]);
        if ($add) {
            foreach ($data['products'] as $product) {
                $addProduct = SalesPlansProductsModel::query()->create([
                    'sales_plan_id' => $add->id,
                    'car_group_id' => $product['car_group_id'],
                    'car_brand_id' => $product['car_brand_id'],
                    'car_model_id' => $product['car_model_id'],
                    'car_tip_id' => $product['car_tip_id'],
                ]);
            }
            if ($addProduct) {
                $upload = fileHelper->fileUpload('Salesplans', 'sales_plan_file', $add->id);
                if ($upload) {
                    $add->sales_plan_file = $upload;
                    $add->sales_plan_serial_number = jdate('Ym', time()) . $add->id;
                    if ($add->save()) {
                        $this->successCallBack('main');
                    } else {
                        $this->failedCallBack('main');
                    }
                }
            }
        }
    }

    public function editIndex($id)
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        //name this model
        view->setModel(SalesplansModel::query()
            ->with('products')
            ->find($id));
        view->ui([
            'js/Salesplans/add-Salesplans',
            'js/Salesplans/edit-Salesplans'
        ], [], [
            'carGroups' => CarsGroupModel::all(),
            'carBrands' => CarsBrandModel::all(),
            'carModels' => CarsModelModel::all(),
            'carTips' => CarsTipModel::all(),
            'supplierCompanies' => SupplierCompaniesModel::all()
        ])->display('Salesplans/edit-Salesplans.tpl');
    }

    public function edit($id)
    {
        $this->validateCSRF();

        $data = $this->requestArray();

        $connection = SalesplansModel::query()->getConnection();

        try {
            $connection->beginTransaction();

            $salesPlan = SalesplansModel::query()->find($id);

            if (!$salesPlan) {
                $connection->rollBack();
                $this->failedCallBack('/Salesplans/main');
                return;
            }

            $salesPlan->sales_plan_title = $data['sales_plan_title'];
            $salesPlan->supplier_company_id = $data['supplier_company_id'];
            $salesPlan->status = $data['status'];
            $salesPlan->expire_type = $data['expire_type'];
            $salesPlan->expire_date = (($data['expire_date']) ? dateTimeHelper->convertDateToTimestamp($data['expire_date']) : null);
            $salesPlan->available_quantity = (($data['available_quantity']) ? $data['available_quantity'] : null);
            $salesPlan->payment_method = $data['payment_method'];

            if (!$salesPlan->save()) {
                throw new \Exception();
            }

            $savedProductIds = [];

            foreach (($data['products'] ?? []) as $product) {

                $productModel = null;

                if (!empty($product['id'])) {
                    $productModel = SalesPlansProductsModel::query()
                        ->where('sales_plan_id', $id)
                        ->find($product['id']);
                }

                if (!$productModel) {
                    $productModel = new SalesPlansProductsModel();
                    $productModel->sales_plan_id = $id;
                }

                $productModel->car_group_id = $product['car_group_id'];
                $productModel->car_brand_id = $product['car_brand_id'];
                $productModel->car_model_id = $product['car_model_id'];
                $productModel->car_tip_id = $product['car_tip_id'];

                if (!$productModel->save()) {
                    throw new \Exception();
                }

                $savedProductIds[] = $productModel->id;
            }

            $deletedProducts = SalesPlansProductsModel::query()
                ->where('sales_plan_id', $id);

            if (count($savedProductIds)) {
                $deletedProducts->whereNotIn('id', $savedProductIds);
            }

            $deletedProducts->delete();

            if (!empty($_FILES['sales_plan_file']['name'])) {
                $upload = fileHelper->fileUpload(
                    'Salesplans',
                    'sales_plan_file',
                    $salesPlan->id
                );

                if (!$upload) {
                    throw new \Exception();
                }

                $salesPlan->sales_plan_file = $upload;

                if (!$salesPlan->save()) {
                    throw new \Exception();
                }
            }

            $connection->commit();

            $this->successCallBack('/Salesplans/main');

        } catch (\Throwable $e) {

            $connection->rollBack();

            $this->failedCallBack('/Salesplans/main');
        }
    }

    public function changeStatus()
    {
        $id = $this->requestArray()['id'];
        $changeStatus = SalesplansModel::query()->find($id);
        $status = (($changeStatus->status == 0) ? 1 : 0);
        if (!$changeStatus) {
            echo json_encode(['massage' => 'notFound', 'status' => $status], JSON_UNESCAPED_UNICODE);
        }
        $changeStatus->status = $status;
        if ($changeStatus->save()) {
            echo json_encode(['massage' => 'success', 'status' => $status], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['massage' => 'failed', 'status' => $status], JSON_UNESCAPED_UNICODE);
        }
    }


    public function activeSalesplans()
    {
        $data = $this->requestArray();

        $salesplans = SalesplansModel::query()
            ->where('status', 0)
            ->whereHas('products', function ($query) use ($data) {
                $query->where('car_group_id', $data['car_group_id'])
                    ->where('car_brand_id', $data['car_brand_id'])
                    ->where('car_model_id', $data['car_model_id'])
                    ->where('car_tip_id', $data['car_tip_id']);
            })
            ->get();
        $html = '
        <table class="table table-bordered table-striped text-center shadow">
            <thead class="thead-dark">
                <tr>
                    <th class="border">ردیف</th>
                    <th class="border">شماره سریال طرح</th>
                    <th class="border">شرکت تأمین‌کننده</th>
                    <th class="border">فایل طرح فروش</th>
                </tr>
            </thead>
            <tbody>
    ';

        if ($salesplans->count()) {
            foreach ($salesplans as $key => $salesplan) {
                $supplierCompanies = SupplierCompaniesModel::query()->find($salesplan->supplier_company_id)->company_name;
                $html .= '
                <tr>
                    <td>' . ($key + 1) . '</td>
                    <td>' . htmlspecialchars($salesplan->sales_plan_serial_number ?? '') . '</td>
                    <td>' . htmlspecialchars($supplierCompanies ?? '') . '</td>
                    <td>
                        <a href="' . htmlspecialchars('/Storage/Salesplans/' . $salesplan->id . '/' . $salesplan->sales_plan_file ?? '') . '" target="_blank">
                            مشاهده فایل
                        </a>
                    </td>
                </tr>
            ';
            }
        } else {
            $html .= '
            <tr>
                <td colspan="4">طرح فروشی برای این خودرو ثبت نشده است.</td>
            </tr>
        ';
        }

        $html .= '
            </tbody>
        </table>
    ';

        echo $html;
        exit;
    }
}
