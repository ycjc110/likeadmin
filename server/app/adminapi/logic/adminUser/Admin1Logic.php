<?php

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
     * @date 2023/04/14 23:34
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
     * @date 2023/04/14 23:34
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
     * @date 2023/04/14 23:34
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
     * @date 2023/04/14 23:34
     */
    public static function detail($params): array
    {
        return Admin1::findOrEmpty($params['id'])->toArray();
    }
}