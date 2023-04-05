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

namespace app\adminapi\logic\adminUser;


use app\common\model\adminUser\Admin1;
use app\common\logic\BaseLogic;
use think\facade\Db;


/**
 * admin用户表1逻辑
 * Class Admin1Logic
 * @package app\adminapi\logic\adminUser
 */
class Admin1Logic extends BaseLogic
{


    /**
     * @notes 添加admin用户表1
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/06 06:18
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            Admin1::create([
                'name' => $params['name'],
                'root' => $params['root'],
                'avatar' => $params['avatar'],
                'account' => $params['account'],
                'password' => $params['password'],
                'login_time' => $params['login_time'],
                'login_ip' => $params['login_ip'],
                'multipoint_login' => $params['multipoint_login'],
                'disable' => $params['disable']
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
     * @notes 编辑admin用户表1
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/06 06:18
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            Admin1::where('id', $params['id'])->update([
                'name' => $params['name'],
                'root' => $params['root'],
                'avatar' => $params['avatar'],
                'account' => $params['account'],
                'password' => $params['password'],
                'login_time' => $params['login_time'],
                'login_ip' => $params['login_ip'],
                'multipoint_login' => $params['multipoint_login'],
                'disable' => $params['disable']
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
     * @notes 删除admin用户表1
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/06 06:18
     */
    public static function delete(array $params): bool
    {
        return Admin1::destroy($params['id']);
    }


    /**
     * @notes 获取admin用户表1详情
     * @param $params
     * @return array
     * @author likeadmin
     * @date 2023/04/06 06:18
     */
    public static function detail($params): array
    {
        return Admin1::findOrEmpty($params['id'])->toArray();
    }
}