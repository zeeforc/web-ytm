<?php

namespace App\Filament\Widgets;

use App\Models\Gallery;
use App\Models\StudentAchievement;
use App\Models\StudentActivity;
use App\Models\TeacherActivity;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AllStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Galeri', Gallery::count())
                ->description('Jumlah foto saat ini')
                ->icon('heroicon-o-clipboard-document-check')
                ->color('success'),
            Stat::make('Total Agenda', TeacherActivity::count())
                ->description('Jumlah agenda guru')
                ->icon('heroicon-o-newspaper')
                ->color('success'),
            Stat::make('Total Prestasi', StudentAchievement::count())
                ->description('Jumlah prestasi siswa')
                ->icon('heroicon-o-trophy')
                ->color('success'),
            Stat::make('Total Kegiatan', StudentActivity::count())
                ->description('Jumlah kegiatan siswa')
                ->icon('heroicon-o-clipboard-document')
                ->color('success'),
        ];
    }
}
