<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Booking;

class BookingConfirmed extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     *
     * @param \App\Models\Booking $booking
     */
    // Usamos la Promoción de Propiedades en el Constructor (PHP 8+)
    public function __construct(
        public Booking $booking
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            // Obtenemos el email del usuario a través de la relación cargada
            subject: '¡Tu cita ha sido confirmada: ' . $this->booking->service->name . '!',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // 4. Le decimos que use una vista Blade para el cuerpo del correo
        return new Content(
            view: 'emails.booking-confirmed',
            // No necesitamos pasar 'with' aquí porque $this->booking es público
            // y se pasa automáticamente a la vista.
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
