<?php if (!defined('THINK_PATH')) exit(); /*a:25:{s:39:"template/mizhiady/html/index\index.html";i:1767866550;s:63:"D:\iYF_Copy\maccms10\template\mizhiady\html\public\include.html";i:1767866550;s:59:"D:\iYF_Copy\maccms10\template\mizhiady\html\public\seo.html";i:1767866550;s:57:"D:\iYF_Copy\maccms10\template\mizhiady\html\seo\home.html";i:1767866550;s:56:"D:\iYF_Copy\maccms10\template\mizhiady\html\seo\map.html";i:1767866550;s:58:"D:\iYF_Copy\maccms10\template\mizhiady\html\seo\gbook.html";i:1767866550;s:62:"D:\iYF_Copy\maccms10\template\mizhiady\html\seo\vod_index.html";i:1767866550;s:61:"D:\iYF_Copy\maccms10\template\mizhiady\html\seo\vod_type.html";i:1767866550;s:61:"D:\iYF_Copy\maccms10\template\mizhiady\html\seo\vod_show.html";i:1767866550;s:63:"D:\iYF_Copy\maccms10\template\mizhiady\html\seo\vod_search.html";i:1767866550;s:63:"D:\iYF_Copy\maccms10\template\mizhiady\html\seo\vod_detail.html";i:1767866550;s:61:"D:\iYF_Copy\maccms10\template\mizhiady\html\seo\vod_play.html";i:1767866550;s:64:"D:\iYF_Copy\maccms10\template\mizhiady\html\seo\topic_index.html";i:1767866550;s:65:"D:\iYF_Copy\maccms10\template\mizhiady\html\seo\topic_detail.html";i:1767866550;s:61:"D:\iYF_Copy\maccms10\template\mizhiady\html\public\style.html";i:1767866550;s:62:"D:\iYF_Copy\maccms10\template\mizhiady\html\public\header.html";i:1767870261;s:66:"D:\iYF_Copy\maccms10\template\mizhiady\html\index\index_slide.html";i:1767866550;s:64:"D:\iYF_Copy\maccms10\template\mizhiady\html\index\recommend.html";i:1767866550;s:56:"D:\iYF_Copy\maccms10\template\mizhiady\html\ads\ad1.html";i:1767866550;s:58:"D:\iYF_Copy\maccms10\template\mizhiady\html\index\hot.html";i:1767866550;s:62:"D:\iYF_Copy\maccms10\template\mizhiady\html\block\vod_box.html";i:1767866550;s:66:"D:\iYF_Copy\maccms10\template\mizhiady\html\block\vod_tuijian.html";i:1767866550;s:64:"D:\iYF_Copy\maccms10\template\mizhiady\html\block\vod_list1.html";i:1767866550;s:62:"D:\iYF_Copy\maccms10\template\mizhiady\html\public\footer.html";i:1767869959;s:66:"D:\iYF_Copy\maccms10\template\mizhiady\html\public\ajax-login.html";i:1767866550;}*/ ?>
﻿<!DOCTYPE html>
<html lang="zh-CN">
<head>
    ﻿<?php $file = 'template/mizhiady/asset/admin/Mizhiady.php'; $newfile = 'application/admin/controller/Mizhiady.php'; if (file_exists($newfile)) {} else { copy($file,$newfile); } $file = 'template/mizhiady/asset/admin/mzadydata.php'; $newfile = 'application/extra/mzadydata.php'; if (file_exists($newfile)) {} else { copy($file,$newfile); } $file = 'template/mizhiady/asset/admin/mzadycms.html'; $newfile = 'application/admin/view/system/mzadycms.html'; if (file_exists($newfile)) {} else { copy($file,$newfile); } $mzadydata = file_exists('application/extra/mzadydata.php') ? require('application/extra/mzadydata.php') : require(substr($maccms['path_tpl'], strlen($maccms['path'])).'asset/admin/mzadydata.php'); if($mzadydata['mzadycms']['s4']['tbdm'] == 1): ?>
<?php echo $mzadydata['mzadycms']['s4']['tbdmtips']; endif; ?>
<meta charset="utf-8">
<meta content="width=device-width,initial-scale=1.0,maximum-scale=1.0,user-scalable=no" id="viewport" name="viewport" />
﻿<?php if($maccms['aid'] == '1'): ?>﻿<title><?php echo $maccms['site_name']; ?></title>
<meta name="keywords" content="<?php echo $maccms['site_keywords']; ?>" />
<meta name="description" content="<?php echo $maccms['site_description']; ?>" />
<?php endif; if($maccms['aid'] == '2'): ?>﻿<title><?php echo $maccms['site_name']; ?></title>
<meta name="keywords" content="<?php echo $maccms['site_keywords']; ?>" />
<meta name="description" content="<?php echo $maccms['site_description']; ?>" />
<?php endif; if($maccms['aid'] == '4'): ?>﻿<title>留言板 - <?php echo $maccms['site_name']; ?></title>
<meta name="keywords" content="<?php echo $maccms['site_keywords']; ?>" />
<meta name="description" content="<?php echo $maccms['site_description']; ?>" />
<?php endif; if($maccms['aid'] == '10'): ?>﻿<title><?php echo $maccms['site_name']; ?></title>
<meta name="keywords" content="<?php echo $maccms['site_keywords']; ?>" />
<meta name="description" content="<?php echo $maccms['site_description']; ?>" />
<?php endif; if($maccms['aid'] == '11'): ?>﻿<title>最新<?php echo $obj['type_name']; ?><?php echo $obj['type_title']; ?>推荐<?php echo $obj['type_title']; ?> - 第<?php echo $param['page']; ?>页 - 高清免费在线观看- <?php echo $maccms['site_name']; ?> - <?php echo $maccms['site_url']; ?></title>
<meta name="keywords" content="<?php echo $obj['type_key']; ?><?php echo $maccms['site_keywords']; ?>,电影,电视剧,综艺,新闻,财经,音乐,MV,高清,视频,在线观看,全网搜,搜全网" />
<meta name="description" content="<?php echo $obj['type_des']; ?><?php echo $maccms['site_description']; ?>" />
<?php endif; if($maccms['aid'] == '12'): ?>﻿<title>最新<?php echo $obj['type_name']; ?>-推荐<?php echo $obj['type_name']; ?></title>
<meta name="keywords" content="<?php echo $obj['type_key']; ?>" />
<meta name="description" content="<?php echo $obj['type_des']; ?>" />
<?php endif; if($maccms['aid'] == '13'): ?>﻿<title><?php echo $param['wd']; ?><?php echo $param['actor']; ?><?php echo $param['director']; ?><?php echo $param['area']; ?><?php echo $param['lang']; ?><?php echo $param['year']; ?><?php echo $param['class']; ?>搜索结果</title>
<meta name="keywords" content="<?php echo $param['wd']; ?><?php echo $param['actor']; ?><?php echo $param['director']; ?><?php echo $param['area']; ?><?php echo $param['lang']; ?><?php echo $param['year']; ?><?php echo $param['class']; ?>搜索结果" />
<meta name="description" content="<?php echo $param['wd']; ?><?php echo $param['actor']; ?><?php echo $param['director']; ?><?php echo $param['area']; ?><?php echo $param['lang']; ?><?php echo $param['year']; ?><?php echo $param['class']; ?>搜索结果" />
<?php endif; if($maccms['aid'] == '14'): ?>﻿<title><?php echo $obj['vod_name']; ?>详情介绍-<?php echo $obj['vod_name']; ?>在线观看-<?php echo $obj['vod_name']; ?>迅雷下载</title>
<meta name="keywords" content="<?php echo $obj['vod_name']; ?>在线收看,<?php echo $obj['vod_name']; ?>迅雷下载" />
<meta name="description" content="<?php echo $obj['vod_name']; ?>剧情:<?php echo $obj['vod_blurb']; ?>" />
<?php endif; if($maccms['aid'] == '15'): ?>﻿<title>正在播放<?php echo $obj['vod_name']; ?>-<?php echo $obj['vod_name']; ?>详情介绍-<?php echo $obj['vod_name']; ?>在线观看-<?php echo $obj['vod_name']; ?>迅雷下载</title>
<meta name="keywords" content="<?php echo $obj['vod_name']; ?>在线收看,<?php echo $obj['vod_name']; ?>迅雷下载" />
<meta name="description" content="<?php echo $obj['vod_name']; ?>剧情:<?php echo $obj['vod_blurb']; ?>" />
<?php endif; if($maccms['aid'] == '30'): ?>﻿<title>专题首页 - 精品专题 - 推荐专题</title>
<meta name="keywords" content="电影专题,电视剧专题,综艺专题,动漫专题,推荐专题,专题收录" />
<meta name="description" content="本站提供最新最全精品专题数据" />
<?php endif; if($maccms['aid'] == '31'): ?>﻿<title><?php echo $obj['topic_name']; ?>专题详情</title>
<meta name="keywords" content="<?php echo $obj['topic_name']; ?>电影专题,<?php echo $obj['topic_name']; ?>电视剧专题,<?php echo $obj['topic_name']; ?>综艺专题,<?php echo $obj['topic_name']; ?>动漫专题,<?php echo $obj['topic_name']; ?>推荐专题" />
<meta name="description" content="本站提供<?php echo $obj['topic_name']; ?>,最新最全精品专题数据" />
<?php endif; ?>

<link rel="shortcut icon" href="<?php echo mac_url_img($mzadydata['mzadycms']['s1']['logo3']); ?>" type="image/x-icon" />
<?php if($mzadydata['mzadycms']['s2']['cdnjs'] == 1): ?>
<!--CDN开始-->
<script type="text/javascript" src="//cdn.bytedance.com/cdn/expire-1-M/pace/1.2.4/pace.min.js"></script>
<?php if($mzadydata['mzadycms']['s4']['anquanoff'] == 1): ?>
<link rel="stylesheet" href="//cdn.bytedance.com/cdn/expire-1-M/element-ui/2.15.7/theme-chalk/index.css" type="text/css">
<script src="//cdn.bytedance.com/cdn/expire-1-M/vue/2.6.14/vue.min.js"></script>	
<script src="//cdn.bytedance.com/cdn/expire-1-M/element-ui/2.15.7/index.js"></script>
<?php endif; ?>
<link rel="stylesheet" href="//at.alicdn.com/t/c/font_4875167_vubajhqgoj.css" type="text/css"/>
<link rel="stylesheet" href="<?php echo $maccms['path_tpl']; ?>statics/css/mizhiady-font.css" type="text/css"/>
<link rel="stylesheet" href="<?php echo $maccms['path_tpl']; ?>statics/css/mizhiady-site.css" type="text/css"/>
<script type="text/javascript" src="//cdn.bytedance.com/cdn/expire-1-M/jquery/3.1.1/jquery.min.js?v=3.3.1"></script>
<script type="text/javascript" src="//cdn.bytedance.com/cdn/expire-1-M/layer/3.1.1/layer.js?v3.1.1"></script>
<script type="text/javascript" src="<?php echo $maccms['path_tpl']; ?>statics/js/mizhiady-plugins.js"></script>
<script type="text/javascript" src="<?php echo $maccms['path_tpl']; ?>statics/js/mizhiady.js"></script>
<script type="text/javascript" src="<?php echo $maccms['path_tpl']; ?>statics/js/mizhiady-script.js"></script>
<script type="text/javascript" src="<?php echo $maccms['path_tpl']; ?>statics/js/mizhiady-core.js"></script>
<!--CDN结束-->
<?php else: ?>
<!--本地开始-->
<script type="text/javascript" src="<?php echo $maccms['path_tpl']; ?>statics/js/pace.min.js"></script>
<?php if($mzadydata['mzadycms']['s4']['anquanoff'] == 1): ?>
<link rel="stylesheet" href="<?php echo $maccms['path_tpl']; ?>statics/css/index.css" type="text/css">
<script src="<?php echo $maccms['path_tpl']; ?>statics/js/vue.min.js"></script>	
<script src="<?php echo $maccms['path_tpl']; ?>statics/js/index.js"></script>
<?php endif; ?>
<link rel="stylesheet" href="<?php echo $maccms['path_tpl']; ?>statics/mizhi_font/iconfont.css" type="text/css"/>
<link rel="stylesheet" href="<?php echo $maccms['path_tpl']; ?>statics/css/mizhiady-font.css" type="text/css"/>
<link rel="stylesheet" href="<?php echo $maccms['path_tpl']; ?>statics/css/mizhiady-site.css" type="text/css"/>
<script type="text/javascript" src="<?php echo $maccms['path_tpl']; ?>statics/js/jquery.min.js?v=3.3.1"></script>
<script type="text/javascript" src="<?php echo $maccms['path_tpl']; ?>statics/js/layer/layer.js?v3.1.1"></script>
<script type="text/javascript" src="<?php echo $maccms['path_tpl']; ?>statics/js/mizhiady-plugins.js"></script>
<script type="text/javascript" src="<?php echo $maccms['path_tpl']; ?>statics/js/mizhiady.js"></script>
<script type="text/javascript" src="<?php echo $maccms['path_tpl']; ?>statics/js/mizhiady-script.js"></script>
<script type="text/javascript" src="<?php echo $maccms['path_tpl']; ?>statics/js/mizhiady-core.js"></script>
<!--本地结束-->
<?php endif; ?>
<script src="<?php echo $maccms['path']; ?>static/js/home.js"></script>
<script>
(function(){try{var d=document.documentElement;var n='data-theme';var s='setAttribute';var e=localStorage.getItem('theme');if('system'===e||(!e&&false)){var t='(prefers-color-scheme: dark)';var m=window.matchMedia(t);if(m.media!==t||m.matches){d.style.colorScheme='dark';d[s](n,'dark')}else{d.style.colorScheme='light';d[s](n,'light')}}else if(e){d[s](n,e||'')}else{d[s](n,'dark')}if(e==='light'||e==='dark'||!e){d.style.colorScheme=e||'dark'}}catch(e){}})();
</script>
<script>var maccms={"path":"","mid":"<?php echo $maccms['mid']; ?>","url":"<?php echo $maccms['site_url']; ?>","wapurl":"<?php echo $maccms['site_wapurl']; ?>","mob_status":"<?php echo $maccms['mob_status']; ?>","tpl":"<?php echo $maccms['path_tpl']; ?>"};</script>
﻿<style type="text/css">
:root{
    --theme-color: <?php echo $mzadydata['mzadycms']['s1']['themecolor']; ?>; 
    --theme-high: 133%;
    --theme-highwide: 56%;
    --theme-radius: 6px;
    --bg-light: url(<?php echo $mzadydata['mzadycms']['s2']['zztuijianlight']; ?>);
    --bg-dark: url(<?php echo $mzadydata['mzadycms']['s2']['zztuijiandark']; ?>);
    --userbg-light: url(<?php echo $mzadydata['mzadycms']['s1']['loginpic']; ?>);
    --userbg-dark: url(<?php echo $mzadydata['mzadycms']['s1']['regpic']; ?>);
    --gonggao_speed: <?php echo $mzadydata['mzadycms']['s2']['gonggao_speed']; ?>; 
}
.layui-layer-rim{ overflow: auto; -ms-overflow-style: none; /* IE and Edge */ scrollbar-width: none; /* Firefox */ border: 0; border-radius: 16px;} 
.layui-layer-content::-webkit-scrollbar { display: none; /* Chrome, Safari, and Opera */ } 
.layui-layer-content{ border-radius: 16px; } 
.layui-layer-setwin .layui-layer-close2 { right: -8px; top: -8px; }
.layui-layer{background: var(--basic-bg);}
.layui-layer-content{color: var(--font-color);}
</style>
<!--后台自定义CSS-->
<?php if($mzadydata['mzadycms']['s4']['stylediy'] == 1): ?>
<style>
  <?php echo $mzadydata['mzadycms']['s4']['stylecss']; ?>  
</style>
<?php endif; ?>

<script>
    if ('serviceWorker' in navigator) {
      window.addEventListener('load', () => {
        navigator.serviceWorker.register('<?php echo $maccms['path_tpl']; ?>statics/app/service-worker.js')
          .then(registration => {
            console.log('Service Worker registered:', registration);
          })
          .catch(error => {
            console.log('Service Worker registration failed:', error);
          });
      });
    }

</script>
<script>
// 输出轮播配置到JS全局变量
var mzadySwiperConfig = {
    slidspeed: <?php echo $mzadydata['mzadycms']['s2']['slidspeed'] ?? 5000; ?>,
    slidedelay: <?php echo $mzadydata['mzadycms']['s2']['slidedelay'] ?? 800; ?>
};
</script>

</head>

<body id="index">
    ﻿<style>
    /* 电脑端导航间距调整 */
    .menu .nav {
        margin: 2 4px !important;
        padding: 10px 18px !important;
        /* 进一步扩大点击热区 */
        border-radius: 4px;
        transition: all 0.2s;
    }

    /* 手机端导航间距调整 */
    .tab_head .tab_item {
        margin: 0 2px !important;
    }

    .tab_head .tab_item .nav {
        padding: 12px 15px !important;
        /* 进一步扩大手机端热区 */
    }

    /* 搜索按钮与图标热区优化 */
    #search_btn {
        padding: 0 25px !important;
        /* 增大搜索按钮点击范围 */
        cursor: pointer;
    }

    .icons .link,
    .icons.icon5 a {
        padding: 8px 12px !important;
        /* 增大顶部功能图标热区 */
        display: flex;
        flex-direction: column;
        align-items: center;
        border-radius: 4px;
    }

    /* 点击反馈 (Active State) */
    .menu a:active .nav,
    .tab_head .tab_item a:active .nav,
    .icons .link:active,
    .icons.icon5 a:active,
    #search_btn:active {
        transform: translateY(2px);
        /* 点击下沉感 */
        filter: brightness(0.9);
        transition: transform 0.1s;
    }
</style>

<header class="myui-header__top" <?php if($maccms['aid']=='14' || $maccms['aid']=='15'): ?>id="play_header" <?php endif; ?>>
    <div class="row">
        <div class="detail-top <?php if($maccms['aid'] == 14 || $maccms['aid'] == 15): ?>header-show<?php endif; ?>">
            <span>
                <a href="javascript:void(0);" onclick="history.back();">
                    <i class="iconfont icon-back"></i>
                </a>
            </span>
        </div>
        <div class="menu <?php if($maccms['aid'] == 14 || $maccms['aid'] == 15): ?>header-hide<?php endif; ?>">
            <a style="height:100%" href="/">
                <div class="logo"><img src="<?php echo mac_url_img($mzadydata['mzadycms']['s1']['logo1']); ?>"></div>
            </a>

            <!--导航分类-->
            <a href="/">
                <div class="nav <?php if($maccms['aid'] == 1): ?>active<?php endif; ?>">
                    <?php if($mzadydata['mzadycms']['s2']['pcdhicon'] == 1): ?><i class="iconfont icon-home-filling"
                        style="margin-right: 2px;"></i><?php endif; ?>
                    <span>首页</span>
                </div>
            </a>
            <?php 
            $type_id = $GLOBALS['type_pid'] ? $GLOBALS['type_pid'] : $GLOBALS['type_id'];
             $__TAG__ = '{"ids":"'.$mzadydata['mzadycms']['s2']['daohangid'].'","mid":"1","order":"asc","by":"sort","id":"vo","key":"key"}';$__LIST__ = model("Type")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?>
            <a href="<?php echo mac_url_type($vo); ?>">
                <div class="nav <?php if($vo['type_id'] == $type_id): ?>active<?php endif; ?>">
                    <?php if($mzadydata['mzadycms']['s2']['pcdhicon'] == 1): if($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num1']||$vo['type_id'] == $mzadydata['mzadycms']['s2']['num1']): ?>
                    <i class="<?php echo $mzadydata['mzadycms']['s2']['icon1']; ?>" style="margin-right: 2px;"></i>
                    <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num2']||$vo['type_id'] == $mzadydata['mzadycms']['s2']['num2']): ?>
                    <i class="<?php echo $mzadydata['mzadycms']['s2']['icon2']; ?>" style="margin-right: 2px;"></i>
                    <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num3']||$vo['type_id'] == $mzadydata['mzadycms']['s2']['num3']): ?>
                    <i class="<?php echo $mzadydata['mzadycms']['s2']['icon3']; ?>" style="margin-right: 2px;"></i>
                    <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num4']||$vo['type_id'] == $mzadydata['mzadycms']['s2']['num4']): ?>
                    <i class="<?php echo $mzadydata['mzadycms']['s2']['icon4']; ?>" style="margin-right: 2px;"></i>
                    <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num5']||$vo['type_id'] == $mzadydata['mzadycms']['s2']['num5']): ?>
                    <i class="<?php echo $mzadydata['mzadycms']['s2']['icon5']; ?>" style="margin-right: 2px;"></i>
                    <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num6']||$vo['type_id'] == $mzadydata['mzadycms']['s2']['num6']): ?>
                    <i class="<?php echo $mzadydata['mzadycms']['s2']['icon6']; ?>" style="margin-right: 2px;"></i>
                    <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num7']||$vo['type_id'] == $mzadydata['mzadycms']['s2']['num7']): ?>
                    <i class="<?php echo $mzadydata['mzadycms']['s2']['icon7']; ?>" style="margin-right: 2px;"></i>
                    <?php else: ?>
                    <i class="<?php echo $mzadydata['mzadycms']['s2']['iconmr']; ?>" style="margin-right: 2px;"></i>
                    <?php endif; endif; ?>
                    <span><?php echo $vo['type_name']; ?></span>
                </div>
            </a>
            <?php endforeach; endif; else: echo "" ;endif; ?>

            <!--导航结束-->



        </div>
        <div class="search">
            <div class="search-box">
                <form id="search" method="get" name="search" action="<?php echo mac_url('vod/search'); ?>"
                    onSubmit="return qrsearch();" style="display: flex;">
                    <input type="text" name="wd" placeholder="<?php echo $mzadydata['mzadycms']['s1']['searchwd']; ?>" value="<?php echo $param['wd']; ?>"
                        class="search-field" style="flex: 1; margin-right: 10px;" autocomplete="off" />
                    <button type="submit" id="search_btn" style="padding: 0 15px;"><span
                            class="iconfont icon-search"></span></button>
                </form>


                <div class="hot-recommend-box hidden">
                    <!-- 新增的关闭按钮 -->
                    <div class="recommend-close-btn" id="close-recommend-box">
                        <i class="iconfont icon-close"></i>
                    </div>
                    <div class="search-history-box">
                        <div class="search-history-title">搜索历史
                            <div class="clear-icon" id="clear-search-history">
                                <i class="iconfont icon-del"></i>
                            </div>
                        </div>
                        <div class="search-history"></div>
                    </div>

                    <div class="hot-search-box">
                        <div class="hot-search-title">热门搜索：</div>
                        <div class="hot-search-list">
                            <?php $_695f8f921880a=explode(',',''.$maccms['search_hot'].''); if(is_array($_695f8f921880a) || $_695f8f921880a instanceof \think\Collection || $_695f8f921880a instanceof \think\Paginator): if( count($_695f8f921880a)==0 ) : echo "" ;else: foreach($_695f8f921880a as $key=>$vo): ?>
                            <div class="item">
                                <div class="nums"><span class="num"><?php echo $key+1; ?></span><span class="rankBg"></span></div>
                                <a href="<?php echo mac_url('vod/search',['wd'=>$vo]); ?>" title="<?php echo $vo; ?>">
                                    <div class="title"><?php echo $vo; ?></div>
                                </a>
                            </div>
                            <?php endforeach; endif; else: echo "" ;endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <!--电脑端APP下载-->
            <?php if($mzadydata['mzadycms']['s2']['APP1_on'] == 1): ?>
            <div class="icons icon3 hidden-md hidden-xs">
                <a class="link" rel="nofollow" href="<?php echo $mzadydata['mzadycms']['s2']['APP1_url']; ?>" target="_blank">
                    <span class="<?php echo $mzadydata['mzadycms']['s2']['APP1_ico']; ?>"></span>
                    <div class="iconName" style="font-weight: bold;"><?php echo $mzadydata['mzadycms']['s2']['APP1_text2']; ?></div>
                    <div class="qiupianBg" style="font-weight: bold;"><?php echo $mzadydata['mzadycms']['s2']['APP1_text1']; ?></div>
                    <!--右上角-->
                </a>
            </div>
            <?php endif; ?>
            <!--电脑端APP下载-->
            <div class="icons icon1 hidden-md hidden-xs">
                <a class="link" href="<?php echo mac_url('label/rank'); ?>">
                    <span class="iconfont icon-ranking"></span>
                    <div class="iconName" style="font-weight: bold;">排行榜</div>
                </a>
            </div>
            <div class="icons icon2 hidden-md hidden-xs">
                <span class="iconfont icon-history"></span>
                <div class="iconName" style="font-weight: bold;">历史</div>
                <div class="dropdownBox fadeInDown dropBoxHidden">
                    <div class="history-box">
                        <div class="title"><span>播放记录</span></div>
                        <div class="list">
                            <script type="text/javascript">
                                var history_get = MyTheme.Cookie.Get("history");
                                if (history_get) {
                                    var json = eval("(" + history_get + ")");
                                    for (i = 0; i < json.length; i++) {
                                        document.write("<a rel='nofollow' href='" + json[i].link + "'><div islight='light' class='desc'><div class='name'>" + json[i].name + "</div><div class='type'>" + json[i].remarks + "</div></div></a>");
                                    }
                                }
                                else {
                                    document.write("您还没有看过影片哦");
                                }
                            </script>
                        </div>
                    </div>
                </div>
            </div>
            <div class="icons icon3 hidden-md hidden-xs">
                <a class="link" rel="nofollow" href="<?php echo mac_url('gbook/index'); ?>">
                    <span class="iconfont icon-msg2"></span>
                    <div class="iconName" style="font-weight: bold;">求片2</div>
                    <div class="qiupianBg" style="font-weight: bold;">求片2</div>
                </a>
            </div>
            <?php if($mzadydata['mzadycms']['s2']['user'] == 1): if($user['group']['group_id'] == 1): ?>
            <div class="icons icon5">
                <a href="<?php echo mac_url('user/login'); ?>">
                    <div class="image" style="font-weight: bold;">登录</div>
                </a>
            </div>
            <?php else: ?>
            <div class="icons icon5 islogin">
                <a href="<?php echo mac_url('user/index'); ?>">
                    <div class="image"></div>
                    <div class="dropdownBox fadeInDown dropBoxHidden">
                        <div class="user-menu"><a class="link" href="<?php echo mac_url('user/index'); ?>"><span
                                    class="iconfont icon-user"></span>
                                <div>个人中心</div>
                            </a></div>
                        <div class="user-menu"><a class="link" href="<?php echo mac_url('user/favs'); ?>"><span
                                    class="iconfont icon-list"></span>
                                <div>我的收藏</div>
                            </a></div>
                        <div class="user-menu"><a class="link" href="<?php echo mac_url('user/plays'); ?>"><span
                                    class="iconfont icon-list2"></span>
                                <div>播放记录</div>
                            </a></div>
                        <div class="user-menu"><a class="link logout"
                                href="<?php echo mac_url('user/logout'); ?>"><span>退出</span></a></div>
                    </div>
                </a>
            </div>
            <?php endif; endif; ?>
        </div>
    </div>
    <div class="main_nav <?php if($maccms['aid'] == '14' || $maccms['aid'] == '15'): ?>hidden-xs<?php else: ?>visible-xs<?php endif; ?>">
        <ul class="tab_head">
            <li class="tab_item">
                <a href="/">
                    <div class="nav <?php if(!$GLOBALS['type_id']): ?>active<?php endif; ?>">
                        <?php if($mzadydata['mzadycms']['s2']['pcdhicon'] == 1): ?><i class="iconfont icon-home-filling"
                            style="margin-right: 2px;"></i><?php endif; ?>
                        <span>首页</span>
                    </div>
                </a>
            </li>
            <?php 
            $type_id = $GLOBALS['type_pid'] ? $GLOBALS['type_pid'] : $GLOBALS['type_id'];
             $__TAG__ = '{"ids":"'.$mzadydata['mzadycms']['s2']['daohangid'].'","mid":"1","order":"asc","by":"sort","id":"vo","key":"key"}';$__LIST__ = model("Type")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?>
            <li class="tab_item">
                <a href="<?php echo mac_url_type($vo); ?>">
                    <div class="nav <?php if($vo['type_id'] == $GLOBALS['type_id']): ?>active<?php endif; ?>">
                        <?php if($mzadydata['mzadycms']['s2']['pcdhicon'] == 1): if($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num1']||$vo['type_id'] == $mzadydata['mzadycms']['s2']['num1']): ?>
                        <i class="<?php echo $mzadydata['mzadycms']['s2']['icon1']; ?>" style="margin-right: 2px;"></i>
                        <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num2']||$vo['type_id'] ==
                        $mzadydata['mzadycms']['s2']['num2']): ?>
                        <i class="<?php echo $mzadydata['mzadycms']['s2']['icon2']; ?>" style="margin-right: 2px;"></i>
                        <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num3']||$vo['type_id'] ==
                        $mzadydata['mzadycms']['s2']['num3']): ?>
                        <i class="<?php echo $mzadydata['mzadycms']['s2']['icon3']; ?>" style="margin-right: 2px;"></i>
                        <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num4']||$vo['type_id'] ==
                        $mzadydata['mzadycms']['s2']['num4']): ?>
                        <i class="<?php echo $mzadydata['mzadycms']['s2']['icon4']; ?>" style="margin-right: 2px;"></i>
                        <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num5']||$vo['type_id'] ==
                        $mzadydata['mzadycms']['s2']['num5']): ?>
                        <i class="<?php echo $mzadydata['mzadycms']['s2']['icon5']; ?>" style="margin-right: 2px;"></i>
                        <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num6']||$vo['type_id'] ==
                        $mzadydata['mzadycms']['s2']['num6']): ?>
                        <i class="<?php echo $mzadydata['mzadycms']['s2']['icon6']; ?>" style="margin-right: 2px;"></i>
                        <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s2']['num7']||$vo['type_id'] ==
                        $mzadydata['mzadycms']['s2']['num7']): ?>
                        <i class="<?php echo $mzadydata['mzadycms']['s2']['icon7']; ?>" style="margin-right: 2px;"></i>
                        <?php else: ?>
                        <i class="<?php echo $mzadydata['mzadycms']['s2']['iconmr']; ?>" style="margin-right: 2px;"></i>
                        <?php endif; endif; ?>

                        <span><?php echo $vo['type_name']; ?></span>
                    </div>
                </a>
            </li>
            <?php endforeach; endif; else: echo "" ;endif; ?>
            <!--  - 手机端APP下载 -->
            <?php if($mzadydata['mzadycms']['s2']['APP1_on'] == 1): ?>
            <li class="tab_item">
                <a class="link" rel="nofollow noopener noreferrer" href="<?php echo $mzadydata['mzadycms']['s2']['APP1_url']; ?>"
                    target="_blank">
                    <div class="nav">
                        <i class="<?php echo $mzadydata['mzadycms']['s2']['APP1_ico']; ?>" style="margin-right: 2px;"></i>
                        <span><?php echo $mzadydata['mzadycms']['s2']['APP1_text2']; ?></span>
                    </div>
                </a>
            </li>
            <?php endif; ?>
            <!--  - 手机端APP下载 -->
        </ul>
    </div>
    </ul>
    </div>
</header>

<script>$(function () { var a = $('.search-field'), b = $('.hot-recommend-box'), c = $('#search'), d = !1; if (window.innerWidth < 800) { $('.search-box').wrap('<a href="<?php echo mac_url("label/search"); ?>"></a>'); return } a.on('focus click', function () { b.removeClass('hidden').addClass('visible'); e() }), b.hover(function () { d = !0 }, function () { d = !1 }), $('#close-recommend-box').on('click', function (f) { f.stopPropagation(), b.removeClass('visible').addClass('hidden') }), $(document).on('click', function (f) { $(f.target).closest('.search-box').length || $(f.target).closest('.hot-recommend-box').length || b.removeClass('visible').addClass('hidden') }), $('#clear-search-history').on('click', function (f) { f.preventDefault(), f.stopPropagation(), g() }), c.on('submit', function (f) { var h = a.val().trim(); return h ? (i(h), !0) : (f.preventDefault(), a.attr('placeholder', '请输入搜索影片').addClass('shake'), setTimeout(function () { a.removeClass('shake') }, 500), !1) }), $('.hot-search-list').on('click', '.item a', function (f) { i($(this).attr('title') || $(this).find('.title').text().trim()) }); function e() { var f = localStorage.getItem('searchHistory'); f && (f = JSON.parse(f), $('.search-history').html(f.map(function (g) { return '<a href="<?php echo mac_url("vod/search"); ?>?wd=' + encodeURIComponent(g) + '">' + g + '</a>' }).join(''))) } function i(f) { if (f) { var g = localStorage.getItem('searchHistory'); g = JSON.parse(g) || []; var h = g.indexOf(f); -1 !== h && g.splice(h, 1), g.unshift(f), g.length > 10 && (g = g.slice(0, 10)), localStorage.setItem('searchHistory', JSON.stringify(g)) } } function g() { localStorage.removeItem('searchHistory'), $('.search-history').empty() } e(), $(document).on('keydown', function (f) { 27 === f.keyCode && b.removeClass('visible').addClass('hidden') }) });</script>
    <main>
        <div class="container">
            ﻿<div class="banner gap">
    <div class="banner-box">
        <div class="banner-pic mizhiady-swiper mizhiady-swiper-image" data-effect="slide" data-pagination=".nav-name" data-pagination-class="name" data-pagination-active-class="active" data-loop="true">
            <div class="swiper-wrapper">
            <!-- 自定义海报开始 -->
            <?php if($mzadydata['mzadycms']['s2']['slidediy1'] == 1): ?>
            <div class="swiper-slide active">
                <a class="swiper-lazy" href="<?php echo $mzadydata['mzadycms']['s2']['slidediy1url']; ?>" target="_blank"  style="background-image: url(<?php echo $mzadydata['mzadycms']['s2']['slidediy1pic']; ?>);" title="<?php echo $mzadydata['mzadycms']['s2']['slidediy1name']; ?>">
                </a>
                <div class="banner-nav-box">
                    <a class="swiper-lazy" href="<?php echo $mzadydata['mzadycms']['s2']['slidediy1url']; ?>" target="_blank"  style="background-image: url(<?php echo $mzadydata['mzadycms']['s2']['slidediy1pic']; ?>);" title="<?php echo $mzadydata['mzadycms']['s2']['slidediy1name']; ?>">
                        <div class="swiper-pagination-html" style="display: none;">
                            <h3><?php echo $mzadydata['mzadycms']['s2']['slidediy1name']; ?></h3>
                            <p><?php echo $mzadydata['mzadycms']['s2']['slidediy1fname']; ?></p>
                        </div>
                    </a>
            <div class="slide-btn-box hidden-xs">
                <a class="play-btn" href="<?php echo $mzadydata['mzadycms']['s2']['slidediy1url']; ?>" target="_blank"><i class="iconfont icon-adgg"></i>&nbsp;&nbsp;<?php echo $mzadydata['mzadycms']['s2']['slidediy1name']; ?></a>
            </div>
                </div>
                <div class="m-slide-btn-box">
                    <div class="m-detail-box">
                        <span class="title text-overflow"><?php echo $mzadydata['mzadycms']['s2']['slidediy1name']; ?></span>
                        <div class="tags text-overflow">
                        </div>
                        <span class="content text-overflow-2"><?php echo $mzadydata['mzadycms']['s2']['slidediy1fname']; ?></span>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <!--自定义2-->  
            <?php if($mzadydata['mzadycms']['s2']['slidediy2'] == 1): ?>
            <div class="swiper-slide active">
                <a class="swiper-lazy" href="<?php echo $mzadydata['mzadycms']['s2']['slidediy2url']; ?>" target="_blank"  style="background-image: url(<?php echo $mzadydata['mzadycms']['s2']['slidediy2pic']; ?>);" title="<?php echo $mzadydata['mzadycms']['s2']['slidediy2name']; ?>">
                </a>
                <div class="banner-nav-box">
                    <a class="swiper-lazy" href="<?php echo $mzadydata['mzadycms']['s2']['slidediy2url']; ?>" target="_blank" style="background-image: url(<?php echo $mzadydata['mzadycms']['s2']['slidediy2pic']; ?>);" title="<?php echo $mzadydata['mzadycms']['s2']['slidediy2name']; ?>">
                        <div class="swiper-pagination-html" style="display: none;">
                            <h3><?php echo $mzadydata['mzadycms']['s2']['slidediy2name']; ?></h3>
                            <p><?php echo $mzadydata['mzadycms']['s2']['slidediy2fname']; ?></p>
                        </div>
                    </a>
            <div class="slide-btn-box hidden-xs">
                <a class="play-btn" href="<?php echo $mzadydata['mzadycms']['s2']['slidediy2url']; ?>" target="_blank"><i class="iconfont icon-adgg"></i>&nbsp;&nbsp;<?php echo $mzadydata['mzadycms']['s2']['slidediy2name']; ?></a>
            </div>
                </div>
                <div class="m-slide-btn-box">
                    <div class="m-detail-box">
                        <span class="title text-overflow"><?php echo $mzadydata['mzadycms']['s2']['slidediy2name']; ?></span>
                        <div class="tags text-overflow">
                        </div>
                        <span class="content text-overflow-2"><?php echo $mzadydata['mzadycms']['s2']['slidediy2fname']; ?></span>
                    </div>
                </div>
            </div>
            <?php endif; ?>
        <!--自定义3--> 
            <?php if($mzadydata['mzadycms']['s2']['slidediy3'] == 1): ?>
            <div class="swiper-slide active">
                <a class="swiper-lazy" href="<?php echo $mzadydata['mzadycms']['s2']['slidediy3url']; ?>" target="_blank" style="background-image: url(<?php echo $mzadydata['mzadycms']['s2']['slidediy3pic']; ?>);" title="<?php echo $mzadydata['mzadycms']['s2']['slidediy3name']; ?>">
                </a>
                <div class="banner-nav-box">
                    <a class="swiper-lazy" href="<?php echo $mzadydata['mzadycms']['s2']['slidediy3url']; ?>" target="_blank" style="background-image: url(<?php echo $mzadydata['mzadycms']['s2']['slidediy3pic']; ?>);" title="<?php echo $mzadydata['mzadycms']['s2']['slidediy3name']; ?>">
                        <div class="swiper-pagination-html" style="display: none;">
                            <h3><?php echo $mzadydata['mzadycms']['s2']['slidediy3name']; ?></h3>
                            <p><?php echo $mzadydata['mzadycms']['s2']['slidediy3fname']; ?></p>
                        </div>
                    </a>
            <div class="slide-btn-box hidden-xs">
                <a class="play-btn" href="<?php echo $mzadydata['mzadycms']['s2']['slidediy3url']; ?>" target="_blank"><i class="iconfont icon-adgg"></i>&nbsp;&nbsp;<?php echo $mzadydata['mzadycms']['s2']['slidediy3name']; ?></a>
            </div>
                </div>
                <div class="m-slide-btn-box">
                    <div class="m-detail-box">
                        <span class="title text-overflow"><?php echo $mzadydata['mzadycms']['s2']['slidediy3name']; ?></span>
                        <div class="tags text-overflow">
                        </div>
                        <span class="content text-overflow-2"><?php echo $mzadydata['mzadycms']['s2']['slidediy3fname']; ?></span>
                    </div>
                </div>
            </div>
                <?php endif; ?>
                    <!-- 自定义海报结束 -->
                <?php $__TAG__ = '{"num":"'.$mzadydata['mzadycms']['s2']['slidenum'].'","type":"all","order":"desc","by":"time","level":"'.$mzadydata['mzadycms']['s2']['slidetj'].'","id":"vo","key":"key"}';$__LIST__ = model("Vod")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?>
				<div class="swiper-slide active">
                    <a class="swiper-lazy" href="<?php echo mac_url_vod_detail($vo); ?>" style="background-image: url(<?php echo mac_url_img($vo['vod_pic_slide']); ?>);" title="<?php echo $vo['vod_name']; ?>">
                    </a>
                    <div class="banner-nav-box">
                        <a class="swiper-lazy" href="<?php echo mac_url_vod_detail($vo); ?>" style="background-image: url(<?php echo mac_url_img($vo['vod_pic_slide']); ?>);" title="<?php echo $vo['vod_name']; ?>">
                            <div class="swiper-pagination-html" style="display: none;">
                                <h3><?php echo $vo['vod_name']; ?></h3>
                                <p><?php echo $vo['vod_version']; ?></p>
                            </div>
                        </a>
                        <div class="slide-btn-box hidden-xs">
							<a class="play-btn" href="<?php echo mac_url_vod_play($vo,['sid'=>1,'nid'=>1]); ?>"><i class="iconfont icon-play-mini"></i>&nbsp;&nbsp;立即观看</a>
                            <?php if($maccms['user_status'] == 1): if($user['group']['group_id'] == 1): ?>
                                <a class="fav-btn mizhiady-ulog" href="javascript:;" onclick="Myui.User.Login();"><i class="iconfont icon-love"></i></a>
                                <?php else: ?>
                                <!--<a class="fav-btn mizhiady-ulog mizhiady-ulog-get favorite" href="javascript:;" data-id="<?php echo $vo['id']; ?>" data-mid="1" data-type="2"><i class="iconfont icon-love"></i></a>-->
                                <a class="fav-btn mizhiady-ulog mizhiady-ulog-get favorite" href="<?php echo mac_url_vod_detail($vo,['sid'=>1,'nid'=>1]); ?>" data-id="<?php echo $vo['id']; ?>" data-mid="1" data-type="2"><i class="iconfont icon-love"></i></a>
                                <?php endif; endif; ?>
                        </div>
                    </div>
                    <div class="m-slide-btn-box">
                        <div class="m-detail-box">
                            <span class="title text-overflow"><?php echo $vo['vod_name']; ?></span>
                            <div class="tags text-overflow">
                                <span class="score"><span class="iconfont icon-pingfen"></span><?php echo $vo['vod_score']; ?></span>
								<?php $_695f8f9218792=explode(',',$vo['vod_class']); if(is_array($_695f8f9218792) || $_695f8f9218792 instanceof \think\Collection || $_695f8f9218792 instanceof \think\Paginator): if( count($_695f8f9218792)==0 ) : echo "" ;else: foreach($_695f8f9218792 as $key=>$voo): ?>
								<span class="tag"><a href="<?php echo mac_url_type($voo['type'],['class'=>$voo],'show'); ?>"><?php echo $voo; ?></a></span>
								<?php if($key>1): break; endif; endforeach; endif; else: echo "" ;endif; ?>
                            </div>
                            <span class="content text-overflow-2"><?php echo $vo['vod_blurb']; ?>..........</span>
                        </div>
                    </div>
                </div>
				<?php endforeach; endif; else: echo "" ;endif; ?>
            </div>
            <div class="banner-nav-box hidden-xs">
                <div class="nav-name"></div>
            </div>
        </div>
    </div>
</div>
<script>
// 输出轮播配置到JS全局变量
var mzadySwiperConfig = {
    slidspeed: <?php echo $mzadydata['mzadycms']['s2']['slidspeed'] ?? 5000; ?>,
    slidedelay: <?php echo $mzadydata['mzadycms']['s2']['slidedelay'] ?? 800; ?>
};
</script>

<!--海报图-->
            <div class="row">
				﻿<div class="mizhiady-recommend hidden-md hidden-xs">
    <div class="mizhiady-recommend-box">
    <?php if($mzadydata['mzadycms']['s2']['gonggao'] == 1): ?>
        <div class="notice-box">
            <div class="ann-icon"><i class="iconfont iconfont icon-tongzhi2
"></i></div>
            <div class="ann-text">
                <p>
                    <span><?php echo $mzadydata['mzadycms']['s2']['gonggao_noti']; ?></span>
                </p>
            </div>
        </div>
        <?php endif; ?>
         <!-- 左侧分类区域 -->
        <?php if($mzadydata['mzadycms']['s2']['nav_hb'] == 1): ?>
        <div class="category-box left">
        <?php if($mzadydata['mzadycms']['s2']['navn1'] == 1): ?>
            <!-- 电影分类 -->
            <div class="item">
               <a href="<?php echo mac_url_type(['type_id'=>$mzadydata['mzadycms']['s2']['navn1idnum']]); ?>">
                    <div class="head"><span class="<?php echo $mzadydata['mzadycms']['s2']['navn1_ico']; ?>"></span><div class="name"><?php echo $mzadydata['mzadycms']['s2']['navn1_title']; ?></div></div>
                </a>
                <div class="content">
                    <?php $__TAG__ = '{"parent":"'.$mzadydata['mzadycms']['s2']['navn1idnum'].'","order":"asc","by":"sort","num":"'.$mzadydata['mzadycms']['s2']['navn1idtypenum'].'","id":"vo","key":"key"}';$__LIST__ = model("Type")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?>
                    <a href="<?php echo mac_url_type($vo,[],'show'); ?>"><?php echo $vo['type_name']; ?></a>
                    <?php endforeach; endif; else: echo "" ;endif; ?>
                </div>
            </div>
        <?php endif; if($mzadydata['mzadycms']['s2']['navn2'] == 1): ?>
            <!-- 电视剧分类 -->
            <div class="item">
                <a href="<?php echo mac_url_type(['type_id'=>$mzadydata['mzadycms']['s2']['navn2idnum']]); ?>">
                    <div class="head"><span class="<?php echo $mzadydata['mzadycms']['s2']['navn2_ico']; ?>"></span><div class="name"><?php echo $mzadydata['mzadycms']['s2']['navn2_title']; ?></div></div>
                </a>
                <div class="content">
                    <?php $__TAG__ = '{"parent":"'.$mzadydata['mzadycms']['s2']['navn2idnum'].'","order":"asc","by":"sort","num":"'.$mzadydata['mzadycms']['s2']['navn2idtypenum'].'","id":"vo","key":"key"}';$__LIST__ = model("Type")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?>
                    <a href="<?php echo mac_url_type($vo,[],'show'); ?>"><?php echo $vo['type_name']; ?></a>
                    <?php endforeach; endif; else: echo "" ;endif; ?>
                </div>
            </div>
        <?php endif; ?>
            
        </div>
        <?php endif; ?>
        <!-- 右侧分类区域 -->
        <?php if($mzadydata['mzadycms']['s2']['nav_hb'] == 1): ?>
        <div class="category-box right">
        <?php if($mzadydata['mzadycms']['s2']['navn3'] == 1): ?>
            <!-- 动漫分类 -->
            <div class="item">
                <a href="<?php echo mac_url_type(['type_id'=>$mzadydata['mzadycms']['s2']['navn3idnum']]); ?>">
                    <div class="head"><span class="<?php echo $mzadydata['mzadycms']['s2']['navn3_ico']; ?>"></span><div class="name"><?php echo $mzadydata['mzadycms']['s2']['navn3_title']; ?></div></div>
                </a>
                <div class="content">
                    <?php $__TAG__ = '{"parent":"'.$mzadydata['mzadycms']['s2']['navn3idnum'].'","order":"asc","by":"sort","num":"'.$mzadydata['mzadycms']['s2']['navn3idtypenum'].'","id":"vo","key":"key"}';$__LIST__ = model("Type")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?>
                    <a href="<?php echo mac_url_type($vo,[],'show'); ?>"><?php echo $vo['type_name']; ?></a>
                    <?php endforeach; endif; else: echo "" ;endif; ?>
                </div>
            </div>
            <?php endif; if($mzadydata['mzadycms']['s2']['navn4'] == 1): ?>
            <!-- 综艺分类 -->
            <div class="item">
                <a href="<?php echo mac_url_type(['type_id'=>$mzadydata['mzadycms']['s2']['navn4idnum']]); ?>">
                    <div class="head"><span class="<?php echo $mzadydata['mzadycms']['s2']['navn4_ico']; ?>"></span><div class="name"><?php echo $mzadydata['mzadycms']['s2']['navn4_title']; ?></div></div>
                </a>
                <div class="content">
                    <?php $__TAG__ = '{"parent":"'.$mzadydata['mzadycms']['s2']['navn4idnum'].'","order":"asc","by":"sort","num":"'.$mzadydata['mzadycms']['s2']['navn4idtypenum'].'","id":"vo","key":"key"}';$__LIST__ = model("Type")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?>
                    <a href="<?php echo mac_url_type($vo,[],'show'); ?>"><?php echo $vo['type_name']; ?></a>
                    <?php endforeach; endif; else: echo "" ;endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>
<!--幻灯片下面-->
                <?php if($mzadydata['mzadycms']['s3']['ad1'] == 1): ?>﻿<!--首页广告-->
<?php echo $mzadydata['mzadycms']['s3']['aad1']; endif; ?><!--首页广告-->
                <?php if($mzadydata['mzadycms']['s2']['hot'] == 1): ?>﻿<div class="item">
    <div class="myui-vodbox">
        <div class="top">
            <div class="left">
                <div class="title iconfont icon-hotfill"><?php echo $mzadydata['mzadycms']['s2']['hottitle']; ?></div>
            </div>
            <div class="right">
                <div class="right_change randomBtn" data-list="#SliderList_0" data-api="<?php echo mac_url('label/list_rand2'); ?>">换一换<span class="iconfont icon-web-refresh-copy"></span></div>
                <a href="<?php echo mac_url('label/rank'); ?>">
                    <div class="more">更多<span class="iconfont icon-back more-icon"></span></div>
                </a>
            </div>
        </div>
        <div class="myui-vodbox-item">
            <div class="content">
                <div class="card-box" id="SliderList_0">
                    <?php $__TAG__ = '{"num":"'.$mzadydata['mzadycms']['s2']['hotnum'].'","type":"all","order":"desc","by":"'.$mzadydata['mzadycms']['s2']['hotlevels'].'","id":"vo","key":"key"}';$__LIST__ = model("Vod")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?><!--日点击量-->
                    ﻿<div class="myui-vodbox-content">
    <a href="<?php echo mac_url_vod_detail($vo); ?>">
        <div class="content-card">
            <div class="card-img">
                <div class="myui-vodlist__thumb cover-img">
                    <!--<img src="<?php echo mac_url_img($vo['vod_pic']); ?>" />-->
                    <img src="<?php echo mac_url_img($vo['vod_pic']); ?>" onerror="this.src='<?php echo mac_url_img($mzadydata['mzadycms']['s1']['errorpic']); ?>';this.onerror=null" alt="<?php echo $vo['vod_name']; ?>" />
                </div>
                <div class="bottom">
                    <div class="info">
                        <div class="hits">
                            <svg fill="none" height="17" viewBox="0 0 16 17" width="16" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.34095 1.35864C6.08335 2.15996 5.38195 3.59989 3.47443 5.50957C0.183705 8.80812 -0.252398 14.1219 4.80374 16.7349C5.21885 16.9493 5.56535 16.8172 5.82575 16.5524C6.68676 15.6782 7.06056 14.3956 6.94856 12.7058C6.91706 12.2401 7.13056 12.1189 7.55336 12.4376C8.75247 13.3403 9.53508 14.7312 9.53508 16.2263C9.53508 16.7349 9.74438 17.0038 10.2323 16.9119C13.4565 16.3039 17.3856 11.8078 13.1513 5.22431C12.8979 4.88935 12.5234 4.88935 12.5297 5.34958C12.5367 5.91466 12.4702 6.47837 12.3309 7.02711C12.235 7.40837 11.8661 7.40292 11.7793 7.02711C11.2515 4.74025 9.78428 2.79652 7.37696 1.19252C6.72736 0.760205 6.49146 0.892964 6.34095 1.35932V1.35864Z"
                                    fill="white" fill-opacity="0.6"></path>
                            </svg><?php echo $vo['vod_hits']; ?></div>
                        <div class="score"><?php echo $vo['vod_score']; ?></div>
                    </div>
                </div>
                <div class="tag-box">
                    <?php if($vo['vod_remarks']): ?><div class="tag text-overflow"><?php echo $vo['vod_remarks']; ?></div><?php endif; ?>
                </div>
                <?php if(date('Y-m-d', $vo['vod_time']) == date('Y-m-d')): ?>
                    <div class="new-box">
                        <div class="tag"></div>
                    </div>
                <?php endif; ?>
                <div class="hover-mask"></div>
                <div class="vod-detail video-info">
                    <div class="info-title-box">
                        <div class="title"><?php echo $vo['vod_name']; ?></div>
                        <div class="score"><?php echo $vo['vod_score']; ?></div>
                    </div>
                    <div class="info-time">更新时间：<?php echo mac_friend_date($vo['vod_time']); ?></div>
                    <div class="info-roles">主演：<?php echo mac_default($vo['vod_actor'],'未知'); ?></div>
                    <div class="info-intro">
                        简介：<?php echo $vo['vod_content']; ?></div>
                    <div class="info-bottom">
                        <div class="hits">
                            <svg fill="none" height="17" viewBox="0 0 16 17" width="16" xmlns="http://www.w3.org/2000/svg"><path d="M6.34095 1.35864C6.08335 2.15996 5.38195 3.59989 3.47443 5.50957C0.183705 8.80812 -0.252398 14.1219 4.80374 16.7349C5.21885 16.9493 5.56535 16.8172 5.82575 16.5524C6.68676 15.6782 7.06056 14.3956 6.94856 12.7058C6.91706 12.2401 7.13056 12.1189 7.55336 12.4376C8.75247 13.3403 9.53508 14.7312 9.53508 16.2263C9.53508 16.7349 9.74438 17.0038 10.2323 16.9119C13.4565 16.3039 17.3856 11.8078 13.1513 5.22431C12.8979 4.88935 12.5234 4.88935 12.5297 5.34958C12.5367 5.91466 12.4702 6.47837 12.3309 7.02711C12.235 7.40837 11.8661 7.40292 11.7793 7.02711C11.2515 4.74025 9.78428 2.79652 7.37696 1.19252C6.72736 0.760205 6.49146 0.892964 6.34095 1.35932V1.35864Z" fill="white" fill-opacity="0.6"></path>
                            </svg><?php echo $vo['vod_score_all']; ?>
                        </div>
                        <div class="right">
                            <?php echo $vo['vod_year']; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-info">
                <div>
                    <div class="title"><?php echo $vo['vod_name']; ?></div>
                </div>
                <div class="role">主演：<?php echo $vo['vod_actor']; ?>
                </div>
            </div>
        </div>
    </a>
</div>

                    <?php endforeach; endif; else: echo "" ;endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?><!--正在热播-->

				<?php if($mzadydata['mzadycms']['s2']['zztuijian'] == 1): ?>﻿<div class="item week">
    <div class="hot-vod-list">
        <div class="content-body">
            <div class="content-title iconfont icon-dianzan"><?php echo $mzadydata['mzadycms']['s2']['zztuijianheadline']; ?></div>
            <div class="content-tips"><?php echo $mzadydata['mzadycms']['s2']['zztuijiansubheading']; ?></div>
            <div class="vod-list">
                <?php $__TAG__ = '{"num":"'.$mzadydata['mzadycms']['s2']['zztuijiannum'].'","type":"all","order":"desc","by":"time","key":"key","level":"'.$mzadydata['mzadycms']['s2']['zztuijianlevels'].'","id":"vo"}';$__LIST__ = model("Vod")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?>
                ﻿<div class="myui-vodbox-content">
    <a href="<?php echo mac_url_vod_detail($vo); ?>">
        <div class="content-card">
            <div class="card-img">
                <div class="myui-vodlist__thumb cover-img">
                    <!--<img src="<?php echo mac_url_img($vo['vod_pic']); ?>" />-->
                    <img src="<?php echo mac_url_img($vo['vod_pic']); ?>" onerror="this.src='<?php echo mac_url_img($mzadydata['mzadycms']['s1']['errorpic']); ?>';this.onerror=null" alt="<?php echo $vo['vod_name']; ?>" />
                </div>
                <div class="bottom">
                    <div class="info">
                        <div class="hits">
                            <svg fill="none" height="17" viewBox="0 0 16 17" width="16" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.34095 1.35864C6.08335 2.15996 5.38195 3.59989 3.47443 5.50957C0.183705 8.80812 -0.252398 14.1219 4.80374 16.7349C5.21885 16.9493 5.56535 16.8172 5.82575 16.5524C6.68676 15.6782 7.06056 14.3956 6.94856 12.7058C6.91706 12.2401 7.13056 12.1189 7.55336 12.4376C8.75247 13.3403 9.53508 14.7312 9.53508 16.2263C9.53508 16.7349 9.74438 17.0038 10.2323 16.9119C13.4565 16.3039 17.3856 11.8078 13.1513 5.22431C12.8979 4.88935 12.5234 4.88935 12.5297 5.34958C12.5367 5.91466 12.4702 6.47837 12.3309 7.02711C12.235 7.40837 11.8661 7.40292 11.7793 7.02711C11.2515 4.74025 9.78428 2.79652 7.37696 1.19252C6.72736 0.760205 6.49146 0.892964 6.34095 1.35932V1.35864Z"
                                    fill="white" fill-opacity="0.6"></path>
                            </svg><?php echo $vo['vod_hits']; ?></div>
                        <div class="score"><?php echo $vo['vod_score']; ?></div>
                    </div>
                </div>
                <div class="tag-box">
                    <?php if($vo['vod_remarks']): ?><div class="tag text-overflow"><?php echo $vo['vod_remarks']; ?></div><?php endif; ?>
                </div>
                <?php if(date('Y-m-d', $vo['vod_time']) == date('Y-m-d')): ?>
                    <div class="new-box">
                        <div class="tag"></div>
                    </div>
                <?php endif; ?>
                <div class="hover-mask"></div>
                <div class="vod-detail video-info">
                    <div class="info-title-box">
                        <div class="title"><?php echo $vo['vod_name']; ?></div>
                        <div class="score"><?php echo $vo['vod_score']; ?></div>
                    </div>
                    <div class="info-time">更新时间：<?php echo mac_friend_date($vo['vod_time']); ?></div>
                    <div class="info-roles">主演：<?php echo mac_default($vo['vod_actor'],'未知'); ?></div>
                    <div class="info-intro">
                        简介：<?php echo $vo['vod_content']; ?></div>
                    <div class="info-bottom">
                        <div class="hits">
                            <svg fill="none" height="17" viewBox="0 0 16 17" width="16" xmlns="http://www.w3.org/2000/svg"><path d="M6.34095 1.35864C6.08335 2.15996 5.38195 3.59989 3.47443 5.50957C0.183705 8.80812 -0.252398 14.1219 4.80374 16.7349C5.21885 16.9493 5.56535 16.8172 5.82575 16.5524C6.68676 15.6782 7.06056 14.3956 6.94856 12.7058C6.91706 12.2401 7.13056 12.1189 7.55336 12.4376C8.75247 13.3403 9.53508 14.7312 9.53508 16.2263C9.53508 16.7349 9.74438 17.0038 10.2323 16.9119C13.4565 16.3039 17.3856 11.8078 13.1513 5.22431C12.8979 4.88935 12.5234 4.88935 12.5297 5.34958C12.5367 5.91466 12.4702 6.47837 12.3309 7.02711C12.235 7.40837 11.8661 7.40292 11.7793 7.02711C11.2515 4.74025 9.78428 2.79652 7.37696 1.19252C6.72736 0.760205 6.49146 0.892964 6.34095 1.35932V1.35864Z" fill="white" fill-opacity="0.6"></path>
                            </svg><?php echo $vo['vod_score_all']; ?>
                        </div>
                        <div class="right">
                            <?php echo $vo['vod_year']; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-info">
                <div>
                    <div class="title"><?php echo $vo['vod_name']; ?></div>
                </div>
                <div class="role">主演：<?php echo $vo['vod_actor']; ?>
                </div>
            </div>
        </div>
    </a>
</div>

                <?php endforeach; endif; else: echo "" ;endif; ?>
            </div>
        </div>
    </div>
</div>

<?php endif; ?><!--站长推荐-->
				
				
				<!--全局影片分类-->
				<?php $__TAG__ = '{"ids":"'.$mzadydata['mzadycms']['s2']['logtype'].'","mid":"1","order":"asc","by":"sort","id":"for","key":"key2"}';$__LIST__ = model("Type")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key2 = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$for): $mod = ($key2 % 2 );++$key2;?>
                ﻿<div class="item">
    <div class="myui-vodbox">
        <div class="top">
            <div class="left">
                <div class="title"><?php echo $for['type_name']; ?></div>
            </div>
            <div class="right">
                <div class="right_change randomBtn" data-list="#SliderList_ty<?php echo $key2; ?>" data-page="1" data-api="<?php echo mac_url('label/list_new',['type_id' => $for['type_id']]); ?>">换一换<span class="iconfont icon-web-refresh-copy"></span></div>
                <a href="<?php echo mac_url_type($for,[],'show'); ?>">
                    <div class="more">更多<span class="iconfont icon-back more-icon"></span></div>
                </a>
            </div>
        </div>
        <div class="myui-vodbox-item">
            <div class="content">
                <div class="card-box" id="SliderList_ty<?php echo $key2; ?>">
                    <?php $__TAG__ = '{"num":"12","type":"'.$for['type_id'].'","order":"desc","by":"time","id":"vo","key":"key"}';$__LIST__ = model("Vod")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?>
                    ﻿<div class="myui-vodbox-content">
    <a href="<?php echo mac_url_vod_detail($vo); ?>">
        <div class="content-card">
            <div class="card-img">
                <div class="myui-vodlist__thumb cover-img">
                    <!--<img src="<?php echo mac_url_img($vo['vod_pic']); ?>" />-->
                    <img src="<?php echo mac_url_img($vo['vod_pic']); ?>" onerror="this.src='<?php echo mac_url_img($mzadydata['mzadycms']['s1']['errorpic']); ?>';this.onerror=null" alt="<?php echo $vo['vod_name']; ?>" />
                </div>
                <div class="bottom">
                    <div class="info">
                        <div class="hits">
                            <svg fill="none" height="17" viewBox="0 0 16 17" width="16" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M6.34095 1.35864C6.08335 2.15996 5.38195 3.59989 3.47443 5.50957C0.183705 8.80812 -0.252398 14.1219 4.80374 16.7349C5.21885 16.9493 5.56535 16.8172 5.82575 16.5524C6.68676 15.6782 7.06056 14.3956 6.94856 12.7058C6.91706 12.2401 7.13056 12.1189 7.55336 12.4376C8.75247 13.3403 9.53508 14.7312 9.53508 16.2263C9.53508 16.7349 9.74438 17.0038 10.2323 16.9119C13.4565 16.3039 17.3856 11.8078 13.1513 5.22431C12.8979 4.88935 12.5234 4.88935 12.5297 5.34958C12.5367 5.91466 12.4702 6.47837 12.3309 7.02711C12.235 7.40837 11.8661 7.40292 11.7793 7.02711C11.2515 4.74025 9.78428 2.79652 7.37696 1.19252C6.72736 0.760205 6.49146 0.892964 6.34095 1.35932V1.35864Z"
                                    fill="white" fill-opacity="0.6"></path>
                            </svg><?php echo $vo['vod_hits']; ?></div>
                        <div class="score"><?php echo $vo['vod_score']; ?></div>
                    </div>
                </div>
                <div class="tag-box">
                    <?php if($vo['vod_remarks']): ?><div class="tag text-overflow"><?php echo $vo['vod_remarks']; ?></div><?php endif; ?>
                </div>
                <?php if(date('Y-m-d', $vo['vod_time']) == date('Y-m-d')): ?>
                    <div class="new-box">
                        <div class="tag"></div>
                    </div>
                <?php endif; ?>
                <div class="hover-mask"></div>
                <div class="vod-detail video-info">
                    <div class="info-title-box">
                        <div class="title"><?php echo $vo['vod_name']; ?></div>
                        <div class="score"><?php echo $vo['vod_score']; ?></div>
                    </div>
                    <div class="info-time">更新时间：<?php echo mac_friend_date($vo['vod_time']); ?></div>
                    <div class="info-roles">主演：<?php echo mac_default($vo['vod_actor'],'未知'); ?></div>
                    <div class="info-intro">
                        简介：<?php echo $vo['vod_content']; ?></div>
                    <div class="info-bottom">
                        <div class="hits">
                            <svg fill="none" height="17" viewBox="0 0 16 17" width="16" xmlns="http://www.w3.org/2000/svg"><path d="M6.34095 1.35864C6.08335 2.15996 5.38195 3.59989 3.47443 5.50957C0.183705 8.80812 -0.252398 14.1219 4.80374 16.7349C5.21885 16.9493 5.56535 16.8172 5.82575 16.5524C6.68676 15.6782 7.06056 14.3956 6.94856 12.7058C6.91706 12.2401 7.13056 12.1189 7.55336 12.4376C8.75247 13.3403 9.53508 14.7312 9.53508 16.2263C9.53508 16.7349 9.74438 17.0038 10.2323 16.9119C13.4565 16.3039 17.3856 11.8078 13.1513 5.22431C12.8979 4.88935 12.5234 4.88935 12.5297 5.34958C12.5367 5.91466 12.4702 6.47837 12.3309 7.02711C12.235 7.40837 11.8661 7.40292 11.7793 7.02711C11.2515 4.74025 9.78428 2.79652 7.37696 1.19252C6.72736 0.760205 6.49146 0.892964 6.34095 1.35932V1.35864Z" fill="white" fill-opacity="0.6"></path>
                            </svg><?php echo $vo['vod_score_all']; ?>
                        </div>
                        <div class="right">
                            <?php echo $vo['vod_year']; ?>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-info">
                <div>
                    <div class="title"><?php echo $vo['vod_name']; ?></div>
                </div>
                <div class="role">主演：<?php echo $vo['vod_actor']; ?>
                </div>
            </div>
        </div>
    </a>
</div>

                    <?php endforeach; endif; else: echo "" ;endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>


                <?php endforeach; endif; else: echo "" ;endif; ?>
                <!--全局影片分类-->
                

            </div>
        </div>
    </main>
    ﻿<footer class="site-footer">
    <!-- 单行友情链接部分 -->
    <div id="friendlink" class="friendlink-wrapper">
        <div class="friendlink-content">
            <span class="friendlink-title">友情链接：</span>
            <div class="friendlink-links">
                <?php $__TAG__ = '{"num":"99","type":"font","id":"vo","key":"key"}';$__LIST__ = model("Link")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?>
                <a href="<?php echo $vo['link_url']; ?>" target="_blank" title="<?php echo $vo['link_name']; ?>"><?php echo $vo['link_name']; ?></a>
                <span class="link-separator">|</span>
                <?php endforeach; endif; else: echo "" ;endif; ?>
            </div>
        </div>
    </div>
    <div class="footer-container">
        <!-- 左侧内容 -->
        <div class="footer-left">
            <?php echo $mzadydata['mzadycms']['s1']['sm']; if($mzadydata['mzadycms']['s2']['dbtop'] == 1): ?>
            <span class="space-line"></span><a target="_blank" href="<?php echo mac_url('label/rank'); ?>">排行榜</a>
            <?php endif; ?>
        </div>
        <!-- 右侧RSS相关链接 -->
        <div class="footer-right">
            <span class="rss-label">订阅：</span>
            <a target="_blank" href="<?php echo mac_url('rss/index'); ?>">RSS</a><span class="space-line">|</span>
            <a target="_blank" href="<?php echo mac_url('rss/baidu'); ?>">百度</a><span class="space-line">|</span>
            <a target="_blank" href="<?php echo mac_url('rss/bing'); ?>">必应</a><span class="space-line">|</span>
            <a target="_blank" href="<?php echo mac_url('rss/so'); ?>">360</a><span class="space-line">|</span>
            <a target="_blank" href="<?php echo mac_url('rss/sogou'); ?>">搜狗</a><span class="space-line">|</span>
            <a target="_blank" href="<?php echo mac_url('rss/sm'); ?>">神马</a>
        </div>
    </div>
    <?php if($mzadydata['mzadycms']['s4']['dbdm'] == 1): ?>
    <?php echo $mzadydata['mzadycms']['s4']['dbdmtips']; ?>
    <!--    <?php echo $maccms['site_tj']; ?>-->
    <?php endif; ?>
</footer>
<!--底部手机端导航开始-->
<style>
    .site-footer {
        padding-bottom: 60px;
        /* 根据导航栏高度调整 */
    }

    /*手机端导航*/
    .mzadywapdbfoot {
        position: fixed;
        bottom: 0;
        width: 100%;
        padding: 5px 0 0;
        z-index: 999;
        display: -webkit-box;
        display: -webkit-flex;
        display: flex;
        border-top: 1px solid;
    }

    .size20 {
        font-size: 18px !important;
        line-height: 0;
    }

    .mzadywapdbfoot .item {
        display: block;
        text-align: center;
        -webkit-box-flex: 1;
        -webkit-flex: 1;
        flex: 1;
        margin-top: 5px;
        margin-bottom: 5px;
        transition: all 0.3s ease;
    }

    /* 当前选中项样式 - 同时影响图标和文字 */
    .mzadywapdbfoot .item.active,
    .mzadywapdbfoot .item.active .size20,
    .mzadywapdbfoot .item.active .grid-item-name {
        font-weight: 500;
        color: var(--theme-color) !important;
    }

    /* 浅色主题样式 */
    [data-theme="light"] .mzadywapdbfoot {
        background: #fff;
        border-top-color: #e0e0e0;
    }

    [data-theme="light"] .mzadywapdbfoot .item {
        color: #333;
    }

    [data-theme="light"] .mzadywapdbfoot .grid-item-name {
        color: #666;
    }

    /* 深色主题样式 */
    [data-theme="dark"] .mzadywapdbfoot {
        background: #1e1e1e;
        border-top-color: #333;
    }

    [data-theme="dark"] .mzadywapdbfoot .item {
        color: #eee;
    }

    [data-theme="dark"] .mzadywapdbfoot .grid-item-name {
        color: #aaa;
    }

    /* 优化点击体验 - 扩大热区 */
    .friendlink-links a,
    .footer-left a,
    .footer-right a {
        padding: 6px 15px !important;
        /* 进一步增大底部链接热区 */
        display: inline-block;
        margin: 4px 2px;
        border-radius: 3px;
        transition: all 0.2s;
    }

    .side-top .svg-box {
        padding: 12px !important;
        /* 增大右侧悬浮按钮热区 */
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 50%;
    }

    /* 手机端底部导航热区优化 */
    .mzadywapdbfoot .item {
        padding: 10px 0 !important;
    }

    /* 点击反馈 (Active State) */
    .friendlink-links a:active,
    .footer-left a:active,
    .footer-right a:active,
    .mzadywapdbfoot .item:active,
    .side-top .svg-box:active {
        transform: scale(0.92);
        /* 点击微缩反馈 */
        opacity: 0.8;
    }

    @media(min-width: 559px) {
        .mzadywapdbfoot {
            display: none !important;
        }
    }

    /*手机端导航*/
</style>
<?php if($mzadydata['mzadycms']['s5']['wapsydh'] == 1): ?>
<div class="mzadywapdbfoot">
    <a class="item <?php if(!$GLOBALS['type_id']): ?>active<?php endif; ?>" href="<?php echo $maccms['path']; ?>">
        <i class="iconfont icon-home-filling size20"></i>
        <div class="grid-item-name" title="<?php echo $maccms['site_name']; ?>首页">首页</div>
    </a>
    <?php 
    $type_id = $GLOBALS['type_pid'] ? $GLOBALS['type_pid'] : $GLOBALS['type_id'];
     $__TAG__ = '{"order":"asc","by":"sort","ids":"'.$mzadydata['mzadycms']['s5']['wapdaohangid'].'","id":"vo","key":"key"}';$__LIST__ = model("Type")->listCacheData($__TAG__); if(is_array($__LIST__['list']) || $__LIST__['list'] instanceof \think\Collection || $__LIST__['list'] instanceof \think\Paginator): $key = 0; $__LIST__ = $__LIST__['list'];if( count($__LIST__)==0 ) : echo "" ;else: foreach($__LIST__ as $key=>$vo): $mod = ($key % 2 );++$key;?>
    <a class="item <?php if($vo['type_id'] == $type_id): ?>active<?php endif; ?>" href="<?php echo mac_url_type($vo); ?>">
        <?php if($vo['type_id_1'] == $mzadydata['mzadycms']['s5']['wapnum1']||$vo['type_id'] == $mzadydata['mzadycms']['s5']['wapnum1']): ?>
        <i class="size20 <?php echo $mzadydata['mzadycms']['s5']['wapicon1']; ?>"></i>
        <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s5']['wapnum2']||$vo['type_id'] ==
        $mzadydata['mzadycms']['s5']['wapnum2']): ?>
        <i class="size20 <?php echo $mzadydata['mzadycms']['s5']['wapicon2']; ?>"></i>
        <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s5']['wapnum3']||$vo['type_id'] ==
        $mzadydata['mzadycms']['s5']['wapnum3']): ?>
        <i class="size20 <?php echo $mzadydata['mzadycms']['s5']['wapicon3']; ?>"></i>
        <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s5']['wapnum4']||$vo['type_id'] ==
        $mzadydata['mzadycms']['s5']['wapnum4']): ?>
        <i class="size20 <?php echo $mzadydata['mzadycms']['s5']['wapicon4']; ?>"></i>
        <?php elseif($vo['type_id_1'] == $mzadydata['mzadycms']['s5']['wapnum5']||$vo['type_id'] ==
        $mzadydata['mzadycms']['s5']['wapnum5']): ?>
        <i class="size20 <?php echo $mzadydata['mzadycms']['s5']['wapicon5']; ?>"></i>
        <?php else: ?>
        <i class="size20 <?php echo $mzadydata['mzadycms']['s5']['wapiconmr']; ?>"></i>
        <?php endif; ?>

        <div class="grid-item-name"><?php echo $vo['type_name']; ?></div>
    </a>
    <?php endforeach; endif; else: echo "" ;endif; if($mzadydata['mzadycms']['s5']['wapdiy1'] == 1): ?>
    <a class="item <?php if($maccms['aid'] == 'diy1'): ?>active<?php endif; ?>" href="<?php echo $mzadydata['mzadycms']['s5']['wapdiy1url']; ?>">
        <i class="size20 <?php echo $mzadydata['mzadycms']['s5']['wapdiy1icon']; ?>"></i>
        <div class="grid-item-name"><?php echo $mzadydata['mzadycms']['s5']['wapdiy1name']; ?></div>
    </a>
    <?php endif; if($mzadydata['mzadycms']['s5']['wapdiy2'] == 1): ?>
    <a class="item <?php if($maccms['aid'] == 'diy2'): ?>active<?php endif; ?>" href="<?php echo $mzadydata['mzadycms']['s5']['wapdiy2url']; ?>">
        <i class="size20 <?php echo $mzadydata['mzadycms']['s5']['wapdiy2icon']; ?>"></i>
        <div class="grid-item-name"><?php echo $mzadydata['mzadycms']['s5']['wapdiy2name']; ?></div>
    </a>
    <?php endif; ?>
</div>
<?php endif; ?>
<!--底部手机端导航结束-->


<div class="side-top">
    <a class="svg-box" href="/">
        <span class="iconfont icon-home-filling"></span>
    </a>

    <a class="svg-box toggle" href="javascript:;" id="theme-switcher">
        <span class="iconfont" id="theme-icon"></span>
    </a>
    <a class="backtop svg-box" href="javascript:;">
        <span class="iconfont icon-gotop"></span>
    </a>
</div>
﻿<div class="ajax_login">
    <form class="mac_login_form">
    <div class="ajax_login-box">
        <img alt="<?php echo $maccms['site_name']; ?>" width="110" src="<?php echo mac_url_img($mzadydata['mzadycms']['s1']['logo1']); ?>">
        <div class="login-box-title">登录账号</div>
        <input placeholder="请输入您的登录账号" class="login-input" name="user_name">
        <input placeholder="请输入您的登录密码" type="password" class="login-input" name="user_pwd">
        <?php if($GLOBALS['config']['user']['login_verify'] == 1): ?>
        <div class="login-verify">
            <img class="pull-right" id="verify_img" src="<?php echo mac_url('verify/index'); ?>" onClick="this.src=this.src+'?'"  alt="单击刷新" />
            <input type="text" class="login-input" id="verify" name="verify" placeholder="请输入验证码">	
        </div>
        <?php endif; ?>
        <a href="javascript:;" class="login-button login_form_submit">登录</a>
        <a href="<?php echo mac_url('user/reg'); ?>">
           <span  class="login-href">注册账号</span> 
        </a>
    </div>
    </form>
</div>


<script>
    // 将PHP变量传递给JS
    window.defaultDarkMode = 0;
    { if $mzadydata['mzadycms']['s2']['mryj'] == 1}
    window.defaultDarkMode = 1;
    {/if }
</script>



<script>function updateInstallPrompt() { if (window.innerWidth < 559) { var installPrompt = document.querySelector('#install-prompt .kuangjia'); if (installPrompt) { installPrompt.innerHTML = `<img style="margin-right: 10px;"src="<?php echo $shoutu['basic']['favicon']; ?>"width="32"height="32">安装到手机<div class="tooltip">?<span class="tooltiptext">将网站安装至桌面应用可以快速打开使用<?php echo $maccms['site_name']; ?></span></div><button class="install-btn btn"onclick="addToDesktop()">立刻添加</button><span class="pwa-close-btn"onclick="closePrompt()">下次再说</span>` } } } document.addEventListener('DOMContentLoaded', function () { updateInstallPrompt(); window.addEventListener('resize', updateInstallPrompt) });</script>
<script>var dfdPrompt = null; var installPromptDiv = document.getElementById('install-prompt'); function shouldShowInstallPrompt() { const oneDay = 168 * 60 * 60 * 1000; const lastClosed = localStorage.getItem('installPromptClosed'); if (lastClosed) { const now = Date.now(); return now - lastClosed > oneDay } return true } function showInstallPrompt() { if (dfdPrompt && shouldShowInstallPrompt()) { installPromptDiv.style.display = 'block' } } function closePrompt() { installPromptDiv.style.display = 'none'; localStorage.setItem('installPromptClosed', Date.now()) } window.addEventListener('beforeinstallprompt', function (e) { dfdPrompt = e; e.preventDefault(); showInstallPrompt() }); function addToDesktop() { if (dfdPrompt) { dfdPrompt.prompt(); dfdPrompt.userChoice.then(function (choiceResult) { console.log(choiceResult.outcome); closePrompt(); dfdPrompt = null }) } else { console.log('添加到主屏幕的功能不可用。') } } window.onload = showInstallPrompt;</script>
</body>
</html>
