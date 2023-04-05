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
     * @date 2023/04/06 06:18
     */
    public function lists()
    {
        return $this->dataLists(new Admin1Lists());
    }


    /**
     * @notes 添加admin用户表1
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/06 06:18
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
     * @date 2023/04/06 06:18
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
     * @date 2023/04/06 06:18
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
     * @date 2023/04/06 06:18
     */
    public function detail()
    {
        $params = (new Admin1Validate())->goCheck('detail');
        $result = Admin1Logic::detail($params);
        return $this->data($result);
    }


}