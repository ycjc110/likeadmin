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

namespace app\adminapi\lists\test2;


use app\adminapi\lists\BaseAdminDataLists;
use app\common\model\test2\Test2;
use app\common\model\test1\Test1;
use app\common\lists\ListsSearchInterface;


/**
 * 测试2列表
 * Class Test2Lists
 * @package app\adminapi\liststest2
 */
class Test2Lists extends BaseAdminDataLists implements ListsSearchInterface
{


    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author likeadmin
     * @date 2023/04/14 01:35
     */
    public function setSearch(): array
    {
        return [
            'like%' => ['name'],
            'in' => ['pid'],
            '%like%' => ['pname', 'content'],
        ];
    }


    /**
     * @notes 获取测试2列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author likeadmin
     * @date 2023/04/14 01:35
     */
    public function lists(): array
    {
        return Test2::with('test1totest2')
            ->where($this->searchWhere)
            ->field(['id', 'name', 'pid', 'pname', 'content', 'create_time'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order(['id' => 'desc'])
            ->select()
            ->toArray();
    }


    /**
     * @notes 获取测试2数量
     * @return int
     * @author likeadmin
     * @date 2023/04/14 01:35
     */
    public function count(): int
    {
        return Test2::where($this->searchWhere)->count();
    }

}