<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\NewsArticle;
use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $body = <<<'TXT'
# Northline
User-agent: *
Allow: /
Disallow: /cart
Disallow: /checkout
Disallow: /checkout/
Disallow: /pay/
Disallow: /account
Disallow: /account/
Disallow: /admin
Disallow: /admin/
Disallow: /affiliates/dashboard
Disallow: /affiliates/settings
Disallow: /affiliates/login
Disallow: /affiliates/apply
Disallow: /stripe/
Disallow: /fena/
Disallow: /mollie/
Disallow: /shopify/
Disallow: /orders/

User-agent: GPTBot
Allow: /

User-agent: ChatGPT-User
Allow: /

User-agent: Google-Extended
Allow: /

User-agent: anthropic-ai
Allow: /

User-agent: ClaudeBot
Allow: /

User-agent: PerplexityBot
Allow: /

TXT;

        return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function llms(): Response
    {
        $body = <<<'TXT'
# Evora Pharma checkout
> checkout.evorapharma.co.uk only takes payment for the shop. It is not a separate catalogue.

- [Shop](https://evorapharma.co.uk/)
- [Products](https://evorapharma.co.uk/products)
- [News](https://evorapharma.co.uk/news)
- [llms.txt](https://evorapharma.co.uk/llms.txt)
- [Sitemap](https://evorapharma.co.uk/sitemap.xml)

TXT;

        return response($body, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    public function sitemapIndex(): Response
    {
        $xml = <<<'XML'
<?xml version="1.0" encoding="UTF-8"?>
<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
</sitemapindex>
XML;

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function sitemapPages(): Response
    {
        $urls = [
            ['loc' => route('home'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('products.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('news.index'), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('contact'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('affiliates.landing'), 'changefreq' => 'monthly', 'priority' => '0.5'],
        ];

        foreach (array_keys(PolicyController::POLICIES) as $policy) {
            $urls[] = ['loc' => route('policies.show', $policy), 'changefreq' => 'yearly', 'priority' => '0.3'];
        }

        return $this->urlset($urls);
    }

    public function sitemapProducts(): Response
    {
        $urls = Product::query()
            ->where('is_listed', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Product $product) => [
                'loc' => route('products.show', $product),
                'lastmod' => optional($product->updated_at)->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
                'image' => $product->imageSrc(),
                'image_title' => $product->name,
            ])
            ->all();

        return $this->urlset($urls, withImages: true);
    }

    public function sitemapCollections(): Response
    {
        $urls = Category::query()
            ->where('slug', '!=', 'checkout-catalogue')
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Category $category) => [
                'loc' => route('categories.show', $category),
                'lastmod' => optional($category->updated_at)->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.7',
            ])
            ->all();

        return $this->urlset($urls);
    }

    public function sitemapNews(): Response
    {
        $urls = NewsArticle::query()
            ->published()
            ->orderByDesc('published_at')
            ->get()
            ->map(fn (NewsArticle $article) => [
                'loc' => route('news.show', $article),
                'lastmod' => optional($article->updated_at ?? $article->published_at)->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
                'image' => $article->coverImageSrc(),
                'image_title' => $article->title,
            ])
            ->all();

        return $this->urlset($urls, withImages: true);
    }

    public function googleMerchantFeed(): Response
    {
        $brand = config('seo.merchant.brand');
        $currency = strtoupper((string) config('stripe.currency', 'gbp'));
        $shippingCountry = config('seo.merchant.shipping_country');
        $shippingPrice = config('seo.merchant.shipping_price');
        $shippingService = config('seo.merchant.shipping_service');
        $gpc = config('seo.merchant.google_product_category');

            $brandXml = $this->xml($brand);
        $gpcXml = $this->xml($gpc);
        $shippingServiceXml = $this->xml($shippingService);

        $items = '';
        foreach (Product::query()->where('is_listed', true)->with('category')->orderBy('sort_order')->get() as $product) {
            $title = $this->xml($product->seo_title ?: $product->name);
            $description = $this->xml(
                $product->seo_description
                    ?: $product->summary
                    ?: strip_tags((string) $product->description)
            );
            $link = $this->xml(route('products.show', $product));
            $image = $this->xml($product->imageSrc() ?: url(config('seo.default_image')));
            $price = number_format((float) $product->price, 2, '.', '').' '.$currency;
            $id = $this->xml($product->slug);
            $productType = $this->xml($product->category?->name ?: 'Research');

            $items .= <<<XML
    <item>
      <g:id>{$id}</g:id>
      <g:title>{$title}</g:title>
      <g:description>{$description}</g:description>
      <g:link>{$link}</g:link>
      <g:image_link>{$image}</g:image_link>
      <g:availability>in_stock</g:availability>
      <g:condition>new</g:condition>
      <g:price>{$price}</g:price>
      <g:brand>{$brandXml}</g:brand>
      <g:identifier_exists>false</g:identifier_exists>
      <g:google_product_category>{$gpcXml}</g:google_product_category>
      <g:product_type>{$productType}</g:product_type>
      <g:shipping>
        <g:country>{$shippingCountry}</g:country>
        <g:service>{$shippingServiceXml}</g:service>
        <g:price>{$shippingPrice} {$currency}</g:price>
      </g:shipping>
      <g:adult>no</g:adult>
    </item>

XML;
        }

        $updated = Carbon::now()->toRfc2822String();
        $site = $this->xml(config('seo.name'));
        $siteUrl = $this->xml(url('/'));
        $feedDesc = $this->xml(config('seo.description'));

        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">
  <channel>
    <title>{$site} Product Feed</title>
    <link>{$siteUrl}</link>
    <description>{$feedDesc}</description>
    <lastBuildDate>{$updated}</lastBuildDate>
{$items}  </channel>
</rss>
XML;

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function newsRss(): Response
    {
        $items = '';
        foreach (NewsArticle::query()->published()->orderByDesc('published_at')->get() as $article) {
            $title = $this->xml($article->title);
            $link = $this->xml(route('news.show', $article));
            $desc = $this->xml($article->excerpt ?: $article->seo_description ?: $article->title);
            $pub = optional($article->published_at)->toRfc2822String() ?: Carbon::now()->toRfc2822String();
            $items .= <<<XML
    <item>
      <title>{$title}</title>
      <link>{$link}</link>
      <guid isPermaLink="true">{$link}</guid>
      <pubDate>{$pub}</pubDate>
      <description>{$desc}</description>
    </item>

XML;
        }

        $site = $this->xml(config('seo.name').' News');
        $siteUrl = $this->xml(route('news.index'));
        $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<rss version="2.0">
  <channel>
    <title>{$site}</title>
    <link>{$siteUrl}</link>
    <description>{$this->xml(config('seo.description'))}</description>
{$items}  </channel>
</rss>
XML;

        return response($xml, 200)->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }

    /**
     * @param  array<int, array<string, mixed>>  $urls
     */
    protected function urlset(array $urls, bool $withImages = false): Response
    {
        $ns = 'xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"';
        if ($withImages) {
            $ns .= ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"';
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= "<urlset {$ns}>\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>'.$this->xml($url['loc'])."</loc>\n";
            if (! empty($url['lastmod'])) {
                $xml .= '    <lastmod>'.$url['lastmod']."</lastmod>\n";
            }
            if (! empty($url['changefreq'])) {
                $xml .= '    <changefreq>'.$url['changefreq']."</changefreq>\n";
            }
            if (! empty($url['priority'])) {
                $xml .= '    <priority>'.$url['priority']."</priority>\n";
            }
            if ($withImages && ! empty($url['image'])) {
                $xml .= "    <image:image>\n";
                $xml .= '      <image:loc>'.$this->xml($url['image'])."</image:loc>\n";
                if (! empty($url['image_title'])) {
                    $xml .= '      <image:title>'.$this->xml($url['image_title'])."</image:title>\n";
                }
                $xml .= "    </image:image>\n";
            }
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    protected function xml(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}
