<?php

namespace app\common\enum;

class SoftDeleteEnum
{
    const WITHOUT_TRASHED = 0;
    const WITH_TRASHED = 1;
    const ONLY_TRASHED = 2;
}