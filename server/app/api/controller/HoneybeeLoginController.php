<?php

namespace app\api\controller;

use app\api\logic\LoginLogic;
use app\api\validate\WechatLoginValidate;

class HoneybeeLoginController extends BaseApiController
{

    public array $notNeedLogin = ['mnpLogin'];
    /**
     * @notes 小程序-登录接口
     * @return \think\response\Json
     * @author 段誉
     * @date 2022/9/20 19:48
     */
    public function mnpLogin()
    {
        $params = (new WechatLoginValidate())->post()->goCheck('mnpLogin');
        $res = LoginLogic::mnpLogin($params);
        if (false === $res) {
            return $this->fail(LoginLogic::getError());
        }
        return $this->success('', $res);
    }

}