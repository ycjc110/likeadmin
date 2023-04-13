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


namespace app\adminapi\controller\test3;


use app\adminapi\controller\BaseAdminController;
use app\adminapi\lists\test3\Test3Lists;
use app\adminapi\logic\test3\Test3Logic;
use app\adminapi\validate\test3\Test3Validate;


/**
 * 测试3控制器
 * Class Test3Controller
 * @package app\adminapi\controller\test3
 */
class Test3Controller extends BaseAdminController
{


    /**
     * @notes 获取测试3列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 02:47
     */
    public function lists()
    {
        return $this->dataLists(new Test3Lists());
    }


    /**
     * @notes 添加测试3
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 02:47
     */
    public function add()
    {
        $params = (new Test3Validate())->post()->goCheck('add');
        $result = Test3Logic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(Test3Logic::getError());
    }


    /**
     * @notes 编辑测试3
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 02:47
     */
    public function edit()
    {
        $params = (new Test3Validate())->post()->goCheck('edit');
        $result = Test3Logic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(Test3Logic::getError());
    }


    /**
     * @notes 删除测试3
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 02:47
     */
    public function delete()
    {
        $params = (new Test3Validate())->post()->goCheck('delete');
        Test3Logic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取测试3详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 02:47
     */
    public function detail()
    {
        $params = (new Test3Validate())->goCheck('detail');
        $result = Test3Logic::detail($params);
        return $this->data($result);
    }


}