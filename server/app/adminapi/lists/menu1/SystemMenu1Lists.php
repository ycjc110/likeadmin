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

namespace app\adminapi\lists\menu1;


use app\adminapi\lists\BaseAdminDataLists;
use app\common\model\menu1\SystemMenu1;
use app\common\lists\ListsSearchInterface;


/**
 * 系统菜单表-1列表
 * Class SystemMenu1Lists
 * @package app\adminapi\listsmenu1
 */
class SystemMenu1Lists extends BaseAdminDataLists implements ListsSearchInterface
{


    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author likeadmin
     * @date 2023/04/06 06:27
     */
    public function setSearch(): array
    {
        return [
            '%like%' => ['name'],
        ];
    }


    /**
     * @notes 获取系统菜单表-1列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author likeadmin
     * @date 2023/04/06 06:27
     */
    public function lists(): array
    {
        $lists = SystemMenu1::where($this->searchWhere)
            ->field(['id', 'name', 'pid', 'type', 'icon'])
            ->order(['id' => 'desc'])
            ->select()
            ->toArray();

        return linear_to_tree($lists, 'children', 'id', 'pid');
    }


    /**
     * @notes 获取系统菜单表-1数量
     * @return int
     * @author likeadmin
     * @date 2023/04/06 06:27
     */
    public function count(): int
    {
        return SystemMenu1::where($this->searchWhere)->count();
    }

}