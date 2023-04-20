import request from '@/utils/request'

// 代码生成器类型表列表
export function apiGenerateTypeLists(params: any) {
    return request.get({ url: '/generatetype.generate_type/lists', params })
}

// 添加代码生成器类型表
export function apiGenerateTypeAdd(params: any) {
    return request.post({ url: '/generatetype.generate_type/add', params })
}

// 编辑代码生成器类型表
export function apiGenerateTypeEdit(params: any) {
    return request.post({ url: '/generatetype.generate_type/edit', params })
}

// 删除代码生成器类型表
export function apiGenerateTypeDelete(params: any) {
    return request.post({ url: '/generatetype.generate_type/delete', params })
}

// 代码生成器类型表详情
export function apiGenerateTypeDetail(params: any) {
    return request.get({ url: '/generatetype.generate_type/detail', params })
}