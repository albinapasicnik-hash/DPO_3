<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

// Подключаем PHPMailer
require_once 'phpmailer/src/PHPMailer.php';
require_once 'phpmailer/src/SMTP.php';
require_once 'phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
    exit;
}

// Получаем данные
$last_name = htmlspecialchars(trim($_POST['last_name'] ?? ''), ENT_QUOTES, 'UTF-8');
$first_name = htmlspecialchars(trim($_POST['first_name'] ?? ''), ENT_QUOTES, 'UTF-8');
$patronymic = htmlspecialchars(trim($_POST['patronymic'] ?? ''), ENT_QUOTES, 'UTF-8');
$email = htmlspecialchars(trim($_POST['email'] ?? ''), ENT_QUOTES, 'UTF-8');
$phone = htmlspecialchars(trim($_POST['phone'] ?? ''), ENT_QUOTES, 'UTF-8');
$comment = htmlspecialchars(trim($_POST['comment'] ?? ''), ENT_QUOTES, 'UTF-8');

// Валидация
if (empty($last_name) || empty($first_name) || empty($email) || empty($phone)) {
    echo json_encode(['success' => false, 'error' => 'Заполните все поля']);
    exit;
}

$phone_clean = preg_replace('/[^0-9]/', '', $phone);
if (strlen($phone_clean) === 11 && $phone_clean[0] === '8') {
    $phone_clean = '7' . substr($phone_clean, 1);
}

$fio = "$last_name $first_name" . ($patronymic ? " $patronymic" : "");

try {
    $pdo = new PDO("pgsql:host=postgres_db_ex2;port=5432;dbname=dpo_2", "postgres", "12345");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $pdo->exec("CREATE TABLE IF NOT EXISTS contacts (
        id SERIAL PRIMARY KEY,
        fio TEXT,
        email TEXT,
        phone TEXT,
        comment TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
    
    // ПРОВЕРКА НА ОТПРАВКУ
    $stmt = $pdo->prepare("SELECT created_at FROM contacts WHERE email = ? AND created_at > NOW() - INTERVAL '90 minutes'");
    $stmt->execute([$email]);
    $existing = $stmt->fetch();
    
    if ($existing) {
        $created_time = strtotime($existing['created_at']);
        $current_time = time();
        $minutes_passed = floor(($current_time - $created_time) / 60);
        $wait_time = 90 - $minutes_passed;
        
        echo json_encode([
            'success' => false, 
            'error' => 'rate_limit',
            'wait_time' => $wait_time,
            'message' => "Вы уже отправляли заявку. Повторную можно отправить через $wait_time минут"
        ]);
        exit;
    }
    
    $stmt = $pdo->prepare("INSERT INTO contacts (fio, email, phone, comment, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$fio, $email, $phone_clean, $comment]);
    
    $contact_id = $pdo->lastInsertId();
    
    $contact_time = date('H:i:s d.m.Y', strtotime('+1.5 hours'));
    
    $manager_mail_sent = false;
    $client_mail_sent = false;
    
    $mail = new PHPMailer(true);
    
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.yandex.ru';
        $mail->SMTPAuth = true;
        $mail->Username = 'albina.pasichnik@yandex.ru';
        $mail->Password = 'glevnybvmrwfbhfi';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = 465;
        $mail->CharSet = 'UTF-8';

        //ПИСЬМО МНЕ
        $mail->clearAddresses();
        $mail->setFrom('albina.pasichnik@yandex.ru', 'Форма обратной связи');
        $mail->addAddress('albina.pasichnik@yandex.ru', 'Менеджер');
        
        $mail->isHTML(false);
        $mail->Subject = '=?UTF-8?B?' . base64_encode("Новая заявка с сайта") . '?=';
        $mail->Body = "Новая заявка!\n\n"
                    . "ФИО: $fio\n"
                    . "Телефон: $phone\n"
                    . "Email: $email\n"
                    . "Комментарий: $comment\n"
                    . "Время создания: " . date('Y-m-d H:i:s') . "\n"
                    . "ID заявки: $contact_id\n\n"
                    . "---\nОтправлено с сайта обратной связи";
        
        $mail->send();
        $manager_mail_sent = true;
        
        //ПИСЬМО ДРУГОЙ МНЕ
        $mail->clearAddresses();
        $mail->addAddress($email, $fio);
        
        $mail->Subject = '=?UTF-8?B?' . base64_encode("Ваша заявка принята") . '?=';
        $mail->Body = "Уважаемый(ая) $fio!\n\n"
                    . "Спасибо за обращение!\n"
                    . "Ваша заявка №$contact_id успешно принята.\n\n"
                    . "Мы свяжемся с вами в ближайшее время по указанному телефону: $phone\n\n"
                    . "Данные вашей заявки:\n"
                    . "----------------------------------------\n"
                    . "ФИО: $fio\n"
                    . "Email: $email\n"
                    . "Телефон: $phone\n"
                    . "Комментарий: " . ($comment ?: "не указан") . "\n"
                    . "Время создания: " . date('Y-m-d H:i:s') . "\n"
                    . "----------------------------------------\n\n"
                    . "С уважением,\n"
                    . "Команда поддержки";
        
        $mail->send();
        $client_mail_sent = true;
        
    } catch (Exception $e) {
        error_log("Ошибка отправки письма: " . $mail->ErrorInfo);
    }
    
    echo json_encode([
        'success' => true, 
        'message' => 'Заявка отправлена',
        'manager_mail_sent' => $manager_mail_sent,
        'client_mail_sent' => $client_mail_sent,
        'data' => [
            'last_name' => $last_name,
            'first_name' => $first_name,
            'patronymic' => $patronymic,
            'fio' => $fio,
            'email' => $email,
            'phone' => $phone,
            'comment' => $comment
        ],
        'contact_time' => $contact_time
    ]);
    
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Ошибка базы данных: ' . $e->getMessage()]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>