<?php

namespace App\Support;

use App\Models\Career;
use App\Models\Major;
use App\Models\Pkl;
use App\Models\User;

class Recommendation
{
    /**
     * Skor kecocokan jurusan berdasarkan minat, keahlian, dan skill siswa.
     * Skor jujur: hanya dihitung dari data yang benar-benar diisi siswa.
     */
    public static function major(User $user, Major $major): int
    {
        $haystack = self::haystack($user);

        if ($haystack === '') {
            return 0;
        }

        $hits = collect($major->skill_list)
            ->filter(fn ($skill) => $skill !== '' && str_contains($haystack, mb_strtolower($skill)))
            ->count();

        return min(98, 55 + ($hits * 11));
    }

    public static function pkl(User $user, Pkl $pkl): int
    {
        $haystack = self::haystack($user);

        if ($haystack === '') {
            return 0;
        }

        $keywords = collect(preg_split('/[\s,.\/&]+/', mb_strtolower($pkl->posisi.' '.$pkl->deskripsi)))
            ->filter(fn ($word) => mb_strlen($word) > 3)
            ->unique()
            ->take(20);

        $hits = $keywords->filter(fn ($word) => str_contains($haystack, $word))->count();

        return min(96, 50 + ($hits * 8));
    }

    public static function career(User $user, Career $career): int
    {
        $haystack = self::haystack($user);

        if ($haystack === '') {
            return 0;
        }

        $hits = collect($career->skillList())
            ->filter(fn ($skill) => str_contains($haystack, mb_strtolower($skill)))
            ->count();

        return min(98, 55 + ($hits * 11));
    }

    public static function label(int $score): string
    {
        return match (true) {
            $score >= 85 => 'Sangat sesuai',
            $score >= 70 => 'Sesuai',
            $score > 0 => 'Cukup sesuai',
            default => 'Belum ada data',
        };
    }

    protected static function haystack(User $user): string
    {
        return mb_strtolower(trim(implode(' ', array_filter([
            $user->profile?->minat,
            $user->profile?->keahlian,
            $user->profile?->tujuan_karier,
            $user->skills->pluck('nama_skill')->implode(' '),
        ]))));
    }
}
