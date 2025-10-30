<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class QrCodeController extends Controller
{
    public function downloadAllUserQR()
    {
        // Bersihkan direktori temporary jika ada
        Storage::deleteDirectory('public/temp-qr');
        Storage::makeDirectory('public/temp-qr');

        $users = User::all();
        $writer = new PngWriter();
        
        foreach ($users as $user) {
            // Create QR code
            $qrCode = QrCode::create($user->email)
                ->setEncoding(new Encoding('UTF-8'))
                ->setErrorCorrectionLevel(ErrorCorrectionLevel::High)
                ->setSize(200)
                ->setMargin(10)
                ->setForegroundColor(new Color(0, 0, 0))
                ->setBackgroundColor(new Color(255, 255, 255));

            // Generate QR code as PNG
            $result = $writer->write($qrCode);
            
            // Save to temporary file
            $filename = 'qr-' . md5($user->email) . '.png';
            Storage::put('public/temp-qr/' . $filename, $result->getString());
            
            // Add path to user object
            $user->qr_path = 'temp-qr/' . $filename;
        }

        $data = ['users' => $users];
        
        $pdf = PDF::loadView('admin.user.qr-codes', $data)
                  ->setPaper('a4')
                  ->setOptions([
                      'isHtml5ParserEnabled' => true,
                      'isPhpEnabled' => true,
                      'isRemoteEnabled' => true,
                      'dpi' => 150,
                      'defaultFont' => 'sans-serif'
                  ]);
        
        // Download PDF
        $response = $pdf->download('user-qrcodes.pdf');
        
        // Clean up temporary files
        Storage::deleteDirectory('public/temp-qr');
        
        return $response;
    }

    public function generateQR($email)
    {
        $writer = new PngWriter();
        $qrCode = QrCode::create($email)
            ->setEncoding(new Encoding('UTF-8'))
            ->setErrorCorrectionLevel(ErrorCorrectionLevel::High)
            ->setSize(300)
            ->setMargin(10);

        $result = $writer->write($qrCode);
        
        return response($result->getString())
            ->header('Content-Type', $result->getMimeType());
    }

    public function showQR($id)
    {
        $user = User::findOrFail($id);
        
        $writer = new PngWriter();
        $qrCode = QrCode::create($user->email)
            ->setEncoding(new Encoding('UTF-8'))
            ->setErrorCorrectionLevel(ErrorCorrectionLevel::High)
            ->setSize(200)
            ->setMargin(10)
            ->setForegroundColor(new Color(0, 0, 0))
            ->setBackgroundColor(new Color(255, 255, 255));

        $result = $writer->write($qrCode);
        
        return view('admin.user.show-qr', [
            'user' => $user,
            'qrCode' => base64_encode($result->getString())
        ]);
    }
}