<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;

// File: app/Helpers/ImageHelper.php
// Sesuai modul Minggu Ke-10 hal.138
// Fungsi uploadAndResize() untuk membuat thumbnail gambar

class ImageHelper
{
    // =========================================================
    // FUNGSI LAMA (Minggu Ke-7) - untuk upload foto User
    // =========================================================

    /**
     * Upload gambar ke public/image/{folder}/
     * Digunakan untuk foto User
     */
    public static function upload(UploadedFile $file, string $folder = 'user'): string
    {
        $extension = $file->getClientOriginalExtension();
        $fileName  = time() . '_' . uniqid() . '.' . $extension;
        $destPath  = public_path('image/' . $folder);

        if (!file_exists($destPath)) {
            mkdir($destPath, 0755, true);
        }

        $file->move($destPath, $fileName);
        return $fileName;
    }

    /**
     * Hapus gambar dari public/image/{folder}/
     */
    public static function delete(string $fileName, string $folder = 'user'): void
    {
        $filePath = public_path('image/' . $folder . '/' . $fileName);
        if ($fileName && file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // =========================================================
    // FUNGSI BARU (Minggu Ke-10) - untuk upload + resize produk
    // =========================================================

    /**
     * Upload gambar dengan resize (thumbnail)
     * Sesuai modul Minggu Ke-10 hal.138
     *
     * Cara pakai di controller (sesuai modul):
     *
     *   $directory = 'storage/img-produk/';
     *   $originalFileName = date('YmdHis') . '_' . uniqid() . '.' . $extension;
     *
     *   // Gambar asli (tanpa resize)
     *   $fileName = ImageHelper::uploadAndResize($file, $directory, $originalFileName);
     *
     *   // Thumbnail lg (lebar 800)
     *   ImageHelper::uploadAndResize($file, $directory, 'thumb_lg_' . $originalFileName, 800, null);
     *
     *   // Thumbnail md (500x519)
     *   ImageHelper::uploadAndResize($file, $directory, 'thumb_md_' . $originalFileName, 500, 519);
     *
     *   // Thumbnail sm (100x110)
     *   ImageHelper::uploadAndResize($file, $directory, 'thumb_sm_' . $originalFileName, 100, 110);
     *
     * @param UploadedFile $file           File yang diupload
     * @param string       $directory      Folder tujuan relatif dari public/
     * @param string       $fileName       Nama file output
     * @param int|null     $width          Lebar target (null = tidak di-resize)
     * @param int|null     $height         Tinggi target (null = proporsional)
     * @return string      Nama file yang tersimpan
     */
    public static function uploadAndResize(
        UploadedFile $file,
        string $directory,
        string $fileName,
        ?int $width = null,
        ?int $height = null
    ): string {
        $destPath = public_path($directory);

        // Buat folder jika belum ada
        if (!file_exists($destPath)) {
            mkdir($destPath, 0755, true);
        }

        $fullPath  = $destPath . $fileName;
        $extension = strtolower($file->getClientOriginalExtension());

        // Jika tidak ada resize → langsung simpan file asli
        if ($width === null && $height === null) {
            $file->move($destPath, $fileName);
            return $fileName;
        }

        // Proses resize dengan GD Library (sudah built-in di PHP)
        $sourcePath  = $file->getRealPath();
        $sourceImage = self::buatGambarDariFile($sourcePath, $extension);

        // Jika GD gagal buat gambar, simpan langsung tanpa resize
        if (!$sourceImage) {
            return $fileName;
        }

        // Ambil dimensi asli
        $lebarAsli  = imagesx($sourceImage);
        $tinggiAsli = imagesy($sourceImage);

        // Hitung dimensi baru
        [$lebarBaru, $tinggiBaru] = self::hitungDimensi($lebarAsli, $tinggiAsli, $width, $height);

        // Buat canvas baru
        $gambarBaru = imagecreatetruecolor($lebarBaru, $tinggiBaru);

        // Handle transparansi PNG
        if ($extension === 'png') {
            imagealphablending($gambarBaru, false);
            imagesavealpha($gambarBaru, true);
            $transparan = imagecolorallocatealpha($gambarBaru, 255, 255, 255, 127);
            imagefill($gambarBaru, 0, 0, $transparan);
        }

        // Resize
        imagecopyresampled(
            $gambarBaru, $sourceImage,
            0, 0, 0, 0,
            $lebarBaru, $tinggiBaru,
            $lebarAsli, $tinggiAsli
        );

        // Simpan hasil
        self::simpanGambar($gambarBaru, $fullPath, $extension);

        // Bebaskan memori
        imagedestroy($sourceImage);
        imagedestroy($gambarBaru);

        return $fileName;
    }

    /**
     * Buat image resource dari file
     */
    private static function buatGambarDariFile(string $path, string $ext)
    {
        return match ($ext) {
            'jpg', 'jpeg' => @imagecreatefromjpeg($path),
            'png'         => @imagecreatefrompng($path),
            'gif'         => @imagecreatefromgif($path),
            default       => @imagecreatefromjpeg($path),
        };
    }

    /**
     * Simpan image resource ke file
     */
    private static function simpanGambar($image, string $path, string $ext): void
    {
        match ($ext) {
            'jpg', 'jpeg' => imagejpeg($image, $path, 85),
            'png'         => imagepng($image, $path, 8),
            'gif'         => imagegif($image, $path),
            default       => imagejpeg($image, $path, 85),
        };
    }

    /**
     * Hitung dimensi baru (menjaga aspek rasio)
     */
    private static function hitungDimensi(
        int $lebarAsli,
        int $tinggiAsli,
        ?int $targetLebar,
        ?int $targetTinggi
    ): array {
        // Kedua dimensi ada → pakai persis
        if ($targetLebar && $targetTinggi) {
            return [$targetLebar, $targetTinggi];
        }
        // Hanya lebar → tinggi proporsional
        if ($targetLebar) {
            $rasio = $targetLebar / $lebarAsli;
            return [$targetLebar, (int) ($tinggiAsli * $rasio)];
        }
        // Hanya tinggi → lebar proporsional
        if ($targetTinggi) {
            $rasio = $targetTinggi / $tinggiAsli;
            return [(int) ($lebarAsli * $rasio), $targetTinggi];
        }
        return [$lebarAsli, $tinggiAsli];
    }

    /**
     * Hapus foto produk beserta semua thumbnailnya
     *
     * @param string $fileName  Nama file asli (dari DB)
     * @param string $directory Folder relatif dari public/
     */
    public static function hapusFotoProduk(
        string $fileName,
        string $directory = 'storage/img-produk/'
    ): void {
        $base = public_path($directory);
        $daftarFile = [
            $base . $fileName,
            $base . 'thumb_lg_' . $fileName,
            $base . 'thumb_md_' . $fileName,
            $base . 'thumb_sm_' . $fileName,
        ];
        foreach ($daftarFile as $file) {
            if (file_exists($file)) {
                unlink($file);
            }
        }
    }
}
