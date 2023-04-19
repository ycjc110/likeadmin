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


namespace app\adminapi\controller\test1;


use app\adminapi\controller\BaseAdminController;
use app\adminapi\lists\test1\Test1Lists;
use app\adminapi\logic\test1\Test1Logic;
use app\adminapi\validate\test1\Test1Validate;


/**
 * test1控制器
 * Class Test1Controller
 * @package app\adminapi\controller\test1
 */
class Test1Controller extends BaseAdminController
{


    /**
     * @notes 获取test1列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 01:49
     */
    public function lists()
    {
        return $this->dataLists(new Test1Lists());
    }


    /**
     * @notes 添加test1
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 01:49
     */
    public function add()
    {
        $params = (new Test1Validate())->post()->goCheck('add');
        $result = Test1Logic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(Test1Logic::getError());
    }


    /**
     * @notes 编辑test1
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 01:49
     */
    public function edit()
    {
        $params = (new Test1Validate())->post()->goCheck('edit');
        $result = Test1Logic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(Test1Logic::getError());
    }


    /**
     * @notes 删除test1
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 01:49
     */
    public function delete()
    {
        $params = (new Test1Validate())->post()->goCheck('delete');
        Test1Logic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取test1详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 01:49
     */
    public function detail()
    {
        $params = (new Test1Validate())->goCheck('detail');
        $result = Test1Logic::detail($params);
        return $this->data($result);
    }


}