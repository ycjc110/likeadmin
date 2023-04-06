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

namespace app\adminapi\validate\fieldsListInfo;


use app\common\validate\BaseValidate;


/**
 * 字段信息表验证器
 * Class GenerateColumnValidate
 * @package app\adminapi\validate\fieldsListInfo
 */
class GenerateColumnValidate extends BaseValidate
{

     /**
      * 设置校验规则
      * @var string[]
      */
    protected $rule = [
        'id' => 'require',
        'table_id' => 'require',
        'column_name' => 'require',
        'column_comment' => 'require',
        'column_type' => 'require',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id' => 'id',
        'table_id' => '表id',
        'column_name' => '字段名称',
        'column_comment' => '字段描述',
        'column_type' => '字段类型',
    ];


    /**
     * @notes 添加场景
     * @return GenerateColumnValidate
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function sceneAdd()
    {
        return $this->only(['table_id','column_name','column_comment','column_type']);
    }


    /**
     * @notes 编辑场景
     * @return GenerateColumnValidate
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function sceneEdit()
    {
        return $this->only(['id','table_id','column_name','column_comment','column_type']);
    }


    /**
     * @notes 删除场景
     * @return GenerateColumnValidate
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return GenerateColumnValidate
     * @author likeadmin
     * @date 2023/04/07 02:28
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

}