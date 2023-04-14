<?php

namespace app\common\model\adminUser;


use app\common\model\BaseModel;
use think\model\concern\SoftDelete;


/**
 * admin用户表1模型
 * Class Admin1
 * @package app\common\model\adminUser
 */
class Admin1 extends BaseModel
{
    use SoftDelete;
    protected $name = 'admin_1';
    protected $deleteTime = 'delete_time';

    
}