<!-- vue3-tree -->
<template>
    <div>
        <el-card class="!border-none mb-4" shadow="never">
            <el-form
                ref="formRef"
                class="mb-[-16px]"
                :model="queryParams"
                inline
            >
                <el-form-item label="菜单名称" prop="name">
                    <el-input class="w-[280px]" v-model="queryParams.name" clearable placeholder="请输入菜单名称" />
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" @click="getLists">查询</el-button>
                    <el-button @click="resetParams">重置</el-button>
                </el-form-item>
            </el-form>
        </el-card>
        <el-card class="!border-none" shadow="never">
            <div>
                <el-button v-perms="['menu1.system_menu_1/add']" type="primary" @click="handleAdd()">
                    <template #icon>
                        <icon name="el-icon-Plus" />
                    </template>
                    新增
                </el-button>
                <el-button @click="handleExpand"> 展开/折叠 </el-button>
            </div>
            <div class="mt-4">
                <el-table
                    v-loading="loading"
                    ref="tableRef"
                    class="mt-4"
                    size="large"
                    :data="lists"
                    row-key="id"
                    :tree-props="{ children: 'children', hasChildren: 'hasChildren' }"
                >
                    <el-table-column label="菜单名称" prop="name" show-overflow-tooltip />
                    <el-table-column label="权限类型: M=目录，C=菜单，A=按钮" prop="type">
                        <template #default="{ row }">
                            <dict-value :options="dictData.generate_code_type" :value="row.type" />
                        </template>
                    </el-table-column>
                    <el-table-column label="菜单图标" prop="icon" show-overflow-tooltip />
                    <el-table-column label="操作" width="160" fixed="right">
                        <template #default="{ row }">
                            <el-button
                                v-perms="['menu1.system_menu_1/add']"
                                type="primary"
                                link
                                @click="handleAdd(row.id)"
                            >
                                新增
                            </el-button>
                             <el-button
                                v-perms="['menu1.system_menu_1/edit']"
                                type="primary"
                                link
                                @click="handleEdit(row)"
                            >
                                编辑
                            </el-button>
                            <el-button
                                v-perms="['menu1.system_menu_1/delete']"
                                type="danger"
                                link
                                @click="handleDelete(row.id)"
                            >
                                删除
                            </el-button>
                        </template>
                    </el-table-column>
                </el-table>
            </div>
        </el-card>
        <edit-popup v-if="showEdit" ref="editRef" :dict-data="dictData" @success="getLists" @close="showEdit = false" />
    </div>
</template>

<script lang="ts" setup name="systemMenu1Lists">
import { timeFormat } from '@/utils/util'
import { useDictData } from '@/hooks/useDictOptions'
import { apiSystemMenu1Lists, apiSystemMenu1Delete } from '@/api/system_menu_1'
import feedback from '@/utils/feedback'
import EditPopup from './edit.vue'
import type { ElTable, FormInstance } from 'element-plus'

const tableRef = shallowRef<InstanceType<typeof ElTable>>()
const formRef = shallowRef<FormInstance>()
const editRef = shallowRef<InstanceType<typeof EditPopup>>()
let isExpand = false

// 是否显示编辑框
const showEdit = ref(false)
const loading = ref(false)
const lists = ref<any[]>([])

// 查询条件
const queryParams = reactive({
    name: ''
})

const resetParams = () => {
    formRef.value?.resetFields()
    getLists()
}

const getLists = async () => {
    loading.value = true
    try {
        const data = await apiSystemMenu1Lists(queryParams)
        lists.value = data.lists
        loading.value = false
    } catch (error) {
        loading.value = false
    }
}

// 选中数据
const selectData = ref<any[]>([])

// 表格选择后回调事件
const handleSelectionChange = (val: any[]) => {
    selectData.value = val.map(({ id }) => id)
}

// 获取字典数据
const { dictData } = useDictData('generate_code_type')

// 添加
const handleAdd = async (id?: number) => {
    showEdit.value = true
    await nextTick()
    if (id) {
        editRef.value?.setFormData({
            pid: id
        })
    }
    editRef.value?.open('add')
}

// 编辑
const handleEdit = async (data: any) => {
    showEdit.value = true
    await nextTick()
    editRef.value?.open('edit')
    editRef.value?.setFormData(data)
}

// 删除
const handleDelete = async (id: number | any[]) => {
    await feedback.confirm('确定要删除？')
    await apiSystemMenu1Delete({ id })
    getLists()
}

const handleExpand = () => {
    isExpand = !isExpand
    toggleExpand(lists.value, isExpand)
}

const toggleExpand = (children: any[], unfold = true) => {
    for (const key in children) {
        tableRef.value?.toggleRowExpansion(children[key], unfold)
        if (children[key].children) {
            toggleExpand(children[key].children!, unfold)
        }
    }
}


getLists()
</script>

