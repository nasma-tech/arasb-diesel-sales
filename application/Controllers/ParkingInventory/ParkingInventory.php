<?php

namespace App\Controllers\ParkingInventory;

use App\Controllers\CarsModel\CarsModel;
use App\Controllers\scheme\ControllerScheme;
use App\Models\CarsBrandModel\CarsBrandModel;
use App\Models\CarsGroupModel\CarsGroupModel;
use App\Models\CarsModelModel\CarsModelModel;
use App\Models\CarsTipModel\CarsTipModel;
use App\Models\ConditionsModel\ConditionsModel;
use App\Models\ParkingInventoryFilesModel\ParkingInventoryFilesModel;
use App\Models\ParkingInventoryModel\ParkingInventoryModel;
use App\Models\ParkingsModel\ParkingsModel;
use App\Models\PlateInfoModel\PlateInfoModel;
use Packages\Helpers\FileHelper;

class ParkingInventory extends ControllerScheme
{
    const string singleName = 'موجودی پارکینگ';
    const string pluralName = 'موجودی پارکینگ ها';
    protected string $defaultModel = ParkingInventoryModel::class;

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
            //'js/ParkingInventory/ParkingInventory'
        ],
            ['vendors/css/tables/datatable/datatables.min'],
            [
                'parkingInventories' => ParkingInventoryModel::all(),
                'carsGroups' => new CarsGroupModel(),
                'carsBrand' => new CarsBrandModel(),
                'carsModel' => new CarsModelModel(),
                'carsTip' => new CarsTipModel(),
            ])->display('ParkingInventory/ParkingInventory.tpl');
    }

    public function addIndex()
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->ui([
            'js/ParkingInventory/add-ParkingInventory',
            'js/CustomerContactInformation/ContactProject',

        ], [],
            [
                'carGroups' => CarsGroupModel::all(),
                'parkings' => ParkingsModel::all(),
                'conditions' => ConditionsModel::all(),
                'owner_type_option' => [1=>'شرکت' ,2=>'مشتری',3=>'امانی (همکار)'],
                'plate_letters' => ['الف','ب','ج','د','س','ص','ط','ق','ل','م','ن','و','ه','ی']
            ]
        )->display('ParkingInventory/add-ParkingInventory.tpl');
    }

    public function add()
    {
        $this->validateCSRF();
        $fileHelper = new FileHelper();
        $data = $this->requestArray();

        $add = ParkingInventoryModel::query()->create([
            'chassis_number' => $data['chassis_number'],
            'car_group_id' => $data['car_group_id'],
            'car_brand_id' => $data['car_brand_id'],
            'car_model_id' => $data['car_model_id'],
            'owner_type' => $data['owner_type'],
            'car_tip_id' => $data['car_tip_id'],
            'parking_id' => $data['parking_id'],
            'price_amount' => str_replace(',', '', $data['price_amount']),
            'production_year' => $data['production_year'],
            'car_mileage' => str_replace(',', '', $data['car_mileage']),
            'condition_id' => $data['condition_id'],
            'description' => $data['description'],
            'user_id' => userObject()->userId,
            'exit_status' => 0,
            'has_plate' => $data['has_plate'],

        ]);
        if (!$add) {
            $this->failedCallBack('/ParkingInventory/addIndex', 'مشکلی در ثبت پیش آمد');
        }
        $upload = $fileHelper->uploadMultipleFiles('ParkingInventoryFiles', $fileHelper->normalizeUploadedFiles('pictures'), $add->id);
        if ($upload != null) {
            $this->failedCallBack('/ParkingInventory/addIndex', 'مشکلی در آپلود فایل ها پیش آمد');
        }
        if ( $data['has_plate'] == 0){
            $addPlate = PlateInfoModel::query()->create([
                'parking_inventory_id' => $add->id,
                'plate_first_number' => $data['plate_first_number'],
                'plate_letter' => $data['plate_letter'],
                'plate_second_number' => $data['plate_second_number'],
                'plate_city' => $data['plate_city'],
                'user_id' => userObject()->userId,
            ]);
            if (!$addPlate) {
                $this->failedCallBack('/ParkingInventory/addIndex', 'در ثبت پلاک مشکلی در ثبت پیش آمد');
            }
        }
        foreach ($upload as $key => $file) {
            $addFiles = ParkingInventoryFilesModel::query()->create([
                'parking_inventory_id' => $add->id,
                'parking_title' => $data['pictureTitle'][$key],
                'parking_file' => $file['name'],
            ]);
            if (!$addFiles) {
                $this->failedCallBack('/ParkingInventory/addIndex', 'مشکلی در آپلود فایل ها پیش آمد');

            }
        }
        $this->successCallBack('/ParkingInventory/main');
    }

    public function editIndex($id)
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->setModel(ParkingInventoryModel::query()->with(['plateInfo','parkingInventoryFile'])->find($id));
        view->ui([
            'js/ParkingInventory/add-ParkingInventory'
        ], [], [
            'carGroups' => CarsGroupModel::all(),
            'carBrands' => CarsBrandModel::all(),
            'carModels' => CarsModelModel::all(),
            'carTips' => CarsTipModel::all(),
            'parkings' => ParkingsModel::all(),
            'conditions' => ConditionsModel::all(),
            'owner_type_option' => [1=>'شرکت' ,2=>'مشتری',3=>'امانی (همکار)'],
            'plate_letters' => ['الف','ب','ج','د','س','ص','ط','ق','ل','م','ن','و','ه','ی']
        ])->display('ParkingInventory/edit-ParkingInventory.tpl');
    }




    public function edit($id)
    {
        $this->validateCSRF();

        $data = $this->requestArray();
        $fileHelper = new FileHelper();
        $connection = ParkingInventoryModel::query()->getConnection();

        try {
            $connection->beginTransaction();

            $parkingInventory = ParkingInventoryModel::query()->find($id);

            if (!$parkingInventory) {
                throw new \Exception('خودرو پیدا نشد');
            }

            $update = $parkingInventory->update([
                'chassis_number' => $data['chassis_number'],
                'car_group_id' => $data['car_group_id'],
                'car_brand_id' => $data['car_brand_id'],
                'car_model_id' => $data['car_model_id'],
                'car_tip_id' => $data['car_tip_id'],
                'parking_id' => $data['parking_id'],
                'price_amount' => str_replace(',', '', $data['price_amount']),
                'owner_type' => $data['owner_type'],
                'production_year' => $data['production_year'],
                'car_mileage' => str_replace(',', '', $data['car_mileage']),
                'condition_id' => $data['condition_id'],
                'description' => $data['description'],
            ]);

            if (!$update) {
                throw new \Exception('خطا در ویرایش اطلاعات خودرو');
            }

            PlateInfoModel::query()->updateOrCreate(
                ['parking_inventory_id' => $id],
                [
                    'plate_first_number' => $data['plate_first_number'],
                    'plate_letter' => $data['plate_letter'],
                    'plate_second_number' => $data['plate_second_number'],
                    'plate_city' => $data['plate_city'],
                    'user_id' => userObject()->userId,
                ]
            );

            $pictureFileIds = array_map(
                'intval',
                $data['pictureFileIds'] ?? []
            );

            $oldFiles = ParkingInventoryFilesModel::query()
                ->where('parking_inventory_id', $id)
                ->whereNull('deleted_at')
                ->get();

            foreach ($oldFiles as $file) {
                if (in_array((int) $file->id, $pictureFileIds, true)) {
                    $file->update([
                        'parking_title' => $data['pictureTitle'][$file->id] ?? $file->parking_title,
                    ]);
                } else {
                    $file->update([
                        'deleted_at' => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            $newFiles = $fileHelper->normalizeUploadedFiles('pictures');

            if (!empty($newFiles)) {
                $upload = $fileHelper->uploadMultipleFiles(
                    'ParkingInventoryFiles',
                    $newFiles,
                    $id
                );

                if ($upload === null || $upload === false) {
                    throw new \Exception('خطا در آپلود عکس‌های جدید');
                }

                $newPictureTitles = array_values(
                    array_diff_key(
                        $data['pictureTitle'] ?? [],
                        array_flip($pictureFileIds)
                    )
                );

                foreach ($upload as $key => $file) {
                    $addFiles = ParkingInventoryFilesModel::query()->create([
                        'parking_inventory_id' => $id,
                        'parking_title' => $newPictureTitles[$key] ?? '',
                        'parking_file' => $file['name'],
                    ]);

                    if (!$addFiles) {
                        throw new \Exception('خطا در ثبت اطلاعات عکس جدید');
                    }
                }
            }

            $connection->commit();

        } catch (\Throwable $e) {
            if ($connection->transactionLevel() > 0) {
                $connection->rollBack();
            }

            $this->failedCallBack(
                '/ParkingInventory/editIndex/' . $id,
                $e->getMessage()
            );

            return;
        }

        $this->successCallBack('/ParkingInventory/main');
    }





    public function parkingInventoryInquiry()
    {
        $data = $this->requestArray();

        $cars = ParkingInventoryModel::query()
            ->where('car_group_id', $data['car_group_id'])
            ->where('car_brand_id', $data['car_brand_id'])
            ->where('car_model_id', $data['car_model_id'])
            ->where('car_tip_id', $data['car_tip_id'])
            ->where('exit_status', 0)
            ->get();

        $html = '
        <table class="table table-bordered table-striped text-center shadow">
            <thead class="thead-dark">
                <tr>
                    <th class="border">ردیف</th>
                    <th class="border">کارکرد</th>
                    <th class="border">مدل</th>
                </tr>
            </thead>
            <tbody>
    ';


        if ($cars->isNotEmpty()) {
            foreach ($cars as $key => $car) {
                $html .= '
                <tr>
                    <td>' . ($key + 1) . '</td>
                    <td>' . number_format($car->car_mileage) . '</td>
                    <td>' . $car->production_year . '</td>
                </tr>
            ';
            }
        } else {
            $html .= '
            <tr>
                <td colspan="4">خودرویی در پارکینگ موجود نیست.</td>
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
