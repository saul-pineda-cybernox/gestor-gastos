<?php

namespace App\Mail;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Mail\Mailables\Attachment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

class ReporteMensualGastos extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public Collection $gastos,
        public float $total,
        public string $mesAnio
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Reporte Mensual de Gastos - {$this->mesAnio}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.reporte-mensual',
        );
    }
    public function attachments(): array
    {
        $pdf = Pdf::loadView('pdf.reporte-mensual', [
            'user' => $this->user,
            'gastos' => $this->gastos,
            'total' => $this->total,
            'mesAnio' => $this->mesAnio,
        ]);

        return [
            Attachment::fromData(
                fn () => $pdf->output(),
                "reporte-gastos-{$this->mesAnio}.pdf"
            )->withMime('application/pdf'),
        ];
    }
}