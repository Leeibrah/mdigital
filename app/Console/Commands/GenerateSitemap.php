<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Foundation\Inspiring;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inspire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Display an inspiring quote';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $controller = new \App\Http\Controllers\SitemapController();

        file_put_contents(public_path('sitemap.xml'), 
            $controller->index()->getContent());

        file_put_contents(public_path('news-sitemap.xml'), 
            $controller->news()->getContent());

        $this->info('Sitemaps generated successfully.');
    }
}
