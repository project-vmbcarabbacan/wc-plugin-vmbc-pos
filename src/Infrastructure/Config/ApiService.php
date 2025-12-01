<?php

namespace VMBCPOS\Infrastructure\Config;

class ApiService
{
    public const VMBC_URL = 'vmbc-pos/v1';
    /* this const file will be use on vue root IDs */
    public const VUE_ID_COUNTER = 'vmbc-pos-counter';

    public const VUE_ID_COUNTER_SETTING = 'WC_POS_COUNTER_SETTING';

    public const POST_TITLE = 'POS Order';
    public const POST_TYPE = 'pos_order';
    public const POST_STATUS = 'publish';
    public const POS_TAX = 'POS Tax';
}
