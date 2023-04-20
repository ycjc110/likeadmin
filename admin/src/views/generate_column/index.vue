<template>
    <div>
        <el-card class="!border-none mb-4" shadow="never">
            <el-form
                class="mb-[-16px]"
                :model="queryParams"
                inline
            >
                <el-form-item label="表id" prop="table_id">
                    <el-input class="w-[280px]" v-model="queryParams.table_id" clearable placeholder="请输入表id" />
                </el-form-item>
                <el-form-item label="字段名称" prop="column_name">
                    <el-input class="w-[280px]" v-model="queryParams.column_name" clearable placeholder="请输入字段名称" />
                </el-form-item>
                <el-form-item label="字段描述" prop="column_comment">
                    <el-input class="w-[280px]" v-model="queryParams.column_comment" clearable placeholder="请输入字段描述" />
                </el-form-item>
                <el-form-item>
                    <el-button type="primary" @click="resetPage">查询</el-button>
                    <el-button @click="resetParams">重置</el-button>
                </el-form-item>
            </el-form>
        </el-card>
        <el-card class="!border-none" v-loading="pager.loading" shadow="never">
            <el-button v-perms="['fieldsListInfo.generate_column/add']" type="primary" @click="handleAdd">
                <template #icon>
                    <icon name="el-icon-Plus" />
                </template>
                新增
            </el-button>
            <el-button
                v-perms="['fieldsListInfo.generate_column/delete']"
                :disabled="!selectData.length"
                @click="handleDelete(selectData)"
            >
                删除
            </el-button>
            <div class="mt-4">
                <el-table :data="pager.lists" @selection-change="handleSelectionChange">
                    <el-table-column type="selection" width="55" />
                    <el-table-column label="表id" prop="table_id" show-overflow-tooltip />
                    <el-table-column label="字段名称" prop="column_name" show-overflow-tooltip />
                    <el-table-column label="字段描述" prop="column_comment" show-overflow-tooltip />
                    <el-table-column label="字段类型" prop="column_type" show-overflow-tooltip />
                    <el-table-column label="排序" prop="sort" show-overflow-tooltip />
                    <el-table-column label="是否必填 0-非必填 1-必填" prop="is_required">
                        <template #default="{ row }">
                            <dict-value :options="dictData.yesOrNo" :value="row.is_required" />
                        </template>
                    </el-table-column>
                    <el-table-column label="是否为主键 0-不是 1-是" prop="is_pk">
                        <template #default="{ row }">
                            <dict-value :options="dictData.yesOrNo" :value="row.is_pk" />
                        </template>
                    </el-table-column>
                    <el-table-column label="是否为插入字段 0-不是 1-是" prop="is_insert">
                        <template #default="{ row }">
                            <dict-value :options="dictData.yesOrNo" :value="row.is_insert" />
                        </template>
                    </el-table-column>
                    <el-table-column label="是否为更新字段 0-不是 1-是" prop="is_update">
                        <template #default="{ row }">
                            <dict-value :options="dictData.yesOrNo" :value="row.is_update" />
                        </template>
                    </el-table-column>
                    <el-table-column label="是否为列表字段 0-不是 1-是" prop="is_lists">
                        <template #default="{ row }">
                            <dict-value :options="dictData.yesOrNo" :value="row.is_lists" />
                        </template>
                    </el-table-column>
                    <el-table-column label="是否为查询字段 0-不是 1-是" prop="is_query">
                        <template #default="{ row }">
                            <dict-value :options="dictData.yesOrNo" :value="row.is_query" />
                        </template>
                    </el-table-column>
                    <el-table-column label="查询类型" prop="query_type" show-overflow-tooltip />
                    <el-table-column label="显示类型" prop="view_type" show-overflow-tooltip />
                    <el-table-column label="字典类型" prop="dict_type" show-overflow-tooltip />
                    <el-table-column label="操作" width="120" fixed="right">
                        <template #default="{ row }">
                             <el-button
                                v-perms="['fieldsListInfo.generate_column/edit']"
                                type="primary"
                                link
                                @click="handleEdit(row)"
                            >
                                编辑
                            </el-button>
                            <el-button
                                v-perms="['fieldsListInfo.generate_column/delete']"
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
            <div class="flex mt-4 justify-end">
                <pagination v-model="pager" @change="getLists" />
            </div>
        </el-card>
        <edit-popup v-if="showEdit" ref="editRef" :dict-data="dictData" @success="getLists" @close="showEdit = false" />
    </div>
</template>

<script lang="ts" setup name="generateColumnLists">
import { usePaging } from '@/hooks/usePaging'
import { useDictData } from '@/hooks/useDictOptions'
import { apiGenerateColumnLists, apiGenerateColumnDelete } from '@/api/generate_column'
import { timeFormat } from '@/utils/util'
import feedback from '@/utils/feedback'
import EditPopup from './edit.vue'

const editRef = shallowRef<InstanceType<typeof EditPopup>>()
// 是否显示编辑框
const showEdit = ref(false)


// 查询条件
const queryParams = reactive({
    table_id: '',
    column_name: '',
    column_comment: ''
})

// 选中数据
const selectData = ref<any[]>([])

// 表格选择后回调事件
const handleSelectionChange = (val: any[]) => {
    selectData.value = val.map(({ id }) => id)
}

// 获取字典数据
const { dictData } = useDictData('yesOrNo')

// 分页相关
const { pager, getLists, resetParams, resetPage } = usePaging({
    fetchFun: apiGenerateColumnLists,
    params: queryParams
})

// 添加
const handleAdd = async () => {
    showEdit.value = true
    await nextTick()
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
    await apiGenerateColumnDelete({ id })
    getLists()
}

getLists()
</script>

