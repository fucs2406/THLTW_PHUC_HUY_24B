<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PasswordOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly string $otp,
        public readonly string $userName,
        public readonly int $expiresMinutes = 10,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Mã OTP xác thực đổi mật khẩu',
        );
    }

    public function content(): Content
    {
        $name = e($this->userName);
        $otp = e($this->otp);

        return new Content(
            htmlString: <<<HTML
            <div style="font-family: Arial, sans-serif; line-height: 1.6; color: #222; max-width: 520px; margin: 0 auto;">
                <h2 style="color: #0f766e;">Xác thực đổi mật khẩu</h2>
                <p>Xin chào <strong>{$name}</strong>,</p>
                <p>Mã OTP để đổi mật khẩu tài khoản của bạn là:</p>
                <div style="font-size: 28px; font-weight: bold; letter-spacing: 6px; padding: 14px 20px; background: #f0fdfa; border: 1px solid #99f6e4; border-radius: 8px; display: inline-block; color: #0f766e;">
                    {$otp}
                </div>
                <p style="margin-top: 16px;">Mã OTP có hiệu lực trong <strong>{$this->expiresMinutes} phút</strong>. Vui lòng không chia sẻ mã này cho bất kỳ ai.</p>
            </div>
            HTML,
        );
    }
}
