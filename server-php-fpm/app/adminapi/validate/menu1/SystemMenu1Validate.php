<?php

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
     * @date 2023/04/14 23:36
     */
    public function sceneAdd()
    {
        return $this->only(['name','pid','type','sort']);
    }


    /**
     * @notes 编辑场景
     * @return SystemMenu1Validate
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public function sceneEdit()
    {
        return $this->only(['id','name','pid','type','sort']);
    }


    /**
     * @notes 删除场景
     * @return SystemMenu1Validate
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return SystemMenu1Validate
     * @author likeadmin
     * @date 2023/04/14 23:36
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

}