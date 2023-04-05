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

namespace app\adminapi\validate\menu1;


use app\common\validate\BaseValidate;


/**
 * 系统菜单表-1验证器
 * Class SystemMenu1Validate
 * @package app\adminapi\validate\menu1
 */
class SystemMenu1Validate extends BaseValidate
{

     /**
      * 设置校验规则
      * @var string[]
      */
    protected $rule = [
        'id' => 'require',
        'name' => 'require',
        'pid' => 'require',
        'type' => 'require',
        'sort' => 'require',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id' => 'id',
        'name' => '菜单名称',
        'pid' => '上级菜单',
        'type' => '权限类型: M=目录，C=菜单，A=按钮',
        'sort' => '菜单排序',
    ];


    /**
     * @notes 添加场景
     * @return SystemMenu1Validate
     * @author likeadmin
     * @date 2023/04/06 06:27
     */
    public function sceneAdd()
    {
        return $this->only(['name','pid','type','sort']);
    }


    /**
     * @notes 编辑场景
     * @return SystemMenu1Validate
     * @author likeadmin
     * @date 2023/04/06 06:27
     */
    public function sceneEdit()
    {
        return $this->only(['id','name','pid','type','sort']);
    }


    /**
     * @notes 删除场景
     * @return SystemMenu1Validate
     * @author likeadmin
     * @date 2023/04/06 06:27
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return SystemMenu1Validate
     * @author likeadmin
     * @date 2023/04/06 06:27
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

}