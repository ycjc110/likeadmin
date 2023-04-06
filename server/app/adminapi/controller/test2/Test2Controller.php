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


namespace app\adminapi\controller\test2;


use app\adminapi\controller\BaseAdminController;
use app\adminapi\lists\test2\Test2Lists;
use app\adminapi\logic\test2\Test2Logic;
use app\adminapi\validate\test2\Test2Validate;


/**
 * test2控制器
 * Class Test2Controller
 * @package app\adminapi\controller\test2
 */
class Test2Controller extends BaseAdminController
{


    /**
     * @notes 获取test2列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/07 02:07
     */
    public function lists()
    {
        return $this->dataLists(new Test2Lists());
    }


    /**
     * @notes 添加test2
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/07 02:07
     */
    public function add()
    {
        $params = (new Test2Validate())->post()->goCheck('add');
        $result = Test2Logic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(Test2Logic::getError());
    }


    /**
     * @notes 编辑test2
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/07 02:07
     */
    public function edit()
    {
        $params = (new Test2Validate())->post()->goCheck('edit');
        $result = Test2Logic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(Test2Logic::getError());
    }


    /**
     * @notes 删除test2
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/07 02:07
     */
    public function delete()
    {
        $params = (new Test2Validate())->post()->goCheck('delete');
        Test2Logic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取test2详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/07 02:07
     */
    public function detail()
    {
        $params = (new Test2Validate())->goCheck('detail');
        $result = Test2Logic::detail($params);
        return $this->data($result);
    }


}