<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;

/**
 * ImageHelper
 * Helper untuk mengelola upload, hapus, dan URL gambar
 *
 * Cara pakai:
 * use App\Helpers\ImageHelper;
 *
 * // Upload gambar
 * $namaFile = ImageHelper::upload($request->file('foto'), 'user');
 *
 * // Hapus gambar
 * ImageHelper::delete($namaFile, 'user');
 *
 * // Ambil URL gambar
 * $url = ImageHelper::url($namaFile, 'user');
 */
class ImageHelper
{
    /**
     * Upload gambar ke folder public/image/{folder}/
     *
     * @param  UploadedFile $file    File yang diupload dari form
     * @param  string       $folder  Subfolder tujuan: 'user' atau 'produk'
     * @return string                Nama file yang disimpan (disimpan ke DB)
     *
     * Contoh hasil: "1714000000_abc123.jpg"
     * File disimpan di: public/image/user/1714000000_abc123.jpg
     */
    public static function upload(UploadedFile $file, string $folder = 'user'): string
    {
        // Buat nama file unik: timestamp + uniqid + extension
        $extension = $file->getClientOriginalExtension();
        $fileName  = time() . '_' . uniqid() . '.' . $extension;

        // Path folder tujuan
        $destPath = public_path('image/' . $folder);

        // Buat folder jika belum ada
        if (!file_exists($destPath)) {
            mkdir($destPath, 0755, true);
        }

        // Pindahkan file ke folder tujuan
        $file->move($destPath, $fileName);

        return $fileName;
    }

    /**
     * Hapus gambar dari folder public/image/{folder}/
     *
     * @param  string $fileName  Nama file yang akan dihapus (dari DB)
     * @param  string $folder    Subfolder: 'user' atau 'produk'
     */
    public static function delete(string $fileName, string $folder = 'user'): void
    {
        $filePath = public_path('image/' . $folder . '/' . $fileName);

        // Cek dulu apakah file ada, baru hapus
        if ($fileName && file_exists($filePath)) {
            unlink($filePath);
        }
    }

    /**
     * Ambil URL lengkap gambar
     *
     * @param  string|null $fileName  Nama file (dari DB)
     * @param  string      $folder    Subfolder: 'user' atau 'produk'
     * @param  string      $default   URL gambar default jika file tidak ada
     * @return string
     */
    public static function url(?string $fileName, string $folder = 'user', string $default = ''): string
    {
        if ($fileName && file_exists(public_path('image/' . $folder . '/' . $fileName))) {
            return asset('image/' . $folder . '/' . $fileName);
        }

        return $default ?: asset('backend/images/no-image.png');
    }
}