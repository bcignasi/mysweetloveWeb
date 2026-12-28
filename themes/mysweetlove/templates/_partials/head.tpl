{extends file='parent:_partials/head.tpl'}
{block name='stylesheets' append}
  {if in_array($page.page_name, ['product','cart'])}
    <link rel="stylesheet" href="{$urls.child_css_url}carrito.css?v=52">
    <link rel="stylesheet" href="{$urls.child_css_url}pie.css">
  {/if}
  <link rel="stylesheet" href="{$urls.child_css_url}header.css">
  {if $page.page_name == 'index'}
    <link rel="stylesheet" href="{$urls.child_css_url}portada.css?v=5">
    <link rel="stylesheet" href="{$urls.child_css_url}inicio.css?v=5">
    <link rel="stylesheet" href="{$urls.child_css_url}pie.css">
    <link rel="stylesheet" href="{$urls.child_css_url}tienda5.css?v=5">
  {/if}
{/block}
{block name='javascript_head' append}
  {if isset($msl_checkout_cart)}<meta name="msl-cart" content="{$msl_checkout_cart|intval}">{/if}
  {if in_array($page.page_name, ['product','cart','order','checkout','order-confirmation'])}
    <script defer src="{$urls.child_js_url}carrito.js?v=52"></script>
  {/if}
  <script defer src="{$urls.child_js_url}header.js?v=5"></script>
  {if $page.page_name == 'index'}
    <script defer src="{$urls.child_js_url}inicio.js?v=5"></script>
    <script defer src="{$urls.child_js_url}fechas.js?v=5"></script>
  {/if}
{/block}
