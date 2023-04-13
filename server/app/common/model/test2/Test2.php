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



/**
 * 测试2模型
 * Class Test2
 * @package app\common\model\test2
 */
class Test2 extends BaseModel
{
    
    protected $name = 'test2';
    

    
    /**
     * @notes 关联test1totest2
     * @return \think\model\relation\HasMany
     * @author likeadmin
     * @date 2023/04/14 01:35
     */
    public function test1totest2()
    {
        return $this->belongsTo(\app\common\model\test1\Test1::class, 'pid', 'id');
    }

}