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

namespace app\adminapi\validate\generateType;


use app\common\validate\BaseValidate;


/**
 * 代码生成器类型表验证器
 * Class GenerateTypeValidate
 * @package app\adminapi\validate\generateType
 */
class GenerateTypeValidate extends BaseValidate
{

     /**
      * 设置校验规则
      * @var string[]
      */
    protected $rule = [
        'id' => 'require',
        'name' => 'require',
        'front_end' => 'require',
        'back_end' => 'require',
        'content' => 'require',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id' => 'id',
        'name' => '类型名称',
        'front_end' => '前端stub目录',
        'back_end' => '后端stub目录',
        'content' => '详情',
    ];


    /**
     * @notes 添加场景
     * @return GenerateTypeValidate
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function sceneAdd()
    {
        return $this->only(['name','front_end','back_end','content']);
    }


    /**
     * @notes 编辑场景
     * @return GenerateTypeValidate
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function sceneEdit()
    {
        return $this->only(['id','name','front_end','back_end','content']);
    }


    /**
     * @notes 删除场景
     * @return GenerateTypeValidate
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return GenerateTypeValidate
     * @author likeadmin
     * @date 2023/04/14 03:56
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

}