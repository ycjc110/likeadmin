import request from '@/utils/request'

// 测试2表列表
export function apiTest2Lists(params: any) {
    return request.get({ url: '/test2.test2/lists', params })
}

// 添加测试2表
export function apiTest2Add(params: any) {
    return request.post({ url: '/test2.test2/add', params })
}

// 编辑测试2表
export function apiTest2Edit(params: any) {
    return request.post({ url: '/test2.test2/edit', params })
}

// 删除测试2表
export function apiTest2Delete(params: any) {
    return request.post({ url: '/test2.test2/delete', params })
}

// 测试2表详情
export function apiTest2Detail(params: any) {
    return request.get({ url: '/test2.test2/detail', params })
}