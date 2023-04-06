import request from '@/utils/request'

// 测试1表列表
export function apiTest1Lists(params: any) {
    return request.get({ url: '/test1.test1/lists', params })
}

// 添加测试1表
export function apiTest1Add(params: any) {
    return request.post({ url: '/test1.test1/add', params })
}

// 编辑测试1表
export function apiTest1Edit(params: any) {
    return request.post({ url: '/test1.test1/edit', params })
}

// 删除测试1表
export function apiTest1Delete(params: any) {
    return request.post({ url: '/test1.test1/delete', params })
}

// 测试1表详情
export function apiTest1Detail(params: any) {
    return request.get({ url: '/test1.test1/detail', params })
}