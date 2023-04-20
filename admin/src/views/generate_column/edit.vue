<template>
    <div class="edit-popup">
        <popup
            ref="popupRef"
            :title="popupTitle"
            :async="true"
            width="550px"
            @confirm="handleSubmit"
            @close="handleClose"
        >
            <el-form ref="formRef" :model="formData" label-width="90px" :rules="formRules">
                <el-form-item label="表id" prop="table_id">
                    <el-input v-model="formData.table_id" clearable placeholder="请输入表id" />
                </el-form-item>
                <el-form-item label="字段名称" prop="column_name">
                    <el-input v-model="formData.column_name" clearable placeholder="请输入字段名称" />
                </el-form-item>
                <el-form-item label="字段描述" prop="column_comment">
                    <el-input v-model="formData.column_comment" clearable placeholder="请输入字段描述" />
                </el-form-item>
                <el-form-item label="字段类型" prop="column_type">
                    <el-input v-model="formData.column_type" clearable placeholder="请输入字段类型" />
                </el-form-item>
                <el-form-item label="排序" prop="sort">
                    <el-input v-model="formData.sort" clearable placeholder="请输入排序" />
                </el-form-item>
                <el-form-item label="是否必填 0-非必填 1-必填" prop="is_required">
                    <el-select class="flex-1" v-model="formData.is_required" clearable placeholder="请选择是否必填 0-非必填 1-必填">
                        <el-option 
                            v-for="(item, index) in dictData.yesOrNo"
                            :key="index" 
                            :label="item.name"
                            :value="parseInt(item.value)"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="是否为主键 0-不是 1-是" prop="is_pk">
                    <el-select class="flex-1" v-model="formData.is_pk" clearable placeholder="请选择是否为主键 0-不是 1-是">
                        <el-option 
                            v-for="(item, index) in dictData.yesOrNo"
                            :key="index" 
                            :label="item.name"
                            :value="parseInt(item.value)"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="是否为插入字段 0-不是 1-是" prop="is_insert">
                    <el-select class="flex-1" v-model="formData.is_insert" clearable placeholder="请选择是否为插入字段 0-不是 1-是">
                        <el-option 
                            v-for="(item, index) in dictData.yesOrNo"
                            :key="index" 
                            :label="item.name"
                            :value="parseInt(item.value)"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="是否为更新字段 0-不是 1-是" prop="is_update">
                    <el-select class="flex-1" v-model="formData.is_update" clearable placeholder="请选择是否为更新字段 0-不是 1-是">
                        <el-option 
                            v-for="(item, index) in dictData.yesOrNo"
                            :key="index" 
                            :label="item.name"
                            :value="parseInt(item.value)"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="是否为列表字段 0-不是 1-是" prop="is_lists">
                    <el-select class="flex-1" v-model="formData.is_lists" clearable placeholder="请选择是否为列表字段 0-不是 1-是">
                        <el-option 
                            v-for="(item, index) in dictData.yesOrNo"
                            :key="index" 
                            :label="item.name"
                            :value="parseInt(item.value)"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="是否为查询字段 0-不是 1-是" prop="is_query">
                    <el-select class="flex-1" v-model="formData.is_query" clearable placeholder="请选择是否为查询字段 0-不是 1-是">
                        <el-option 
                            v-for="(item, index) in dictData.yesOrNo"
                            :key="index" 
                            :label="item.name"
                            :value="parseInt(item.value)"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="查询类型" prop="query_type">
                    <el-input v-model="formData.query_type" clearable placeholder="请输入查询类型" />
                </el-form-item>
                <el-form-item label="显示类型" prop="view_type">
                    <el-input v-model="formData.view_type" clearable placeholder="请输入显示类型" />
                </el-form-item>
                <el-form-item label="字典类型" prop="dict_type">
                    <el-input v-model="formData.dict_type" clearable placeholder="请输入字典类型" />
                </el-form-item>
            </el-form>
        </popup>
    </div>
</template>

<script lang="ts" setup name="generateColumnEdit">
import type { FormInstance } from 'element-plus'
import Popup from '@/components/popup/index.vue'
import { apiGenerateColumnAdd, apiGenerateColumnEdit, apiGenerateColumnDetail } from '@/api/generate_column'
import { timeFormat } from '@/utils/util'
import type { PropType } from 'vue'
defineProps({
    dictData: {
        type: Object as PropType<Record<string, any[]>>,
        default: () => ({})
    }
})
const emit = defineEmits(['success', 'close'])
const formRef = shallowRef<FormInstance>()
const popupRef = shallowRef<InstanceType<typeof Popup>>()
const mode = ref('add')


// 弹窗标题
const popupTitle = computed(() => {
    return mode.value == 'edit' ? '编辑代码生成表字段信息表' : '新增代码生成表字段信息表'
})

// 表单数据
const formData = reactive({
    id: '',
    table_id: '',
    column_name: '',
    column_comment: '',
    column_type: '',
    sort: '',
    is_required: '',
    is_pk: '',
    is_insert: '',
    is_update: '',
    is_lists: '',
    is_query: '',
    query_type: '',
    view_type: '',
    dict_type: '',
})


// 表单验证
const formRules = reactive<any>({
    table_id: [{
        required: true,
        message: '请输入表id',
        trigger: ['blur']
    }],
    column_name: [{
        required: true,
        message: '请输入字段名称',
        trigger: ['blur']
    }],
    column_comment: [{
        required: true,
        message: '请输入字段描述',
        trigger: ['blur']
    }],
    column_type: [{
        required: true,
        message: '请输入字段类型',
        trigger: ['blur']
    }]
})


// 获取详情
const setFormData = async (data: Record<any, any>) => {
    for (const key in formData) {
        if (data[key] != null && data[key] != undefined) {
            //@ts-ignore
            formData[key] = data[key]
        }
    }
    
    
}

const getDetail = async (row: Record<string, any>) => {
    const data = await apiGenerateColumnDetail({
        id: row.id
    })
    setFormData(data)
}


// 提交按钮
const handleSubmit = async () => {
    await formRef.value?.validate()
    const data = { ...formData,  }
    mode.value == 'edit' 
        ? await apiGenerateColumnEdit(data) 
        : await apiGenerateColumnAdd(data)
    popupRef.value?.close()
    emit('success')
}

//打开弹窗
const open = (type = 'add') => {
    mode.value = type
    popupRef.value?.open()
}

// 关闭回调
const handleClose = () => {
    emit('close')
}



defineExpose({
    open,
    setFormData,
    getDetail
})
</script>
