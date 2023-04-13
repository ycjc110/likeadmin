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

namespace app\adminapi\logic\test1;


use app\common\model\test1\Test1;
use app\common\logic\BaseLogic;
use think\facade\Db;


/**
 * test1逻辑
 * Class Test1Logic
 * @package app\adminapi\logic\test1
 */
class Test1Logic extends BaseLogic
{


    /**
     * @notes 添加test1
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 01:49
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            Test1::create([
                'name' => $params['name']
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
     * @notes 编辑test1
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 01:49
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            Test1::where('id', $params['id'])->update([
                'name' => $params['name']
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
     * @notes 删除test1
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 01:49
     */
    public static function delete(array $params): bool
    {
        return Test1::destroy($params['id']);
    }


    /**
     * @notes 获取test1详情
     * @param $params
     * @return array
     * @author likeadmin
     * @date 2023/04/14 01:49
     */
    public static function detail($params): array
    {
        return Test1::findOrEmpty($params['id'])->toArray();
    }
}