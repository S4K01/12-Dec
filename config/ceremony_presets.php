<?php
declare(strict_types=1);

return [
    'stage_modes' => [
        'standby'       => ['label_ar' => 'شاشة الترحيب الملكية', 'label_en' => 'Royal Welcome Standby'],
        'countdown'     => ['label_ar' => 'العد التنازلي لانطلاق الحفل', 'label_en' => 'Live Ceremony Countdown'],
        'spotlight'     => ['label_ar' => 'تكريم الخريج على المسرح', 'label_en' => 'Graduate Stage Spotlight'],
        'valedictorian' => ['label_ar' => 'لوحة أوائل الأقسام والشرف', 'label_en' => 'Valedictorians & Honors'],
        'mosaic'        => ['label_ar' => 'جدار فسيفساء الدفعة الكاملة', 'label_en' => 'Full Class Mosaic Wall'],
        'faculty'       => ['label_ar' => 'تحية الأساتذة والدكاترة', 'label_en' => 'Faculty Appreciation Wall'],
        'memories'      => ['label_ar' => 'شريط ذكريات ومحطات الدفعة', 'label_en' => 'Class Journey Memories'],
        'paused'        => ['label_ar' => 'ستارة الاستراحة المؤقتة', 'label_en' => 'Intermission Curtain'],
    ],
    'block_types' => [
        'hero_portrait'       => ['label_ar' => 'البورتريه الرئيسي للخريج', 'label_en' => 'Primary Stage Portrait'],
        'identity_header'     => ['label_ar' => 'الاسم واللقب ورقم المسرح', 'label_en' => 'Name, Nickname & Stage #'],
        'department_ribbon'   => ['label_ar' => 'شارة القسم والكلية', 'label_en' => 'Department & Track Ribbon'],
        'specialization_gpa'  => ['label_ar' => 'التخصص والتقدير ومرتبة الشرف', 'label_en' => 'Specialization & GPA Honors'],
        'graduation_project'  => ['label_ar' => 'مشروع التخرج التطبيقي', 'label_en' => 'Graduation Capstone Project'],
        'tech_stack_chips'    => ['label_ar' => 'التقنيات والأدوات المستخدمة', 'label_en' => 'Project Tech Stack Chips'],
        'favorite_quote'      => ['label_ar' => 'الكلمة المفضلة للخريج', 'label_en' => 'Personal Commencement Quote'],
        'achievement_badges'  => ['label_ar' => 'أوسمة التميز والإنجازات', 'label_en' => 'Distinction & Award Badges'],
        'mentor_dedication'   => ['label_ar' => 'إهداء وشكر خاص', 'label_en' => 'Special Dedication Card'],
        'custom_field_grid'   => ['label_ar' => 'شبكة الحقول المخصصة', 'label_en' => 'Dynamic Custom Fields Grid'],
        'multi_photo_strip'   => ['label_ar' => 'شريط الصور التذكارية', 'label_en' => 'Multi-Photo Memory Strip'],
        'custom_text_block'   => ['label_ar' => 'كتلة نصية حرة مخصصة', 'label_en' => 'Custom Announcement Block'],
    ],
    'screen_profiles' => [
        ['key' => 'laptop_1366',   'label' => 'Laptop HD (1366×768)',        'w' => 1260, 'h' => 540],
        ['key' => 'fhd_1080p',     'label' => 'Projector 1080p (1920×1080)', 'w' => 1760, 'h' => 740],
        ['key' => 'qhd_1440p',     'label' => 'Stage LED 1440p (2560×1440)', 'w' => 2280, 'h' => 960],
        ['key' => 'uhd_4k',        'label' => 'Auditorium 4K (3840×2160)',   'w' => 3400, 'h' => 1380],
        ['key' => 'ultrawide_219', 'label' => 'Ultrawide Wall (3440×1440)',  'w' => 3160, 'h' => 920],
    ],
];
