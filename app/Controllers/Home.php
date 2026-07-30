<?php

namespace App\Controllers;

use App\Models\PadModel;

class Home extends BaseController
{
    public function index(): string
    {
        $padModel = new PadModel();
        $today = date('Y-m-d');

        $activeBookings = \Config\Database::connect()
            ->table('bookings')
            ->select('pad_id')
            ->where('status', 'approved')
            ->groupStart()
                ->where('rent_end_date >=', $today)
                ->orWhere('rent_end_date', null)
                ->orWhere('rent_end_date', '')
            ->groupEnd()
            ->get()
            ->getResultArray();

        $occupiedPadRefs = [];
        foreach ($activeBookings as $booking) {
            $padRef = strtolower(trim((string) ($booking['pad_id'] ?? '')));
            if ($padRef !== '') {
                $occupiedPadRefs[$padRef] = true;
            }
        }

        $data['pads'] = array_values(array_filter(
            $padModel->getPadsWithCaretaker(),
            static function (array $pad) use ($occupiedPadRefs): bool {
                $caretakerId = (int) ($pad['caretaker_id'] ?? 0);
                if ($caretakerId <= 0) {
                    return false;
                }

                $status = strtolower(trim((string) ($pad['status'] ?? '')));
                if ($status !== 'available') {
                    return false;
                }

                $padCodeRef = strtolower(trim((string) ($pad['pad_code'] ?? '')));
                $padIdRef = strtolower(trim((string) ($pad['id'] ?? '')));

                if ($padCodeRef !== '' && isset($occupiedPadRefs[$padCodeRef])) {
                    return false;
                }

                if ($padIdRef !== '' && isset($occupiedPadRefs[$padIdRef])) {
                    return false;
                }

                return true;
            }
        ));
        return view('landingpage', $data);
    }

    public function login(): string
    {
        $data['redirect'] = $this->request->getGet('redirect') ?? '';
        return view('Auth/login', $data);
    }

    public function signup(): string
    {
        $data['redirect'] = $this->request->getGet('redirect') ?? '';
        return view('Auth/signup', $data);
    }

    // Serve pad images from writable/uploads/pads directory
    public function servePadImage($filename)
    {
        $filepath = WRITEPATH . 'uploads/pads/' . $filename;
        
        if (!file_exists($filepath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        // Get mime type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $filepath);
        finfo_close($finfo);
        
        // Set headers and output file
        header('Content-Type: ' . $mimeType);
        header('Content-Length: ' . filesize($filepath));
        header('Cache-Control: public, max-age=31536000'); // Cache for 1 year
        readfile($filepath);
        exit;
    }
}
