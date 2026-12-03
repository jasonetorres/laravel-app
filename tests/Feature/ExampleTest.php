<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Developer Advocate at JetBrains');
        $response->assertSee('When Information Isn\'t Enough');
        $response->assertSee('Commit Your Code 2026');
        $response->assertSee('Magnolia Conf 2025');
        $response->assertSee('RenderATL 2025');
        $response->assertSee('2:00–8:00 PM ET');
        $response->assertSee('9:40 AM');
        $response->assertSee('jetbrains-mono');
        $response->assertSee('localStorage.getItem');
        $response->assertSee('prefers-color-scheme');
        $response->assertSee('id="theme-toggle"', false);
        $response->assertSee('Switch to');
        $response->assertSee('Read the newsletter');
        $response->assertSee('Musings of an Idiot');
        $response->assertSee('musings-of-an-idiot-7414020052481413120');
        $response->assertSee('/fullcircle');
        $response->assertSee('/2025blog');
        $response->assertSee('/santatracker');
        $response->assertSee('/aiblog');
        $response->assertSee('/flowercityai2026');
        $response->assertSee('Flower City AI 2026: The Agents Are Waiting on Us');
        $response->assertSee('/tutorial');
        $response->assertSee('https://film2code.vercel.app');
        $response->assertSee('https://thejasontorres.com/');
        $response->assertSee('https://lookatmyboyjason.com/');
        $response->assertDontSee('Community Manager');
        $response->assertDontSee('https://jasontorres.com');
        $response->assertDontSee('https://www.jasontorres.com');
        $response->assertDontSee('beehiiv');
        $response->assertDontSee('Fraunces');
    }

    public function test_rss_lists_verified_writing(): void
    {
        $response = $this->get('/rss');

        $response->assertOk();
        $response->assertSee('DevEco 2025');
        $response->assertSee('Flower City AI 2026: The Agents Are Waiting on Us');
        $response->assertSee('/flowercityai2026');
        $response->assertSee('https://film2code.vercel.app');
        $response->assertDontSee('beehiiv');
    }

    public function test_flower_city_ai_2026_post_renders(): void
    {
        $response = $this->get('/flowercityai2026');

        $response->assertOk();
        $response->assertSee('Flower City AI 2026: The Agents Are Waiting on Us', false);
        $response->assertSee('December 3, 2026', false);
        $response->assertSee('Jason Torres', false);
        $response->assertSee('datetime="2026-12-03"', false);
        $response->assertSee('/aiblog', false);
        $response->assertSee('wrote about', false);
        $response->assertSee('/images/02-brian-title.jpg', false);
        $response->assertSee('Brian O\'Keefe at the podium in front of his title slide, The missing layer in your AI stack, Neo4j', false);
        $response->assertSee('property="og:image"', false);
        $response->assertSee('property="og:title"', false);
        $response->assertSee('name="author"', false);
        $response->assertSee('article:published_time', false);
        $response->assertSee('data-theme="dark"', false);
        $response->assertSee('jetbrains-mono', false);
        $response->assertSee('photos/01-hero-little-theatre-marquee.jpg', false);
        $response->assertSee('photos/03a-brian-report-to-graph.jpg', false);
        $response->assertSee('photos/17-closing-thank-you-sponsors.jpg', false);
        $response->assertDontSee('[PHOTO:', false);
        $response->assertDontSee('[HERO PHOTO:', false);
        $response->assertDontSee('src="photos/', false);
        $response->assertDontSee('Fraunces', false);

        $html = $response->getContent();
        $this->assertSame(2, substr_count($html, '<img'));
        $this->assertSame(2, substr_count($html, 'src="/images/02-brian-title.jpg"'));
    }
}
