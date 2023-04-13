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

namespace app\common\model\test3;


use app\common\model\BaseModel;



/**
 * 测试3模型
 * Class Test3
 * @package app\common\model\test3
 */
class Test3 extends BaseModel
{
    
    protected $name = 'test3';
    

    
    /**
     * @notes 关联test3stoonetest1
     * @return \think\model\relation\HasOne
     * @author likeadmin
     * @date 2023/04/14 02:57
     */
    public function test3stoonetest1()
    {
        return $this->hasOne(\app\common\model\test1\Test1::class, 'id', 'pid');
    }

}