<?php
function statusThai($status)
{
    return match ($status) {
        'pending' => 'รอดำเนินการ',
        'in_progress' => 'กำลังดำเนินการ',
        'completed' => 'เสร็จสิ้น',
        default => 'ไม่ทราบสถานะ'
    };
}