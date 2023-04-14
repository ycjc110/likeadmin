<?php

namespace app\adminapi\lists\adminUser;


use app\adminapi\lists\BaseAdminDataLists;
use app\common\model\adminUser\Admin1;
use app\common\lists\ListsSearchInterface;


/**
 * admin用户表1列表
 * Class Admin1Lists
 * @package app\adminapi\listsadminUser
 */
class Admin1Lists extends BaseAdminDataLists implements ListsSearchInterface
{


    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function setSearch(): array
    {
        return [
            '%like%' => ['name'],
        ];
    }


    /**
     * @notes 获取admin用户表1列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function lists(): array
    {
        return Admin1::where($this->searchWhere)
            ->field(['id', 'name', 'root', 'avatar', 'account', 'multipoint_login', 'disable', 'create_time'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order(['id' => 'desc'])
            ->select()
            ->toArray();
    }


    /**
     * @notes 获取admin用户表1数量
     * @return int
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function count(): int
    {
        return Admin1::where($this->searchWhere)->count();
    }

}