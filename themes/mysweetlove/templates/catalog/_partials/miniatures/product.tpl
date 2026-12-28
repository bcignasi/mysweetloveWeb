{extends file='parent:catalog/_partials/miniatures/product.tpl'}

{* Imágenes temporales solo para las tres referencias de prueba de la portada. *}
{block name='product_miniature_top'}
  {assign var='mslSamples' value=['RGL-LAB-01'=>'golosinas', 'RGL-LAB-02'=>'chocolates', 'RGL-LAB-03'=>'mixta']}
  {if $page.page_name == 'index' && isset($product.reference) && isset($mslSamples[$product.reference])}
    <a class="msl-photo msl-photo--{$mslSamples[$product.reference]}" href="{$product.url}" aria-label="{$product.name}"></a>
  {else}
    {$smarty.block.parent}
  {/if}
{/block}
