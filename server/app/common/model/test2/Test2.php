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

namespace app\common\model\test2;


use app\common\model\BaseModel;
use think\model\concern\SoftDelete;


/**
 * test2模型
 * Class Test2
 * @package app\common\model\test2
 */
class Test2 extends BaseModel
{
    use SoftDelete;
    protected $name = 'test2';
    protected $deleteTime = 'delete_time';

    
    /**
     * @notes 关联test1_1to2_test2
     * @return \think\model\relation\HasMany
     * @author likeadmin
     * @date 2023/04/07 02:23
     */
    public function test1_1to2_test2()
    {
        return $this->hasMany(\app\common\model\test1\Test1::class, 'id', 'pid');
    }

}