{extends file='parent:_partials/head.tpl'}
{block name='stylesheets' append}
  <link rel="stylesheet" href="{$urls.child_css_url}header.css">
  {if $page.page_name == 'index'}
    <link rel="stylesheet" href="{$urls.child_css_url}portada.css?v=5">
    <link rel="stylesheet" href="{$urls.child_css_url}inicio.css?v=5">
    <link rel="stylesheet" href="{$urls.child_css_url}pie.css">
    <link rel="stylesheet" href="{$urls.child_css_url}tienda5.css?v=5">
  {/if}
{/block}
{block name='javascript_head' append}
  <script defer src="{$urls.child_js_url}header.js?v=5"></script>
  {if $page.page_name == 'index'}
    <script defer src="{$urls.child_js_url}inicio.js?v=5"></script>
    <script defer src="{$urls.child_js_url}fechas.js?v=5"></script>
  {/if}
{/block}
