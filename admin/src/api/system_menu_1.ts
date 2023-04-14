// vue3
import request from '@/utils/request'

// 系统菜单表列表
export function apiSystemMenu1Lists(params: any) {
    return request.get({ url: '/menu1.system_menu_1/lists', params })
}

// 添加系统菜单表
export function apiSystemMenu1Add(params: any) {
    return request.post({ url: '/menu1.system_menu_1/add', params })
}

// 编辑系统菜单表
export function apiSystemMenu1Edit(params: any) {
    return request.post({ url: '/menu1.system_menu_1/edit', params })
}

// 删除系统菜单表
export function apiSystemMenu1Delete(params: any) {
    return request.post({ url: '/menu1.system_menu_1/delete', params })
}

// 系统菜单表详情
export function apiSystemMenu1Detail(params: any) {
    return request.get({ url: '/menu1.system_menu_1/detail', params })
}