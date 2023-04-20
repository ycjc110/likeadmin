<!-- vue3 -->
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
                <el-form-item label="菜单名称" prop="name">
                    <el-input v-model="formData.name" clearable placeholder="请输入菜单名称" />
                </el-form-item>
                <el-form-item label="上级菜单" prop="pid">
                    <el-tree-select
                        class="flex-1"
                        v-model="formData.pid"
                        :data="treeList"
                        clearable
                        node-key="id"
                        :props="{ label: 'name', value: 'id', children: 'children' }"
                        :default-expand-all="true"
                        placeholder="请选择上级菜单"
                        check-strictly
                    />
                </el-form-item>
                <el-form-item label="权限类型: M=目录，C=菜单，A=按钮" prop="type">
                    <el-select class="flex-1" v-model="formData.type" clearable placeholder="请选择权限类型: M=目录，C=菜单，A=按钮">
                        <el-option 
                            v-for="(item, index) in dictData.generate_code_type"
                            :key="index" 
                            :label="item.name"
                            :value="item.value"
                        />
                    </el-select>
                </el-form-item>
                <el-form-item label="菜单图标" prop="icon">
                    <el-input v-model="formData.icon" clearable placeholder="请输入菜单图标" />
                </el-form-item>
                <el-form-item label="菜单排序" prop="sort">
                    <el-input v-model="formData.sort" clearable placeholder="请输入菜单排序" />
                </el-form-item>
                <el-form-item label="权限标识" prop="perms">
                    <el-input v-model="formData.perms" clearable placeholder="请输入权限标识" />
                </el-form-item>
                <el-form-item label="路由地址" prop="paths">
                    <el-input v-model="formData.paths" clearable placeholder="请输入路由地址" />
                </el-form-item>
                <el-form-item label="前端组件" prop="component">
                    <el-input v-model="formData.component" clearable placeholder="请输入前端组件" />
                </el-form-item>
                <el-form-item label="选中路径" prop="selected">
                    <el-input v-model="formData.selected" clearable placeholder="请输入选中路径" />
                </el-form-item>
                <el-form-item label="路由参数" prop="params">
                    <el-input v-model="formData.params" clearable placeholder="请输入路由参数" />
                </el-form-item>
                <el-form-item label="是否缓存: 0=否, 1=是" prop="is_cache">
                    <el-input v-model="formData.is_cache" clearable placeholder="请输入是否缓存: 0=否, 1=是" />
                </el-form-item>
                <el-form-item label="是否显示: 0=否, 1=是" prop="is_show">
                    <el-input v-model="formData.is_show" clearable placeholder="请输入是否显示: 0=否, 1=是" />
                </el-form-item>
                <el-form-item label="是否禁用: 0=否, 1=是" prop="is_disable">
                    <el-input v-model="formData.is_disable" clearable placeholder="请输入是否禁用: 0=否, 1=是" />
                </el-form-item>
                <el-form-item label="创建时间" prop="create_time">
                    <el-input v-model="formData.create_time" clearable placeholder="请输入创建时间" />
                </el-form-item>
                <el-form-item label="更新时间" prop="update_time">
                    <el-input v-model="formData.update_time" clearable placeholder="请输入更新时间" />
                </el-form-item>
            </el-form>
        </popup>
    </div>
</template>

<script lang="ts" setup name="systemMenu1Edit">
import type { FormInstance } from 'element-plus'
import Popup from '@/components/popup/index.vue'
import { apiSystemMenu1Lists, apiSystemMenu1Add, apiSystemMenu1Edit, apiSystemMenu1Detail } from '@/api/system_menu_1'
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
const treeList = ref<any[]>([])

// 弹窗标题
const popupTitle = computed(() => {
    return mode.value == 'edit' ? '编辑系统菜单表' : '新增系统菜单表'
})

// 表单数据
const formData = reactive({
    id: '',
    name: '',
    pid: '',
    type: '',
    icon: '',
    sort: '',
    perms: '',
    paths: '',
    component: '',
    selected: '',
    params: '',
    is_cache: '',
    is_show: '',
    is_disable: '',
    create_time: '',
    update_time: '',
})


// 表单验证
const formRules = reactive<any>({
    name: [{
        required: true,
        message: '请输入菜单名称',
        trigger: ['blur']
    }],
    pid: [{
        required: true,
        message: '请输入上级菜单',
        trigger: ['blur']
    }],
    type: [{
        required: true,
        message: '请选择权限类型: M=目录，C=菜单，A=按钮',
        trigger: ['blur']
    }],
    sort: [{
        required: true,
        message: '请输入菜单排序',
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
    const data = await apiSystemMenu1Detail({
        id: row.id
    })
    setFormData(data)
}


// 提交按钮
const handleSubmit = async () => {
    await formRef.value?.validate()
    const data = { ...formData,  }
    mode.value == 'edit'
        ? await apiSystemMenu1Edit(data)
        : await apiSystemMenu1Add(data)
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

const getLists = async () => {
   const data: any = await apiSystemMenu1Lists()
   const item = { id: 0, name: '顶级', children: [] }
   item.children = data.lists
   treeList.value.push(item)
}

getLists()

defineExpose({
    open,
    setFormData,
    getDetail
})
</script>
