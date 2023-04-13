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

namespace app\adminapi\logic\test3;


use app\common\model\test3\Test3;
use app\common\logic\BaseLogic;
use think\facade\Db;


/**
 * 测试3逻辑
 * Class Test3Logic
 * @package app\adminapi\logic\test3
 */
class Test3Logic extends BaseLogic
{


    /**
     * @notes 添加测试3
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 02:47
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            Test3::create([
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
     * @notes 编辑测试3
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 02:47
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            Test3::where('id', $params['id'])->update([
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
     * @notes 删除测试3
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 02:47
     */
    public static function delete(array $params): bool
    {
        return Test3::destroy($params['id']);
    }


    /**
     * @notes 获取测试3详情
     * @param $params
     * @return array
     * @author likeadmin
     * @date 2023/04/14 02:47
     */
    public static function detail($params): array
    {
        return Test3::findOrEmpty($params['id'])->toArray();
    }
}