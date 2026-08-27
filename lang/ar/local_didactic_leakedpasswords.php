<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = 'كشف كلمات المرور المسربة (Didactic)';
$string['task_check_leaked_passwords'] = 'تدقيق المستخدمين للبحث عن كلمات المرور المسربة';

$string['enable_task'] = 'تفعيل تدقيق كلمات المرور';
$string['enable_task_desc'] = 'تفعيل أو تعطيل المهمة المجدولة التي تفحص كلمات مرور المستخدمين مقارنة بقائمة كلمات المرور المسربة.';
$string['enable_email_notifications'] = 'تفعيل إشعارات البريد الإلكتروني';
$string['enable_email_notifications_desc'] = 'تفعيل أو تعطيل إرسال إشعارات البريد الإلكتروني للمستخدمين عند إعادة تعيين كلمة المرور الضعيفة أو المسربة.';
$string['leaked_passwords_list'] = 'قائمة كلمات المرور المسربة';
$string['leaked_passwords_list_desc'] = 'أدخل كلمة مرور مسربة واحدة في كل سطر. ستقوم المهمة المجدولة بفحص كلمات مرور المستخدمين النشطين مقارنة بهذه القائمة.';

$string['email_subject'] = 'عنوان إشعار البريد الإلكتروني';
$string['email_subject_desc'] = 'سطر موضوع إشعار البريد الإلكتروني المرسل إلى المستخدمين الذين تمت إعادة تعيين كلمة المرور الخاصة بهم.';
$string['email_subject_default'] = 'تنبيه أمني: تم تحديث كلمة المرور الخاصة بك على {sitename}';

$string['email_body'] = 'نص إشعار البريد الإلكتروني';
$string['email_body_desc'] = 'قالب البريد الإلكتروني للإشعار. العناصر النائبة المتاحة: {firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}.';
$string['email_body_default'] = 'مرحباً {firstname} {lastname}،

خلال تدقيق أمني روتيني على {sitename}، تم اكتشاف أن كلمة المرور الحالية الخاصة بك تتطابق مع قائمة معروفة لكلمات المرور المسربة والمخترقة على الإنترنت.

لحماية حسابك، تمت إعادة تعيين كلمة المرور الخاصة بك وتعيين كلمة مرور مؤقتة وآمنة:

اسم المستخدم: {username}
كلمة المرور المؤقتة: {newpassword}

رابط الدخول: {link}

تعليمات هامة:
1. سجّل الدخول فوراً باستخدام اسم المستخدم وكلمة المرور المؤقتة الموضحة أعلاه.
2. عند تسجيل الدخول، سيُطلب منك إنشاء كلمة مرور جديدة وآمنة.
3. اختر كلمة مرور قوية تحتوي على مزيج من الحروف والأرقام والرموز، وتجنب إعادة استخدام كلمات المرور من مواقع أخرى.

مع خالص التحيات،
فريق الأمان - {sitename}';

$string['auditlog'] = 'سجل تدقيق كلمات المرور المسربة';
$string['log_userid'] = 'مُعرّف المستخدم';
$string['log_username'] = 'اسم المستخدم';
$string['log_email'] = 'البريد الإلكتروني';
$string['log_leakedpass'] = 'كلمة المرور المسربة المطابقة';
$string['log_status'] = 'حالة الإشعار';
$string['log_timecreated'] = 'التاريخ والوقت';
$string['filter_user'] = 'المستخدم / البريد الإلكتروني';
$string['filter_datefrom'] = 'من تاريخ';
$string['filter_dateto'] = 'إلى تاريخ';
$string['filter_search'] = 'تصفية';
$string['filter_reset'] = 'إعادة تعيين الفلاتر';
$string['export_excel'] = 'تصدير إلى Excel';
$string['no_logs_found'] = 'لم يتم العثور على سجلات تدقيق.';
$string['privacy:metadata'] = 'يسجل ملحق كشف كلمات المرور المسربة بيانات التدقيق المتعلقة بإعادة تعيين كلمات المرور لتحديد الحسابات المخترقة، ولكنه لا يشارك أو يصدر هذه البيانات خارجياً.';
$string['privacy:metadata:local_didactic_leakedpasswords_log'] = 'جدول السجلات الذي يخزن معلومات حول المستخدمين الذين تطابقت كلمات مرورهم مع كلمات مرور مسربة وتمت إعادة تعيينها.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = 'مُعرّف سجل التدقيق.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = 'مُعرّف المستخدم الذي تمت إعادة تعيين كلمة المرور الخاصة به.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = 'اسم المستخدم للحساب المتأثر.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = 'عنوان البريد الإلكتروني للمستخدم المتأثر.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = 'نمط كلمة المرور المسربة أو الضعيفة التي تم اكتشافها.';
$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = 'حالة تسليم الإشعار (مثل: email_sent, email_failed, email_disabled).';
$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = 'الطابع الزمني لعملية إعادة تعيين كلمة المرور وإنشاء السجل.';
