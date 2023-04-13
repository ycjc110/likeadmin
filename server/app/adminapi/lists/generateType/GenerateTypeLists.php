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

namespace app\adminapi\lists\generateType;


use app\adminapi\lists\BaseAdminDataLists;
use app\common\model\generateType\GenerateType;
use app\common\lists\ListsSearchInterface;


/**
 * 代码生成器类型表列表
 * Class GenerateTypeLists
 * @package app\adminapi\listsgenerateType
 */
class GenerateTypeLists extends BaseAdminDataLists implements ListsSearchInterface
{


    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function setSearch(): array
    {
        return [
            '%like%' => ['name', 'content'],
        ];
    }


    /**
     * @notes 获取代码生成器类型表列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function lists(): array
    {
        return GenerateType::where($this->searchWhere)
            ->field(['id', 'name', 'front_end', 'back_end', 'content'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order(['id' => 'desc'])
            ->select()
            ->toArray();
    }


    /**
     * @notes 获取代码生成器类型表数量
     * @return int
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function count(): int
    {
        return GenerateType::where($this->searchWhere)->count();
    }

}