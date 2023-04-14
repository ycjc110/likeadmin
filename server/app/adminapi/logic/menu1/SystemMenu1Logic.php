<?php

namespace app\adminapi\logic\menu1;


use app\common\model\menu1\SystemMenu1;
use app\common\logic\BaseLogic;
use think\facade\Db;


/**
 * 系统菜单表-1逻辑
 * Class SystemMenu1Logic
 * @package app\adminapi\logic\menu1
 */
class SystemMenu1Logic extends BaseLogic
{


    /**
     * @notes 添加系统菜单表-1
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public static function add(array $params): bool
    {
        Db::startTrans();
        try {
            SystemMenu1::create([
                'name' => $params['name'],
                'pid' => $params['pid'],
                'type' => $params['type'],
                'icon' => $params['icon'],
                'sort' => $params['sort'],
                'perms' => $params['perms'],
                'paths' => $params['paths'],
                'component' => $params['component'],
                'selected' => $params['selected'],
                'params' => $params['params'],
                'is_cache' => $params['is_cache'],
                'is_show' => $params['is_show'],
                'is_disable' => $params['is_disable'],
                'create_time' => $params['create_time'],
                'update_time' => $params['update_time']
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
     * @notes 编辑系统菜单表-1
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public static function edit(array $params): bool
    {
        Db::startTrans();
        try {
            SystemMenu1::where('id', $params['id'])->update([
                'name' => $params['name'],
                'pid' => $params['pid'],
                'type' => $params['type'],
                'icon' => $params['icon'],
                'sort' => $params['sort'],
                'perms' => $params['perms'],
                'paths' => $params['paths'],
                'component' => $params['component'],
                'selected' => $params['selected'],
                'params' => $params['params'],
                'is_cache' => $params['is_cache'],
                'is_show' => $params['is_show'],
                'is_disable' => $params['is_disable'],
                'create_time' => $params['create_time'],
                'update_time' => $params['update_time']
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
     * @notes 删除系统菜单表-1
     * @param array $params
     * @return bool
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public static function delete(array $params): bool
    {
        return SystemMenu1::destroy($params['id']);
    }


    /**
     * @notes 获取系统菜单表-1详情
     * @param $params
     * @return array
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public static function detail($params): array
    {
        return SystemMenu1::findOrEmpty($params['id'])->toArray();
    }
}