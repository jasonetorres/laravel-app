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
        $response->assertSee('/aijsday2026');
        $response->assertSee('Channel 13 Went Live on Friday the 13th. Of Course It Did.');
        $response->assertSee('Flower City AI 2026: The Agents Are Waiting on Us');
        $html = $response->getContent();
        $this->assertLessThan(strpos($html, '/flowercityai2026'), strpos($html, '/aijsday2026'));
        $response->assertSee('/tutorial');
        $response->assertSee('Jan 5, 2026');
        $response->assertSee('Dec 9, 2025');
        $response->assertSee('Nov 23, 2025');
        $writing = $response->getContent();
        $this->assertLessThan(strpos($writing, 'Jan 5, 2026'), strpos($writing, 'Feb 10, 2026'));
        $this->assertLessThan(strpos($writing, 'Dec 22, 2025'), strpos($writing, 'Jan 5, 2026'));
        $this->assertLessThan(strpos($writing, 'Dec 9, 2025'), strpos($writing, 'Dec 22, 2025'));
        $this->assertLessThan(strpos($writing, 'Nov 23, 2025'), strpos($writing, 'Dec 9, 2025'));
        $this->assertLessThan(strpos($writing, 'Oct 1, 2025'), strpos($writing, 'Nov 23, 2025'));
        $response->assertSee('https://film2code.vercel.app');
        $response->assertSee('https://thejasontorres.com/');
        $response->assertSee('https://lookatmyboyjason.com/');
        $response->assertDontSee('Community Manager');
        $response->assertDontSee('https://jasontorres.com');
        $response->assertDontSee('https://www.jasontorres.com');
        $response->assertDontSee('beehiiv');
        $response->assertDontSee('Fraunces');
        $response->assertSee('&copy; '.date('Y').' Jason Torres.', false);
        $response->assertDontSee('Tech Commute');
        $response->assertDontSee('All rights reserved');
    }

    public function test_home_json_ld_is_valid_schema(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $html = $response->getContent();
        $response->assertSee('"@context":"https://schema.org"', false);
        $this->assertStringNotContainsString('<?php', $html);

        preg_match('/<script type="application\/ld\+json">\s*(.*?)\s*<\/script>/s', $html, $matches);
        $this->assertNotEmpty($matches[1] ?? null);

        $decoded = json_decode($matches[1], true);
        $this->assertSame(JSON_ERROR_NONE, json_last_error());
        $this->assertSame('https://schema.org', $decoded['@context']);
        $this->assertSame('Person', $decoded['@type']);
        $this->assertSame('Organization', $decoded['worksFor']['@type']);
        $this->assertSame('Place', $decoded['homeLocation']['@type']);
    }

    public function test_rss_lists_verified_writing(): void
    {
        $response = $this->get('/rss');

        $response->assertOk();
        $response->assertSee('DevEco 2025');
        $response->assertSee('Channel 13 Went Live on Friday the 13th. Of Course It Did.');
        $response->assertSee('/aijsday2026');
        $response->assertSee('Flower City AI 2026: The Agents Are Waiting on Us');
        $response->assertSee('/flowercityai2026');
        $html = $response->getContent();
        $this->assertLessThan(strpos($html, '/flowercityai2026'), strpos($html, '/aijsday2026'));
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
        $response->assertSee('Brian O\'Keefe at the podium in front of his title slide, The missing layer in your AI stack, Neo4j', false);
        $response->assertSee('The Little Theatre marquee in Rochester reading Flower City AI', false);
        $response->assertSee('He was honest about the pitfalls too', false);
        $response->assertSee('the more we automate, the more experts we need', false);
        $response->assertSee('Cheaper work doesn\'t replace experts', false);
        $response->assertSee('property="og:title"', false);
        $response->assertSee('name="author"', false);
        $response->assertSee('article:published_time', false);
        $response->assertSee('data-theme="dark"', false);
        $response->assertSee('jetbrains-mono', false);
        $response->assertDontSee('[PHOTO:', false);
        $response->assertDontSee('[HERO PHOTO:', false);
        $response->assertDontSee('<!-- PHOTO:', false);
        $response->assertDontSee('/images/02-brian-title.jpg', false);
        $response->assertDontSee('Fraunces', false);

        $hero = url('/images/flower-city-ai-2026/01-hero-little-theatre-marquee.jpg');
        $response->assertSee('property="og:image" content="'.$hero.'"', false);
        $response->assertSee('name="twitter:image" content="'.$hero.'"', false);

        $html = $response->getContent();
        $this->assertSame(21, substr_count($html, '<img'));

        $photos = [
            '01-hero-little-theatre-marquee.jpg',
            '02-brian-title.jpg',
            '03a-brian-report-to-graph.jpg',
            '03b-brian-how-to-start-four-stages.jpg',
            '03c-brian-pitfalls-to-avoid.jpg',
            '04-elina-agents-wait-for-us.jpg',
            '05-elina-human-in-the-loop.jpg',
            '06-elina-govern-blast-radius.jpg',
            '07-elina-saved-time.jpg',
            '08-elina-you-need-tell-your-neighbor.jpg',
            '09-kseniya-spectrum-operator-editor-director.jpg',
            '10-kseniya-sort-the-task.jpg',
            '11-kseniya-dont-bolt-ai-on.jpg',
            '12-kseniya-ai-enablement-5-steps.jpg',
            '12a-kseniya-more-automation-more-experts.jpg',
            '12b-kseniya-what-it-looks-like-in-media.jpg',
            '13-kseniya-ai-is-a-lever.jpg',
            '14-tim-sim-agent-architecture.jpg',
            '15-tim-scientific-simulation-challenges.jpg',
            '16-tim-system-prompting-lessons.jpg',
            '17-closing-thank-you-sponsors.jpg',
        ];

        foreach ($photos as $photo) {
            $src = '/images/flower-city-ai-2026/'.$photo;
            $response->assertSee('src="'.$src.'"', false);
            $this->assertFileExists(public_path('images/flower-city-ai-2026/'.$photo));
        }
    }

    public function test_aijs_day_2026_post_renders(): void
    {
        $response = $this->get('/aijsday2026');

        $response->assertOk();
        $response->assertSee('Channel 13 Went Live on Friday the 13th. Of Course It Did.', false);
        $response->assertSee('A retro on hosting AI.js Day 2026 live from the JetBrains Amsterdam office.', false);
        $response->assertSee('December 3, 2026', false);
        $response->assertSee('Jason Torres', false);
        $response->assertSee('datetime="2026-12-03"', false);
        $response->assertSee('data-theme="dark"', false);
        $response->assertSee('jetbrains-mono', false);
        $response->assertSee('The pitch', false);
        $response->assertSee('What I\'d change', false);
        $response->assertSee('https://www.youtube.com/watch?v=HF9044iI1XQ', false);
        $response->assertSee('https://www.youtube-nocookie.com/embed/HF9044iI1XQ', false);
        $response->assertDontSee('youtube.com/embed/', false);
        $response->assertDontSee('Fraunces', false);

        $hero = url('/images/aijs-day-2026/maxresdefault.jpg');
        $response->assertSee('property="og:image" content="'.$hero.'"', false);
        $response->assertSee('name="twitter:image" content="'.$hero.'"', false);
        $response->assertSee('src="/images/aijs-day-2026/maxresdefault.jpg"', false);

        $html = $response->getContent();
        $this->assertSame(7, substr_count($html, '<img'));
        $this->assertSame(1, substr_count($html, '<iframe'));
        $this->assertSame(1, substr_count($html, 'property="og:image"'));
        $this->assertStringNotContainsString('01-studio-lights-on-air.jpg', substr($html, 0, strpos($html, 'property="og:image"') + 80));

        $setPhotos = [
            '01-studio-lights-on-air.jpg' => 'The Amsterdam office studio set with lights, an ON AIR sign, and Jason at the desk',
            '02-switcher-13-nov.jpg' => 'The broadcast switcher showing the set on camera 2, dated 13 Nov 2026',
            '03-mister-torres-on-set.jpg' => 'Mister Torres in a red cardigan and gray wig on the Channel 13 set',
            '04-camera-monitor-mister-torres.jpg' => 'Mister Torres framed on a camera monitor, ON AIR sign glowing',
            '05-jason-at-the-desk.jpg' => 'Jason at the ON AIR desk during the broadcast',
            '06-danny-qa-stream.jpg' => 'Jason and Danny Thompson on the AI.js Day stream during Q&amp;A, with a viewer question on screen',
        ];

        foreach ($setPhotos as $photo => $alt) {
            $response->assertSee('src="/images/aijs-day-2026/'.$photo.'"', false);
            $response->assertSee('alt="'.$alt.'"', false);
            $this->assertFileExists(public_path('images/aijs-day-2026/'.$photo));
        }

        $this->assertLessThan(strpos($html, '01-studio-lights-on-air.jpg'), strpos($html, 'The rest of the week was a pile-up'));
        $this->assertLessThan(strpos($html, 'Thursday night, Dominique'), strpos($html, '01-studio-lights-on-air.jpg'));
        $this->assertLessThan(strpos($html, '02-switcher-13-nov.jpg'), strpos($html, 'Three minutes before we went live'));
        $this->assertLessThan(strpos($html, '06-danny-qa-stream.jpg'), strpos($html, 'The broadcast ran from 4 to 7pm CET'));
        $this->assertLessThan(strpos($html, 'After Kent, Mister Torres'), strpos($html, '06-danny-qa-stream.jpg'));
        $this->assertLessThan(strpos($html, '03-mister-torres-on-set.jpg'), strpos($html, 'After Kent, Mister Torres'));
        $this->assertLessThan(strpos($html, '04-camera-monitor-mister-torres.jpg'), strpos($html, '03-mister-torres-on-set.jpg'));
        $this->assertLessThan(strpos($html, "Marina's talk went out next"), strpos($html, '04-camera-monitor-mister-torres.jpg'));
        $this->assertLessThan(strpos($html, '05-jason-at-the-desk.jpg'), strpos($html, 'Final run time: 2:56:12'));
        $this->assertLessThan(
            strpos($html, 'The recording is up on YouTube'),
            strpos($html, 'youtube-nocookie.com/embed/HF9044iI1XQ')
        );
        $this->assertFileExists(public_path('images/aijs-day-2026/maxresdefault.jpg'));
    }

    public function test_pages_share_the_article_layout_and_jetbrains_mono(): void
    {
        $routes = ['/', '/aiblog', '/2025blog', '/fullcircle', '/santatracker', '/tutorial', '/flowercityai2026', '/aijsday2026'];

        foreach ($routes as $route) {
            $response = $this->get($route);

            $response->assertOk();
            $response->assertSee('jetbrains-mono', false);
            $response->assertDontSee('cdn.tailwindcss.com', false);
            $response->assertDontSee('fonts.googleapis.com', false);
            $response->assertDontSee('ui-sans-serif', false);
            $response->assertDontSee('system-ui', false);
            $response->assertDontSee('Fraunces', false);
            $response->assertSee('&copy; '.date('Y').' Jason Torres.', false);
            $response->assertDontSee('All rights reserved', false);
        }

        foreach (['/aiblog', '/2025blog', '/fullcircle', '/santatracker', '/tutorial', '/flowercityai2026', '/aijsday2026'] as $route) {
            $this->get($route)->assertSee('data-theme="dark"', false)->assertSee('Back to Home', false);
        }

        $this->get('/aiblog')->assertSee('December 9, 2025', false)->assertSee('datetime="2025-12-09"', false);
        $this->get('/2025blog')->assertSee('January 5, 2026', false)->assertSee('datetime="2026-01-05"', false);
        $this->get('/tutorial')->assertSee('November 23, 2025', false)->assertSee('datetime="2025-11-23"', false);

        $missing = $this->get('/not-a-real-page');
        $missing->assertNotFound();
        $missing->assertSee('JetBrains Mono', false);
        $missing->assertSee('Back to Home', false);
    }
}
