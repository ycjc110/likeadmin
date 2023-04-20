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


namespace app\adminapi\controller\generateType;


use app\adminapi\controller\BaseAdminController;
use app\adminapi\lists\generateType\GenerateTypeLists;
use app\adminapi\logic\generateType\GenerateTypeLogic;
use app\adminapi\validate\generateType\GenerateTypeValidate;


/**
 * 代码生成器类型表控制器
 * Class GenerateTypeController
 * @package app\adminapi\controller\generateType
 */
class GenerateTypeController extends BaseAdminController
{


    /**
     * @notes 获取代码生成器类型表列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function lists()
    {
        return $this->dataLists(new GenerateTypeLists());
    }


    /**
     * @notes 添加代码生成器类型表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function add()
    {
        $params = (new GenerateTypeValidate())->post()->goCheck('add');
        $result = GenerateTypeLogic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(GenerateTypeLogic::getError());
    }


    /**
     * @notes 编辑代码生成器类型表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function edit()
    {
        $params = (new GenerateTypeValidate())->post()->goCheck('edit');
        $result = GenerateTypeLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(GenerateTypeLogic::getError());
    }


    /**
     * @notes 删除代码生成器类型表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function delete()
    {
        $params = (new GenerateTypeValidate())->post()->goCheck('delete');
        GenerateTypeLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取代码生成器类型表详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function detail()
    {
        $params = (new GenerateTypeValidate())->goCheck('detail');
        $result = GenerateTypeLogic::detail($params);
        return $this->data($result);
    }


}