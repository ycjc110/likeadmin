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

namespace app\adminapi\lists\test1;


use app\adminapi\lists\BaseAdminDataLists;
use app\common\model\test1\Test1;
use app\common\lists\ListsSearchInterface;
use app\common\model\test2\Test2;

/**
 * test1列表
 * Class Test1Lists
 * @package app\adminapi\liststest1
 */
class Test1Lists extends BaseAdminDataLists implements ListsSearchInterface
{


    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author likeadmin
     * @date 2023/04/07 02:23
     */
    public function setSearch(): array
    {
        return [
            '%like%' => ['name'],
        ];
    }


    /**
     * @notes 获取test1列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author likeadmin
     * @date 2023/04/07 02:23
     */
    public function lists(): array
    {
        $test1Data = Test1::where($this->searchWhere)
            ->field(['id', 'name', 'create_time'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order(['id' => 'desc'])
            ->select()
            ->toArray();

        return $test1Data;
    }


    /**
     * @notes 获取test1数量
     * @return int
     * @author likeadmin
     * @date 2023/04/07 02:23
     */
    public function count(): int
    {
        return Test1::where($this->searchWhere)->count();
    }

}