<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Blog;
use App\Models\ContactForm;
use App\Models\BlogCategory;

class DashboardStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Blogs', Blog::count())
                ->description('All published blogs')
                ->color('primary'),

            Stat::make('Total Enquiries', ContactForm::count())
                ->description('All contact form submissions')
                ->color('success'),

            Stat::make('Blog Categories', BlogCategory::count())
                ->description('Total blog categories')
                ->color('warning'),
        ];
    }
}
