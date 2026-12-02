<?php

if (! function_exists('rupiah')) {
    function rupiah($n): string
    {
        return (float) $n == 0.0 ? 'Gratis' : 'Rp' . number_format((float) $n, 0, ',', '.');
    }
}

if (! function_exists('tgl')) {
    /** Format tanggal Indonesia, mis. "Sab, 20 Feb 2027" (+ jam bila $time) */
    function tgl(?string $dt, bool $time = false): string
    {
        if (! $dt) {
            return '-';
        }
        $t     = strtotime($dt);
        $hari  = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'][date('w', $t)];
        $bulan = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'][(int) date('n', $t)];

        return $hari . ', ' . date('j', $t) . ' ' . $bulan . ' ' . date('Y', $t) . ($time ? ' · ' . date('H.i', $t) . ' WIB' : '');
    }
}

if (! function_exists('status_badge')) {
    function status_badge(string $s): string
    {
        $map = [
            'pending' => ['Menunggu Bayar', 'warn'], 'paid' => ['Lunas', 'ok'], 'expired' => ['Kedaluwarsa', 'muted'],
            'cancelled' => ['Dibatalkan', 'danger'], 'success' => ['Berhasil', 'ok'], 'failed' => ['Gagal', 'danger'],
            'valid' => ['Valid', 'ok'], 'used' => ['Sudah Check-in', 'info'], 'draft' => ['Draft', 'muted'],
            'published' => ['Tayang', 'ok'], 'finished' => ['Selesai', 'info'],
        ];
        [$label, $cls] = $map[$s] ?? [ucfirst($s), 'muted'];

        return '<span class="badge badge-' . $cls . '">' . esc($label) . '</span>';
    }
}

if (! function_exists('event_gradient')) {
    /** Gradien banner fallback per kategori, memakai palet Raya */
    function event_gradient(?string $categorySlug): string
    {
        return [
            'seminar-workshop'   => 'linear-gradient(135deg,#227E9D 0%,#51ACC5 100%)',
            'konser-pertunjukan' => 'linear-gradient(135deg,#FD50A4 0%,#FDA5CC 100%)',
            'pendidikan'         => 'linear-gradient(135deg,#51ACC5 0%,#96D0D2 100%)',
            'festival-pameran'   => 'linear-gradient(135deg,#FDA5CC 0%,#51ACC5 100%)',
            'komunitas'          => 'linear-gradient(135deg,#227E9D 0%,#FD50A4 100%)',
        ][$categorySlug] ?? 'linear-gradient(135deg,#227E9D,#FD50A4)';
    }
}

if (! function_exists('auth_user')) {
    function auth_user(): ?array
    {
        return session('user');
    }
}
