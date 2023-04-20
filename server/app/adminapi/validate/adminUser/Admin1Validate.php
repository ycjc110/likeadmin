<?php

namespace app\adminapi\validate\adminUser;


use app\common\validate\BaseValidate;


/**
 * admin用户表1验证器
 * Class Admin1Validate
 * @package app\adminapi\validate\adminUser
 */
class Admin1Validate extends BaseValidate
{

     /**
      * 设置校验规则
      * @var string[]
      */
    protected $rule = [
        'id' => 'require',
        'name' => 'require',
        'root' => 'require',
        'avatar' => 'require',
        'account' => 'require',
        'password' => 'require',
    ];


    /**
     * 参数描述
     * @var string[]
     */
    protected $field = [
        'id' => 'id',
        'name' => '名称',
        'root' => '是否超级管理员 0-否 1-是',
        'avatar' => '用户头像',
        'account' => '账号',
        'password' => '密码',
    ];


    /**
     * @notes 添加场景
     * @return Admin1Validate
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function sceneAdd()
    {
        return $this->only(['name','root','avatar','account','password']);
    }


    /**
     * @notes 编辑场景
     * @return Admin1Validate
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function sceneEdit()
    {
        return $this->only(['id','name','root','avatar','account','password']);
    }


    /**
     * @notes 删除场景
     * @return Admin1Validate
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function sceneDelete()
    {
        return $this->only(['id']);
    }


    /**
     * @notes 详情场景
     * @return Admin1Validate
     * @author likeadmin
     * @date 2023/04/14 23:34
     */
    public function sceneDetail()
    {
        return $this->only(['id']);
    }

}