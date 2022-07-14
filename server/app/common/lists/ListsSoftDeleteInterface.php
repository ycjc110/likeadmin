<?php

namespace app\common\lists;

use think\db\BaseQuery;

interface ListsSoftDeleteInterface
{
    /**
     * @notes 设置支持软删除的Query
     * @author Non1TH
     * @return BaseQuery
     */
    public function setSoftDeleteQuery(): BaseQuery;
}