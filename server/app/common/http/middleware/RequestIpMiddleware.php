<?php

declare(strict_types=1);

namespace app\common\http\middleware;

use think\Request;
use think\facade\Config;
use ReflectionClass;

class RequestIpMiddleware
{
    public function handle(Request $request, \Closure $next)
    {
        $ip = $request->ip();

        // 获取配置的 IP 地址头顺序
        $ipHeaders = Config::get('project.cdn.ip_headers', []);

        foreach ($ipHeaders as $header) {
            if ($request->header($header)) {
                $ip = $request->header($header);
                $ip = explode(',', $ip)[0]; // 取第一个 IP 地址
                break;
            }
        }

        // 使用反射来设置 protected 属性
        $reflection = new ReflectionClass($request);
        $property = $reflection->getProperty('realIP');
        $property->setAccessible(true);
        $property->setValue($request, $ip);

        return $next($request);
    }
}
