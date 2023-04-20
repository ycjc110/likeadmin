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


namespace app\adminapi\controller\fieldsListInfo;


use app\adminapi\controller\BaseAdminController;
use app\adminapi\lists\fieldsListInfo\GenerateColumnLists;
use app\adminapi\logic\fieldsListInfo\GenerateColumnLogic;
use app\adminapi\validate\fieldsListInfo\GenerateColumnValidate;


/**
 * 字段信息表控制器
 * Class GenerateColumnController
 * @package app\adminapi\controller\fieldsListInfo
 */
class GenerateColumnController extends BaseAdminController
{


    /**
     * @notes 获取字段信息表列表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function lists()
    {
        return $this->dataLists(new GenerateColumnLists());
    }


    /**
     * @notes 添加字段信息表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function add()
    {
        $params = (new GenerateColumnValidate())->post()->goCheck('add');
        $result = GenerateColumnLogic::add($params);
        if (true === $result) {
            return $this->success('添加成功', [], 1, 1);
        }
        return $this->fail(GenerateColumnLogic::getError());
    }


    /**
     * @notes 编辑字段信息表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function edit()
    {
        $params = (new GenerateColumnValidate())->post()->goCheck('edit');
        $result = GenerateColumnLogic::edit($params);
        if (true === $result) {
            return $this->success('编辑成功', [], 1, 1);
        }
        return $this->fail(GenerateColumnLogic::getError());
    }


    /**
     * @notes 删除字段信息表
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function delete()
    {
        $params = (new GenerateColumnValidate())->post()->goCheck('delete');
        GenerateColumnLogic::delete($params);
        return $this->success('删除成功', [], 1, 1);
    }


    /**
     * @notes 获取字段信息表详情
     * @return \think\response\Json
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function detail()
    {
        $params = (new GenerateColumnValidate())->goCheck('detail');
        $result = GenerateColumnLogic::detail($params);
        return $this->data($result);
    }


}