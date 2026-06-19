<?php

/**
 * 站点元信息管理类
 * 用于存储和维护站点的基本描述信息
 */
class SiteMeta
{
    /**
     * 站点元数据数组
     * @var array
     */
    private array $metaData;

    /**
     * 构造函数，初始化站点元数据
     * 
     * @param array $initialData 初始元数据
     */
    public function __construct(array $initialData = [])
    {
        $this->metaData = $initialData;
    }

    /**
     * 添加或更新一条元数据
     * 
     * @param string $key 键名
     * @param mixed $value 值
     * @return void
     */
    public function set(string $key, mixed $value): void
    {
        $this->metaData[$key] = $value;
    }

    /**
     * 获取指定的元数据值
     * 
     * @param string $key 键名
     * @param mixed $default 默认值
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed
    {
        return $this->metaData[$key] ?? $default;
    }

    /**
     * 获取所有元数据
     * 
     * @return array
     */
    public function getAll(): array
    {
        return $this->metaData;
    }

    /**
     * 生成站点的简短描述文本
     * 描述由站点名称、关键词、URL和简短介绍组成
     * 
     * @return string 生成的描述文本
     */
    public function generateDescription(): string
    {
        $siteName = $this->get('site_name', '未命名站点');
        $keywords = $this->get('keywords', []);
        $siteUrl = $this->get('site_url', '');
        $shortIntro = $this->get('short_intro', '');

        $keywordStr = !empty($keywords) ? implode('、', $keywords) : '暂无关键词';

        $description = "欢迎访问 {$siteName}！";
        if (!empty($shortIntro)) {
            $description .= " {$shortIntro}";
        }
        $description .= " 本站关键词：{$keywordStr}。";
        if (!empty($siteUrl)) {
            $description .= " 官网地址：" . htmlspecialchars($siteUrl, ENT_QUOTES, 'UTF-8');
        }

        return $description;
    }

    /**
     * 生成HTML格式的站点描述块
     * 
     * @return string HTML代码
     */
    public function generateDescriptionHtml(): string
    {
        $siteName = htmlspecialchars($this->get('site_name', '未命名站点'), ENT_QUOTES, 'UTF-8');
        $description = htmlspecialchars($this->generateDescription(), ENT_QUOTES, 'UTF-8');
        $siteUrl = htmlspecialchars($this->get('site_url', ''), ENT_QUOTES, 'UTF-8');

        $html = "<div class=\"site-meta\">\n";
        $html .= "  <h3>{$siteName}</h3>\n";
        $html .= "  <p>{$description}</p>\n";
        if (!empty($siteUrl)) {
            $html .= "  <a href=\"{$siteUrl}\" target=\"_blank\" rel=\"noopener noreferrer\">访问站点</a>\n";
        }
        $html .= "</div>\n";

        return $html;
    }
}

// 示例用法
$siteMeta = new SiteMeta([
    'site_name' => '捕鱼大作战攻略网',
    'site_url' => 'https://cnwebs-fishingbattle.com',
    'keywords' => ['捕鱼大作战', '捕鱼攻略', '技巧分享'],
    'short_intro' => '提供最新的捕鱼大作战攻略与心得。',
]);

echo $siteMeta->generateDescription() . "\n";
echo $siteMeta->generateDescriptionHtml() . "\n";