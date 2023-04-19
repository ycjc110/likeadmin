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

namespace app\adminapi\logic\test2;


use app\common\model\test2\Test2;
use app\common\logic\BaseLogic;
use think\facade\Db;


/**
 * 测试2逻辑
 * Class Test2Logic
 * @package app\adminapi\logic\test2
 */
class Test2Logic extends BaseLogic
{


    /**
     * @notes 添加测试2
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 01:35
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            Test2::create([
                'name' => $params['name'],
                'pid' => $params['pid'],
                'pname' => $params['pname'],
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
     * @notes 编辑测试2
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 01:35
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            Test2::where('id', $params['id'])->update([
                'name' => $params['name'],
                'pid' => $params['pid'],
                'pname' => $params['pname'],
                'content' => $params['content'],
                'create_time' => strtotime($params['create_time'])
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
     * @notes 删除测试2
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 01:35
     */
    public static function delete(array $params): bool
    {
        return Test2::destroy($params['id']);
    }


    /**
     * @notes 获取测试2详情
     * @param $params
     * @return array
     * @author likeadmin
     * @date 2023/04/14 01:35
     */
    public static function detail($params): array
    {
        return Test2::findOrEmpty($params['id'])->toArray();
    }
}