<?php
// +----------------------------------------------------------------------
// | likeadmin快速开发前后端分离管理后台（PHP版）
// +----------------------------------------------------------------------
// | 欢迎阅读学习系统程序代码，建议反馈是我们前进的动力
// | 开源版本可自由商用，可去除界面版权logo
// | gitee下载：https://gitee.com/likeshop_gitee/likeadmin
// | github下载：https://github.com/likeshop-github/likeadmin
// | 访问官网：https://www.likeadmin.cn
// | likeadmin团队 版权所有 拥有最终解释权
// +----------------------------------------------------------------------
// | author: likeadminTeam
// +----------------------------------------------------------------------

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
     * @date 2023/04/06 06:18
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
     * @date 2023/04/06 06:18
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
     * @date 2023/04/06 06:18
     */
    public function count(): int
    {
        return Admin1::where($this->searchWhere)->count();
    }

}