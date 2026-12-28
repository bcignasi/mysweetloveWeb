{assign var='title' value=$box.name}
{assign var='summary' value=$box.description_short|strip_tags|truncate:80}
{assign var='image' value=''}
{if $photo}
  {assign var='image' value='photo'}
  {assign var='title' value='Golosinas + foto'}
  {assign var='summary' value='Golosinas con una foto de los dos.'}
{elseif $box.reference == 'RGL-LAB-01'}
  {assign var='image' value='candies'}
  {assign var='summary' value='Corazones de azúcar, aros, fresas y nubes.'}
{elseif $box.reference == 'RGL-LAB-02'}
  {assign var='image' value='chocolate'}
  {assign var='summary' value='Surtido de bombones de tres chocolates.'}
{elseif $box.reference == 'RGL-LAB-03'}
  {assign var='image' value='mix'}
  {assign var='summary' value='Bombones, aros de melocotón y nubes.'}
{/if}
<li class="msl-product" data-kind="{$image}">
  <a href="{$box.url}{if $photo}#con-foto{/if}">
    {if $image}
      <span class="msl-box msl-box--{$image}" aria-hidden="true"></span>
    {elseif $box.cover}
      <img class="msl-box" src="{$box.cover.bySize.home_default.url}" alt="" loading="lazy">
    {/if}
    <span class="msl-box-title">{if $title == 'Caja de golosinas' || $title == 'Caja de chocolates'}<span>Caja de </span><span>{$title|replace:'Caja de ':''|escape:'html':'UTF-8'}</span>{else}{$title|escape:'html':'UTF-8'}{/if}</span>
    <span class="msl-box-desc">{$summary|escape:'html':'UTF-8'}</span>
    {if $box.show_price}
      <span class="msl-box-price">
        {if $photo}
          {assign var='withPhoto' value=$box.price_amount+$msl_photo_fee}
          {$msl_price_formatter->formatPrice($withPhoto, $currency.iso_code)}
        {else}
          {$box.price}
        {/if}
      </span>
    {/if}
    <span class="msl-box-cta">Personalizar</span>
  </a>
</li>
