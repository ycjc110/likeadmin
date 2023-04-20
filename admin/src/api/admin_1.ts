// vue3
import request from '@/utils/request'

// 管理员表列表
export function apiAdmin1Lists(params: any) {
    return request.get({ url: '/adminuser.admin_1/lists', params })
}

// 添加管理员表
export function apiAdmin1Add(params: any) {
    return request.post({ url: '/adminuser.admin_1/add', params })
}

// 编辑管理员表
export function apiAdmin1Edit(params: any) {
    return request.post({ url: '/adminuser.admin_1/edit', params })
}

// 删除管理员表
export function apiAdmin1Delete(params: any) {
    return request.post({ url: '/adminuser.admin_1/delete', params })
}

// 管理员表详情
export function apiAdmin1Detail(params: any) {
    return request.get({ url: '/adminuser.admin_1/detail', params })
}