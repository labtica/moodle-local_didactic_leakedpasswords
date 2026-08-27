<?php
// This file is part of Moodle - http://moodle.org/

defined('MOODLE_INTERNAL') || die();

$string['pluginname'] = '流出パスワード検知 (Didactic)';
$string['task_check_leaked_passwords'] = '流出パスワードのユーザー監査';

$string['enable_task'] = 'パスワード監査を有効にする';
$string['enable_task_desc'] = '流出パスワードリストとユーザーのパスワードを照合するスケジュールタスクを有効または無効にします。';
$string['enable_email_notifications'] = 'メール通知を有効にする';
$string['enable_email_notifications_desc'] = '脆弱なパスワードまたは流出したパスワードがリセットされた際に、ユーザーへ通知メールを送信するかどうかを設定します。';
$string['leaked_passwords_list'] = '流出パスワードリスト';
$string['leaked_passwords_list_desc'] = '1行に1つの流出パスワードを入力してください。スケジュールタスクがアクティブユーザーのパスワードとこのリストを照合します。';

$string['email_subject'] = 'メール通知の件名';
$string['email_subject_desc'] = 'パスワードがリセットされたユーザーに送信される通知メールの件名です。';
$string['email_subject_default'] = 'セキュリティ通知: {sitename} のパスワードが更新されました';

$string['email_body'] = 'メール通知の本文';
$string['email_body_desc'] = '通知メールのテンプレートです。利用可能なプレースホルダー: {firstname}, {lastname}, {username}, {newpassword}, {link}, {sitename}。';
$string['email_body_default'] = 'こんにちは {firstname} {lastname} さん、

{sitename} の定期セキュリティ監査において、あなたのアカウントの現在のパスワードがインターネット上で既知の流出・侵害されたパスワードと一致していることが検知されました。

アカウントを保護するため、パスワードを新しい安全な仮パスワードにリセットしました:

ユーザー名: {username}
仮パスワード: {newpassword}

アクセスリンク: {link}

重要な手順:
1. 上記のユーザー名と仮パスワードを使用して、直ちにログインしてください。
2. ログイン後、新しい安全なパスワードの設定が求められます。
3. 文字、数字、記号を組み合わせた強固なパスワードを設定し、他サイトで使用しているパスワードの再利用は避けてください。

よろしくお願いいたします。
セキュリティチーム - {sitename}';

$string['auditlog'] = '流出パスワード監査ログ';
$string['log_userid'] = 'ユーザーID';
$string['log_username'] = 'ユーザー名';
$string['log_email'] = 'メールアドレス';
$string['log_leakedpass'] = '一致した流出パスワード';
$string['log_status'] = '通知ステータス';
$string['log_timecreated'] = '日時';
$string['filter_user'] = 'ユーザー / メール';
$string['filter_datefrom'] = '開始日';
$string['filter_dateto'] = '終了日';
$string['filter_search'] = '絞り込み';
$string['filter_reset'] = 'フィルター解除';
$string['export_excel'] = 'Excelへエクスポート';
$string['no_logs_found'] = '監査ログが見つかりませんでした。';
$string['privacy:metadata'] = '流出パスワード検知プラグインは、侵害されたアカウントを特定するためにパスワードリセットに関する監査データを記録しますが、このデータを外部と共有またはエクスポートすることはありません。';
$string['privacy:metadata:local_didactic_leakedpasswords_log'] = '脆弱または流出したパスワードと一致し、リセットされたユーザーに関する情報を保存するログテーブルです。';
$string['privacy:metadata:local_didactic_leakedpasswords_log:id'] = 'ログレコードの識別子。';
$string['privacy:metadata:local_didactic_leakedpasswords_log:userid'] = 'パスワードがリセットされたユーザーのID。';
$string['privacy:metadata:local_didactic_leakedpasswords_log:username'] = '該当アカウントのユーザー名。';
$string['privacy:metadata:local_didactic_leakedpasswords_log:email'] = '該当ユーザーのメールアドレス。';
$string['privacy:metadata:local_didactic_leakedpasswords_log:leaked_password_ref'] = '検知された脆弱または流出パスワードのパターン。';
$string['privacy:metadata:local_didactic_leakedpasswords_log:status'] = '通知の送信ステータス (例: email_sent, email_failed, email_disabled)。';
$string['privacy:metadata:local_didactic_leakedpasswords_log:timecreated'] = 'パスワードリセットおよびログエントリが作成された日時。';
