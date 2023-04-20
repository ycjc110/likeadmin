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

namespace app\adminapi\logic\generateType;


use app\common\model\generateType\GenerateType;
use app\common\logic\BaseLogic;
use think\facade\Db;


/**
 * 代码生成器类型表逻辑
 * Class GenerateTypeLogic
 * @package app\adminapi\logic\generateType
 */
class GenerateTypeLogic extends BaseLogic
{


    /**
     * @notes 添加代码生成器类型表
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            GenerateType::create([
                'name' => $params['name'],
                'front_end' => $params['front_end'],
                'back_end' => $params['back_end'],
                'content' => $params['content']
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
     * @notes 编辑代码生成器类型表
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            GenerateType::where('id', $params['id'])->update([
                'name' => $params['name'],
                'front_end' => $params['front_end'],
                'back_end' => $params['back_end'],
                'content' => $params['content']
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
     * @notes 删除代码生成器类型表
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public static function delete(array $params): bool
    {
        return GenerateType::destroy($params['id']);
    }


    /**
     * @notes 获取代码生成器类型表详情
     * @param $params
     * @return array
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public static function detail($params): array
    {
        return GenerateType::findOrEmpty($params['id'])->toArray();
    }
}