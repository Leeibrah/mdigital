<?php

namespace App\Http\Controllers;

use App\Post;

class SitemapController extends Controller
{
    public function index()
    {
        $posts = Post::orderBy('created_at', 'desc')->get();

        $content = '<?xml version="1.0" encoding="UTF-8"?>';
        $content .= '<urlset 
            xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
            xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">';

        // Homepage
        $content .= '<url>';
        $content .= '<loc>' . url('/') . '</loc>';
        $content .= '<changefreq>daily</changefreq>';
        $content .= '<priority>1.0</priority>';
        $content .= '</url>';

        foreach ($posts as $post) {

            $content .= '<url>';
            $content .= '<loc>' . url('/blog/' . $post->slug) . '</loc>';
            $content .= '<lastmod>' . $post->updated_at->toAtomString() . '</lastmod>';
            $content .= '<changefreq>weekly</changefreq>';
            $content .= '<priority>0.8</priority>';

            // 🔥 Add Featured Image (if exists)
            if (!empty($post->featured_image)) {
                $content .= '<image:image>';
                $content .= '<image:loc>' . url($post->featured_image) . '</image:loc>';
                $content .= '<image:title><![CDATA[' . $post->title . ']]></image:title>';
                $content .= '</image:image>';
            }

            $content .= '</url>';
        }

        $content .= '</urlset>';

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }

    public function news()
    {
        $posts = Post::where('created_at', '>=', now()->subDays(2))
                    ->orderBy('created_at', 'desc')
                    ->get();

        $content = '<?xml version="1.0" encoding="UTF-8"?>';
        $content .= '<urlset 
            xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"
            xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">';

        foreach ($posts as $post) {

            $content .= '<url>';
            $content .= '<loc>' . url('/blog/' . $post->slug) . '</loc>';

            $content .= '<news:news>';
            $content .= '<news:publication>';
            $content .= '<news:name>MDigital</news:name>';
            $content .= '<news:language>en</news:language>';
            $content .= '</news:publication>';
            $content .= '<news:publication_date>' . $post->created_at->toAtomString() . '</news:publication_date>';
            $content .= '<news:title><![CDATA[' . $post->title . ']]></news:title>';
            $content .= '</news:news>';

            $content .= '</url>';
        }

        $content .= '</urlset>';

        return response($content, 200)
            ->header('Content-Type', 'application/xml');
    }

}
