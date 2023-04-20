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
                <el-form-item label="类型名称" prop="name">
                    <el-input v-model="formData.name" clearable placeholder="请输入类型名称" />
                </el-form-item>
                <el-form-item label="前端stub目录" prop="front_end">
                    <el-input v-model="formData.front_end" clearable placeholder="请输入前端stub目录" />
                </el-form-item>
                <el-form-item label="后端stub目录" prop="back_end">
                    <el-input v-model="formData.back_end" clearable placeholder="请输入后端stub目录" />
                </el-form-item>
                <el-form-item label="详情" prop="content">
                    <el-input v-model="formData.content" clearable placeholder="请输入详情" />
                </el-form-item>
            </el-form>
        </popup>
    </div>
</template>

<script lang="ts" setup name="generateTypeEdit">
import type { FormInstance } from 'element-plus'
import Popup from '@/components/popup/index.vue'
import { apiGenerateTypeAdd, apiGenerateTypeEdit, apiGenerateTypeDetail } from '@/api/generate_type'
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
    return mode.value == 'edit' ? '编辑代码生成器类型表' : '新增代码生成器类型表'
})

// 表单数据
const formData = reactive({
    id: '',
    name: '',
    front_end: '',
    back_end: '',
    content: '',
})


// 表单验证
const formRules = reactive<any>({
    name: [{
        required: true,
        message: '请输入类型名称',
        trigger: ['blur']
    }],
    front_end: [{
        required: true,
        message: '请输入前端stub目录',
        trigger: ['blur']
    }],
    back_end: [{
        required: true,
        message: '请输入后端stub目录',
        trigger: ['blur']
    }],
    content: [{
        required: true,
        message: '请输入详情',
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
    const data = await apiGenerateTypeDetail({
        id: row.id
    })
    setFormData(data)
}


// 提交按钮
const handleSubmit = async () => {
    await formRef.value?.validate()
    const data = { ...formData,  }
    mode.value == 'edit' 
        ? await apiGenerateTypeEdit(data) 
        : await apiGenerateTypeAdd(data)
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
