<?php

namespace Grav\Plugin;

use Grav\Common\Plugin;
use Grav\Plugin\Email\Message;

class ContactFormPlugin extends Plugin
{
    public static function getSubscribedEvents()
    {
        return [
            'onPluginsInitialized' => ['onPluginsInitialized', 0],
        ];
    }

    public function onPluginsInitialized()
    {
        if ($this->isAdmin()) {
            return;
        }

        $this->enable([
            'onPageInitialized' => ['onPageInitialized', 0],
        ]);
    }

    public function onPageInitialized()
    {
        $endpoint = $this->config->get('plugins.contact-form.endpoint', '/contact-form');

        $uri = $this->grav['uri'];
        if ($uri->path() !== $endpoint) {
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            exit;
        }

        $name = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $privacy = $_POST['privacy'] ?? '';

        // Валидация на бэкенде
        if (empty($name) || mb_strlen($name) < 2) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Введите имя']);
            exit;
        }

        if (empty($phone) || !preg_match('/^\+?[0-9\s\-\(\)]{10,20}$/', $phone)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Введите корректный телефон']);
            exit;
        }

        if (empty($privacy)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Поставьте галочку согласия']);
            exit;
        }

        // Определяем получателя
        $recipient = $this->config->get('plugins.contact-form.recipient_email');
        if (empty($recipient)) {
            $recipient = $this->config->get('plugins.email.to');
        }

        if (empty($recipient)) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Не указан получатель письма']);
            exit;
        }

        // Отправка
        try {
            $email = $this->grav['Email'];
        
            $message = new \Grav\Plugin\Email\Message();
            $message->from('request@promotion197.com');
            $message->setSubject('Новая заявка с сайта');
            $message->to($recipient);
            $message->text("Имя: {$name}\nТелефон: {$phone}");
        
            $email->send($message);
        
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'message' => 'Спасибо! Мы скоро свяжемся с вами.']);
            exit;
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Ошибка отправки: ' . $e->getMessage()]);
            exit;
        }
    }
}