<?php
namespace App\Services;

use App\Models\{Category, Subcategory, Post, Tag, SiteSetting};
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;

class SitemapService
{
    public static function posts()
    {
        return Post::query()->where('status','published')->where('is_active',true)->where('published_at','<=',now())
            ->whereHas('category',fn($q)=>$q->where('is_active',true))
            ->where(fn($q)=>$q->whereNull('subcategory_id')->orWhereHas('subcategory',fn($s)=>$s->where('is_active',true)->whereColumn('subcategories.category_id','posts.category_id')));
    }
    public static function url(string $route, array $params=[]): string
    {
        return rtrim(config('app.url'),'/').route($route,$params,false);
    }
    public function generate(): int
    {
        return Cache::lock('seo-sitemap-generation',300)->block(10,function(){
            $rows=[];
            $add=function($url,$type,$model=null,$canonical=null) use (&$rows){
                if (filled($canonical) && rtrim($canonical,'/')!==rtrim($url,'/')) return;
                $rows[$url]=['url'=>$url,'type'=>$type,'lastmod'=>$model?->updated_at?->toAtomString()];
            };
            $add(self::url('home'),'Homepage',null,SiteSetting::getValue('homepage_canonical_url'));
            foreach(Category::where('is_active',true)->cursor() as $c) $add(self::url('category.show',['category'=>$c->slug]),'Category',$c,$c->seo_canonical_url);
            foreach(Subcategory::where('is_active',true)->whereHas('category',fn($q)=>$q->where('is_active',true))->with('category')->lazyById() as $s) $add(self::url('posts.show',['category'=>$s->category->slug,'slug'=>$s->slug]),'Subcategory',$s,$s->seo_canonical_url);
            foreach(self::posts()->with(['category','subcategory'])->lazyById() as $p){
                $params=['category'=>$p->category->slug,'slug'=>$p->slug];
                if($p->subcategory) $params['subcategory']=$p->subcategory->slug;
                $url=self::url($p->subcategory?'posts.nested':'posts.show',$params);
                if(isset($rows[$url])) continue;
                $add($url,'Post',$p);
            }
            foreach(Tag::query()->cursor() as $t) $add(self::url('tags.show',['tag'=>$t->slug]),'Tag',$t);
            $xml=new \XMLWriter(); $xml->openMemory(); $xml->startDocument('1.0','UTF-8');
            $xml->startElement('urlset'); $xml->writeAttribute('xmlns','http://www.sitemaps.org/schemas/sitemap/0.9');
            foreach($rows as $r){$xml->startElement('url');$xml->writeElement('loc',$r['url']);if($r['lastmod'])$xml->writeElement('lastmod',$r['lastmod']);$xml->endElement();}
            $xml->endElement();$xml->endDocument();$content=$xml->outputMemory();
            if(count($rows)>50000 || strlen($content)>52428800) throw new \RuntimeException('Sitemap exceeds single-file limit; split sitemap required.');
            File::replace(public_path('sitemap.xml'),$content);
            return count($rows);
        });
    }
    public function rows(): array
    {
        if(!is_file(public_path('sitemap.xml'))) return [];
        $xml=simplexml_load_file(public_path('sitemap.xml'),\SimpleXMLElement::class,LIBXML_NONET);
        if(!$xml) return [];
        $rows=[]; foreach($xml->url as $u) $rows[]=['url'=>(string)$u->loc,'lastmod'=>(string)$u->lastmod]; return $rows;
    }
}
