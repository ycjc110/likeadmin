<?php

namespace app\adminapi\controller\adminUser;


use app\adminapi\controller\BaseAdminController;
use app\adminapi\lists\adminUser\Admin1Lists;
use app\adminapi\logic\adminUser\Admin1Logic;
use app\adminapi\validate\adminUser\Admin1Validate;


/**
 * admin用户表1控制器
 * Class Admin1Controller
 * @package app\adminapi\controller\adminUser
 */
class Admin1Controller extends BaseAdminController
{


    /**
     * @notes 获取admin用户表1列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function lists()
    {
        return $this->dataLists(new Admin1Lists());
    }


    /**
     * @notes 添加admin用户表1
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function add()
    {
        $params = (new Admin1Validate())->post()->goCheck('add');
        $result = Admin1Logic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(Admin1Logic::getError());
    }


    /**
     * @notes 编辑admin用户表1
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function edit()
    {
        $params = (new Admin1Validate())->post()->goCheck('edit');
        $result = Admin1Logic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(Admin1Logic::getError());
    }


    /**
     * @notes 删除admin用户表1
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function delete()
    {
        $params = (new Admin1Validate())->post()->goCheck('delete');
        Admin1Logic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取admin用户表1详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function detail()
    {
        $params = (new Admin1Validate())->goCheck('detail');
        $result = Admin1Logic::detail($params);
        return $this->data($result);
    }


}