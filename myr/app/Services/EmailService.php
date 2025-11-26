<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use function base_url;
use function view;

class EmailService
{
    private PHPMailer $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);

        // Configuración SMTP (usamos siempre Gmail con App Password)
        $this->mailer->isSMTP();
        $this->mailer->Host       = 'smtp.gmail.com';
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = 'menuhoficial@gmail.com';
        $this->mailer->Password   = 'nkaylahmcetcjmqw';
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $this->mailer->Port       = 587;

        // Cabeceras por defecto
        $this->mailer->setFrom('menuhoficial@gmail.com', 'MenuHub');
        $this->mailer->isHTML(true);
        $this->mailer->CharSet = 'UTF-8';
    }

    public function sendPasswordReset(string $email, string $token, string $userType = 'user'): bool
    {
        $resetLink = base_url("reset-password?token=" . urlencode($token) . "&email=" . urlencode($email) . "&type=" . urlencode($userType));

        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email);
            $this->mailer->Subject = 'Recuperación de Contraseña - MenuHub';
            $this->mailer->Body    = $this->getPasswordResetTemplate($resetLink);
            $this->mailer->AltBody = "Recuperación de contraseña: {$resetLink}";

            return $this->mailer->send();
        } catch (PHPMailerException $e) {
            log_message('error', 'PHPMailer error (reset): ' . $e->getMessage());
            return false;
        }
    }

    // Compatibilidad con controladores existentes
    public function sendPasswordResetEmail(string $email, string $token, string $userType = 'user'): bool
    {
        return $this->sendPasswordReset($email, $token, $userType);
    }

    /**
     * Envía la confirmación de compra con la factura y resumen del pedido.
     *
     * @param string      $email
     * @param string      $name
     * @param array       $order
     * @param array       $items
     * @param array|null  $payment
     * @param string      $invoiceUrl
     *
     * @return bool
     */
    public function sendOrderConfirmation(
        string $email,
        string $name,
        array $order,
        array $items,
        ?array $payment,
        string $invoiceUrl
    ): bool {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name ?: $email);
            $orderId = $order['id'] ?? '';

            $this->mailer->Subject = 'Factura de tu compra #' . $orderId . ' - MenuHub';
            $this->mailer->Body    = view('Emails/order_confirmation', [
                'username'   => $name,
                'order'      => $order,
                'items'      => $items,
                'payment'    => $payment,
                'invoiceUrl' => $invoiceUrl,
            ]);
            $this->mailer->AltBody = "Tu compra en MenuHub se ha procesado correctamente. Revisa tu factura aquí: {$invoiceUrl}";

            return $this->mailer->send();
        } catch (PHPMailerException $e) {
            log_message('error', 'PHPMailer error (order confirmation): ' . $e->getMessage());
            return false;
        }
    }

    public function sendStoreValidationNotification(string $adminEmail, string $storeName): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($adminEmail);
            $this->mailer->Subject = 'Nueva Solicitud de Tienda - MenuHub';
            $this->mailer->Body    = $this->getStoreValidationTemplate($storeName);
            $this->mailer->AltBody = "Nueva solicitud de tienda: {$storeName}";

            return $this->mailer->send();
        } catch (PHPMailerException $e) {
            log_message('error', 'PHPMailer error (store validation): ' . $e->getMessage());
            return false;
        }
    }

    public function sendWelcomeEmail(string $email, string $name = '', string $type = 'user'): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name ?: $email);
            $subject = ($type === 'tienda') ? '¡Tu tienda ha sido aprobada en MenuHub!' : '¡Bienvenido a MenuHub!';
            $this->mailer->Subject = $subject;
            $this->mailer->Body    = ($type === 'tienda') ? $this->getStoreApprovedTemplate($name) : $this->getWelcomeTemplate($name);
            $this->mailer->AltBody = 'Bienvenido a MenuHub';

            return $this->mailer->send();
        } catch (PHPMailerException $e) {
            log_message('error', 'PHPMailer error (welcome): ' . $e->getMessage());
            return false;
        }
    }
    
    private function getPasswordResetTemplate($resetLink)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Recuperación de Contraseña</title>
        </head>
        <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;'>
            <div style='background-color: #f8f9fa; padding: 20px; border-radius: 8px;'>
                <h2 style='color: #333; text-align: center;'>Recuperación de Contraseña</h2>
                <p style='color: #666; font-size: 16px;'>Hola,</p>
                <p style='color: #666; font-size: 16px;'>Has solicitado recuperar tu contraseña en MenuHub. Haz clic en el siguiente enlace para restablecerla:</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='{$resetLink}' style='background-color: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;'>Restablecer Contraseña</a>
                </div>
                <p style='color: #666; font-size: 14px;'>Si no solicitaste este cambio, puedes ignorar este email.</p>
                <p style='color: #999; font-size: 12px; margin-top: 30px;'>Este enlace expirará en 1 hora por seguridad.</p>
            </div>
        </body>
        </html>
        ";
    }
    
    private function getStoreValidationTemplate($storeName)
    {
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Nueva Solicitud de Tienda</title>
        </head>
        <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;'>
            <div style='background-color: #f8f9fa; padding: 20px; border-radius: 8px;'>
                <h2 style='color: #333; text-align: center;'>Nueva Solicitud de Tienda</h2>
                <p style='color: #666; font-size: 16px;'>Hola Admin,</p>
                <p style='color: #666; font-size: 16px;'>Se ha registrado una nueva tienda que requiere validación:</p>
                <div style='background-color: #e9ecef; padding: 15px; border-radius: 5px; margin: 20px 0;'>
                    <strong>Nombre de la Tienda:</strong> {$storeName}
                </div>
                <p style='color: #666; font-size: 16px;'>Por favor, revisa y aprueba o rechaza esta solicitud en el panel de administración.</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='" . base_url('admin/tiendas') . "' style='background-color: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;'>Ir al Panel de Admin</a>
                </div>
            </div>
        </body>
        </html>
        ";
    }

    private function getWelcomeTemplate(string $name): string
    {
        $displayName = $name !== '' ? htmlspecialchars($name) : '¡Hola!';
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Bienvenido a MenuHub</title>
        </head>
        <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;'>
            <div style='background-color: #f8f9fa; padding: 20px; border-radius: 8px;'>
                <h2 style='color: #333; text-align: center;'>$displayName</h2>
                <p style='color: #666; font-size: 16px;'>Gracias por registrarte en MenuHub. Ya puedes explorar y disfrutar de nuestras funcionalidades.</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='" . base_url('/') . "' style='background-color: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;'>Ir a MenuHub</a>
                </div>
                <p style='color: #999; font-size: 12px; margin-top: 30px;'>Si no creaste esta cuenta, ignora este correo.</p>
            </div>
        </body>
        </html>
        ";
    }

    private function getStoreApprovedTemplate(string $storeName): string
    {
        $displayName = $storeName !== '' ? htmlspecialchars($storeName) : '¡Hola!';
        return "
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset='UTF-8'>
            <title>Tienda aprobada</title>
        </head>
        <body style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;'>
            <div style='background-color: #f8f9fa; padding: 20px; border-radius: 8px;'>
                <h2 style='color: #333; text-align: center;'>$displayName, ¡tu tienda fue aprobada!</h2>
                <p style='color: #666; font-size: 16px;'>Tu tienda ya está activa en MenuHub. Puedes empezar a gestionar tus productos y pedidos.</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='" . base_url('tienda/dashboard') . "' style='background-color: #007bff; color: white; padding: 12px 24px; text-decoration: none; border-radius: 5px; display: inline-block;'>Ir al panel de la tienda</a>
                </div>
                <p style='color: #999; font-size: 12px; margin-top: 30px;'>Si no reconoces esta acción, contáctanos.</p>
            </div>
        </body>
        </html>
        ";
    }
}