{* La opción con foto conserva la referencia y el stock de la caja base. *}
{foreach from=['RGL-LAB-01','RGL-LAB-02','RGL-LAB-03'] item=ref}
  {foreach from=$boxes item=box}
    {if $box.reference == $ref}
      {include file='_partials/home/caja.tpl' box=$box photo=false}
      {if $ref == 'RGL-LAB-01'}{assign var='photoBox' value=$box}{/if}
    {/if}
  {/foreach}
{/foreach}
{if isset($photoBox) && isset($msl_photo_fee)}
  {include file='_partials/home/caja.tpl' box=$photoBox photo=true}
{/if}
