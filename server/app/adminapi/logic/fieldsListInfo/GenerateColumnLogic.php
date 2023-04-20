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

namespace app\adminapi\logic\fieldsListInfo;


use app\common\model\fieldsListInfo\GenerateColumn;
use app\common\logic\BaseLogic;
use think\facade\Db;


/**
 * 字段信息表逻辑
 * Class GenerateColumnLogic
 * @package app\adminapi\logic\fieldsListInfo
 */
class GenerateColumnLogic extends BaseLogic
{


    /**
     * @notes 添加字段信息表
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            GenerateColumn::create([
                'table_id' => $params['table_id'],
                'column_name' => $params['column_name'],
                'column_comment' => $params['column_comment'],
                'column_type' => $params['column_type'],
                'sort' => $params['sort'],
                'is_required' => $params['is_required'],
                'is_pk' => $params['is_pk'],
                'is_insert' => $params['is_insert'],
                'is_update' => $params['is_update'],
                'is_lists' => $params['is_lists'],
                'is_query' => $params['is_query'],
                'query_type' => $params['query_type'],
                'view_type' => $params['view_type'],
                'dict_type' => $params['dict_type']
            ]);

            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 编辑字段信息表
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            GenerateColumn::where('id', $params['id'])->update([
                'table_id' => $params['table_id'],
                'column_name' => $params['column_name'],
                'column_comment' => $params['column_comment'],
                'column_type' => $params['column_type'],
                'sort' => $params['sort'],
                'is_required' => $params['is_required'],
                'is_pk' => $params['is_pk'],
                'is_insert' => $params['is_insert'],
                'is_update' => $params['is_update'],
                'is_lists' => $params['is_lists'],
                'is_query' => $params['is_query'],
                'query_type' => $params['query_type'],
                'view_type' => $params['view_type'],
                'dict_type' => $params['dict_type']
            ]);

            Db::commit();
            return true;
        } catch (\Exception $e) {
            Db::rollback();
            self::setError($e->getMessage());
            return false;
        }
    }


    /**
     * @notes 删除字段信息表
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public static function delete(array $params): bool
    {
        return GenerateColumn::destroy($params['id']);
    }


    /**
     * @notes 获取字段信息表详情
     * @param $params
     * @return array
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public static function detail($params): array
    {
        return GenerateColumn::findOrEmpty($params['id'])->toArray();
    }
}