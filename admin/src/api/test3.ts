import request from '@/utils/request'

// 测试3表列表
export function apiTest3Lists(params: any) {
    return request.get({ url: '/test3.test3/lists', params })
}

// 添加测试3表
export function apiTest3Add(params: any) {
    return request.post({ url: '/test3.test3/add', params })
}

// 编辑测试3表
export function apiTest3Edit(params: any) {
    return request.post({ url: '/test3.test3/edit', params })
}

// 删除测试3表
export function apiTest3Delete(params: any) {
    return request.post({ url: '/test3.test3/delete', params })
}

// 测试3表详情
export function apiTest3Detail(params: any) {
    return request.get({ url: '/test3.test3/detail', params })
}