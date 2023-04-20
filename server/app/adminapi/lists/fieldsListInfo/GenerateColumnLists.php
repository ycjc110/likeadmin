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

namespace app\adminapi\lists\fieldsListInfo;


use app\adminapi\lists\BaseAdminDataLists;
use app\common\model\fieldsListInfo\GenerateColumn;
use app\common\lists\ListsSearchInterface;


/**
 * 字段信息表列表
 * Class GenerateColumnLists
 * @package app\adminapi\listsfieldsListInfo
 */
class GenerateColumnLists extends BaseAdminDataLists implements ListsSearchInterface
{


    /**
     * @notes 设置搜索条件
     * @return \string[][]
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function setSearch(): array
    {
        return [
            '=' => ['table_id'],
            '%like%' => ['column_name', 'column_comment'],
        ];
    }


    /**
     * @notes 获取字段信息表列表
     * @return array
     * @throws \think\db\exception\DataNotFoundException
     * @throws \think\db\exception\DbException
     * @throws \think\db\exception\ModelNotFoundException
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function lists(): array
    {
        return GenerateColumn::where($this->searchWhere)
            ->field(['id', 'table_id', 'column_name', 'column_comment', 'column_type', 'sort', 'is_required', 'is_pk', 'is_insert', 'is_update', 'is_lists', 'is_query', 'query_type', 'view_type', 'dict_type'])
            ->limit($this->limitOffset, $this->limitLength)
            ->order(['id' => 'desc'])
            ->select()
            ->toArray();
    }


    /**
     * @notes 获取字段信息表数量
     * @return int
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function count(): int
    {
        return GenerateColumn::where($this->searchWhere)->count();
    }

}