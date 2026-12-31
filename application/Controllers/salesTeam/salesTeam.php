<?php

namespace App\Controllers\salesTeam;

use App\Controllers\scheme\ControllerScheme;
use App\Models\SalesTeamModel\SalesTeamModel;
use App\Models\salesTeamModifyLogModel\salesTeamModifyLogModel;
use App\Models\salesTeamGroupModel\salesTeamGroupModel;
use App\Models\saleTeamGroupSalesTeamModel\saleTeamGroupSalesTeamModel;
use Matrix\Exception;
use Packages\Http\Response;
use Packages\Security\Csrf;

require_once __SOURCE__ . 'application/Controllers/scheme/ControllerScheme.php';

class salesTeam extends ControllerScheme
{
    const string singleName = 'گروه تیم فروش';
    const string pluralName = 'گروه تیم فروش';

    protected string $defaultModel = SalesTeamModel::class;

    public function main()
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);

        view->ui([
            'assets/vendors/js/tables/datatable/datatables.min',
            'assets/vendors/js/tables/datatable/dataTables.bootstrap4.min',
            'assets/vendors/js/tables/datatable/dataTables.buttons.min',
            'assets/vendors/js/tables/datatable/buttons.html5.min',
            'assets/vendors/js/tables/datatable/buttons.print.min',
            'assets/vendors/js/tables/datatable/buttons.bootstrap.min',
            'assets/vendors/js/tables/datatable/jszip.min',
            'assets/vendors/js/tables/datatable/pdfmake.min',
            'assets/vendors/js/tables/datatable/vfs_fonts',
            'assets/vendors/js/tables/datatable/buttons.colVis.min',
            'js/salesTeam/salesTeamGroup',
        ], [
            'vendors/css/tables/datatable/datatables.min'
        ], [
            'list' => salesTeamGroupModel::query()->get(),
        ])->display('salesTeam/salesTeam.tpl');
    }

    public function addTeamIndex($id)
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);

        view->ui([
            '/vendors/js/charts/valadart/go',
            '/vendors/js/charts/valadart/data',
            '/vendors/js/charts/valadart/lookup',
            '/vendors/js/charts/valadart/model-helpers',
            '/vendors/js/charts/valadart/editing',
            '/vendors/js/charts/valadart/context-menu',
            '/vendors/js/charts/valadart/node-template',
            '/vendors/js/charts/valadart/dragging-tool',
            '/vendors/js/charts/valadart/diagram-init',
            '/vendors/js/charts/valadart/app',
            '//js/salesTeam/add-salesTeam',
        ], [
            '/vendors/css/charts/valadart/style'
        ], [
            'groupId' => $id,
        ])->display('salesTeam/add-salesTeam.tpl');
    }

    public function editIndex($id)
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->setModel(SalesTeamModel::query()->find($id));

        view->ui([
            '/vendors/js/charts/valadart/go',
            '/vendors/js/charts/valadart/data',
            '/vendors/js/charts/valadart/lookup',
            '/vendors/js/charts/valadart/model-helpers',
            '/vendors/js/charts/valadart/editing',
            '/vendors/js/charts/valadart/context-menu',
            '/vendors/js/charts/valadart/node-template',
            '/vendors/js/charts/valadart/dragging-tool',
            '/vendors/js/charts/valadart/diagram-init',
            '/vendors/js/charts/valadart/app',
            '/js/salesTeam/edit-salesTeam',
        ], [
            '/vendors/css/charts/valadart/style'
        ], [])->display('salesTeam/edit-salesTeam.tpl');
    }

    public function viewIndex($id)
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->setModel(SalesTeamModel::query()->find($id));

        view->ui([
            '/vendors/js/charts/valadart/go',
            '/vendors/js/charts/valadart/data',
            '/vendors/js/charts/valadart/lookup',
            '/vendors/js/charts/valadart/model-helpers',
            '/vendors/js/charts/valadart/editing',
            '/vendors/js/charts/valadart/context-menu',
            '/vendors/js/charts/valadart/node-template',
            '/vendors/js/charts/valadart/dragging-tool',
            '/vendors/js/charts/valadart/diagram-init',
            '/vendors/js/charts/valadart/app',
        ], [
            '/vendors/css/charts/valadart/style'
        ], [])->display('SalesAndMarketing/salesTeam/view-salesTeam.tpl');
    }

    public function permissionIndex($id)
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->setModel(SalesTeamModel::query()->find($id));

        view->ui([
            'js/salesTeam/permission-salesTeam',
        ], [
            'css/salesTeam/sale-permissions'
        ], [])->display('salesTeam/permission-salesTeam.tpl');
    }

    public function addGroupIndex()
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);

        view->ui([
            '/vendors/js/charts/valadart/go',
            '/vendors/js/charts/valadart/data',
            '/vendors/js/charts/valadart/lookup',
            '/vendors/js/charts/valadart/model-helpers',
            '/vendors/js/charts/valadart/editing',
            '/vendors/js/charts/valadart/context-menu',
            '/vendors/js/charts/valadart/node-template',
            '/vendors/js/charts/valadart/dragging-tool',
            '/vendors/js/charts/valadart/diagram-init',
            '/vendors/js/charts/valadart/app',
        ], [
            '/vendors/css/charts/valadart/style'
        ], [])->display('salesTeam/add-groupSaleTeam.tpl');
    }

    public function editGroupIndex($id)
    {
        view->setPageTitle(self::pluralName);
        view->setSingleName(self::singleName);
        view->setPluralName(self::pluralName);
        view->setModel(salesTeamGroupModel::query()->find($id));

        view->ui([
            '/vendors/js/charts/valadart/go',
            '/vendors/js/charts/valadart/data',
            '/vendors/js/charts/valadart/lookup',
            '/vendors/js/charts/valadart/model-helpers',
            '/vendors/js/charts/valadart/editing',
            '/vendors/js/charts/valadart/context-menu',
            '/vendors/js/charts/valadart/node-template',
            '/vendors/js/charts/valadart/dragging-tool',
            '/vendors/js/charts/valadart/diagram-init',
            '/vendors/js/charts/valadart/app',
        ], [
            '/vendors/css/charts/valadart/style'
        ], [])->display('salesTeam/edit-groupSaleTeam.tpl');
    }

    public function addTeam()
    {
        csrf->csrfValidate();

        $data = $this->requestArray();

        $needle = [
            'team_title',
            'team_data_json',
        ];

        if ($this->validateRequestsData($needle)) {
            $newNodes = json_decode($data['team_data_json'], true)['nodeDataArray'] ?? [];

            $add = SalesTeamModel::query()->create([
                'team_title' => $data['team_title'],
                'team_data_json' => json_encode($newNodes, JSON_UNESCAPED_UNICODE),
                'nodes_data_json' => $data['team_data_json'],
                'user_id' => userObject()->userId,
            ]);

            if ($add->save()) {
                $addToGroup = saleTeamGroupSalesTeamModel::query()->insert([
                    'salesTeam_id' => $add->id,
                    'SalesTeamGroup_id' => $data['groupId'],
                    'user_id' => userObject()->userId,
                ]);

                if ($addToGroup) {
                    return $this->successCallBack('/salesTeam/main');
                }
            } else {
                header('location:/notAccess');
            }
        } else {
            header('location:/notAccess');
        }
    }

    public function edit($id)
    {
        csrf->csrfValidate();

        $getData = SalesTeamModel::query()->find($id);

        if ($getData) {
            $needle = [
                'team_title',
                'jsonOutput',
            ];

            $data = $this->requestArray();

            if ($this->validateRequestsData($needle)) {
                $newNodes = json_decode($data['jsonOutput'], true)['nodeDataArray'] ?? [];

                $addLog = salesTeamModifyLogModel::query()->create([
                    'team_id' => $getData->id,
                    'team_title' => $getData->team_title,
                    'json_data' => $getData->team_data_json,
                    'nodes_data_json' => $getData->nodes_data_json,
                    'user_id' => userObject()->userId,
                ]);

                if ($addLog->save()) {
                    $getData->update([
                        'team_title' => $data['team_title'],
                        'team_data_json' => json_encode($newNodes, JSON_UNESCAPED_UNICODE),
                        'nodes_data_json' => $data['jsonOutput'],
                    ]);

                    if ($getData->save()) {
                        $this->successCallBack('/salesTeam/main');
                    }
                }
            } else {
                header('location:/notAccess');
            }
        } else {
            header('location:/notAccess');
        }
    }

    public function getTeamData(?int $teamId = null, bool $asArray = false)
    {
        $query = SalesTeamModel::query();

        if ($teamId !== null) {
            $query->where('id', $teamId);
        }

        $result = $query->get();

        if ($asArray) {
            return $result->toArray();
        }

        return $result;
    }

    public function getUserSaleTeams(?int $userId = null, ?int $teamId = null, bool $returnAdditionalData = false): array
    {
        $result = [];

        if (is_null($userId)) {
            $userId = userObject()->userId;
        }

        $getAllTeams = $this->getTeamData($teamId);

        foreach ($getAllTeams as $team) {
            $teamData = json_decode($team->team_data_json, true);

            if (empty($teamData) || !is_array($teamData)) {
                continue;
            }

            foreach ($teamData as $item) {
                if ((int)$item['userId'] !== $userId) {
                    continue;
                }

                if ($returnAdditionalData) {
                    $result[$team->id]['workGroupIds'][] = (int)$item['workGroupId'];
                    $result[$team->id]['projectTypeId'] = $team->project_type_id;
                } else {
                    $result[$team->id][] = (int)$item['workGroupId'];
                }
            }
        }

        return $result;
    }

    public function getUserSaleTeamChildren(?int $userId = null, ?int $teamId = null, bool $returnAdditionalData = false): array
    {
        $result = [];

        if (is_null($userId)) {
            $userId = userObject()->userId;
        }

        $getAllTeams = $this->getTeamData($teamId);

        foreach ($getAllTeams as $team) {
            $teamData = json_decode($team->team_data_json, true);

            if (empty($teamData) || !is_array($teamData)) {
                continue;
            }

            $childrenByParent = [];

            foreach ($teamData as $node) {
                if (isset($node['parent'])) {
                    $childrenByParent[$node['parent']][] = $node;
                }
            }

            $userNode = null;

            foreach ($teamData as $node) {
                if ((int)$node['userId'] === $userId) {
                    $userNode = $node;
                    break;
                }
            }

            if (!$userNode) {
                continue;
            }

            $collectChildren = function (int $parentKey) use (&$collectChildren, &$childrenByParent, $returnAdditionalData) {
                $output = [];

                foreach ($childrenByParent[$parentKey] ?? [] as $child) {
                    if ($returnAdditionalData) {
                        $item = $child;
                    } else {
                        $item = [
                            'userId' => (int)$child['userId'],
                            'workGroupId' => (int)$child['workGroupId'],
                        ];
                    }

                    $output[] = $item;

                    $output = array_merge(
                        $output,
                        $collectChildren((int)$child['key'])
                    );
                }

                return $output;
            };

            $result[$team->id][] = [
                'workGroupId' => (int)$userNode['workGroupId'],
                'children' => $collectChildren((int)$userNode['key']),
            ];
        }

        return $result;
    }

    public function getTeamUsersByWorkGroupIds(array $workGroupsIds, ?int $teamId = null, bool $returnAdditionalData = false): array
    {
        $result = [];

        $getAllTeams = $this->getTeamData($teamId);

        foreach ($getAllTeams as $team) {
            $teamData = json_decode($team->team_data_json, true);

            if (empty($teamData) || !is_array($teamData)) {
                continue;
            }

            $childrenByParent = [];

            foreach ($teamData as $node) {
                if (isset($node['parent'])) {
                    $childrenByParent[$node['parent']][] = $node;
                }
            }

            $collectChildren = function (int $parentKey) use (&$collectChildren, &$childrenByParent, $returnAdditionalData) {
                $output = [];

                foreach ($childrenByParent[$parentKey] ?? [] as $child) {
                    if ($returnAdditionalData) {
                        $item = $child;
                        $item['children'] = $collectChildren((int)$child['key']);
                    } else {
                        $item = [
                            'userId' => (int)$child['userId'],
                            'workGroupId' => (int)$child['workGroupId'],
                        ];
                    }

                    $output[] = $item;

                    if (!$returnAdditionalData) {
                        $output = array_merge(
                            $output,
                            $collectChildren((int)$child['key'])
                        );
                    }
                }

                return $output;
            };

            foreach ($teamData as $node) {
                if (!in_array((int)$node['workGroupId'], $workGroupsIds, true)) {
                    continue;
                }

                $result[$team->id][] = [
                    'workGroupId' => (int)$node['workGroupId'],
                    'userId' => (int)$node['userId'],
                    'children' => $collectChildren((int)$node['key'])
                ];
            }
        }

        return $result;
    }

    public function addGroup()
    {
        $data = $this->requestArray();

        $add = salesTeamGroupModel::query()->create([
            'label' => $data['label'],
            'user_id' => userObject()->userId,
        ]);

        if ($add) {
            $this->successCallBack('/salesTeam/main');
        } else {
            $this->failedCallBack('/salesTeam/main');
        }
    }

    public function getGroupData($id)
    {
        $data = saleTeamGroupSalesTeamModel::query()
            ->where('SalesTeamGroup_id', $id)
            ->with(['user', 'salesTeam', 'salesTeamGroup'])
            ->get();

        echo json_encode($data);
    }

    public function deleteSalesTeam()
    {
        $data = $this->requestArray();

        $delete = saleTeamGroupSalesTeamModel::query()
            ->where([
                'SalesTeamGroup_id' => $data['group_id'],
                'salesTeam_id' => $data['team_id']
            ])
            ->delete();

        $deleteTeam = SalesTeamModel::query()
            ->where('id', $data['team_id'])
            ->delete();

        if ($delete && $deleteTeam) {
            echo "deleteSucess";
        } else {
            echo "deleteFailed";
        }
    }

    public function checkGroupTeam($id)
    {
        $data = saleTeamGroupSalesTeamModel::query()
            ->where('SalesTeamGroup_id', $id)
            ->with(['salesTeam'])
            ->get();

        if ($data->isNotEmpty()) {
            echo json_encode([
                'message' => 'withData',
                'data' => $data
            ]);
        } else {
            echo json_encode([
                'message' => 'withoutData',
                'data' => []
            ]);
        }
    }

    public function deleteGroup($id)
    {
        $check = saleTeamGroupSalesTeamModel::query()
            ->where('SalesTeamGroup_id', $id)
            ->get();

        if (!$check) {
            var_print('data');
            die();

            $delete = salesTeamGroupModel::query()
                ->where('id', $id)
                ->delete();

            if ($delete) {
                echo "deleteSucess";
            } else {
                echo "deleteFailed";
            }
        } else {
            $deleteGroup = salesTeamGroupModel::query()
                ->where('id', $id)
                ->delete();

            $emptyGroup = saleTeamGroupSalesTeamModel::query()
                ->where('SalesTeamGroup_id', $id)
                ->delete();

            if (!$emptyGroup && !$deleteGroup) {
                echo "deleteSucess";
            } else {
                echo "deleteFailed";
            }
        }
    }

    public function editGroup($id)
    {
        $data = $this->requestArray();

        $edit = salesTeamGroupModel::query()
            ->where('id', $id)
            ->first();

        $modifyLog = json_decode($edit['modifyLog']) ?? [];

        $modifyLog[] = [
            'label' => $edit['label'],
            'userId' => userObject()->userId,
            'date' => date("Y-m-d H:i:s"),
            'timestamp' => time(),
        ];

        $edit->update([
            'label' => $data['label'],
            'modifyLog' => json_encode($modifyLog),
        ]);

        if ($edit) {
            $this->successCallBack('/salesTeam/main');
        } else {
            $this->failedCallBack('/salesTeam/main');
        }
    }

    public function discountPolicy(): void
    {
        $data = $this->requestArray();

        $this->checkRequired([
            'discountData' => 'اطلاعات تخفیف خالی است',
        ], $data);

        try {
            $find = SalesTeamModel::query()->findOrFail($data['saleTeamId']);

            $find->update([
                'discount_policy' => json_encode($data['discountData'], JSON_NUMERIC_CHECK)
            ]);

            Response::success(message: 'سیاست تخفیف با موفقیت انجام شد');
        } catch (Exception $exception) {
            Response::error($exception);
        }
    }
}
