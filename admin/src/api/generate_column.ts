import request from '@/utils/request'

// 代码生成表字段信息表列表
export function apiGenerateColumnLists(params: any) {
    return request.get({ url: '/fieldslistinfo.generate_column/lists', params })
}

// 添加代码生成表字段信息表
export function apiGenerateColumnAdd(params: any) {
    return request.post({ url: '/fieldslistinfo.generate_column/add', params })
}

// 编辑代码生成表字段信息表
export function apiGenerateColumnEdit(params: any) {
    return request.post({ url: '/fieldslistinfo.generate_column/edit', params })
}

// 删除代码生成表字段信息表
export function apiGenerateColumnDelete(params: any) {
    return request.post({ url: '/fieldslistinfo.generate_column/delete', params })
}

// 代码生成表字段信息表详情
export function apiGenerateColumnDetail(params: any) {
    return request.get({ url: '/fieldslistinfo.generate_column/detail', params })
}