<?php

namespace app\adminapi\controller\menu1;


use app\adminapi\controller\BaseAdminController;
use app\adminapi\lists\menu1\SystemMenu1Lists;
use app\adminapi\logic\menu1\SystemMenu1Logic;
use app\adminapi\validate\menu1\SystemMenu1Validate;


/**
 * 系统菜单表-1控制器
 * Class SystemMenu1Controller
 * @package app\adminapi\controller\menu1
 */
class SystemMenu1Controller extends BaseAdminController
{


    /**
     * @notes 获取系统菜单表-1列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public function lists()
    {
        return $this->dataLists(new SystemMenu1Lists());
    }


    /**
     * @notes 添加系统菜单表-1
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public function add()
    {
        $params = (new SystemMenu1Validate())->post()->goCheck('add');
        $result = SystemMenu1Logic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(SystemMenu1Logic::getError());
    }


    /**
     * @notes 编辑系统菜单表-1
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public function edit()
    {
        $params = (new SystemMenu1Validate())->post()->goCheck('edit');
        $result = SystemMenu1Logic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(SystemMenu1Logic::getError());
    }


    /**
     * @notes 删除系统菜单表-1
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public function delete()
    {
        $params = (new SystemMenu1Validate())->post()->goCheck('delete');
        SystemMenu1Logic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取系统菜单表-1详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public function detail()
    {
        $params = (new SystemMenu1Validate())->goCheck('detail');
        $result = SystemMenu1Logic::detail($params);
        return $this->data($result);
    }


}