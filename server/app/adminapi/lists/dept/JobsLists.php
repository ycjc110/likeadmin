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

namespace app\adminapi\lists\dept;

use app\adminapi\lists\BaseAdminDataLists;
use app\common\enum\SoftDeleteEnum;
use app\common\lists\ListsSearchInterface;
use app\common\lists\ListsSoftDeleteInterface;
use app\common\model\dept\Jobs;
use think\db\BaseQuery;

/**
 * 岗位列表
 * Class JobsLists
 * @package app\adminapi\lists\dept
 */
class JobsLists extends BaseAdminDataLists implements ListsSearchInterface, ListsSoftDeleteInterface
{

    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author 段誉
     * @date 2022/5/26 9:46
     */
    public function setSearch(): array
    {
        return [
            '%like%' => ['name'],
            '=' => ['code', 'status']
        ];
    }


    /**
     * @notes  获取管理列表
     * @return array
     * @author heshihu
     * @date 2022/2/21 17:11
     */
    public function lists(): array
    {
        $lists = $this->query
            ->where($this->searchWhere)
            ->append(['status_desc'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order(['sort' => 'desc', 'id' => 'desc'])
            ->select()
            ->toArray();

        return $lists;
    }


    /**
     * @notes 获取数量
     * @return int
     * @author 段誉
     * @date 2022/5/26 9:48
     */
    public function count(): int
    {
        return $this->query->where($this->searchWhere)->count();
    }

    /**
     * @notes 设置支持软删除的查询对象
     * @author Non1TH
     * @return BaseQuery
     */
    public function setSoftDeleteQuery(): BaseQuery
    {
        switch ($this->withTrashed) {
            case SoftDeleteEnum::WITH_TRASHED:
                $model = Jobs::withTrashed();
                break;
            case SoftDeleteEnum::ONLY_TRASHED:
                $model = Jobs::onlyTrashed();
                break;
            default:
                $model = (new Jobs)->db();
        }

        return $model;
    }
}