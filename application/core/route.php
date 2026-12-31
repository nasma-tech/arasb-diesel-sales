<?php

use App\Controllers\auth\auth;
use App\Controllers\CartableDefinition\cities\cities;
use App\Controllers\colors\colors;
use App\Controllers\countries\countries;
use App\Controllers\CustomerContactInformation\CustomerContactInformation;
use App\Controllers\dashboard\dashboard;
use App\Controllers\login\login;
use App\Controllers\login\MenuList\MenuList;
use App\Controllers\roles\roles;
use App\Controllers\states\states;
use App\Controllers\Units\Units;
use App\Controllers\users\users;
use App\Controllers\WorkGroups\WorkGroups;
use Packages\View\handleHttpErrorView;


$router = new \Bramus\Router\Router();


//baseRoute
$router->before('GET|POST', '/.*', function () {
    $freeRoutes = ['/login', '/auth/authentication', '/checkDevice', '/webApi'];
    $uri = strtok($_SERVER['REQUEST_URI'], '?');
    $isFree = in_array($uri, $freeRoutes) || str_starts_with($uri, '/webApi');
    if (!isset($_SESSION['userId']) && !$isFree) {
        if (isAjaxRequest()) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'unauthorized']);
        } else {
            header('Location:/login');
        }
        exit();
    }
});


$router->get('/', function () {
    header('location: /dashboard/main');
});
$router->set404(function () {
    if (isAjaxRequest()) {
        http_response_code(404);
    } else {
        handleHttpErrorView::handle(404);
    }
});
$router->get('/login', function () {
    $main = new login();
    $main->main();
});
$router->get('/logout', function () {
    session_destroy();
    header('location:/login');
});
$router->get('/notAccess', function () {
    handleHttpErrorView::handle(403);
});
$router->get('/Profile', function () {
    view->ui()->display('view/Profile/Profile.tpl');
});

//baseRoute
$router->mount('/auth', function () use ($router) {
    dynamicRoute($router, auth::class, [
        [
            'method' => 'POST',
            'path' => '/authentication',
            'action' => 'authentication'
        ]
    ]);
});
$router->mount('/dashboard', function () use ($router) {
    dynamicRoute($router, dashboard::class);
});
$router->mount('/users', function () use ($router) {
    dynamicRoute($router, users::class, [
        [
            'method' => 'GET',
            'path' => '/getUsersForm',
            'action' => 'getUsersForm'
        ],
        [
            'method' => 'GET',
            'path' => '/getUserOptions',
            'action' => 'getUserOptions'
        ]
    ]);
});
$router->mount('/roles', function () use ($router) {
    dynamicRoute($router, roles::class);
});
$router->mount('/MenuList', function () use ($router) {
    dynamicRoute($router, MenuList::class, [
        [
            'method' => 'POST',
            'path' => 'getIconsList',
            'action' => 'getIconsList'
        ]
    ]);
});
$router->mount('/countries', function () use ($router) {
    dynamicRoute($router, countries::class);
});
$router->mount('/states', function () use ($router) {
    dynamicRoute($router, states::class, [
        [
            'method' => 'GET',
            'path' => '/getMapInfo',
            'action' => 'getMapInfo'
        ],
        [
            'method' => 'GET',
            'path' => '/getStates',
            'action' => 'getStates'
        ]
    ]);
});
$router->mount('/cities', function () use ($router) {
    dynamicRoute($router, cities::class, [
        [
            'method' => 'GET',
            'path' => '/getFilterCities',
            'action' => 'getFilterCities'
        ],
        [
            'method' => 'GET',
            'path' => '/getMapInfo',
            'action' => 'getMapInfo'
        ]
    ]);
});
$router->mount('/Units', function () use ($router) {
    dynamicRoute($router, Units::class, [
        [
            'method' => 'GET',
            'path' => "/findOneFilterUnit",
            'action' => 'findOneFilterUnit'
        ],
        [
            'method' => 'GET',
            'path' => "/getUnits",
            'action' => 'getUnits'
        ]
    ]);
});
$router->mount('/colors', function () use ($router) {
    dynamicRoute($router, colors::class);
});
$router->mount('/CartableDefinition', function () use ($router) {
    dynamicRoute($router, App\Controllers\CartableDefinition\CartableDefinition::class, [
        [
            'method' => 'POST',
            'path' => '/getPermissionList',
            'action' => 'getPermissionList'
        ]
    ]);
});
//baseRoute

$router->mount('/IssuingPlace', function () use ($router) {
    dynamicRoute($router, App\Controllers\IssuingPlace\IssuingPlace::class, [
        [
            'method' => 'GET',
            'path' => '/filter',
            'action' => 'filter'
        ]
    ]);
});
$router->mount('/CustomerContactInformation', function () use ($router) {
    dynamicRoute($router, CustomerContactInformation::class, [
        [
            'method' => 'GET',
            'path' => '/contactDetail(/\d+)?',
            'action' => 'contactDetail'
        ],
        [
            'method' => 'GET',
            'path' => '/contactDetailCall(/\w+)?',
            'action' => 'contactDetailCall'
        ]
    ]);
});

$router->mount('/UserContactTypes', function () use ($router) {
    dynamicRoute($router, App\Controllers\UserContactTypes\UserContactTypes::class);
});

$router->mount('/ContactsGroup', function () use ($router) {
    dynamicRoute($router, App\Controllers\ContactsGroup\ContactsGroup::class, [
        [
            'method' => 'GET',
            'path' => "/getContactsGroup",
            'action' => 'getContactsGroup'
        ]
    ]);
});

$router->mount('/ContactAcquisitionSources', function () use ($router) {
    dynamicRoute($router, App\Controllers\ContactAcquisitionSources\ContactAcquisitionSources::class, [
        [
            'method' => 'GET',
            'path' => "/getContactAcquisitionSources",
            'action' => 'getContactAcquisitionSources'
        ]
    ]);
});
$router->mount('/ContactPhoneLabel', function () use ($router) {
    dynamicRoute($router, App\Controllers\ContactPhoneLabel\ContactPhoneLabel::class, [
        [
            'method' => 'GET',
            'path' => "/getContactPhoneLabel",
            'action' => 'getContactPhoneLabel'
        ]
    ]);
});
$router->mount('/IndustryType', function () use ($router) {
    dynamicRoute($router, App\Controllers\IndustryType\IndustryType::class);
});
$router->mount('/CarsGroup', function () use ($router) {
    dynamicRoute($router, App\Controllers\CarsGroup\CarsGroup::class, [
        [
            'method' => 'GET',
            'path' => "/getCarGroups",
            'action' => 'getCarGroups'
        ]
    ]);
});
$router->mount('/CarsBrand', function () use ($router) {
    dynamicRoute($router, App\Controllers\CarsBrand\CarsBrand::class, [
        [
            'method' => 'GET',
            'path' => "/getCarBrands",
            'action' => 'getCarBrands'
        ]
    ]);
});
$router->mount('/CarsModel', function () use ($router) {
    dynamicRoute($router, App\Controllers\CarsModel\CarsModel::class, [
        [
            'method' => 'GET',
            'path' => "/getCarModel",
            'action' => 'getCarModel'
        ]
    ]);
});
$router->mount('/CarsTip', function () use ($router) {
    dynamicRoute($router, App\Controllers\CarsTip\CarsTip::class, [
        [
            'method' => 'GET',
            'path' => "/getCarTips",
            'action' => 'getCarTips'
        ]
    ]);
});
$router->mount('/FollowUpActionsTitle', function () use ($router) {
    dynamicRoute($router, App\Controllers\FollowUpActionsTitle\FollowUpActionsTitle::class);
});
$router->mount('/ContactPhones', function () use ($router) {
    dynamicRoute($router, App\Controllers\ContactPhones\ContactPhones::class,[
        [
            'method' => 'GET',
            'path' => "/checkPhoneNumber",
            'action' => 'checkPhoneNumber'
        ]
    ]);
});
$router->mount('/Companies', function () use ($router) {
    dynamicRoute($router, App\Controllers\Companies\Companies::class);
});
$router->mount('/ContactProjects', function () use ($router) {
    dynamicRoute($router, App\Controllers\ContactProjects\ContactProjects::class, [
        [
            'method' => 'GET',
            'path' => "/ContactProjectDetail(/\d+)",
            'action' => 'ContactProjectDetail'
        ]
    ]);
});
$router->mount('/ContactProjectsFollowUp', function () use ($router) {
    dynamicRoute($router, App\Controllers\ContactProjectsFollowUp\ContactProjectsFollowUp::class, [
        [
            'method' => 'POST',
            'path' => '/followUpActionSubmit',
            'action' => 'followUpActionSubmit'
        ]
    ]);
});
$router->mount('/SocialNetworksList', function () use ($router) {
    dynamicRoute($router, App\Controllers\SocialNetworksList\SocialNetworksList::class, [
        [
            'method' => 'GET',
            'path' => "/getSocialNetworkList",
            'action' => 'getSocialNetworkList'
        ]
    ]);
});
$router->mount('/PurchaseReluctanceFollowup', function () use ($router) {
    dynamicRoute($router, App\Controllers\PurchaseReluctanceFollowup\PurchaseReluctanceFollowup::class, [
        [
            'method' => 'POST',
            'path' => "/referralFollowUp",
            'action' => 'referralFollowUp'
        ]
    ]);
});
$router->mount('/CustomersRequest', function () use ($router) {
    dynamicRoute($router, App\Controllers\CustomersRequest\CustomersRequest::class);
});
$router->mount('/Fishbone', function () use ($router) {
    dynamicRoute($router, App\Controllers\Fishbone\Fishbone::class);
});
$router->mount('/ContactChannel', function () use ($router) {
    dynamicRoute($router, App\Controllers\ContactChannel\ContactChannel::class);
});
$router->mount('/Parkings', function () use ($router) {
    dynamicRoute($router, App\Controllers\Parkings\Parkings::class);
});
$router->mount('/ParkingInventory', function () use ($router) {
    dynamicRoute($router, App\Controllers\ParkingInventory\ParkingInventory::class , [
        [
            'method' => 'POST',
            'path' => "/parkingInventoryInquiry",
            'action' => 'parkingInventoryInquiry'
        ]
    ]);
});
$router->mount('/Conditions', function () use ($router) {
    dynamicRoute($router, App\Controllers\Conditions\Conditions::class);
});
$router->mount('/Salesplans', function () use ($router) {
    dynamicRoute($router, App\Controllers\Salesplans\Salesplans::class ,[
        [
            'method' => 'POST',
            'path' => "changeStatus",
            'action' => 'changeStatus'
        ],
        [
            'method' => 'POST',
            'path' => "/activeSalesplans",
            'action' => 'activeSalesplans'
        ]
    ]);
});
$router->mount('/Exits', function () use ($router) {
    dynamicRoute($router, App\Controllers\Exits\Exits::class);
});
$router->mount('/SalesContracts', function () use ($router) {
    dynamicRoute($router, App\Controllers\SalesContracts\SalesContracts::class,[
        [
            'method' => 'POST',
            'path' => "/convertToContract",
            'action' => 'convertToContract'
        ],
        [
            'method' => 'POST',
            'path' => "/addPayments",
            'action' => 'addPayments'
        ],
        [
            'method' => 'GET',
            'path' => "/SalesProcess(/\d+)",
            'action' => 'SalesProcess'
        ]
    ]);
});
$router->mount('/salesTeam', function () use ($router) {
    dynamicRoute($router, App\Controllers\salesTeam\salesTeam::class, [
        [
            'method' => 'GET',
            'path' => "/permissions/(\d+)",
            'action' => 'permissionIndex'
        ],
        [
            'method' => 'GET',
            'path' => "/getSalesTeamPermissionBradsByteam/(\d+)",
            'action' => 'getSalesTeamPermissionBradsByteam'
        ],
        [
            'method' => 'POST',
            'path' => "/getSalePermissionBrands",
            'action' => 'getSalePermissionBrands'
        ],
        [
            'method' => 'POST',
            'path' => "/getSalePermissionProducts",
            'action' => 'getSalePermissionProducts'
        ],
        [
            'method' => 'POST',
            'path' => "/getSalePermissionProductsForTeam",
            'action' => 'getSalePermissionProductsForTeam'
        ],
        [
            'method' => 'GET',
            'path' => "/addGroupIndex",
            'action' => 'addGroupIndex'
        ],
        [
            'method' => 'POST',
            'path' => "/addGroup",
            'action' => 'addGroup'
        ],
        [
            'method' => 'GET',
            'path' => "/getGroupData/(\d+)",
            'action' => 'getGroupData'
        ],
        [
            'method' => 'GET',
            'path' => "/addTeamIndex/(\d+)",
            'action' => 'addTeamIndex'
        ],
        [
            'method' => 'POST',
            'path' => "/addTeam",
            'action' => 'addTeam'
        ],
        [
            'method' => 'POST',
            'path' => "/deleteSalesTeam",
            'action' => 'deleteSalesTeam'
        ],
        [
            'method' => 'POST',
            'path' => "/saveSalePermissions",
            'action' => 'saveSalePermissions'
        ],
        [
            'method' => 'GET',
            'path' => "/checkGroupTeam/(\d+)",
            'action' => 'checkGroupTeam'
        ],
        [
            'method' => 'GET',
            'path' => "/deleteGroup/(\d+)",
            'action' => 'deleteGroup'
        ],
        [
            'method' => 'GET',
            'path' => "/editGroupIndex/(\d+)",
            'action' => 'editGroupIndex'
        ],
        [
            'method' => 'GET',
            'path' => "/teamSetting/(\d+)",
            'action' => 'teamSetting'
        ],
        [
            'method' => 'GET',
            'path' => "/addSalesTeamSetting/(\d+)",
            'action' => 'addSalesTeamSetting'
        ],
        [
            'method' => 'POST',
            'path' => "/discountPolicy",
            'action' => 'discountPolicy'
        ]
    ]);
});
$router->mount('/WorkGroups', function () use ($router) {
    dynamicRoute($router, WorkGroups::class, [
        [
            'method' => 'GET',
            'path' => '/getWorkGroupsIndex',
            'action' => 'getWorkGroupsIndex'
        ],
        [
            'method' => 'POST',
            'path' => '/getWorkGroupsIndex',
            'action' => 'getWorkGroupsIndex'
        ]
    ]);
});
$router->mount('/PaymentMethods', function () use ($router) {
    dynamicRoute($router, App\Controllers\PaymentMethods\PaymentMethods::class);
});
